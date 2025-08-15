<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">
		
		function pon_prefijo(pref,nombre,rut,nombrevendedor,codvendedor) {
			parent.opener.document.formulario.codcliente.value=pref;
			parent.opener.document.formulario.nombre.value=nombre;
			parent.opener.document.formulario.rut.value=rut;
			parent.opener.document.formulario.nombrevendedor.value=nombrevendedor;
			parent.opener.document.formulario.cboVendedor.value=codvendedor;
			parent.opener.document.formulario.codcliente.focus();
			parent.window.close();	
		}
				
	</script>
	<? include ("../conectar.php"); 
	$codcliente=$_POST["codcliente"];
	$nombre=$_POST["nombre"];
	$rut=$_POST["rut"];
	$cboProvincias=$_POST["cboProvincias"];
	$localidad=$_POST["localidad"];
	
	$where="1=1";
	if ($codcliente<>0) { $where.=" AND codcliente='$codcliente'"; }
	if ($nombre<>"") { $where.=" AND nombre like '%$nombre%'"; }
	if ($rut<>"") { $where.=" AND nif like '%$rut%'"; }
	if ($localidad<>"") { $where.=" AND localidad like '%$localidad%'"; } ?>
	
	<body>
		<? $consulta="SELECT * FROM clientes WHERE ".$where." AND borrado=0 ORDER BY nombre ASC";
		$rs_tabla = mysql_query($consulta);
		$nrs=mysql_num_rows($rs_tabla);
		?>
		<div id="tituloFormNWBM" class="header">
			<form id="form1" name="form1">
				<? if ($nrs>0) { ?>
					<table class="fuente8" width="95%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="10%"><div align="center"><b>Codigo</b></div></td>
							<td width="30%"><div align="center"><b>Cliente</b></div></td>
							<td width="30%"><div align="center"><b>Vendedor</b></div></td>
							<td width="20%"><div align="center"><b>RUT</b></div></td>
							<td width="10%"><div align="center"></td>
						</tr>
						<?php
						for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
							$codcliente=mysql_result($rs_tabla,$i,"codcliente");
							$nombre=mysql_result($rs_tabla,$i,"nombre");
							$codvendedor=mysql_result($rs_tabla,$i,"codvendedor");
							$rut=mysql_result($rs_tabla,$i,"nif");
							if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
							<tr class="<?php echo $fondolinea?>">
								<td><div align="center"><?php echo $codcliente;?></div></td>
								<td><div align="center"><?php echo utf8_encode($nombre);?></div></td>
						
								<?php ////////****VENDEDOR****///////
								if ($codvendedor<>0) {
									$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
									$res_vendedor=mysql_query($query_vendedor);
									$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
								} else {
									$nombrevendedor="Sin determinar";						
								} 
								?>
								<td><div align="center"><?php echo $nombrevendedor?></div></td>
								<td><div align="center"><?php echo $rut;?></div></td>
								<td align="center">
									<div align="center"><a href="javascript:pon_prefijo('<?php echo $codcliente?>','<?php echo $nombre?>','<?php echo $rut?>','<?php echo $nombrevendedor?>','<?php echo $codvendedor?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a>
									</div>
								</td>					
							</tr>
						<?php }	?>				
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
