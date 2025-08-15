<? 
	include ("../conectar.php");	
	require_once ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	
	// $formato_factura==1; es formato Carta
	// $formato_factura==2; es formato impresora termica
	$formato_factura=param( 'formato_factura', 'valor' );
	
	//echo $_SERVER['DOCUMENT_ROOT'];
	
	
?>
<html>
	<head><meta http-equiv="Content-Type" content="text/html; charset=euc-jp">
		<title>Formato factura</title>
		<script>
			
			function formato_pdf() {
				formatopdf=document.getElementById("formatopdf").value;
				miPopup = window.open("formato_factura_pdf.php?formatopdf="+formatopdf,"frame_datos","width=500,height=500,scrollbars=yes");			
			}				
			
			function salir_cambia() {
				window.close();
			}	
			
			function inicio() {
			}		

		</script>
		
		<style type="text/css"></style>
	</head>
	<body onload=inicio() >
		<form id="formulario" name="formulario" method="post" action="" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >
				<tr>
					<td width="2%">&nbsp;</td>
					<td width="27%">                    
					<td width="26%"><div align="center"></div>
					<td width="23%">
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">&nbsp;</td>
					<td align="right" valign="middle">&nbsp;</td>
					<td align="right">&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">Seleccione el Formato de la Factura </td>
					<td align="right">
						<select id="formatopdf" class="cajaMediana" name="formatopdf" onChange="formato_pdf();" >
							<option value=1 <? if ( $formato_factura==1 ) { echo "selected"; } ?> >Hoja tamano Carta</option>
							<option value=2 <? if ( $formato_factura==2 ) { echo "selected"; } ?> >Hoja impresora termica PDF</option>
							<option value=3 <? if ( $formato_factura==3 ) { echo "selected"; } ?> >Hoja impresora termica COMANDOS</option>
						</select>
					</td>
					<td align="left">
						<input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" />
					</td>
					<td>&nbsp;</td>
			  </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">&nbsp;</td>
				  <td align="right">&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
			</table>
			<input id="idtabla" name="idtabla" value="<? echo $idtabla?>" type="hidden">
			<input id="codigo_factura" name="codigo_factura" value="<? echo $codigo_factura?>" type="hidden">
			<input id="id_usuario" name="id_usuario" value="<? echo $id_usuario?>" type="hidden">
		</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
