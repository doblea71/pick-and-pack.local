<? 
	include ("../conectar.php");
	$fechahoy=date("d/m/Y");
	
?>
<html>
	<head>
		<title>Imprime Libro diario</title>
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script>
			
			function imprimir() {
				var fechainicio=document.getElementById("fechaini").value;
				var fechafin=document.getElementById("fechafin").value;
				var local=document.getElementById("local").value;
				window.close();
				window.open("../fpdf/imprime_libro.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&local="+local );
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
						<input id="fechaini" type="text" class="cajaPequena" value="<? echo $fechahoy; ?>" name="fechaini" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechaini",
									ifFormat   : "%d/%m/%Y",
									button     : "Image1"
								}
							);
						</script>
					</td>
			    <td align="right"><input type="button" id="cambia_num_fac" width="100" height="22" value="Imprimir Libro" onClick="imprimir();" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Fecha Termino</td>
					<td align="right">
						<input id="fechafin" type="text" class="cajaPequena" value="<? echo $fechahoy; ?>" name="fechafin" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechafin",
									ifFormat   : "%d/%m/%Y",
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
