<? 
	include ("../conectar.php"); 
	
	$codfactura=$_GET["codfactura"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$busca_numf =" SELECT * FROM numerofacturas ORDER BY factura DESC";
	$res_cat=mysql_query($busca_numf);
	if (mysql_num_rows($res_cat)>0) {
		$num_factura=mysql_result($res_cat,0,"factura");
	}	

?>
<html>
	<head>
		<title>Buscador de Clientes</title>
		<script>

			function guarda_estado() {
				numero_doc=document.getElementById("numero_doc").value;
				miPopup = window.open("cambia_numeroguia.php?numero="+numero_doc,"frame_datos","width=0,height=0,scrollbars=no");			
			}			
			
			function salir_cambia() {
				window.close();
			}		

			function inicio() {
				document.getElementById("numero_doc").focus();
			}		
			
		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body OnLoad="inicio();">
		<form id="formulario" name="formulario" method="post" action="buscar()" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >
				<tr>
					<td width="4%">&nbsp;</td>
					<td width="92%">
					<td width="4%">&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td>
						Ingrese numeracion: 
						<input id="numero_doc" value="<? echo $num_factura;?>" type="text" class="cajaPequena" name="numero_doc" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<input type="button" id="cambia_num_fac" width="100" height="22" value="Guarda numeracion" onClick="guarda_estado();" />
						<input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
			  </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td><strong>Ingrese el numero de la ultima factura impresa.</strong></td>
				  <td>&nbsp;</td>
			  </tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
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
