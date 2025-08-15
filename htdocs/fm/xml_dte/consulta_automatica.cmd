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
ECHO    CONSULTA AUTOMATICA DE ESTADO DTES y ENVIO POR MAIL AL CLIENTE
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
CD C:\xampplite\htdocs\fm\xml_dte
C:\xampplite\php\php.exe "C:\xampplite\htdocs\fm\xml_dte\consulta_automatica_dte.php" > salida.txt
ECHO.
ECHO.
ECHO.
