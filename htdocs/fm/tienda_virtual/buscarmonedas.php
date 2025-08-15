<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli(codmoneda, simbolo) {
			opener.document.getElementById("monedacompra").value = simbolo;	

			// Marca  como seleccionada la moneda del proveedor
			var largo=opener.document.getElementById("AcboMoneda").options.length;
			for(var i=0; i<largo; i++){
				if ( opener.document.getElementById("AcboMoneda").options[i].value == codmoneda ) {
					opener.document.getElementById("AcboMoneda").options[i].selected = true;
				}
			}
		}
		
		function limpiar() {
			opener.document.getElementById("AcboMoneda").options[0].selected = true;		
			opener.document.getElementById("monedacompra").value = "";	
		}	
	
	</script>
	<body>
	
		<?php 
		$accion=$_GET["accion"];
		echo "RMM3";
		if ( $accion=="p" ) {
			$codproveedor=$_GET["codproveedor"];
			$consulta="SELECT * FROM proveedores, monedas WHERE proveedores.codproveedor='$codproveedor' AND proveedores.codmoneda=monedas.codmoneda AND proveedores.borrado=0";
		} 
		if ( $accion=="m" ) {
			$codmoneda=$_GET["codmoneda"];
			$consulta="SELECT * FROM monedas WHERE codmoneda='$codmoneda' AND borrado=0";
		}
		
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
			$codmoneda=mysql_result($rs_tabla,0,"monedas.codmoneda");
			$simbolo=mysql_result($rs_tabla,0,"monedas.simbolo");
		
			?><script language="javascript">
				pon_prefijocli(<?php echo $codmoneda?>, '<?php echo $simbolo?>');
			</script><?php
		} ?>
	
	</body>
</html>
