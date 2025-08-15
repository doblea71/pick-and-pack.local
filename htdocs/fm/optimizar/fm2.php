<?php

	include ("../conectar.php");

	$archivoSql='puertasd_joomla_2.sql';

	// Abre Archivo SQL.
	$f = fopen($archivoSql,"r+");

	// Lee Abre Archivo SQL.
	$sqlFile = fread($f, filesize($archivoSql));

	// Separa lineas por ";".
	$sqlArray = explode(';', $sqlFile);

	// Recorre Archivo SQL y ejecuta sentencias SQL.
	$buscado="jos_";
	$buscado2="#__";
	$CodigoError = '0'; $pos=0;
	foreach ($sqlArray as $stmt) 
	{
		if (strlen($stmt) > 3)
		{
			// Se salta las líneas de tablas de Joomla
			$pos1=strpos($stmt,$buscado);
			$pos2=strpos($stmt,$buscado2);
			if ($pos1===false && $pos2===false) 
			{
				$result = mysql_query($stmt);
				if (!$result)
				{
					$CodigoError = mysql_errno();
					$TextoError = mysql_error();
				}
			}	
		}
	}
?>
