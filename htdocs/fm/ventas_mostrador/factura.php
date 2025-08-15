<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	
	$codfactura=$_GET["codfactura"];
	$codfacturatmp=$_GET["codfacturatmp"];
	$numboleta=$_GET["numboleta"];
	$fpago=$_GET["fpago"];
		
	$consulta = " Select * from facturas where codfactura='$codfactura' ";
	$resultado = mysql_query($consulta);
	$lafila=mysql_fetch_array($resultado);
		
	$numerofactura=$lafila["numfacturaimpresa"];	
	$boleta=$lafila["boleta"];	
		
	if ( $numerofactura==0 and $boleta==0 ) {
		
		$fechanum=date("Y-m-d");	
		$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
		$rs_numfac=mysql_query($query_numfac);
		$numerofactura=mysql_insert_id();	

		$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura' WHERE codfactura='$codfactura'";
		$rs_renum=mysql_query($sel_renum);
			
		if ( $setnumfac==1 ) {
			$setnumfac=0;
			$sel_renum="UPDATE facturas SET numfacturaimpresa='$numeracionfactura' WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);

			$sel_renum="TRUNCATE numerofacturas";
			$rs_renum=mysql_query($sel_renum);

			$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('$numeracionfactura', '$fechanum', '$codfactura' )";					
			$rs_numfac=mysql_query($query_numfac);			
				
			$sel_renum="UPDATE parametros SET setnumfac=0 WHERE indice=1";
			$rs_renum=mysql_query($sel_renum);
			$numerofactura=$numeracionfactura;
		}
	}		
		
	if ( $fpago==99 ) {
		?><script language="javascript">
			parent.document.getElementById("bcanc").style.visibility = "visible";
			parent.document.getElementById("bcanc").focus();
		</script>
		<?php
	} else {
		?><script language="javascript">
			parent.document.getElementById("bcanc").style.visibility = "visible";
			parent.document.getElementById("bcanc").focus();
		</script>
		<?
	}	

?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
