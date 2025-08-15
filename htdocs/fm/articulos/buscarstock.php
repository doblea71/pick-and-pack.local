<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli(cant) {
			
			//Llena combo con SubFamilias del la Familia seleccionada
			opener.document.getElementById("nstock").value=cant;
		}
	
	</script>
	<body>
		<?php 
		$cboUbicacion=$_GET["cboUbicacion"];
		$codarticulo=$_GET["codarticulo"];
		
		if ($cboUbicacion>0) {
			$consulta =" SELECT codproducto, stock_productos.codubicacion, sum(cantidad) as cant, ubicaciones.nombre";
			$consulta.=" FROM stock_productos";
			$consulta.=" LEFT JOIN ubicaciones ON stock_productos.codubicacion=ubicaciones.codubicacion";
			$consulta.=" WHERE stock_productos.codubicacion=$cboUbicacion AND stock_productos.codproducto=$codarticulo ";
			$consulta.=" GROUP BY codproducto";
			$rs_tabla=mysql_query($consulta);
		} else {
			$consulta =" SELECT codproducto, stock_productos.codubicacion, sum(cantidad) as cant, ubicaciones.nombre";
			$consulta.=" FROM stock_productos";
			$consulta.=" LEFT JOIN ubicaciones ON stock_productos.codubicacion=ubicaciones.codubicacion";
			$consulta.=" WHERE stock_productos.codubicacion<>1 AND stock_productos.codproducto=$codarticulo ";
			$consulta.=" GROUP BY codproducto";
			$rs_tabla=mysql_query($consulta);
		}
		if (mysql_num_rows($rs_tabla)>0) {
			?><script language="javascript">
				pon_prefijocli('<?php echo mysql_result($rs_tabla,0,"cant");?>');
			</script><?php
		} else {
			?><script language="javascript">
				pon_prefijocli(0);
			</script><?php
		} ?>
		
	</body>
</html>
