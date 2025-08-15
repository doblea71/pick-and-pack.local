<?php 
    include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
?>
<html>
	<head>
		<title>Ingresar stock</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function cancelar() {
			location.href="../../fm.php?p=<? echo $idtabla;?>";
		}
		
		var cursor;
		if (document.all) {
		// Esta utilizando EXPLORER
		cursor='hand';
		} else {
		// Esta utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function validayenvia() {
		
			referencia=document.getElementById("referencia").value;
			bodegas=document.getElementById("bodegas").value;
			descripcion=document.getElementById("descripcion").value;
		
			if ( referencia!="" && bodegas>0 && descripcion!="" && descripcion!="Articulo no existe..." ) {
				document.getElementById("formulario").submit();		
			} else {
				alert( "Ingrese toda la informacion ... " );
			}
		}
		
		function valida_articulo(){
			var referencia=document.getElementById("referencia").value;
			if (referencia!="") {
				miPopup = window.open("valida_articulo.php?referencia="+referencia,"frame_datos","width=700,height=80,scrollbars=yes");			
			}
		}		
	
		</script>
	</head>
	<body>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">INGRESE EL STOCK DEL PRODUCTO</div>

					<div id="frmBusqueda">
				
					<form id="formulario" name="formulario" method="post" action="guarda_stock.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td valign="middle">&nbsp;</td>
								  <td height="28" valign="middle">&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="left" valign="middle">&nbsp;</td>
					  </tr>
								<tr>
								  <td width="3%" valign="middle">&nbsp;</td>
									<td width="16%" height="35" valign="middle">C&oacute;digo del Producto</td>
									<td width="5%">&nbsp;</td>
									<td width="63%">
										<input onKeyUp="valida_articulo();" name="referencia" id="referencia" value="<?php echo $referencia?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';valida_articulo();" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
								  </td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Descricion</td>
								  <td>&nbsp;</td>
								  <td><input name="descripcion" type="text" class="cajaGrande" id="descripcion" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" maxlength="20" readonly="readonly" ></td>
								  <td align="left" valign="top">&nbsp;</td>
								</tr>								
								<tr>
								  <td>&nbsp;</td>
								  <td>Codigo Proveedor</td>
								  <td>&nbsp;</td>
								  <td><input name="codprov" type="text" class="cajaGrande" id="codprov" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" maxlength="20" readonly="readonly" ></td>
								  <td align="left" valign="top">&nbsp;</td>
								</tr>								
								<tr>
								  <td>&nbsp;</td>
								  <td>Nombre Proveedor</td>
								  <td>&nbsp;</td>
								  <td><input name="proveedor" type="text" class="cajaGrande" id="proveedor" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" maxlength="20" readonly="readonly" ></td>
								  <td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="3%">&nbsp;</td>
									<td width="16%">Bodega</td>
									<td>&nbsp;</td>
									<td><select id="bodegas" name="bodegas" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0" selected>Seleccione una Bodega</option>
											<?php
												$query_familias="SELECT * FROM ubicaciones where borrado=0";
												$res_subfamilias=mysql_query($query_familias);
												$contador=0;									
												while ($contador < mysql_num_rows($res_subfamilias)) { ?>
													<option value="<?php echo mysql_result($res_subfamilias,$contador,"codubicacion")?>" > <?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
													<? $contador++;
												} 
											?>		
										</select><a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td width="5%" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Cantidad</td>
								  <td>&nbsp;</td>
								  <td><input name="cantidad" value=0 type="text" class="cajaGrande" id="cantidad" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a></td>
								  <td align="left" valign="top">&nbsp;</td>
					  </tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<input NAME="codarticulo" type="hidden" id="codarticulo" value=0 >						
							</table>
						</div>
						<div id="botonBusqueda">
				        	<input type="button" id="aceptar" width="100" height="22" value="Guardar" onClick="validayenvia();" onMouseOver="style.cursor=cursor" />
							<input type="button" id="Salir" width="100" height="22" value="Volver" onClick="cancelar();" onMouseOver="style.cursor=cursor" />
					  </div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
			  </form>
		  </div>
			</div>
		</div>
	</body>
</html>
