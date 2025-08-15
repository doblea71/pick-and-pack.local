<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	
	include ("../conectar.php");
	include ("../funciones/ean13.php");	
	
	$codpedido=$_GET["codpedido"];
	$ncopias=$_GET["ncopias"];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Impresion de Boleta</title>
		<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">	
		<script language="javascript">
			function imprimir() {
				window.print();
				window.close();
			}
		</script>
	</head>

	<body onLoad="imprimir()">
		<table width="100%" border="0">
			<?	
			
					$doc=chr(10);
					$doc.=chr(10);
					$doc.=chr(10);
					$doc.=chr(10);
					$doc.=chr(10);
					$doc.='GSk4';
					$doc.='1234567890123';
					$doc.='';

$ph = printer_open("VENDOR THERMAL PRINTER");
					
				
   $fh = fopen("filename.ext", "rb");
   $content = fread($fh, filesize("filename.ext"));
   fclose($fh);
       
   // Set print mode to RAW and send PDF to printer
   printer_set_option($ph, PRINTER_MODE, "RAW");
   printer_write($ph, $content);
   printer_close($ph); 				
				
				
					$doc.="HOLA";

		$file="imprime.txt";
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);
		
			?>
		</table>
	
	</body>
</html>