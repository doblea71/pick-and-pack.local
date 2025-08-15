<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?> 
<html>
	<head>
	</head>
	<? 	include ("../conectar.php"); 
		include ("../funciones/graba_stock.php");		
	?>
	<body>
		<?	$codfactura=$_GET["codfactura"];
			$cadena_busqueda=$_GET["cadena_busqueda"];		
			$sel_alb="UPDATE facturas SET estado=3 WHERE codfactura='$codfactura'";	
			$rs_tabla = mysql_query($sel_alb);
			
			//     DEVUELVE LOS PRODUCTOS AL STOCK
			//==========================================
			$query="SELECT * FROM factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query);
			
			$contador=0; 
			while ($contador < mysql_num_rows($rs_tmp)) {
				$codigo=mysql_result($rs_tmp,$contador,"codigo");
				$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
				
				cambia_stock($codigo, 2, 'SUMA', $cantidad );	
				
				$contador++;
			}			
			
		?>
		<script language="javascript">
			alert ("La factura fue anulada exitosamente...");
		</script>
	</body>
</html>
