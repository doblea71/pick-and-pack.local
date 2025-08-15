<?php 
	if ( isset($_POST['submit']) ) {  		//==============================================		//    Verifica haya sido cargado el archivo		//==============================================		if( is_uploaded_file($_FILES['archivo']['tmp_name']) ) {  			$archivo_dte=$_FILES['archivo']['name'];			$archivo_recep=$archivo_dte;			//==============================================			//          Se mueve a su lugar final			//==============================================			if( move_uploaded_file($_FILES['archivo']['tmp_name'], "C:/xampplite/htdocs/fm/xml_dte/recepcion/".$archivo_recep) ) {  				include( "../conectar.php" ); 				$dir_file="C:/xampplite/htdocs/fm/xml_dte/recepcion/";
				if ( file_exists( $dir_file.$archivo_recep ) ) {
					//==========================================					//  DEFINE AMBIENTE DE TRABAJO					//==========================================					include ("../funciones/trae_parametros.php");							$desa=param( 'AMBIENTE', 'valor' );					$servidor_desa=param( 'servidor_desa', 'valor' );					$servidor_prod=param( 'servidor_prod', 'valor' );					
					//======================================					//          SE LEE EL ARCHIVO XML					//======================================					$num_dte=0;					$nombre_doc = $archivo_dte; 					if (file_exists( $dir_file.$nombre_doc )) {
						echo "Encabezado : <br>";						$xml = XMLReader::open( $dir_file.$nombre_doc );						//======================================						//          SE LEE EL ENCABEZADO						//======================================						while ( $xml->read()) {							if ( $xml->name == 'TipoDTE' and $xml->nodeType == XMLREADER::ELEMENT ) {								$TipoDTE=$xml->readString();								echo "TipoDTE: ".$TipoDTE."<br>";							}							if ( $xml->name == 'Folio' and $xml->nodeType == XMLREADER::ELEMENT ) {								$Folio=$xml->readString();								echo "Folio: ".$Folio."<br>";							}							if ( $xml->name == 'FchEmis' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$FchEmis=$xml->readString();								echo "FchEmis: ".$FchEmis."<br>";							}							if ( $xml->name == 'FmaPago' and $xml->nodeType == XMLREADER::ELEMENT ) {								$FmaPago=$xml->readString();								echo "FmaPago: ".$FmaPago."<br>";							}														if ( $xml->name == 'RUTEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) {								$RUTEmisor=$xml->readString();								echo "RUTEmisor: ".$RUTEmisor."<br>";							}														if ( $xml->name == 'RznSoc' and $xml->nodeType == XMLREADER::ELEMENT ) {								$RznSoc=$xml->readString();								echo "RznSoc: ".$RznSoc."<br>";							}														if ( $xml->name == 'GiroEmis' and $xml->nodeType == XMLREADER::ELEMENT ) {								$GiroEmis=$xml->readString();								echo "GiroEmis: ".$GiroEmis."<br>";							}														if ( $xml->name == 'Acteco' and $xml->nodeType == XMLREADER::ELEMENT ) {								$Acteco=$xml->readString();								echo "Acteco: ".$Acteco."<br>";							}														if ( $xml->name == 'DirOrigen' and $xml->nodeType == XMLREADER::ELEMENT ) {								$DirOrigen=$xml->readString();								echo "DirOrigen: ".$DirOrigen."<br>";							}														if ( $xml->name == 'CmnaOrigen' and $xml->nodeType == XMLREADER::ELEMENT ) {								$CmnaOrigen=$xml->readString();								echo "CmnaOrigen: ".$CmnaOrigen."<br>";							}														if ( $xml->name == 'CiudadOrigen' and $xml->nodeType == XMLREADER::ELEMENT ) {								$CiudadOrigen=$xml->readString();								echo "CiudadOrigen: ".$CiudadOrigen."<br>";							}																					if ( $xml->name == 'RUTRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$RUTRecep=$xml->readString();								echo "RUTRecep: ".$RUTRecep."<br>";							}														if ( $xml->name == 'RznSocRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$RznSocRecep=$xml->readString();								echo "RznSocRecep: ".$RznSocRecep."<br>";							}														if ( $xml->name == 'GiroRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$GiroRecep=$xml->readString();								echo "GiroRecep: ".$GiroRecep."<br>";							}														if ( $xml->name == 'DirRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$DirRecep=$xml->readString();								echo "DirRecep: ".$DirRecep."<br>";							}														if ( $xml->name == 'CmnaRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$CmnaRecep=$xml->readString();								echo "CmnaRecep: ".$CmnaRecep."<br>";							}														if ( $xml->name == 'CiudadRecep' and $xml->nodeType == XMLREADER::ELEMENT ) {								$CiudadRecep=$xml->readString();								echo "CiudadRecep: ".$CiudadRecep."<br>";							}																if ( $xml->name == 'RUTSolicita' and $xml->nodeType == XMLREADER::ELEMENT ) {								$RUTSolicita=$xml->readString();								echo "RUTSolicita: ".$RUTSolicita."<br>";							}																if ( $xml->name == 'MntNeto' and $xml->nodeType == XMLREADER::ELEMENT ) {								$MntNeto=$xml->readString();								echo "MntNeto: ".$MntNeto."<br>";							}														if ( $xml->name == 'TasaIVA' and $xml->nodeType == XMLREADER::ELEMENT ) {								$TasaIVA=$xml->readString();								echo "TasaIVA: ".$TasaIVA."<br>";							}														if ( $xml->name == 'IVA' and $xml->nodeType == XMLREADER::ELEMENT ) {								$IVA=$xml->readString();								echo "IVA: ".$IVA."<br>";							}														if ( $xml->name == 'MntTotal' and $xml->nodeType == XMLREADER::ELEMENT ) {								$MntTotal=$xml->readString();								echo "MntTotal: ".$MntTotal."<br>";							}																					if ( $xml->name == 'Encabezado' and $xml->nodeType == XMLREADER::END_ELEMENT ) {								break;							}						}								//===============================================						//      SE GRABA XML EN FACTURAS DE COMPRA						//===============================================						$fecha_hoy=Date("Y-m-d");						$query_operacion = " INSERT INTO facturas_compra ";						$query_operacion.= " (   codfactura,       fechahoy,       tipodte,           folio, fechaemision,       fmapago,     rutemisor,      rznsoc,     giroemis,  ";						$query_operacion.= "         acteco,      dirorigen,    cmnaorigen,    ciudadorigen,     rutrecep,   rznsocrecep,     girorecep,    dirrecep,    cmnarecep,  ";						$query_operacion.= "    ciudadrecep,    rutsolicita,       tasaiva,             iva,     mnttotal,        estado,       borrado, observacion,        local  )";						$query_operacion.= " VALUES ";						$query_operacion.= " (  '',   '$fecha_hoy',    '$TipoDTE',        '$Folio',   '$FchEmis',     '$FmaPago', '$RUTEmisor',   '$RznSoc',  '$GiroEmis',  ";											$query_operacion.= "      '$Acteco',   '$DirOrigen', '$CmnaOrigen', '$CiudadOrigen',  '$RUTRecep', '$RznSocRecep', '$GiroRecep', '$DirRecep', '$CmnaRecep',  ";											$query_operacion.= " '$CiudadRecep', '$RUTSolicita',    '$TasaIVA',          '$IVA',  '$MntTotal',            '0',          '0',          '',          '1'  )";											$rs_operacion=mysql_query($query_operacion);						$codfactura=mysql_insert_id();												//$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );						//$caf_sii = fwrite( $logfm, "recepcion_dte.php ---> ...\r" );						//$caf_sii = fwrite( $logfm, $query_operacion );						//$caf_sii = fwrite( $logfm, "...\r" );						//fclose($logfm);						
						//===============================================						//          SE LEE EL DETALLE Y REFERENCIAS						//===============================================						$numlinea=1;						while ( $xml->read() ) {							if ( $xml->name == 'NroLinDet' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$NroLinDet=$xml->readString();								echo "NroLinDet: ".$NroLinDet."<br>"; 							}							if ( $xml->name == 'TpoCodigo' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$TpoCodigo=$xml->readString();								echo "TpoCodigo: ".$TpoCodigo."<br>";							}							if ( $xml->name == 'VlrCodigo' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$VlrCodigo=$xml->readString();								echo "VlrCodigo: ".$VlrCodigo."<br>";							}							if ( $xml->name == 'NmbItem' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$NmbItem=$xml->readString();								echo "NmbItem: ".$NmbItem."<br>";							}							if ( $xml->name == 'DscItem' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$DscItem=$xml->readString();								echo "DscItem: ".$DscItem."<br>";							}							if ( $xml->name == 'QtyItem' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$QtyItem=$xml->readString();								echo "QtyItem: ".$QtyItem."<br>";							}							if ( $xml->name == 'PrcItem' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$PrcItem=$xml->readString();								echo "PrcItem: ".$PrcItem."<br>";							}							if ( $xml->name == 'MontoItem' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$MontoItem=$xml->readString();								echo "MontoItem: ".$MontoItem."<br>";							}							if ( $xml->name == 'Detalle' and $xml->nodeType == XMLREADER::END_ELEMENT ) {																if ( $NmbItem<>'' ) {									$descripcion = $NmbItem;								} else {									if ( $DscItem<>'' ) {										$descripcion = $DscItem;									} else {										$descripcion = '';									}									}									//===============================================								//          SE GRABA LINEA DE DETALLE								//===============================================								$sel_insertar =" INSERT INTO facturas_compra_linea ";								$sel_insertar.=" (  codfactura,     numlinea, codfamilia,       codigo,   cantidad,    precio,     importe, dcto, bodega,    pre_iva, importe_iva, ";								$sel_insertar.="      glosa, cod_impto, por_impto, ret_impto ) ";								$sel_insertar.=" VALUES "; 								$sel_insertar.=" ( '$codfactura', '$numlinea',       '1', '$VlrCodigo', '$QtyItem','$PrcItem','$MontoItem',  '0',    '1', '$PrcItem', '$MontoItem', ";								$sel_insertar.=" '$descripcion',       '0',       '0',       '0' )";								$rs_insertar=mysql_query($sel_insertar);									$numlinea++;							}																						if ( $xml->name == 'NroLinRef' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$NroLinRef=$xml->readString();								echo "NroLinRef: ".$NroLinRef."<br>"; 							}							if ( $xml->name == 'TpoDocRef' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$TpoDocRef=$xml->readString();								echo "TpoDocRef: ".$TpoDocRef."<br>";							}							if ( $xml->name == 'FolioRef' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$FolioRef=$xml->readString();								echo "FolioRef: ".$FolioRef."<br>";							}							if ( $xml->name == 'FchRef' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$FchRef=$xml->readString();								echo "FchRef: ".$FchRef."<br>";							}							if ( $xml->name == 'RazonRef' and $xml->nodeType == XMLREADER::ELEMENT ) { 								$RazonRef=$xml->readString();								echo "RazonRef: ".$RazonRef."<br>";							}							if ( $xml->name == 'TED' and $xml->nodeType == XMLREADER::END_ELEMENT ) {								break;							}						}						$xml->close();					}								}			} 		} else {			?><script>				alert( "Seleccione la factura XML para para convertir a PDF..." );			</script><?					}	} ?>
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
			
		</script>			
	</head>
	<body>
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE LA FACTURA XML</div>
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
					  <td colspan="3" align="left"> <p>Seleccione archivo XML y luego presione el boton LEER XML...</p>
				      <p></p>
				      <p>&nbsp;</p></td>
					  <td align="center">&nbsp;</td>
					  <td height="42" align="center">&nbsp;</td>
				  </tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left">Seleccione archivo XML ...</td>
					  <td align="center">&nbsp;</td>
					  <td align="left"></td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="archivo" type="file" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="submit" type="submit" value="-      Leer XML      -" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor"></td>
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
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
