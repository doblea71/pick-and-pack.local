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
		if ( $vendedor<>'' ) {
			$consulta="SELECT * FROM vendedores WHERE codvendedor=$vendedor AND borrado=0 LIMIT 1";
			$rs_tabla = mysql_query($consulta);
			if (mysql_num_rows($rs_tabla)>0) { 
				?>
				<script languaje="javascript">
					window.opener.document.getElementById("titulovendedor").innerHTML="- VENDEDOR:<? echo "(".$vendedor.") ".mysql_result($rs_tabla,0,nombre);?>";				
					window.opener.document.getElementById("vendedor").select();
					window.opener.document.getElementById("vendedor").focus();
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
		} else { ?>
				<script>
					window.opener.document.getElementById("titulovendedor").innerHTML="- VENDEDOR:NO EXISTE";				
					window.opener.document.getElementById("vendedor").value='';
					window.opener.document.getElementById("vendedor").select();
					window.opener.document.getElementById("vendedor").focus();
				</script>
		<? } ?>
	</body>
</html>
