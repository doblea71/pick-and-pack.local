<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?>
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">

function pon_prefijo(codfamilia,pref,nombre,precio,factorprecio) {
	parent.opener.document.formulario_lineas.codbarras.value=pref;
	parent.opener.document.formulario_lineas.descripcion.value=nombre;
	parent.opener.document.formulario_lineas.precio.value=precio;
	parent.opener.document.formulario_lineas.importe.value=precio;
	parent.opener.document.formulario_lineas.cantidad.value=1;
	parent.opener.document.formulario_lineas.cantidad.focus();
	parent.opener.document.formulario_lineas.cantidad.select();	
	parent.window.close();
}

</script>
<? include ("../conectar.php"); 
$familia=$_POST["cmbfamilia"];
$codsubfamilia=$_POST["subfamilias"];
$referencia=$_POST["referencia"];
$descripcion=$_POST["descripcion"];
$where="1=1";

if ($familia<>0) { $where.=" AND articulos.codfamilia='$familia'"; }
if ($codsubfamilia<>0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }
if ($referencia<>"") { $where.=" AND referencia like '%$referencia%'"; }
if ($descripcion<>"") { $where.=" AND descripcion like '%$descripcion%'"; } ?>
<body>
<?
	$consulta="SELECT articulos.*,familias.nombre as nombrefamilia FROM articulos,familias WHERE ".$where." AND articulos.codfamilia=familias.codfamilia AND articulos.borrado=0 ORDER BY articulos.codfamilia ASC,articulos.descripcion ASC";
	$rs_tabla = mysql_query($consulta);
	$nrs=mysql_num_rows($rs_tabla);
?>
<div id="tituloFormNWBM" class="header">
<form id="form1" name="form1">
<? if ($nrs>0) { ?>
		<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr>
				<td width="15%"><div align="center"><b>Familia</b></div></td>
				<td width="15%"><div align="center"><b>Sub Familia</b></div></td>
				<td width="15%"><div align="center"><b>Codigo</b></div></td>
				<td width="20%"><div align="center"><b>Descripci&oacute;n</b></div></td>
				<td width="15%"><div align="center"><b>Proveedor</b></div></td>
				<td width="10%"><div align="center"><b>Precio</b></div></td>			
				<td width="5%"><div align="center"></div></td>
			</tr>
			<?php
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				$codfamilia=mysql_result($rs_tabla,$i,"codfamilia");
				$codsubfamilia=mysql_result($rs_tabla,$i,"codsubfamilia");
				$codigobarras=mysql_result($rs_tabla,$i,"codigobarras");
				$nombrefamilia=mysql_result($rs_tabla,$i,"nombrefamilia");
				$referencia=mysql_result($rs_tabla,$i,"referencia");
				$codarticulo=mysql_result($rs_tabla,$i,"codarticulo");				
				$descripcion=mysql_result($rs_tabla,$i,"descripcion");
				$codproveedor=mysql_result($rs_tabla,$i,"codproveedor1");
				$precio=mysql_result($rs_tabla,$i,"precio_tienda");
				 if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
				<tr class="<?php echo $fondolinea?>">
					<td><div align="center"><?php echo $nombrefamilia;?></div></td>
					
					 <?php						 
					  	$query_subfamilia="SELECT nombre FROM subfamilias WHERE codsubfamilia='$codsubfamilia' AND borrado=0";
						$res_familia=mysql_query($query_subfamilia);
						$nombresubfamilia=mysql_result($res_familia,0,"nombre");
					 ?>
					
					<td><div align="center"><?php echo $nombresubfamilia;?></div></td>
					<td><div align="center"><?php echo $referencia;?></div></td>
					<td><div align="center"><?php echo $descripcion;?></div></td>
					
					 <?php						 
					  	$query_proveedor="SELECT nombre,factorprecio FROM proveedores WHERE codproveedor='$codproveedor' AND borrado=0";
						$res_proveedor=mysql_query($query_proveedor);
						$nomproveedor=mysql_result($res_proveedor,0,"nombre");
						$factorprecio=mysql_result($res_proveedor,0,"factorprecio");
					 ?>
					
					<td><div align="center"><?php echo $nomproveedor;?></div></td>
					<td><div align="center"><?php echo $precio;?></div></td>
					
					<td align="center"><div align="center"><a href="javascript:pon_prefijo(<?php echo $codfamilia?>,'<?php echo $codigobarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio?>','<?php echo $factorprecio?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
				</tr>
			<?php } ?>
		</table>
	<?php }  ?>
	<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
		<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
	</iframe>
	<input type="hidden" id="accion" name="accion">
</form>
</div>
</body>
</html>
