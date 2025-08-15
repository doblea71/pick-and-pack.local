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
			opener.document.getElementById("AcboProvincias").length=0;
			arreglo=codcom.split(";");
			
			opener.document.getElementById("AcboProvincias").options[0]=new Option("Seleccione la Ciudad",0);
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");
				opener.document.getElementById("AcboProvincias").options[i+1]=new Option(codigos[1],codigos[0]);
			}
			opener.document.getElementById("AcboProvincias").options.length=i;
			opener.document.getElementById("AcboProvincias").options[0].selected = true;
			opener.document.getElementById("AcboProvincias").focus();
		}
		
		function limpiar() {
			opener.document.getElementById("AcboProvincias").length=0;
			opener.document.getElementById("AcboProvincias").options[0]=new Option("Seleccione la Ciudad");
			opener.document.getElementById("AcboProvincias").options.length=1;
		}	
	
	</script>
	<body>
	
		<?php 
		$codpais=$_GET["codpais"];
		$consulta="SELECT * FROM provincias WHERE codpais='$codpais' AND borrado=0";

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$codcom="";
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codcom=$codcom.mysql_result($rs_tabla,$i,"codprovincia")."-".mysql_result($rs_tabla,$i,"nombreprovincia").";";
			}
			
			?> <script language="javascript">
				pon_prefijocli('<?php echo $codcom?>');
			</script> <?php
			
			return;
		} else { ?>
			<script language="javascript">
				alert ("No hay Ciudades ingresadas para este pais");
				limpiar();
			</script>
		<?php } ?>
	
	</body>
</html>
