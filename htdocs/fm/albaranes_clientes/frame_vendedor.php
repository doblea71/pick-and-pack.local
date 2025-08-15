<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
$codigocliente=$_POST["pasocodarejilla"];
?>
<html>
<head>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">

function pon_prefijo(codvendedor,nombrevendedor) {
	parent.opener.document.formulario.cboVendedor.value=codvendedor;
	parent.opener.document.formulario.nombrevendedor.value=nombrevendedor;
	parent.window.close();
}

</script>
<? include ("../conectar.php"); ?>
<body>
<?
	$consulta="SELECT * FROM vendedores WHERE  borrado=0";
	$rs_tabla = mysql_query($consulta);
	$nrs=mysql_num_rows($rs_tabla);
?>
<div id="tituloForm2" class="header">
<div align="center">
<form id="form1" name="form1">
<? if ($nrs>0) { ?>
		<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
		  <tr>
			<td width="10%"><div align="center"><b>Codigo</b></div></td>
			<td width="40%"><div align="center"><b>Nombre Vendedor</b></div></td>
			<td width="10%"><div align="center"></td>
		  </tr>
		<?php
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codvendedor=mysql_result($rs_tabla,$i,"codvendedor");
				
				 if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
				<tr class="<?php echo $fondolinea?>">
					<td><div align="center"><?php echo $codvendedor;?></div></td>
					
					<?php 
						$nombrevendedor=mysql_result($rs_tabla,$i,"nombre");
					?>
					<td><div align="center"><?php echo $nombrevendedor;?></div></td>
					<td align="center"><div align="center"><a href="javascript:pon_prefijo(<?php echo $codvendedor?>,'<?php echo $nombrevendedor?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
				</tr>
			<?php }
		?>
  </table>
		<?php 
		}  ?>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>
<input type="hidden" id="accion" name="accion">
</form>
</div>
</div>
</body>
</html>
