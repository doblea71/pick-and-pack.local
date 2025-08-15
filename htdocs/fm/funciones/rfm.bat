@ECHO off
COLOR 9F

ECHO ****************************************************************************************************
ECHO ****************************************************************************************************
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ******                     RESPALDANDO SISTEMA DE FACTURACION                                 ******
ECHO ******                                                                                        ******
ECHO ******                             NO CIERRE LA VENTANA                                       ******
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ******                                                                                        ******
ECHO ****************************************************************************************************
ECHO ****************************************************************************************************



REM Se puede copiar un acceso directo del programa en la siguiente carpeta:
REM C:\Users\opizarro\AppData\Roaming\Microsoft\Windows\Start Menu\Programs\Startup
REM INICIO COMUN TODOS LOS USUARIOS C:\ProgramData\Microsoft\Windows\Start Menu\Programs\StartUp
REM Otra alternativa es programar una tarea diaria para ejecutar el respaldo


SET fecha=%DATE:~6,4%_%DATE:~3,2%_%DATE:~0,2%
c:\rfm\7za.exe a -tzip c:\rfm\Respaldo_xampplite_FM_%fecha% c:\xampplite > c:\rfm\Respaldo_xampplite_FM_%fecha%.txt

forfiles /p "c:\rfm" /m Respaldo_xampplite_FM_*.* /d -10 /c "cmd /c del /q @path" 

REM Buscar en la carpeta C:\Documentos (/p “C:\Documentos”) y todas las carpetas contenidas en ella (/s), recursivamente,  
REM aquellos archivos con la extensión .doc (/m *.doc) de 30 días o más de antigüedad (/d -30) 
REM y borrar dichos archivos con el comando del (/c “cmd /c del @path”).

REM if ERRORLEVEL 1 echo  

REM PAUSE
