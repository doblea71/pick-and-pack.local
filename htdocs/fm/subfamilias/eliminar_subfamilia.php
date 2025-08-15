<?
include ("../conectar.php"); 

$codsubfamilia=$_GET["codsubfamilia"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$query="SELECT * FROM subfamilias WHERE codsubfamilia='$codsubfamilia'";
$rs_query=mysql_query($query);

?>

<html>
	<head>
		<title>Eliminar Sub Familia</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function aceptar(codsubfamilia) {
			location.href="guardar_subfamilia.php?codsubfamilia=" + codsubfamilia + "&accion=baja" + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function cancelar() {
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">ELIMINAR SUB FAMILIA</div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="15%">C&oacute;digo</td>
							<td width="85%" colspan="2"><?php echo $codsubfamilia?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre Sub Familia</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"nombre")?></td>
					    </tr>
						<?php ///****Familia***///
					  	$codfamilia=mysql_result($rs_query,0,"codfamilia");
						if ($codfamilia<>0) {
					  	$query_familia="SELECT * FROM familias WHERE codfamilia='$codfamilia'";
						$res_familia=mysql_query($query_familia);
						$nombrefamilia=mysql_result($res_familia,0,"nombre");
						} else {
							$nombrefamilia="Sin determinar";
						}
					  ?>
						<tr>
							<td width="15%">Nombre Familia</td>
							<td width="85%" colspan="2"><?php echo $nombrefamilia?></td>
				        </tr>						
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar(<? echo $codsubfamilia?>)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
			  </div>
			 </div>
		  </div>
		</div>
	</body>
</html>
