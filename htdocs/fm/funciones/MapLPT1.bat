
REM NET USE LPT1: \\%COMPUTERNAME%\NOMBRE_IMPRESORA /persistent:yes
REM ===============================================================

NET USE LPT1: \\PUNTOVENTAFM\ITER /persistent:yes

REM NET USE LPT1 /delete 
REM ====================

PAUSE

NET VIEW

PAUSE
