<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

	</script>
	<? include ("../conectar.php"); ?>
	<body>
	<?
		$vendedor=$_GET["vendedor"];
		$consulta="SELECT * FROM vendedores WHERE codvendedor=$vendedor AND borrado=0 LIMIT 1";
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) { 
			?>
			<script languaje="javascript">
				window.opener.document.getElementById("titulovendedor").innerHTML="- VENDEDOR:<? echo "(".$vendedor.") ".mysql_result($rs_tabla,0,nombre);?>";				
				//var precio=window.opener.document.getElementById("precio").value;
				//var cantidad=window.opener.document.getElementById("cantidad").value;
				//if ( precio>0 && cantidad>0 ) {
				//	window.opener.document.formulario_lineas.producton.value="nuevo";						
				//	window.opener.document.formulario_lineas.submit();	
				//} else {
				//	alert("Ingrese precio y cantidad mayor que cero ...");
				//	window.opener.document.getElementById("precio").value=0;
				//	window.opener.document.getElementById("cantidad").value=0;	
				//}	
			</script>
			<? 
		} else { ?>
			<script>
				window.opener.document.getElementById("titulovendedor").innerHTML="- VENDEDOR:NO EXISTE";				
				window.opener.document.getElementById("vendedor").value=1;
				window.opener.document.getElementById("vendedor").select();
				window.opener.document.getElementById("vendedor").focus();
			</script>
		<? }
	?>
	</body>
</html>
