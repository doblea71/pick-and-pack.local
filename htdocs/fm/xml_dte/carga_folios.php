<?php

	//include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	$folios_remotos = param( 'folios_remotos', 'estado' );
	
	if ( $folios_remotos==1 ) {
		$servidor_folios = param( 'folios_remotos', 'valor' );
	}

?>

<html>
	<head>
		<title>Principal</title>
		<script language="javascript">

			function inicio() {
				servidor_folios=document.getElementById("servidor_folios").value;
				folios_remotos=document.getElementById("folios_remotos").value;
				if ( folios_remotos==1 ) {
					location.href = "carga_folios_remoto.php?servidor_folios="+servidor_folios;
				} else {
					location.href = "carga_folios_local.php";
				}
			}
			
		</script>			
	</head>
	<body onload=inicio() >
		<form id="formulario" name="formulario" method="post" action="">
			<input type="hidden" id="servidor_folios" name="servidor_folios" value="<?php echo $servidor_folios ?>">
			<input type="hidden" id="folios_remotos" name="folios_remotos" value="<?php echo $folios_remotos ?>">
		</form>	
	</body>
</html>			

