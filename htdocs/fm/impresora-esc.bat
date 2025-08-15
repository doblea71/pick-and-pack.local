
REM ESTA CONFIGURACION PERMITE MAPEAR LA IMPRESORA TERMICA AL
REM PUERTO LPT1, CON LO CUAL SE PUEDE ENVIAR COMANDOS DESDE PHP
REM DIRECTAMENTE.

REM PARA MAPEAR LA IMPRESORA SE DEBE COMPARTIR

REM NET USE LPT1: \\%COMPUTERNAME%\NOMBRE_IMPRESORA /persistent:yes /USER:administrador clave
REM ==========================================================================================

NET USE LPT1: /delete
NET USE LPT1: \\PuntoVentaFM\gp315 /persistent:yes 

NET USE LPT2: /delete
NET USE LPT2: \\oscar-pc\on315 /persistent:yes /USER:imprime imprime

NET USE
PAUSE
