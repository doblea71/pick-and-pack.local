<?
include ("../conectar.php"); 

$codmoneda=$_GET["codmoneda"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$query="SELECT * FROM monedas WHERE codmoneda='$codmoneda'";
$rs_query=mysql_query($query);

?>

<html>
	<head>
		<title>Principal</title>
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
		
		function aceptar(codmoneda) {
			location.href="guardar_moneda.php?codmoneda="+codmoneda+"&accion=baja"+"&cadena_busqueda=<? echo $cadena_busqueda?>";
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
				<div id="tituloForm" class="header">ELIMINAR MONEDA</div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="15%">C&oacute;digo Moneda</td>
							<td width="85%" colspan="2"><?php echo $codmoneda?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre Moneda</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"nombremoneda")?></td>
					    </tr>
						<tr>
							<? $codpais=mysql_result($rs_query,0,"codpais");
							$sel_resultado="SELECT * FROM paises WHERE codpais='$codpais' AND borrado=0";
						    $res_resultado=mysql_query($sel_resultado); ?>
							<td width="15%">Pais</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($res_resultado,0,"nombrepais")?></td>
					    </tr>
						<tr>
							<td width="15%">Cambio</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"cambio")?></td>
					    </tr>
						<tr>
							<td width="15%">Fecha</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"fechacambio")?></td>
					    </tr>	
						<tr>
							<td width="15%">Simbolo</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"simbolo")?></td>
					    </tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar(<? echo $codmoneda?>)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
			  </div>
			 </div>
		  </div>
		</div>
	</body>
</html>
