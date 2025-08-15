<?php

	function imprime_factura_esc( $numero_factura ) {

		header('Content-type: text/html; charset=utf-8');
		include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

		$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

		$tipo_dte=33;

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
        $nombreusuario = $_SESSION['datos_sesion']['nombreusuario'];	

//      $rut_cli=limpiarRut($rutempresa);
		$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
		$rut_cli = substr($rut_cli, 0, -1);		

		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }
	
		$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
		$directorio_33  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 

		$reinicia = comando_esc_b( paramx($rutempresa, $locempresa,  'reinicia', 'valor' ) );
		$salta1linea = comando_esc_b(paramx($rutempresa, $locempresa,  'salta1linea', 'valor' ));
		$negrita = comando_esc_b(paramx($rutempresa, $locempresa,  'negrita', 'valor' ));
		$izquierda = comando_esc_b(paramx($rutempresa, $locempresa,  'izquierda', 'valor' ));
		$centro = comando_esc_b(paramx($rutempresa, $locempresa,  'centro', 'valor' ));
		$derecha = comando_esc_b(paramx($rutempresa, $locempresa,  'derecha', 'valor' ));
		$saltanlineas = comando_esc_b(paramx($rutempresa, $locempresa,  'saltanlineas', 'valor' ));
		$codigo1 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo1', 'valor' ));
		$codigo2 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo2', 'valor' ));
		$codigo3 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo3', 'valor' ));
		$corteparcial = comando_esc_b(paramx($rutempresa, $locempresa,  'corteparcial', 'valor' ));
		$apaganegrita = comando_esc_b(paramx($rutempresa, $locempresa,  'apaganegrita', 'valor' ));
		$altocodigobarras = comando_esc_b(paramx($rutempresa, $locempresa,  'altocodigobarras', 'valor' ));
		$anchocodigobarras = comando_esc_b(paramx($rutempresa, $locempresa,  'anchocodigobarras', 'valor' ));
		$tamanoletra = comando_esc_b(paramx($rutempresa, $locempresa,  'tamanoletra', 'valor' ));

		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
		if ( $numero_factura > 0 ) {
			$consulta = "SELECT *, f.codvendedor as codvendedor, c.nombre as nomclie 
						 FROM facturas_$rut_cli as f 
						 JOIN clientes_$rut_cli as c ON f.codcliente = c.codcliente 
						 WHERE f.borrado = 0 
						 AND f.numfacturaimpresa = $numero_factura 
						 AND f.tipodte = $tipo_dte";
			$resultado = $conn->query($consulta);
		
			if ($resultado->num_rows > 0) {
				$lafila = $resultado->fetch_assoc();
				$tipo_dte = $lafila["tipodte"];
			}
		}

		if ($resultado->num_rows > 0) {

			$numero_factura=$lafila["numfacturaimpresa"];	
			$numfacturaimpresa=$lafila["numfacturaimpresa"];	
			$fechapdf = $lafila["fecha"];
			list($ano1, $mes1, $dia1) = explode ("-", $fechapdf );

			$cod_fac=$lafila["codfactura"];
			$consulta_numfilas = "SELECT * FROM factulinea_$rut_cli WHERE codfactura = $cod_fac";
			$res_numfilas = $conn->query($consulta_numfilas);
			$num_productos = $res_numfilas->num_rows;
			
			//====================================================
			//    VALIDA SI HAY REFERENCIAS A OTROS DOCUMENTOS
			//====================================================
			$codguia=$lafila["guia"];	
			if ($codguia > 0) {
				$busca_factura_ref = "SELECT * FROM guias WHERE numdocimpreso = $codguia AND borrado = 0";
				$result_factura_ref = $conn->query($busca_factura_ref);
			
				if ($result_factura_ref->num_rows > 0) { 
					$filas_adicionales = 15;
				} else { 
					$filas_adicionales = 0;
				}
			}
			
			$razon_emp=paramx($rutempresa, $locempresa,  'RAZONS_PDF', 'valor' );			
			$razon2_emp=paramx($rutempresa, $locempresa,  'RAZONS_PDF2', 'valor' );			
			$giro_emp=paramx($rutempresa, $locempresa,  'GIROE_PDF', 'valor' );			
			$giro2_emp=paramx($rutempresa, $locempresa,  'GIROE_PDF2', 'valor' );				
			$direc_emp=paramx($rutempresa, $locempresa,  'DIRECCION', 'valor' );			
			$ciudad_emp=paramx($rutempresa, $locempresa,  'CIUDADORIGEN', 'valor' );			
			$comuna_emp=paramx($rutempresa, $locempresa,  'COMUNAORIGEN', 'valor' );			
			$fonos_emp=paramx($rutempresa, $locempresa,  'TELEFONOS', 'valor' );			
			$web_emp=paramx($rutempresa, $locempresa,  'WEB', 'valor' );			
			$rut_emp=paramx($rutempresa, $locempresa,  'RUT_PDF', 'valor' );			
			$dvrut_emp=paramx($rutempresa, $locempresa,  'DVRUT', 'valor' );			
			$nombresucsii_emp=paramx($rutempresa, $locempresa,  'NOMBRE_SUCSII', 'valor' );					

			$archivo = $directorio_33.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'.txt';

			$handle = fopen( $archivo, "w" );		
			fwrite($handle, $reinicia );
            fwrite($handle, $salta1linea );
            fwrite($handle, $salta1linea );
            fwrite($handle, $corteparcial );
			fwrite($handle, comando_esc_b("27;82;12;") );

            $paginas=0;
            while( $paginas<2 ) {

                fwrite($handle, $centro ); fwrite($handle, '==========================================' );
                fwrite($handle, $salta1linea ); 
                fwrite($handle, $tamanoletra );
                fwrite($handle, comando_esc_b("29;33;16;") );
                fwrite($handle, $negrita );
                if ( $tipo_dte==33 ) {					
                    fwrite($handle, $centro ); fwrite($handle, 'R.U.T.: '.$rut_emp ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $centro ); fwrite($handle, 'FACTURA ELECTRONICA' ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $centro ); fwrite($handle, 'Numero '.$numero_factura ); fwrite($handle, $salta1linea ); 
                }
                fwrite($handle, $centro ); fwrite($handle, $nombresucsii_emp ); fwrite($handle, $salta1linea ); 
                fwrite($handle, comando_esc_b("29;33;0;") );
                fwrite($handle, $centro ); fwrite($handle, '==========================================' );

                //=====================================
                //  BUSCA DIRECCION DE LA SUCURSAL
                //=====================================
                $query_sucursal = "
                    SELECT * 
                    FROM locales 
                    WHERE 
                        rut_emi='$rutempresa' AND
                        numlocal=$locempresa
                ";
                $res_local = mysqli_query( $conn, $query_sucursal );
                if ( mysqli_num_rows($res_local) > 0) {
                    $row_locales = mysqli_fetch_assoc($res_local);
                    $direc_emp = $row_locales["direccion"];
                    $comuna_emp = $row_locales["comuna"];
                    $ciudad_emp = $row_locales["ciudad"];
                    $web_emp = $row_locales["email"];
                    $fonos_emp = $row_locales["celular"];
                } else {
                    $direc_emp = 'Sin direccion';
                    $comuna_emp = 'Sin comuna';
                    $ciudad_emp = 'Sin ciudad';
                    $web_emp = 'Sin email';
                    $fonos_emp = 'Sin celular';
                }
                //=====================================
                //  FIN BUSCA DIRECCION DE LA SUCURSAL
                //=====================================

                //==========================================================
                //                       IMPRIMIR EMISOR
                //==========================================================
                fwrite($handle, comando_esc_b("29;33;16;") );
                fwrite($handle, $tamanoletra );
                fwrite($handle, $centro ); fwrite($handle, $razon_emp ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, $razon2_emp ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, $giro_emp ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, $giro2_emp ); fwrite($handle, $salta1linea ); 
                $casamatriz_termica=paramx($rutempresa, trim($locempresa),  'casamatriz_termica', 'valor' );	
                fwrite($handle, $centro ); fwrite($handle, trim($casamatriz_termica.$direc_emp).', '.$comuna_emp ); fwrite($handle, $salta1linea ); 
                    
                fwrite($handle, $centro ); fwrite($handle, 'FONO :'.$fonos_emp ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, $web_emp ); fwrite($handle, $salta1linea ); 

                //===========================================
                //      IMPRIME VENDEDOR
                //===========================================	
                fwrite($handle, $centro ); fwrite($handle, 'VENDEDOR : '.$nombreusuario ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $salta1linea ); 
                        
                $codcliente=$lafila["codcliente"];
                $coddireccion=$lafila["coddir"];
                $sel_direccion = "SELECT * FROM direcciones_$rut_cli WHERE codcliente='$codcliente' AND coddireccion='$coddireccion'";
                $rs_dir = $conn->query($sel_direccion);
                    
                if ($rs_dir->num_rows > 0) {
                    $row_dir = $rs_dir->fetch_assoc();
                    $direccion = strtoupper(mb_substr($row_dir["direccion"], 0, 69, 'UTF-8'));
                    $provincia = strtoupper(mb_substr($row_dir["dircodprovincia"], 0, 29, 'UTF-8'));
                    $dircodpostal = $row_dir["dircodpostal"];
                    $dirlocalidad = strtoupper(mb_substr($row_dir["dirlocalidad"], 0, 29, 'UTF-8'));
                    $dirtelefono = $row_dir["dirtelefono"];
                    $dirmovil = $row_dir["dirmovil"];
                } else {
                    $direccion = "SinDireccion";
                    $provincia = "SinDireccion";
                    $dircodpostal = "SinDireccion";
                    $dirlocalidad = "SinDireccion";
                    $dirtelefono = "SinDireccion";
                    $dirmovil = "SinDireccion";
                }
                    
                //===========================================
                //      IMPRIME FECHA
                //===========================================	
                fwrite($handle, $centro ); fwrite($handle, strtoupper(trim($ciudad_emp)).', '.$dia1.' de '.$mes1.' de '.$ano1 ); fwrite($handle, $salta1linea ); 
                //fwrite($handle, $salta1linea ); 
                fwrite($handle, $apaganegrita );
            
                //===========================================
                //      IMPRIME NOMBRE DEL CLIENTE
                //===========================================	
                $nom_cliente=car_especial(strtoupper($lafila["nomclie"]));
                fwrite($handle, $izquierda ); fwrite($handle, $negrita );fwrite($handle, 'Senor(es)' ); fwrite($handle, $apaganegrita );
                if ( mb_strlen($nom_cliente,'UTF-8')>30 ) {
                    $parte1=mb_substr($nom_cliente,0,29,'UTF-8');
                    $parte2=mb_substr($nom_cliente,29,'UTF-8');
                    fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte1 ) ) ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $izquierda ); fwrite($handle, utf8_decode( iconv( "iso-8859-9", "utf-8", $parte2 ) ) ); fwrite($handle, $salta1linea ); 
                } else {
                    fwrite($handle, $izquierda ); fwrite($handle, ': '.$nom_cliente ) ; fwrite($handle, $salta1linea ); 
                }

                //===========================================
                //      IMPRIME RUT
                //===========================================	
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'RUT' ); fwrite($handle, $apaganegrita );
                fwrite($handle, $izquierda ); fwrite($handle, ': '.$lafila["nif"] ); fwrite($handle, $salta1linea ); 
            
                //======================================
                //   	IMPRIME GIRO CLIENTE
                //======================================	
                $girocliente=car_especial($lafila["girocliente"]);	
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Giro' ); fwrite($handle, $apaganegrita );
                fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girocliente,0,55,'UTF-8')) ) ) ); fwrite($handle, $salta1linea ); 
                                
                //===========================================
                //      IMPRIME DIRECCION
                //===========================================	
                $dir_cliente=car_especial(strtoupper($direccion));
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Direccion' ); fwrite($handle, $apaganegrita );
                if ( mb_strlen($dir_cliente,'UTF-8')>30 ) {
                    $parte1=mb_substr($dir_cliente,0,29,'UTF-8');
                    $parte2=mb_substr($dir_cliente,29,'UTF-8');
                    fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte1 ) ) ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte2 ) ) ); fwrite($handle, $salta1linea ); 
                } else {
                    fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $dir_cliente ) ) ); fwrite($handle, $salta1linea ); 
                }

                //===========================================
                //      IMPRIME CIUDAD
                //===========================================	
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Ciudad' ); fwrite($handle, $apaganegrita );
                fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($provincia)) ) ) ); fwrite($handle, $salta1linea ); 
                
                //===========================================
                //      IMPRIME COMUNA
                //===========================================	
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Comuna' ); fwrite($handle, $apaganegrita );
                fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($dirlocalidad)) ) ) ); fwrite($handle, $salta1linea ); 

                //===========================================
                //      IMPRIME TELEFONO
                //===========================================	
                fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Fono' ); fwrite($handle, $apaganegrita );
                fwrite($handle, $izquierda ); fwrite($handle, ': '.car_especial($lafila["telefono"]) ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $salta1linea ); 
                                
                //====================================================
                //           RECUPERA DETALLE DE LA FACTURA
                //====================================================
                $consulta2 = "SELECT * FROM factulinea_$rut_cli WHERE codfactura = " . $lafila["codfactura"] . " ORDER BY numlinea";
                $resultado2 = $conn->query($consulta2);
                                
                $contador=0; $importe=0;
                $totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
                $ivai=$lafila["iva"];
                $subtot_excento = 0;
                $subtot_noexcento = 0;				
                $tot_impto = 0;				

                //=====================================================
                //     SI EXISTE REFERENCIA A UNA GUIA DE DESPACHO
                //=====================================================
                $codguia = $lafila["guia"];
                if ($codguia > 0) {
                    $busca_factura = "SELECT * FROM guias WHERE numdocimpreso = $codguia AND borrado = 0";
                    $result_factura = $conn->query($busca_factura);

                    if ($result_factura->num_rows > 0) {
                        $row_factura = $result_factura->fetch_assoc();
                        $fecha_dte = $row_factura["fecha"];
                        $tipo_dtef = $row_factura["tipodte"];
                    }

                    if ( $tipo_dtef==56 ) { $nombre_dte = "Nota de debito electronica"; }
                    if ( $tipo_dtef==52 ) { $nombre_dte = "Guia de despacho electronica"; }
                    if ( $tipo_dtef==61 ) { $nombre_dte = "Nota de credito electronica"; }
                    if ( $tipo_dtef==33 ) { $nombre_dte = "Factura electronica"; }
                    if ( $tipo_dtef==34 ) { $nombre_dte = "factura excenta electronica"; }

                    fwrite($handle, $izquierda ); fwrite($handle, 'DOCUMENTOS DE REFERENCIA' ); 
                    fwrite($handle, $izquierda ); fwrite($handle, 'Tipo Documento : '.$nombre_dte ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $izquierda ); fwrite($handle, 'Folio : '.$codguia.'   Fecha : '.$fecha_dte ); fwrite($handle, $salta1linea ); 
                    fwrite($handle, $izquierda ); fwrite($handle, 'Razón referencia : Factura Guía de Despacho' ); fwrite($handle, $salta1linea ); 
                }

                //===========================================
                //      ENCABEZADOS DE DETALLE
                //===========================================	
                //fwrite($handle, $salta1linea ); 
                fwrite($handle, $negrita );
                fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT      UNIDAD         VALOR" ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $izquierda ); fwrite($handle, '==========================================' ); fwrite($handle, $salta1linea );
                fwrite($handle, $apaganegrita );

                if ($resultado2->num_rows > 0) {
                    while ($row_factulinea = $resultado2->fetch_assoc()) {
                        $codarticulo = $row_factulinea["codigo"];
                        $codfamilia = $row_factulinea["codfamilia"];
                    
                        // Consulta para obtener los datos del artículo
                        $sel_articulos = "SELECT * FROM $tab_articulos WHERE codarticulo = $codarticulo";
                        $rs_articulos = $conn->query($sel_articulos);
                    
                        if ($rs_articulos->num_rows > 0) {
                            $row_articulo = $rs_articulos->fetch_assoc();
                            $acotado = mb_substr($row_articulo["descripcion"], 0, 45, 'UTF-8');
                            $referencia = $row_articulo["referencia"];
                            $imptobencina = $row_articulo["impuesto"];
                            $excento = $row_articulo["excento"];
                        } else {
                            $acotado = "No existe producto";
                            $referencia = "Codigo";
                            $imptobencina = 0;
                            $excento = 0;
                        }
                    
                        // Asignación de variables con los valores correctos
                        $precio = $row_factulinea["precio"];
                        $importe = $row_factulinea["importe"];
                        $cantidad = $row_factulinea["cantidad"];
                        $cod_impto = $row_factulinea["cod_impto"];
                        $por_impto = $row_factulinea["por_impto"];
                        $ret_impto = $row_factulinea["ret_impto"];
                        $pre_iva = $row_factulinea["pre_iva"];
                        $importe_iva = $row_factulinea["importe_iva"];

                      //  $precio=$pre_iva;	
//                        $importe=$importe_iva;								   
                        $refemayuscula=strtoupper(trim($referencia));

                        //===========================================
                        //  IMPRIME DESCRIPCION
                        //===========================================	
                        if ( $refemayuscula<>'GLOSA' ) {
                            $descri = iconv("UTF-8", "ISO-8859-1//TRANSLIT", mb_strtoupper(mb_substr($acotado, 0, 35, 'UTF-8')));
                            fwrite($handle, $izquierda ); fwrite($handle, normalizarTexto($descri) ); 
                        } else {	
                            $acotado=$row_factulinea["glosa"];
                            $descri = iconv("UTF-8", "ISO-8859-1//TRANSLIT", mb_strtoupper(mb_substr($acotado, 0, 400, 'UTF-8')));
                            fwrite($handle, $izquierda ); fwrite($handle, normalizarTexto($descri) ); 
                        }	
                                    
                        //========================================================================
                        // CALCULA EL MONTO DEL DESCUENTO DEL PRODUCTO A PARTIR DEL %
                        //========================================================================
                        $dcto_prod=$row_factulinea["dcto"];
                        $monto_dcto = number_format( $cantidad * $precio * ( $dcto_prod/100 ),0,"","");
                                    
                        //========================================================================
                        // ACUMULA TOTAL EXCENTO O NETO CON DESCUENTO
                        //========================================================================
                        if ( $excento==1 ) {
                            $subtot_excento = $subtot_excento + ( $cantidad * $precio ) - $monto_dcto;	
                        } else {
                            $subtot_noexcento = $subtot_noexcento + ( $cantidad * $precio ) - $monto_dcto;	
                        }
                        fwrite($handle, $salta1linea );
                                    
                        //========================================================================
                        // ACUMULA MONTO TOTAL DEL IMPUESTO CON DCTO AL ARTICULO PORQUE EL PRECIO
                        // DEL ARTOICULO YA TIENE DCTO.
                        //========================================================================
                        if ( $cod_impto>0 ) {
                            $tot_impto = $tot_impto + ( ( ( $cantidad * $precio ) * $por_impto ) / 100 );
                        }					
                                    
                        //===========================================
                        //  IMPRIME REFERENCIA
                        //===========================================
                        $refe_com=normalizarTexto(mb_substr($refemayuscula,0,11,'UTF-8'));
                        $largdatao=mb_strlen( $refe_com,'UTF-8' );
                        $blancos='                              ';
                        $blancos_com=mb_substr($blancos,0,12-$largdatao,'UTF-8');
                        if ( $refemayuscula<>'GLOSA' AND $refemayuscula<>'glosa' ) {
                            fwrite($handle, $izquierda ); fwrite($handle, $refe_com ); 
                            fwrite($handle, $blancos_com ); 
                        } else {
                            fwrite($handle, $izquierda ); fwrite($handle, 'COD32' ); fwrite($handle, $blancos_com );
                        }

                        //===========================================
                        //  IMPRIME CANTIDAD
                        //===========================================	
                        $numero_decimales=paramx($rutempresa, $locempresa,  'NUMERO_DECIMALES_PDF', 'valor' );	
                        $numero_decimales=2;	
                        $cant_item=$row_factulinea["cantidad"];
                        $cant_item=number_format($cant_item,$numero_decimales,".",",");
                        $largdatao=mb_strlen( $cant_item,'UTF-8' );
                        $blancos_com=mb_substr($blancos,0,10-$largdatao,'UTF-8');
                        if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
                            fwrite($handle, $izquierda ); fwrite($handle, $cant_item ); 
                            fwrite($handle, $blancos_com ); 
                        } else {
                            fwrite($handle, $izquierda ); fwrite($handle, '' ); 
                        }
                                
                        //===========================================
                        //  IMPRIME PRECIO
                        //===========================================		
                        $precio_form=number_format($precio,2,",",".");
                        $largdatao=mb_strlen( $precio_form,'UTF-8' );
                        $blancos_com=mb_substr($blancos,0,12-$largdatao,'UTF-8');
                        if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
                            fwrite($handle, $izquierda ); fwrite($handle, $precio_form ); 
                            fwrite($handle, $blancos_com ); 
                        } else {
                            fwrite($handle, $izquierda ); fwrite($handle, '' );  
                        }

                        //===========================================
                        //  IMPRIME DESCUENTO
                        //===========================================		
                        $dcto = $row_factulinea["dcto"]; // Obtiene el valor de la columna 'dcto'

                        if ($dcto == 0) {
                            fwrite($handle, $izquierda);
                            fwrite($handle, '');
                        } else {
                            fwrite($handle, $izquierda);
                            fwrite($handle, $dcto . ' %');
                        }

                        //===========================================
                        //  IMPRIME TOTAL
                        //===========================================	
                        $impr_esc=number_format($importe,0,",",".");
                        if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
                            fwrite($handle, $derecha ); fwrite($handle, $impr_esc );  
                        } else {	
                            fwrite($handle, $derecha ); fwrite($handle, '' ); 
                        }
                        fwrite($handle, $salta1linea ); 
            
                        $contador++;

                    }
                }	
                            
                //========================================================================
                //     CALCULAMOS EL PRECIO CON IVA A PARTIR DEL NETO MAS IMPTOS
                //========================================================================
                $totiva = ( $subtot_noexcento * 119 / 100 ) + $tot_impto;
                            
                //========================================================================
                //     CALCULAMOS % DE DESCUENTO GLOBAL RESPECTO TOTAL NETO
                //========================================================================
                //$dcto = $dcto * 100 / 119;
                $dcto = $lafila["descuentototal"];
                //$dcto = $dcto * 1.19;		  
                if ( $subtot_noexcento>0 ) {
                    $porc_desc = ( $dcto * 100 ) / $subtot_noexcento;
                } else {	
                    if ( $subtot_excento>0 ) {
                        $porc_desc = ( $dcto * 100 ) / $subtot_excento;
                    } else {
                        $porc_desc = 0;
                    }				
                }				

                //========================================================================
                //     CALCULAMOS IMPTOS MENOS DCTO GLOBAL
                //========================================================================
                $tot_impto = number_format( $tot_impto - ( $tot_impto*$porc_desc/100 ), 0, "", "." );
                            
                //========================================================================
                //  CALCULAMOS TOTAL CON IVA MENOS DCTO GLOBAL E IMPTO
                //========================================================================
                $totiva_sin = $totiva - ( $totiva*$porc_desc/100 ) - $tot_impto;	
                        
                //========================================================================
                //  CALCULAMOS PRECIO TOTAL NETO A PARTIR DE PRECIO CONIVA
                //========================================================================
                $baseimp = $totiva_sin * 100 / 119;
                $subtot_noexcento_dcto = $baseimp;
                $MontoNeto = $baseimp;

                //========================================================================
                //  CALCULAMOS EL IVA
                //========================================================================
                $totiva = ( $baseimp * 19 ) / 100;
                            
                //========================================================================
                //  CALCULAMOS SUBTOTAL EXCENTO 
                //========================================================================
                $subtot_excento_dcto = $subtot_excento - (( $subtot_excento * $porc_desc ) /100 );	
                $subtot_excento_dcto = $subtot_excento;	
                            
                //========================================================================
                //  CALCULAMOS EL TOTAL
                //========================================================================
                $MontoTotal = $baseimp + $totiva + $tot_impto + $subtot_excento;

                //========================================================================
                //  FORMATEAMOS VALORES PARA IMPRIMIR
                //========================================================================
                $ValorIVA = number_format($totiva,0,",",".");	
                            
             //   $ancho_tot=$ancho_codigo+$ancho_cant+$ancho_precio+$ancho_dcto;
             //   $ancho_totales=$ancho_total;
                //===========================================
                //            IMPRIME SUB TOTAL
                //===========================================
                if ( $dcto>0 ) {
                    fwrite($handle, $salta1linea );
                    fwrite($handle, $derecha ); fwrite($handle, 'Sub Total :'.number_format($subtot_noexcento,0,",",".") ); fwrite($handle, $salta1linea ); 
                } else {
                    //fwrite($handle, $salta1linea ); 
                }
                                    
                //===========================================
                //     IMPRIME % DESCUENTO y MONTO DCTO.
                //===========================================
                if ( $totpreciosconiva>0 ) {
                    $porc_desc = ( $dcto * 100 ) / $totpreciosconiva;
                } else {	
                    $porc_desc = 0;
                }
                if ( $dcto>0 ) {
                    fwrite($handle, $derecha ); fwrite($handle, 'Descuento :'.number_format($dcto,0,",",".") ); fwrite($handle, $salta1linea ); 
                }	

				//===========================================
				//      		IMPRIME NETO
				//===========================================
				if ( $subtot_noexcento_dcto>0 ) {
					fwrite($handle, $derecha ); fwrite($handle, 'Monto Neto :'.number_format($subtot_noexcento_dcto,0,",",".") ); fwrite($handle, $salta1linea ); 
				}						
                            
				//===========================================
				//      		IMPRIME IVA 
				//===========================================
				if ( $totiva>0 and $subtot_noexcento_dcto>0 ) {
					fwrite($handle, $derecha ); fwrite($handle, 'IVA(19%) :'.number_format($totiva,0,",",".") ); fwrite($handle, $salta1linea ); 
				}

				//===========================================
				//              IMPRIME TOTAL 
				//===========================================
				fwrite($handle, $salta1linea );
				fwrite($handle, comando_esc_b( '29;33;1;' ) );
				fwrite($handle, $derecha ); fwrite($handle, 'Monto Total :'.number_format($MontoTotal,0,",",".") ); fwrite($handle, $salta1linea ); 
				fwrite($handle, $tamanoletra );
				fwrite($handle, $apaganegrita );		

                
				//===========================================
				//   IMPRIME ORDEN DE COMPRA / OBSERVACION 
				//===========================================
				$oc_observacion=$lafila["comentario"];				
				if ( $oc_observacion<>'' ) {
					$indice_o=0;
					$largo_fila=0;
					$largo_o=mb_strlen( $oc_observacion );
					fwrite($handle, $salta1linea );
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'OC/OBSERVACION :' ); 
                    fwrite($handle, $apaganegrita ); 
                    fwrite($handle, $salta1linea );
							
                    $lineas_obs = explode(";", $oc_observacion);
					foreach ( $lineas_obs as $v ) {
						fwrite($handle, $izquierda );
						fwrite($handle, $v );
						fwrite($handle, $salta1linea );
					}
				}

				//===========================================
				//              IMPRIME CEDENTE 
				//===========================================
				fwrite($handle, $salta1linea ); 
				if ( $paginas==0 ) { 
					fwrite($handle, $izquierda ); fwrite($handle, 'Nombre:___________________________________' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'Rut:_________________ Fecha:______________' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'Recinto:__________________________________' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'Firma:____________________________________' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, comando_esc_b("29;33;0;") );
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'El acuse de recibo que se declara en este ' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'acto, de acuerdo a lo dispuesto en la     ' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'letra b) del Art. 4 y la letra c) del Art.' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, '5to de la Ley 19.983, acredita que la     ' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'entrega de mercaderia(s) o servicio(s)    ' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, 'prestado(s) ha(n) sido recibido(s).       ' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, comando_esc_b("29;33;0;") );
					fwrite($handle, $salta1linea );
				}	

                //===========================================
                //       LECTURA DE TED PARA CODIFICAR
                //===========================================
                $fp = fopen( $directorio_33.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'_TED.xml', "r" );
                $paracodificar = fread($fp, filesize( $directorio_33.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'_TED.xml' ) );
                $paracodificar = normalizarTexto($paracodificar);
                fclose($fp);
                                
                $desa=paramx($rutempresa, $locempresa,  'AMBIENTE', 'valor' );	
                if ( $desa==1 ) {
                    $NumResol=0;
                    $FchResol=paramx($rutempresa, $locempresa,  'FECHARESCERTIFICACION', 'valor' );
                } else {		
                    $NumResol=paramx($rutempresa, $locempresa,  'resolucion', 'valor' );			
                    $FchResol=paramx($rutempresa, $locempresa,  'FECHARESOLUCION', 'valor' );
                }

                //======================================
                //       IMPRIME CODIGO PDF417
                //======================================
                fwrite($handle, $reinicia );
                    
                $largo_codigo=mb_strlen( $paracodificar )+3;
            
                $pL=$largo_codigo%256;
                if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
                else { $pH=(int)($largo_codigo/256); }
                                
                $pdf417_ancho=paramx($rutempresa, $locempresa,  'pdf417_ancho', 'valor' );
                $pdf417_alto=paramx($rutempresa, $locempresa,  'pdf417_alto', 'valor' );
                                
                fwrite($handle, comando_esc_b("29;40;107;$pL;$pH;48;80;48;") );	//  Store the received data in the symbol storage area 
                fwrite($handle, $paracodificar );				
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;65;$pdf417_ancho;") );	//  Specify the number of columns,  When n=0, automatic processing is set 
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;66;3;") );		//  Specify the number of rows,  When n=0, automatic processing is set  
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;67;2;") );		//  Specify the width of module, Default: n = 3  
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;68;$pdf417_alto;") );		//  Specify the module height, Default: n = 3  
                fwrite($handle, comando_esc_b("29;40;107;4;0;48;69;48;48;") );	//  Specify the error correction level 
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;70;0;") );		//  Selecciona codigo pdf417, Default: m = 0, 0 Select the standard PDF417, 1 Select the simplified PDF417   
                fwrite($handle, comando_esc_b("29;40;107;3;0;48;81;48;") );		//  Print the symbol data in the symbol storage area 
                fwrite($handle, $centro ); fwrite($handle, 'Timbre Electronico SII' ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, 'Res. Numero '.$NumResol.' del '.$FchResol ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, 'Verifique este documento en:' ); fwrite($handle, $salta1linea ); 
                fwrite($handle, $centro ); fwrite($handle, 'www.FactureMas.cl' ); fwrite($handle, $salta1linea ); 

                fwrite($handle, $salta1linea );
                fwrite($handle, $salta1linea );
                fwrite($handle, $salta1linea );
                fwrite($handle, $reinicia );
                fwrite($handle, $corteparcial );
                $paginas=$paginas+1;

            }
			
			fclose($handle); 

			if (file_exists($archivo)) {
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . filesize($archivo));
				readfile($archivo);
				exit;
            }
		}	

		return(1);

	}
	
	function comando_esc_b( $parametro ) {
		$array_reinicia = explode(";",$parametro);	
		$i = mb_substr_count($parametro, ';','UTF-8'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}	
	
	function esp_derecha( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}
	
	function esp_izquierda( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
	}
		
	function normalizarTexto($cadena) {
		$cadena = str_replace(
			['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú', 'ñ', 'Ñ'],
			['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U', 'n', 'N'],
			$cadena
		);
		return $cadena;
	}

	function car_especial( $entrada ) {
		$entrada = str_replace( 'á', 'a', $entrada );
		$entrada = str_replace( 'é', 'e', $entrada );
		$entrada = str_replace( 'í', 'i', $entrada );
		$entrada = str_replace( 'ó', 'o', $entrada );
		$entrada = str_replace( "ú", 'u', $entrada );
		$entrada = str_replace( "Á", 'A', $entrada );
		$entrada = str_replace( "É", 'E', $entrada );
		$entrada = str_replace( "Í", 'I', $entrada );
		$entrada = str_replace( "Ó", 'O', $entrada );
		$entrada = str_replace( "Ú", 'U', $entrada );
		$entrada = str_replace( "Ñ", 'N', $entrada );
		$entrada = str_replace( "ñ", 'n', $entrada );
		$entrada = str_replace( "°", '', $entrada );
		return $entrada;
	}

    function limpiarRut($rut) {
		// Eliminar puntos y guion
		$rut = preg_replace('/[.\-]/', '', $rut);
		// Eliminar el último carácter (dígito verificador)
		return substr($rut, 0, -1);
	}

?>

