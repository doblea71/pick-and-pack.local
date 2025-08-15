<?php 
	if ( isset($_POST['submit']) ) {  
		if( is_uploaded_file($_FILES['archivo']['tmp_name']) ) { // verifica haya sido cargado el archivo 
			$archivo_folios=$_FILES['archivo']['name'];
			if( move_uploaded_file($_FILES['archivo']['tmp_name'], "C:/xampplite/xmlsec/bin/".$archivo_folios) ) { // se mueve a su lugar final 
			
				include( "../conectar.php" ); 
				
				$dir_file="C:/xampplite/xmlsec/bin/";
				//$archivo_folios=$_GET["archivo_folios"];

				if (file_exists( $dir_file.$archivo_folios )) {

					//============================================
					//                ESCRIBE CAF
					//============================================
					$caf='<CAF version="1.0"><DA><RE>';	
					$xml = XMLReader::open( $dir_file.$archivo_folios );
					while ($xml->read()) {
						if ( $xml->name == 'RE' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.=$xml->readString();
						}
						if ( $xml->name == 'RS' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.='</RE><RS>'.$xml->readString();
						}
						if ( $xml->name == 'TD' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$TD=$xml->readString();
							$caf.='</RS><TD>'.$TD;
						}
						if ( $xml->name == 'D' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$D=$xml->readString();
							$caf.='</TD><RNG><D>'.$D;
						}
						if ( $xml->name == 'H' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$H=$xml->readString();
							$caf.='</D><H>'.$H;
						}
						if ( $xml->name == 'FA' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$FA=$xml->readString();
							$caf.='</H></RNG><FA>'.$FA;
						}
						if ( $xml->name == 'M' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.='</FA><RSAPK><M>'.$xml->readString();
						}
						if ( $xml->name == 'E' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.='</M><E>'.$xml->readString();
						}
						if ( $xml->name == 'IDK' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.='</E></RSAPK><IDK>'.$xml->readString();
						}
						if ( $xml->name == 'FRMA' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$caf.='</IDK></DA><FRMA algoritmo="SHA1withRSA">'.$xml->readString();
						}
						if ( $xml->name == 'CAF' and $xml->nodeType == XMLREADER::END_ELEMENT ) {
							$caf.='</FRMA></CAF>'.$xml->readString();
						}
						if ( $xml->name == 'RSASK' and $xml->nodeType == XMLREADER::ELEMENT ) {
							$llave_privada=$xml->readString();
							break;
						}
					}	
					$xml->close();

					//===========================================================
					//     VALIDA QUE NO EXISTAN FOLIOS PARA EL TIPO DE DTE
					//===========================================================
					$query =" SELECT * FROM sii_folios WHERE tipodte=$TD AND vigentes=1 AND actual=fin";
					$rs_query=mysql_query($query);
					if ( mysql_num_rows($rs_query) > 0 ) {
					
						$nombre_doc='caf_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.xml';		
						file_put_contents( $dir_file.$nombre_doc, $caf );
						
						$nombre_llave='llave_privada_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.pem';		
						file_put_contents( $dir_file.$nombre_llave, $llave_privada );	
				
						$query =" UPDATE sii_folios SET vigentes=0 WHERE tipodte=$TD AND vigentes=1 AND actual=fin";
						$rs_query=mysql_query($query);
						
						$query_operacion = " INSERT INTO sii_folios ";
						$query_operacion.= " ( id, tipodte,	fecha_carga, inicio, fin, actual, caf, vigentes ) ";
						$query_operacion.= " VALUES ";
						$query_operacion.= " ( '', $TD, '$FA', $D, $H, $D, '', 1 )";
						$rs_operacion=mysql_query($query_operacion);
				
						?><script>
							alert( "Los folios se cargaron correctamente..." );
							window.close();
						</script><?	
					} else {
						?><script>
							alert( "Los folios no se han terminado..." );
							window.close();
						</script><?	
					}		
				}
			} 
		} else {
			?><script>
				alert( "Seleccione el archivo de folios que descargo desde SII..." );
			</script><?			
		}
	} 
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
			var cursor;
			if (document.all) {
			// Está utilizando EXPLORER
			cursor='hand';
			} else {
			// Está utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
		
			function carga_registros() {
				archivo_folios=document.getElementById("archivo_folios").value;				
				miPopup = window.open("lee_folios.php?archivo_folios="+archivo_folios,"frame_datos","width=600,height=600,scrollbars=yes");						
				//miPopup = window.open("lee_folios.php?archivo_folios="+archivo_folios,"miwin","width=600,height=600,scrollbars=yes");						
			}			
			
		</script>			
	</head>
	<body onload=inicio() >
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE EL ARCHIVO DE FOLIOS PARA LA CARGA</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" id="formulario" name="formulario" method="post" enctype="multipart/form-data" align="center"> 
				<table width="577">
					<tr>
					  <td width="1%" align="center" ></td>
					  <td width="55%" align="center" ></td>
					  <td width="3%" align="center" ></td>
					  <td width="38%" align="center" ></td>
					  <td width="2%" align="center" ></td>
						<td width="1%" height="66" align="center" >
						</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left"> <p>Descargue el archivo de folios desde la pagina de SII,</p>
				      <p>luego cargue los folios con esta opcion, esto genera el CAF y la llave privada.</p>
				      <p>&nbsp;</p></td>
					  <td align="center">&nbsp;</td>
					  <td height="42" align="center">&nbsp;</td>
				  </tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left">Seleccione archivo descargado desde SII...</td>
					  <td align="center">&nbsp;</td>
					  <td align="left"></td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="archivo" type="file" onChange="GetDiretory()" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="submit" type="submit" value="-   Cargar folios al sistema   -" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor"></td>
                      <td align="left">&nbsp;</td>
					  <td align="center">&nbsp;</td>
				  </tr>
					<tr>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="left"></td>
					  <td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"></td>
					  <td align="center">&nbsp;</td>
					  <td align="left">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
				</table>
				<input type="hidden" id="Directory" name="Directory" value="">  
				<input type="hidden" id="archivo_folios" name="archivo_folios" value="<? echo $archivo_folios ?>" >  
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
