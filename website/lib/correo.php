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
    if (!is_array($c) || empty($c['host']) || empty($c['remitente']) || empty($c['destinatarios'])) {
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
