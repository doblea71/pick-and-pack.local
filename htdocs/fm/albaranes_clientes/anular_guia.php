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
		<?	$codalbaran=$_GET["codfactura"];
			$cadena_busqueda=$_GET["cadena_busqueda"];		
			$sel_alb="UPDATE albaranes SET estado=3 WHERE codalbaran='$codalbaran'";	
			$rs_tabla = mysql_query($sel_alb);
			
			//     DEVUELVE LOS PRODUCTOS AL STOCK
			//==========================================
			$query="SELECT * FROM albalinea WHERE codalbaran='$codalbaran' ORDER BY numlinea ASC";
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
			alert ("La Guia fue anulada exitosamente...");
		</script>
	</body>
</html>
