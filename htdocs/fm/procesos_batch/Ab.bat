
CD C:\xampp\php
ECHO %date% %time% INICIO ACTUALIZA BODEGAS >> C:\xampp\htdocs\fm\logfm\Inventario.log
C:\xampp\php\php.exe  c:\xampp\htdocs\fm\ir\actualiza_bodegas.php
ECHO %date% %time% FIN ACTUALIZA BODEGAS >> C:\xampp\htdocs\fm\logfm\Inventario.log


