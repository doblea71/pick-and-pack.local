<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");	
	
	$tipodte=$_GET["tipodte"];
	$accion=$_GET["accion"];
	$coddoc=$_GET["coddoc"];
	$local=$_GET["local"];	
	$facturapro=$_GET["facturapro"];	
	$coddoctmp=$_GET["coddoctmp"];
	$codcliente=$_GET["codcliente"];
	$codvendedor=$_GET["codvendedor"];
	$coddireccion=$_GET["cboDireccion"];
	$observacion=valida_caracteres($_GET["observacion"]);
	$dctodoc=$_GET["dctodoc"];
	$fecha=explota($_GET["fecha"]);
	$iva=valida_caracteres($_GET["iva"]);

	$transportec=$_POST["transportec"];
	$formaopagoc=$_POST["formaopagoc"];
	$tipoguia='N';
	$estado=$_POST["estado"];
	
	$archivo_cabecera=$_GET["archivo_cabecera"];
	$archivo_detalle=$_GET["archivo_detalle"];
	$archivo_cabecera_tmp=$_GET["archivo_cabecera_tmp"];
	$archivo_detalle_tmp=$_GET["archivo_detalle_tmp"];
	
	$query_tabla="SELECT * FROM mantenedor WHERE tabla='$archivo_cabecera'";
	$rs_tabla=mysql_query($query_tabla);
	if ( 0 < mysql_num_rows($rs_tabla) ) {
		$id_tab=mysql_result($rs_tabla,0,"id");
	} else {
		$id_tab=0;
	}	
	
	//========================================
	//        GRABA NUEVO DOCUMENTO
	//========================================
	if ( $accion=="nuevodoc" or $accion=="cargapedido" ) {

		if ( $archivo_cabecera=='fact_prov' ) {
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado,";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, numdocimpreso , tipodte )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, '$facturapro', $tipodte )";			
		} else {
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado,";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, numdocimpreso )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, '$facturapro' )";			
		}
		
		$rs_operacion=mysql_query($query_operacion);
		$coddoc=mysql_insert_id();
		
		$query_tmp="SELECT * FROM $archivo_detalle_tmp WHERE coddoc='$coddoctmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimp=0;
		$subtot_excento=0;

		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$bodega=mysql_result($rs_tmp,$contador,"bodega");
			
			$margen_detalle=mysql_result($rs_tmp,$contador,"margen_detalle");
			$margen_mayor=mysql_result($rs_tmp,$contador,"margen_mayor");
			$margen_embalaje=mysql_result($rs_tmp,$contador,"margen_embalaje");
			$det_coniva=mysql_result($rs_tmp,$contador,"det_coniva");
			$may_coniva=mysql_result($rs_tmp,$contador,"may_coniva");
			$emb_coniva=mysql_result($rs_tmp,$contador,"emb_coniva");
			
			$sel_insertar =" INSERT INTO $archivo_detalle (coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega,  ";
			$sel_insertar.=" margen_detalle, margen_mayor, margen_embalaje, det_coniva, may_coniva, emb_coniva ) ";
			$sel_insertar.=" VALUES ('$coddoc','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, ";
			$sel_insertar.=" $margen_detalle, $margen_mayor, $margen_embalaje, $det_coniva, $may_coniva, $emb_coniva )";
			$rs_insertar=mysql_query($sel_insertar);
			
			//========================================
			//     ACTUALIZA PRECIOS DE PRODUCTOS
			//========================================
			$query =" UPDATE articulos SET ";
			$query.=" precio_compra=$precio, ";
			$query.=" precio_almacen=$det_coniva, precio_pvp=$may_coniva, precio_cataiva=$emb_coniva, ";
			$query.=" margen_detalle=$margen_detalle, margen_mayor=$margen_mayor, margen_embalaje=$margen_embalaje ";
			$query.=" WHERE codarticulo=$codigo ";
			
			$cambia_precios = param( 'cambia_precios', 'valor' );
			if ( $cambia_precios=='NO EXISTE PARAMETRO :cambia_precios' OR $cambia_precios==1 ) { 
				$rs_query=mysql_query($query);			
			} 
			
			if ( $archivo_cabecera=='fact_prov' ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}	
			if ( $archivo_cabecera=='guias_prov' ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}				
				
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		$mondesc=$dctodoc;			
		$subtot=$baseimp-$mondesc;
		$subtot = round( $subtot, 0 );

		$totiva = ( $subtot * $iva ) / 100;
		$totiva = round( $totiva, 0 );	

		if ( $baseimp==0 ) {
			$subtot=$subtot_excento;
		}		

		$sel_act="UPDATE $archivo_cabecera SET totaldoc=$subtot WHERE coddoc=$coddoc";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_operacion and $rs_insertar and $rs_act ) { 

			if ( $archivo_cabecera=='fact_prov' ) {
			
				//================================================
				//         BUSCA RUT DEL PROVEEDOR
				//================================================
				$busca_rut = " SELECT * FROM proveedores WHERE codproveedor='$codcliente' AND borrado=0";
				$rs_busca_rut=mysql_query($busca_rut);
				if ( mysql_num_rows($rs_busca_rut) > 0 ) {
					$rut_proveedor=mysql_result($rs_busca_rut,0,"nif");
					$nombre_proveedor=mysql_result($rs_busca_rut,0,"nombre");
				} else {
					$rut_proveedor='';
					$nombre_proveedor='';
				}			

				//================================================
				//     ACTUALIZA EL LIBRO DIARIO DE COMPRAS
				//================================================
				$sel_insertar =" INSERT INTO librodiario ( id, enviada, numdoc, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
				$sel_insertar.=" VALUES ( '', 1, $facturapro, '$fecha', '$fecha', '$tipodte', '$coddoc', 1, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'C', '$rut_proveedor', '$nombre_proveedor' ) ";
				$rs_insertar=mysql_query($sel_insertar);
			}
			
			?><script>
				alert ("El dcoumento ha sido grabado correctamente ...");
				location.href='../../fm.php?p=<? echo $id_tab;?>';
			</script><?		
		}	
	}

	//========================================
	//   GRABA LA MODIFICACION DEL DOCUMENTO
	//========================================
	if ($accion=="modifica") {
	
		if ( $archivo_cabecera=='fact_prov' ) {
			$act_fac = " UPDATE $archivo_cabecera SET ";
			$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor',";
			$act_fac.= " fecha='$fecha', iva='$iva', codtransporte='$transportec', codformapago='$formaopagoc', tipodoc='$tipoguia', descuentototal=$dctodoc, local=$local, ";
			$act_fac.= " numdocimpreso=$facturapro, tipodte=$tipodte ";
			$act_fac.= " WHERE coddoc='$coddoc'";
		} else {
			$act_fac = " UPDATE $archivo_cabecera SET ";
			$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor',";
			$act_fac.= " fecha='$fecha', iva='$iva', codtransporte='$transportec', codformapago='$formaopagoc', tipodoc='$tipoguia', descuentototal=$dctodoc, local=$local, ";
			$act_fac.= " numdocimpreso=$facturapro ";
			$act_fac.= " WHERE coddoc='$coddoc'";
		}
		$rs_fac=mysql_query($act_fac);
		$sel_lineas = "SELECT codigo, codfamilia, cantidad, bodega FROM $archivo_detalle WHERE coddoc=$coddoc order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);

		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$bodega=mysql_result($rs_lineas,$contador,"bodega");

			if ( $archivo_cabecera=='fact_prov' ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}	  
			if ( $archivo_cabecera=='guias_prov' ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}	  
			$contador++;
		}
		$sel_borrar = "DELETE FROM $archivo_detalle WHERE coddoc='$coddoc'";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM $archivo_detalle_tmp WHERE coddoc=$coddoctmp ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimp=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
			$dcto=mysql_result($rs_lineastmp,$contador,"dcto");			
			$bodega=mysql_result($rs_lineastmp,$contador,"bodega");			
			
			$margen_detalle=mysql_result($rs_lineastmp,$contador,"margen_detalle");
			$margen_mayor=mysql_result($rs_lineastmp,$contador,"margen_mayor");
			$margen_embalaje=mysql_result($rs_lineastmp,$contador,"margen_embalaje");
			$det_coniva=mysql_result($rs_lineastmp,$contador,"det_coniva");
			$may_coniva=mysql_result($rs_lineastmp,$contador,"may_coniva");
			$emb_coniva=mysql_result($rs_lineastmp,$contador,"emb_coniva");			
		
			$sel_insert = " INSERT INTO $archivo_detalle ( coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega,  ";
			$sel_insert.= " margen_detalle, margen_mayor, margen_embalaje, det_coniva, may_coniva, emb_coniva )";
			$sel_insert.= " VALUES ('$coddoc','','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, ";
			$sel_insert.= " $margen_detalle, $margen_mayor, $margen_embalaje, $det_coniva, $may_coniva, $emb_coniva )";
			$rs_insert = mysql_query($sel_insert);	
			
			//========================================
			//     ACTUALIZA PRECIOS DE PRODUCTOS
			//========================================
			$query =" UPDATE articulos SET ";
			$query.=" precio_compra=$precio, ";
			$query.=" precio_almacen=$det_coniva, precio_pvp=$may_coniva, precio_cataiva=$emb_coniva, ";
			$query.=" margen_detalle=$margen_detalle, margen_mayor=$margen_mayor, margen_embalaje=$margen_embalaje ";
			$query.=" WHERE codarticulo=$codigo ";
			
			$cambia_precios = param( 'cambia_precios', 'valor' );
			if ( $cambia_precios=='NO EXISTE PARAMETRO :cambia_precios' OR $cambia_precios==1 ) { 
				$rs_query=mysql_query($query);			
			} 
			
			if ( $archivo_cabecera=='fact_prov' ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}	  
			if ( $archivo_cabecera=='guias_prov' ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}	  
			
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		$mondesc=$dctodoc;			
		$subtot=$baseimp-$mondesc;
		
		$sel_act="UPDATE $archivo_cabecera SET totaldoc=$subtot WHERE coddoc=$coddoc";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_fac and $rs_insert and $rs_act ) { 
		
			//================================================
			//         BUSCA RUT DEL PROVEEDOR
			//================================================
			$busca_rut = " SELECT * FROM proveedores WHERE codproveedor='$codcliente' AND borrado=0";
			$rs_busca_rut=mysql_query($busca_rut);
			if ( mysql_num_rows($rs_busca_rut) > 0 ) {
				$rut_proveedor=mysql_result($rs_busca_rut,0,"nif");
				$nombre_proveedor=mysql_result($rs_busca_rut,0,"nombre");
			} else {
				$rut_proveedor='';
				$nombre_proveedor='';
			}			

			//================================================
			//     ACTUALIZA EL LIBRO DIARIO DE COMPRAS
			//================================================
			$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' ";
			$rs_insertar=mysql_query($sel_insertar);
			if ( 0 < mysql_num_rows($rs_insertar) ) {
				$sel_insertar =" UPDATE librodiario SET ";
				$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$tipodte', coddocumento='$coddoc', codformapago=0, totalexento=$subtot_excento, ";
				$sel_insertar.=" totalneto=$subtot, totaliva=$totiva, total=$subtot+$totiva+$subtot_excento, local=$local, rutdoc='$rut_proveedor', rznsoc='$nombre_proveedor' ";
				$sel_insertar.=" WHERE coddocumento='$coddoc' ";
				$rs_insertar=mysql_query($sel_insertar);
			} else {
				$sel_insertar =" INSERT INTO librodiario ( id, enviada, numdoc, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
				$sel_insertar.=" VALUES ( '', 1, $facturapro, '$fecha', '$fecha', '$tipodte', '$coddoc', 1, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'C', '$rut_proveedor', '$nombre_proveedor' ) ";
				$rs_insertar=mysql_query($sel_insertar);
			}
		
			?><script>
				alert ("El dcoumento ha sido grabado correctamente ...");
				location.href='../../fm.php?p=<? echo $id_tab;?>';
			</script><?		
		}
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
