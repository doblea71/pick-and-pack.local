<?php
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php"); 
		
?>	
<html>
	<head>
		<title>Buscador de Clientes</title>
		<meta charset=utf-8">				
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>		
		<script>
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}

			function buscar() {
				if (document.getElementById("iniciopagina").value=="") {
					document.getElementById("iniciopagina").value=1;
				} else {
					document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				}
				document.getElementById("form1").submit();
				document.getElementById("tabla_resultado").style.display="";
			}

			function inicio() {
				var combo_familia=document.getElementById("cmbfamilia").value;
				if (combo_familia==0) {
					buscar();
				} else {
					document.getElementById("tabla_resultado").style.display="none";
				}
			}

			function paginar() {
				document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				document.getElementById("form1").submit();
			}

			function enviar() {
				document.getElementById("form1").submit();
			}
			
			function limpiar() {
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";			
				document.getElementById("cboPais").value=0;				
				document.getElementById("cbocat").value=0;				
				document.getElementById("arut").focus();
				enviar();
			}			
			
		</script>
	</head>

	<body onLoad="buscar()">
		<div class="header" id="tituloForm2" >BUSCAR CLIENTE</div>
		<form name="form1" id="form1" method="post" action="frame_clientes.php" target="frame_resultado" onSubmit="buscar()">
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="65" align="center" class="fuente8">

						<tr>
						  <td width="2%" height="26">&nbsp;</td>
						  <td width="15%"><?php echo $nombrerut; ?></td>
							<td width="29%"><input id="arut" type="text" class="cajaPequena" name="arut" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="5%">&nbsp;</td>
							<td width="18%">Pais del Cliente</td>
							<td width="27%"><select id="cboPais" name="cboPais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione un Pais</option>
								<?php $query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
								$res_pais=mysql_query($query_pais);					  
								$contador=0;								
								while ($contador < mysql_num_rows($res_pais)) { ?>
									<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="2%">&nbsp;</td>
							<td><img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor"></td>
							<td width="2%" align="right"></td>
						</tr>
						<tr>
							<td height="31">&nbsp;</td>
							<td>Nombre</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Categoria</td>
							<td>
							<select id="cbocat" name="cbocat" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione una Categoria</option>
								<?php $query_cat="SELECT * FROM categorias WHERE borrado=0 ORDER BY nombrecategoria ASC";
								$res_cat=mysql_query($query_cat);					  
								$contador=0;	
								while ($contador < mysql_num_rows($res_cat)) { ?>
									<option value="<?php echo mysql_result($res_cat,$contador,"codcategoria")?>"  <?php if(mysql_result($res_cat,$contador,"codcategoria") == $cbocat) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_cat,$contador,"nombrecategoria"))?></option>
								<? $contador++;
								} ?>
							</select>
							</td>
							<td>&nbsp;</td>
							<td><img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="enviar()" onMouseOver="style.cursor=cursor"></td>
							<td align="right">&nbsp;</td>
						</tr>					
				    </table>
			  </div>
				<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
					<tr>
						<td>
						<div id="marco" align="center">
							<iframe width="95%" height="330" id="frame_resultado" name="frame_resultado">
								<ilayer width="95%" height="320" id="frame_resultado" name="frame_resultado"></ilayer>
							</iframe>
						</div>	
						</td>
					</tr>
				</table>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cliente" name="cliente" value="<? echo $cliente?>" >				
				<table width="100%" border="0">
					<tr>
						<td>
							<div align="center">
								<img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
						</td>
					</tr>
				</table>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
		</form>
	</body>
</html>
