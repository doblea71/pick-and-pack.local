<?php

include ("../conectar.php"); 

$archivoSql='tablas.sql';

// Abre Archivo SQL.
$f = fopen($archivoSql,"r+");

// Lee Abre Archivo SQL.
$sqlFile = fread($f, filesize($archivoSql));

// Separa lineas por ";".
$sqlArray = explode(';', $sqlFile);

// Recorre Archivo SQL y ejecuta sentencias SQL.
$CodigoError = '0';
foreach ($sqlArray as $stmt) 
{
	if (strlen($stmt) > 3)
	{
   		$result = mysql_query($stmt);
   	 	if (!$result)
   	 	{
           	$CodigoError = mysql_errno();
			$TextoError = mysql_error();
		}
 	}
}

?>
