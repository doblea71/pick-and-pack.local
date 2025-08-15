<? 
	include ("../conectar.php");	

	$fechainicio=date("Y-m-01");
	$fechahoy=date("Y-m-d");
	$periodo=date("Y").'-'.date("m");
	
?>
<html>
	<head>
		<title>Excel Libro diario</title>
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script>
			
			function genera_libro() {
				var fechainicio=document.getElementById("fechaini").value;
				var fechafin=document.getElementById("fechafin").value;
				var local=document.getElementById("local").value;
				var periodo=document.getElementById("periodo").value;
				var tipolibro=document.getElementById("tipolibro").value;
				var tipoenvio=document.getElementById("tipoenvio").value;
				var rectifica=document.getElementById("rectifica").value;
				window.close();
				window.open("agrega_registro_compras.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&local="+local+"&periodo="+periodo+"&tipoenvio="+tipoenvio+"&tipolibro="+tipolibro+"&rectifica="+rectifica, "miwin","width=50,height=50,scrollbars=yes");
			}			
			
			function salir_cambia() {
				window.close();
			}		

		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body>
		<form id="formulario" name="formulario" method="post" action="" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >
				<tr>
					<td width="7%">&nbsp;</td>
					<td width="17%">                    
					<td width="38%">                    
					<td width="25%">
					<td width="13%">&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">Fecha Inicio</td>
					<td align="right" valign="middle">
						<input id="fechaini" type="text" class="cajaPequena" name="fechaini" value="<? echo $fechainicio; ?>" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechaini",
									ifFormat   : "%Y-%m-%d",
									button     : "Image1"
								}
							);
						</script>
					</td>
			    <td align="right"><input type="button" id="cambia_num_fac" width="100" height="22" value="Genera libro Compras" onClick="genera_libro();" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Fecha Termino</td>
					<td align="right">
						<input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="15" value="<? echo $fechahoy; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechafin",
									ifFormat   : "%Y-%m-%d",
									button     : "Image2"
								}
							);
						</script>
					</td>
					<td align="right"><input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" /></td>
					<td>&nbsp;</td>
			  </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">Periodo</td>
					<td align="right" valign="middle">
						<input id="periodo" type="text" class="cajaPequena" name="periodo" value="<? echo $periodo; ?>" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Tipo Envio</td>
				  <td align="right">
                  	<select id="tipoenvio" class="cajaMediana" name="tipoenvio" >
						<option value="TOTAL" >TOTAL</option>
						<option value="PARCIAL" >PARCIAL</option>
						<option value="FINAL" >FINAL</option>
						<option value="AJUSTE" >AJUSTE</option>
					</select>
                  </td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Tipo Libro</td>
				  <td align="right">
                  	<select id="tipolibro" class="cajaMediana" name="tipolibro" >
						<option value="MENSUAL" >MENSUAL</option>
						<option value="ESPECIAL" >ESPECIAL</option>
						<option value="RECTIFICA" >RECTIFICA</option>
					</select>
                  </td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Cod Rectifica</td>
				  <td align="right">
						<input id="rectifica" type="text" class="cajaPequena" name="rectifica" value="" maxlength="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                  </td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Local</td>
				  <td align="right">
                  	<select id="local" class="cajaMediana" name="local" >
						<?php
						$busca_bodega = " SELECT * FROM locales WHERE borrado=0 ";
						$rs_bodega=mysql_query($busca_bodega);
						$contador_sel=0;
						while ( $contador_sel < mysql_num_rows($rs_bodega) ) {  ?>
							<option value="<?php echo mysql_result($rs_bodega,$contador_sel,"codlocal"); ?>" ><?php echo "(".mysql_result($rs_bodega,$contador_sel,"codlocal").") ".mysql_result($rs_bodega,$contador_sel,"nombre"); ?></option>
							<? $contador_sel++;
						} ?>									  
					</select>
                  </td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
			  </tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
			    </tr>
			</table>
	</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
