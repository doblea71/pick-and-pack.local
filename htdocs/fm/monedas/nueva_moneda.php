<?php include ("../conectar.php");
$hoy=date("Y/m/d");
$hora=date("H:i:s");
 ?>
<html>
	<head>
		<title>Nueva Moneda</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
		function cancelar() {
			location.href="index.php";
		}
		
		function limpiar() {
			document.getElementById("nombremoneda").value="";
			document.getElementById("valor").value="";
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
			
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">INSERTAR MONEDA</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_moneda.php">
				  <table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
                    <tr>
                      <td width="15%">Nombre moneda</td>
                      <td width="46%"><input name="Anombremoneda" type="text" class="cajaMedia" id="nombremoneda" size="40" maxlength="20"></td>
                      <td width="6%" rowspan="2" align="left" valign="top"><ul id="lista-errores">
                      </ul></td>
                    </tr>
					
				    <?php
					$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
					$res_pais=mysql_query($query_pais);
					$contador=0;
					?>
					<tr>
						<td width="15%">Nombre del Pais</td>
						<td width="43%"><select id="cboPais" name="AcboPais" class="comboGrande">
						<option value="0">Seleccione un Pais</option>
							<?php
							while ($contador < mysql_num_rows($res_pais)) { ?>
								<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"><?php echo mysql_result($res_pais,$contador,"nombrepais")?></option>
								<? $contador++;
							} ?>				
							</select></td>
				    </tr>
					
                    <tr>
                      <td width="15%">Cambio</td>
                      <td width="46%"><input name="Acambio" type="text" class="cajaPequena" id="cambio" size="30" maxlength="20"></td>
                      <td width="33%" rowspan="2" align="left" valign="top"><ul id="lista-errores">
                      </ul></td>
                    </tr>

					<input name="fecha" type="hidden" id="fecha" value="<? echo $hoy?>">
					
					<tr>
                      <td width="15%">Simbolo</td>
                      <td width="46%"><input name="Asimbolo" type="text" class="cajaPequena2" id="simbolo" size="30" maxlength="20"></td>
                      <td width="6%" rowspan="2" align="left" valign="top"><ul id="lista-errores">
                      </ul></td>
                    </tr>

                  </table>
				  </div>
					<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar(formulario,true)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" onClick="limpiar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input id="accion" name="accion" value="alta" type="hidden">
					<input id="id" name="id" value="" type="hidden">
			  </div>
			  </form>
			 </div>
		  </div>
		</div>
	</body>
</html>
