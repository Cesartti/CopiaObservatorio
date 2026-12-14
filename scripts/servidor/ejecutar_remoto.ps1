# Ejecuta un script bash en el servidor como root (pide la contraseña una vez en esta consola).
# El script viaja codificado en base64 dentro del comando: no usa la entrada estándar.
# Uso: powershell -ExecutionPolicy Bypass -File scripts\servidor\ejecutar_remoto.ps1 scripts\servidor\revisar_servidor.sh
param([Parameter(Mandatory = $true)][string]$Script, [string]$Servidor = 'root@172.20.1.231')
$contenido = (Get-Content -Raw -Encoding UTF8 $Script) -replace "`r", ''
$b64 = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($contenido))
ssh -t $Servidor "echo $b64 | base64 -d > /root/_obs_tmp.sh && bash /root/_obs_tmp.sh; rm -f /root/_obs_tmp.sh"
