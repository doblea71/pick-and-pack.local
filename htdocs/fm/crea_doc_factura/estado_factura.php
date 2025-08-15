<? 
	include ("../conectar.php"); 
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];		

	$sel_tab="SELECT * FROM mantenedor WHERE id=$idtabla";	
	$rs_tab = mysql_query($sel_tab);
	if ( 0 < mysql_num_rows($rs_tab)) {
	
		$tabla=mysql_result($rs_tab,0,"tabla");

		//==========================================
		//     VALIDA ESTADO DE LA GUIA
		//==========================================
		$sel_alb="SELECT * FROM facturas WHERE codfactura=$registro";	
		$rs_tabla = mysql_query($sel_alb);
		if ( 0 < mysql_num_rows($rs_tabla)) {
			$codfactura=mysql_result($rs_tabla,0,"codfactura");
		}
	}	
	
?>
<html>
	<head>
		<title>Buscador de Clientes</title>
		<script>

			function guarda_estado() {
				estado=document.getElementById("cboEstados").value;
				codfactura=document.getElementById("codfactura").value;
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				miPopup = window.open("cambia_estadofactura.php?codfactura="+codfactura+"&estado="+estado+"&cadena_busqueda="+cadena_busqueda,"frame_datos","width=0,height=0,scrollbars=yes");			
			}			
			
			function salir_cambia() {
				window.close();
			}		
			
		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body>
	
		<form id="formulario" name="formulario" method="post" action="buscar()" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >

				<tr>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
			      <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>Seleccione el estado de la Factura
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td><select id="cboEstados" name="cboEstados" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
				    <option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
				    <option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Pagada</option>
				    <option value="4" <?php if($cboEstados == "4") echo "selected"; ?>>Impresa</option>
				    </select>                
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
				<tr>
					<td width="2%">&nbsp;</td>
					<td width="15%">&nbsp;</td>
					<td width="35%">
						<input type="button" id="cambia_num_fac" width="100" height="22" value="Guarda Estado factura" onClick="guarda_estado();" />
						<input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" />
				    <td width="11%">&nbsp;</td>
					<td width="3%">&nbsp;</td>
				</tr>
			</table>
			<input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">	
			<input id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" type="hidden">	
		</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
