<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head>
		<script language="javascript">

			function pon_prefijocli(codsubf) {
				
				//Llena combo con SubFamilias del la Familia seleccionada
				opener.document.getElementById("asubfamilias").length=0;
				arreglo=codsubf.split(";");
				opener.document.getElementById("asubfamilias").options[0]=new Option("SELECCIONE UNA SUB FAMILIA",0);
				for(var i=0; i<arreglo.length; i++){
					codigos=arreglo[i].split("-");		
					opener.document.getElementById("asubfamilias").options[i+1]=new Option(codigos[1],codigos[0]);
				} 
				opener.document.getElementById("asubfamilias").options.length=i;
				
				opener.document.getElementById("subfamilian3").length=0;
				opener.document.getElementById("subfamilian3").options[0]=new Option("SELECCIONE UNA SUB FAMILIA");
				opener.document.getElementById("subfamilian3").options.length=1;
			}
			
			function limpiar() {
				opener.document.getElementById("asubfamilias").length=0;
				opener.document.getElementById("asubfamilias").options[0]=new Option("SELECCIONE UNA SUB FAMILIA");
				opener.document.getElementById("asubfamilias").options.length=1;
			}	
		
		</script>
	</head>
	<body>
		<?php 
		$codfamilia=$_GET["codfamilia"];
		
		if ($codfamilia>0) {
			$consulta="SELECT * FROM subfamilias WHERE codfamilia='$codfamilia' AND borrado=0";
			
			$rs_tabla = mysql_query($consulta);
			if (mysql_num_rows($rs_tabla)>0) {
			
				if (mysql_num_rows($rs_tabla)>0) {
					$codsubf="";
					for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
						$codsubf=$codsubf.mysql_result($rs_tabla,$i,codsubfamilia)."-".mysql_result($rs_tabla,$i,nombre).";";
					}
				}		
				?><script language="javascript">
					pon_prefijocli('<?php echo $codsubf?>');
				</script><?php
			} else {
				?><script language="javascript">
					limpiar();
				</script><?php
			}			
		} else {
			?><script language="javascript">
				limpiar();
			</script><?php
		} ?>
		
	</body>
</html>
