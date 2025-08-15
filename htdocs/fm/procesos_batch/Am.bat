
CD C:\xampp\php
ECHO %date% %time% INICIO ACTUALIZA MAESTRO PRODUCTOS >> C:\xampp\htdocs\fm\logfm\Inventario.log
C:\xampp\php\php.exe  c:\xampp\htdocs\fm\ir\actualiza_maestro.php
ECHO %date% %time% FIN ACTUALIZA MAESTRO PRODUCTOS >> C:\xampp\htdocs\fm\logfm\Inventario.log


