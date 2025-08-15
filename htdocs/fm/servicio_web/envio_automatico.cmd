@ECHO OFF 
REM     COLOR AB DONDE A=COLOR DE FONDO Y B=COLOR DE LETRAS
REM     PARA LOS CODIGOS DE COLORES = COLOR/?
COLOR 1F
ECHO.
ECHO.
ECHO.
ECHO                          PROCESO AUTOMATICO
ECHO                FACTURACION  ELECTRONICA FACTUREMAS
ECHO.
ECHO.
ECHO        ENVIO AUTOMATICO A SII DE FACTURAS EN ESTADO PROCESADAS
ECHO                        GENERADAS EN LA CAJA
ECHO    ==============================================================
ECHO.
ECHO.
ECHO             PARA SOPORTE FAVOR LLAMAR A OSCAR PIZARRO CRUZ
ECHO                          CELULAR: 9906 8908
ECHO.
ECHO                     OSCAR.PIZARRO@FACTUREMAS.COM
ECHO.
ECHO.
ECHO.
C:\xampp\php\php.exe "C:\xampp\htdocs\fm\servicio_web\envio_automatico_dte.php" > salida.txt
ECHO.
ECHO.
ECHO.
REM PAUSE
