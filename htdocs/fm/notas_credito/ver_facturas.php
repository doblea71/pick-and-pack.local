<?php
	include ("../funciones/fechas.php");		
	include ("../conectar.php"); 
	
	$cliente=$_GET["cliente"];		
?>	
<html>
	<head>
		<title>Buscador de Articulos</title>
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
		</script>
	</head>

	<body onLoad="buscar()">
		<div class="header" id="tituloForm2" >BUSCAR FACTURA CLIENTE</div>
		<form name="form1" id="form1" method="post" action="frame_facturas.php" target="frame_resultado" onSubmit="buscar()">
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="107" align="center" class="fuente8">
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						</tr>
						<tr>
						  <td width="2%">&nbsp;</td>
						  <td width="17%">Estado</td>
						  <td width="20%"><select id="cboEstados" name="cboEstados" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
						    <option value="1" <?php if($cboEstados == "1") echo "selected"; ?>>Ingresada</option>
						    <option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Pagada</option>
						    <option value="3" <?php if($cboEstados == "3") echo "selected"; ?>>Anulada</option>
						    <option value="4" <?php if($cboEstados == "4") echo "selected"; ?>>Impresa</option>
					      </select></td>
						  <td width="5%">&nbsp;</td>
						  <td width="17%">Folio de Ingreso</td>
						  <td width="20%"><input id="numfactura" type="text" class="cajaPequena" name="numfactura" maxlength="15" value="<? echo $numfactura?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td width="19%">&nbsp;</td>
						</tr>
						<tr>
						  <td width="2%">&nbsp;</td>
						  <td width="17%">Fecha de inicio</td>
							<td width="20%" valign="middle"><input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                            <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
                            <script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechainicio",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
										}
									);
								</script></td>
						  <td width="5%">&nbsp;</td>
							<td width="17%">Numero de Factura</td>
							<td width="20%"><input id="numfacturaimpresa" type="text" class="cajaPequena" name="numfacturaimpresa" maxlength="15" value="<? echo $numfacturaimpresa?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="19%">&nbsp;</td>
						</tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>Fecha de fin</td>
						  <td valign="middle"><input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="10" value="<? echo $fechafin?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                            <img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario"2>
                          <script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechafin",
											ifFormat   : "%d/%m/%Y",
											button     : "Image2"
										}
									);
								</script></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td align="right"><img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="enviar()" onMouseOver="style.cursor=cursor"></td>
						</tr>
						<tr>
						  <td width="2%" height="14">&nbsp;</td>
						  <td width="17%">&nbsp;</td>
							<td width="20%">&nbsp;</td>
							<td width="5%">&nbsp;</td>
							<td width="17%">&nbsp;</td>
							<td width="20%">&nbsp;</td>
							<td width="19%">&nbsp;</td>
						</tr>
				    </table>
				</div>
				<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
					<tr>
						<td>
						<div id="marco" align="center">
							<iframe width="95%" height="320" id="frame_resultado" name="frame_resultado">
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
