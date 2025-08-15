<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli( codcom, codsubfamilia ) {
			
			opener.document.getElementById("subfamilia").length=0;
			arreglo=codcom.split(";");
			
			opener.document.getElementById("subfamilia").options[0]=new Option("Seleccione la Sub-Familia",0);
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");
				opener.document.getElementById("subfamilia").options[i+1]=new Option(codigos[1],codigos[0]);
				if ( codigos[0]==codsubfamilia ) { opener.document.getElementById("subfamilia").options[i+1].selected = true; }
			}
			opener.document.getElementById("subfamilia").options.length=i;
			opener.document.getElementById("subfamilia").focus();
		}
		
		function limpiar() {
			opener.document.getElementById("subfamilia").length=0;
			opener.document.getElementById("subfamilia").options[0]=new Option("Seleccione la Sub-Familia");
			opener.document.getElementById("subfamilia").options.length=1;
		}	
	
	</script>
	<body>
	
		<?php 
		$familia=$_GET["familia"];
		$subfamilia=$_GET["subfamilia"];
		$consulta="SELECT * FROM subfamilias WHERE codfamilia=$familia AND borrado=0";
		
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$codcom="";
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codcom=$codcom.mysql_result($rs_tabla,$i,"codsubfamilia")."-".mysql_result($rs_tabla,$i,"nombre").";";
			}
			
			?> <script language="javascript">
				pon_prefijocli('<?php echo $codcom?>','<?php echo $subfamilia?>');
			</script> <?php
			
			return;
		} else { ?>
			<script language="javascript">
				alert ("No hay Sub-Familias asociadas a la familia seleccionada...");
				limpiar();
			</script>
		<?php } ?>
	
	</body>
</html>
