<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli(codcom, codven) {
			opener.document.getElementById("codvendedor").value=codven;
		}
		
		function limpiar() {
			opener.document.getElementById("codvendedor").value="";
		}	
	
	</script>
	<body>
	
		<?php 
		$coddireccion=$_GET["coddireccion"];
		$consulta="SELECT * FROM direcciones WHERE coddireccion='$coddireccion' AND borrado=0";
		
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$codven=mysql_result($rs_tabla,0,"codvendedorc");
			$consulta="SELECT * FROM vendedores WHERE borrado=0";
			$rs_tabla = mysql_query($consulta);
			$codcom="";
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codcom=$codcom.mysql_result($rs_tabla,$i,"codvendedor")."-".mysql_result($rs_tabla,$i,"nombre").";";
			}
			
			?> <script language="javascript">
				pon_prefijocli('<?php echo $codcom?>', '<?php echo $codven?>');
			</script> <?php
			
			return;
		} else { ?>
			<script language="javascript">
				alert ("No hay Vendedor asociado a la dirección");
				limpiar();
			</script>
		<?php } ?>
	
	</body>
</html>
