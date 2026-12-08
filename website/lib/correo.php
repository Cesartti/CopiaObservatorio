<?php
/**
 * Envío de correo por SMTP, sin dependencias.
 *
 * La configuración vive en config/correo.local.php (no se versiona; ver
 * config/correo.local.php.example). Sin ese archivo el sitio no envía nada.
 *
 *   seguridad 'ssl'  → TLS implícito (puerto 465, p. ej. Gmail o Office 365)
 *   seguridad 'tls'  → STARTTLS (puerto 587)
 *   seguridad 'none' → sin cifrado; solo se acepta contra localhost (pruebas)
 *
 * Con 'metodo' => 'graph' se envía por Microsoft Graph (Microsoft 365) con una
 * aplicación registrada en Entra ID (permiso de aplicación Mail.Send): no usa
 * la contraseña del buzón y no depende de SMTP AUTH.
 *
 * El certificado del servidor siempre se verifica.
 */

declare(strict_types=1);

/** Configuración de correo o null si no está completa. */
function correo_config(): ?array
{
    static $cfg = false;
    if ($cfg !== false) {
        return $cfg;
    }
    $cfg = null;
    $archivo = __DIR__ . '/../config/correo.local.php';
    if (!is_file($archivo)) {
        return null;
    }
    $c = require $archivo;
    if (!is_array($c) || empty($c['remitente']) || empty($c['destinatarios'])) {
        return null;
    }
    $c['metodo'] = strtolower((string) ($c['metodo'] ?? 'smtp'));
    if ($c['metodo'] === 'graph') {
        if (empty($c['tenant']) || empty($c['client_id']) || empty($c['client_secret'])) {
            return null;
        }
        $c['destinatarios'] = array_values(array_filter((array) $c['destinatarios'], static fn ($d) => filter_var($d, FILTER_VALIDATE_EMAIL)));

        return $cfg = $c['destinatarios'] ? $c : null;
    }
    if (empty($c['host'])) {
        return null;
    }
    $c['puerto'] = (int) ($c['puerto'] ?? 465);
    $c['seguridad'] = strtolower((string) ($c['seguridad'] ?? 'ssl'));
    $c['destinatarios'] = array_values(array_filter((array) $c['destinatarios'], static fn ($d) => filter_var($d, FILTER_VALIDATE_EMAIL)));
    if ($c['seguridad'] === 'none' && !in_array($c['host'], ['localhost', '127.0.0.1', '::1'], true)) {
        return null;   // nunca credenciales en claro fuera de esta máquina
    }

    return $cfg = $c['destinatarios'] ? $c : null;
}

/**
 * Envía un correo de texto plano. Devuelve '' si salió bien o el motivo del fallo.
 *
 * @param list<string>|null $para destinatarios; por defecto los de la configuración
 */
function correo_enviar(string $asunto, string $texto, ?array $para = null, ?array $cfg = null): string
{
    $cfg = $cfg ?? correo_config();
    if (!$cfg) {
        return 'El correo no está configurado (config/correo.local.php).';
    }
    $para = array_values(array_filter($para ?? $cfg['destinatarios'], static fn ($d) => filter_var($d, FILTER_VALIDATE_EMAIL)));
    if (!$para) {
        return 'Sin destinatarios válidos.';
    }
    if (($cfg['metodo'] ?? 'smtp') === 'graph') {
        return correo_enviar_graph($asunto, $texto, $para, $cfg);
    }
    $host = (string) $cfg['host'];
    $ctx = stream_context_create(['ssl' => [
        'verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'SNI_enabled' => true,
    ]]);
    $dest = ($cfg['seguridad'] === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $cfg['puerto'];
    $s = @stream_socket_client($dest, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $ctx);
    if (!$s) {
        return "No se pudo conectar con $host:{$cfg['puerto']} ($errstr).";
    }
    stream_set_timeout($s, 20);

    $leer = static function () use ($s): array {
        $todo = '';
        while (($l = fgets($s, 1024)) !== false) {
            $todo .= $l;
            if (strlen($l) < 4 || $l[3] === ' ') {
                break;
            }
        }

        return [(int) substr($todo, 0, 3), trim($todo)];
    };
    $orden = static function (string $cmd, array $esperado) use ($s, $leer): void {
        fwrite($s, $cmd . "\r\n");
        [$cod, $resp] = $leer();
        if (!in_array($cod, $esperado, true)) {
            // No se repite el comando: podría llevar credenciales.
            throw new RuntimeException('El servidor respondió: ' . mb_substr($resp, 0, 160));
        }
    };

    try {
        [$cod, $resp] = $leer();
        if ($cod !== 220) {
            throw new RuntimeException('Saludo inesperado: ' . mb_substr($resp, 0, 160));
        }
        $yo = gethostname() ?: 'observatorios.boyaca.gov.co';
        $orden('EHLO ' . $yo, [250]);
        if ($cfg['seguridad'] === 'tls') {
            $orden('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($s, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('No se pudo activar TLS.');
            }
            $orden('EHLO ' . $yo, [250]);
        }
        if (!empty($cfg['usuario'])) {
            $orden('AUTH LOGIN', [334]);
            $orden(base64_encode((string) $cfg['usuario']), [334]);
            $orden(base64_encode((string) ($cfg['clave'] ?? '')), [235]);
        }
        $orden('MAIL FROM:<' . $cfg['remitente'] . '>', [250]);
        foreach ($para as $d) {
            $orden('RCPT TO:<' . $d . '>', [250, 251]);
        }
        $orden('DATA', [354]);
        $nombre = (string) ($cfg['nombre_remitente'] ?? 'Red de Observatorios de Boyacá');
        $cab = [
            'Date: ' . date('r'),
            'From: =?UTF-8?B?' . base64_encode($nombre) . '?= <' . $cfg['remitente'] . '>',
            'To: ' . implode(', ', $para),
            'Subject: =?UTF-8?B?' . base64_encode($asunto) . '?=',
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . (explode('@', (string) $cfg['remitente'])[1] ?? 'localhost') . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            'Auto-Submitted: auto-generated',
        ];
        // El cuerpo va en base64: no hay líneas que empiecen por punto.
        $cuerpo = implode("\r\n", $cab) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($texto), 76, "\r\n")) . "\r\n.";
        $orden($cuerpo, [250]);
        $orden('QUIT', [221]);
        fclose($s);

        return '';
    } catch (Throwable $e) {
        @fwrite($s, "QUIT\r\n");
        @fclose($s);

        return $e->getMessage();
    }
}

/** POST con cURL y certificado verificado. Devuelve [código HTTP, cuerpo]. */
function correo_post(string $url, string $cuerpo, array $cabeceras): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => $cuerpo, CURLOPT_HTTPHEADER => $cabeceras,
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $r = curl_exec($ch);
    $cod = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($r === false) {
        throw new RuntimeException('Sin conexión: ' . $err);
    }

    return [$cod, (string) $r];
}

/** Envío por Microsoft Graph con credenciales de aplicación (client credentials). */
function correo_enviar_graph(string $asunto, string $texto, array $para, array $cfg): string
{
    try {
        [$cod, $r] = correo_post(
            'https://login.microsoftonline.com/' . rawurlencode((string) $cfg['tenant']) . '/oauth2/v2.0/token',
            http_build_query([
                'client_id' => $cfg['client_id'], 'client_secret' => $cfg['client_secret'],
                'scope' => 'https://graph.microsoft.com/.default', 'grant_type' => 'client_credentials',
            ]),
            ['Content-Type: application/x-www-form-urlencoded']
        );
        $tok = json_decode($r, true)['access_token'] ?? null;
        if ($cod !== 200 || !$tok) {
            $e = json_decode($r, true);
            throw new RuntimeException('Microsoft no entregó el token (' . $cod . '): ' . mb_substr((string) ($e['error_description'] ?? $e['error'] ?? ''), 0, 160));
        }
        $msg = ['message' => [
            'subject' => $asunto,
            'body' => ['contentType' => 'Text', 'content' => $texto],
            'toRecipients' => array_map(static fn ($d) => ['emailAddress' => ['address' => $d]], $para),
        ], 'saveToSentItems' => false];
        [$cod, $r] = correo_post(
            'https://graph.microsoft.com/v1.0/users/' . rawurlencode((string) $cfg['remitente']) . '/sendMail',
            (string) json_encode($msg, JSON_UNESCAPED_UNICODE),
            ['Authorization: Bearer ' . $tok, 'Content-Type: application/json']
        );
        if ($cod !== 202) {
            $e = json_decode($r, true);
            throw new RuntimeException('Graph rechazó el envío (' . $cod . '): ' . mb_substr((string) ($e['error']['message'] ?? $r), 0, 160));
        }

        return '';
    } catch (Throwable $e) {
        return $e->getMessage();
    }
}
