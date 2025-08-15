<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli(codcom) {
			
			//Llena combo box  con ciudades del pais
			opener.document.getElementById("AcboMoneda").length=0;
			arreglo=codcom.split(";");
			
			opener.document.getElementById("AcboMoneda").options[0]=new Option("Seleccione la Moneda",0);
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");
				opener.document.getElementById("AcboMoneda").options[i+1]=new Option(codigos[1],codigos[0]);
			}
			opener.document.getElementById("AcboMoneda").options.length=i;
			opener.document.getElementById("AcboMoneda").options[0].selected = true;
			opener.document.getElementById("AcboMoneda").focus();
		}
		
		function limpiar() {
			opener.document.getElementById("AcboMoneda").length=0;
			opener.document.getElementById("AcboMoneda").options[0]=new Option("Seleccione la Moneda");
			opener.document.getElementById("AcboMoneda").options.length=1;
		}	
	
	</script>
	<body>
	
		<?php 
		$codpais=$_GET["codpais"];
		$consulta="SELECT * FROM monedas WHERE codpais='$codpais' AND borrado=0";

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$codcom="";
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codcom=$codcom.mysql_result($rs_tabla,$i,"codmoneda")."-".mysql_result($rs_tabla,$i,"nombremoneda").";";
			}
			
			?> <script language="javascript">
				pon_prefijocli('<?php echo $codcom?>');
			</script> <?php
			
			return;
		} else { ?>
			<script language="javascript">
				alert ("No hay Monedas ingresadas para este pais");
				limpiar();
			</script>
		<?php } ?>
	
	</body>
</html>
