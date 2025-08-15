<?php
	function imprime_guia_esc( $numero_factura ) {

		header('Content-type: text/html; charset=utf-8');
		include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

		$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

		$tipo_dte=52;

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
        $nombreusuario = $_SESSION['datos_sesion']['nombreusuario'];	
		
		$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
		$rut_cli = substr($rut_cli, 0, -1);		

		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }
	
		$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
		$directorio_52  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/52/"; 

// file_put_contents( 'Log_guia_esc.txt', 'rutempresa : '.$rutempresa."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'locempresa : '.$locempresa."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'rut_cli : '.$rut_cli."\n", FILE_APPEND);

		$reinicia = comando_esc_b(paramx( $rutempresa, $locempresa,   'reinicia', 'valor' ));
		$salta1linea = comando_esc_b(paramx( $rutempresa, $locempresa,   'salta1linea', 'valor' ));
		$negrita = comando_esc_b(paramx( $rutempresa, $locempresa,   'negrita', 'valor' ));
		$izquierda = comando_esc_b(paramx( $rutempresa, $locempresa,   'izquierda', 'valor' ));
		$centro = comando_esc_b(paramx( $rutempresa, $locempresa,   'centro', 'valor' ));
		$derecha = comando_esc_b(paramx( $rutempresa, $locempresa,   'derecha', 'valor' ));
		$saltanlineas = comando_esc_b(paramx( $rutempresa, $locempresa,   'saltanlineas', 'valor' ));
		$codigo1 = comando_esc_b(paramx( $rutempresa, $locempresa,   'codigo1', 'valor' ));
		$codigo2 = comando_esc_b(paramx( $rutempresa, $locempresa,   'codigo2', 'valor' ));
		$codigo3 = comando_esc_b(paramx( $rutempresa, $locempresa,   'codigo3', 'valor' ));
		$corteparcial = comando_esc_b(paramx( $rutempresa, $locempresa,   'corteparcial', 'valor' ));
		$apaganegrita = comando_esc_b(paramx( $rutempresa, $locempresa,   'apaganegrita', 'valor' ));
		$altocodigobarras = comando_esc_b(paramx( $rutempresa, $locempresa,   'altocodigobarras', 'valor' ));
		$anchocodigobarras = comando_esc_b(paramx( $rutempresa, $locempresa,   'anchocodigobarras', 'valor' ));
		$tamanoletra = comando_esc_b(paramx( $rutempresa, $locempresa,   'tamanoletra', 'valor' ));

// file_put_contents( 'Log_guia_esc.txt', 'tamanoletra : '.$tamanoletra."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'numero_factura : '.$numero_factura."\n", FILE_APPEND);

		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
		if ( $numero_factura > 0 ) {
            // Consulta preparada para mayor seguridad
            $consulta = "SELECT *, g.codvendedor as codven 
                        FROM guias_$rut_cli as g, clientes_$rut_cli as c
                        WHERE g.borrado=0 
                        AND g.numdocimpreso=? 
                        AND g.codcliente=c.codcliente";
            $stmt = $conn->prepare($consulta);
            if ($stmt === false) {
                die("Error al preparar la consulta: " . $conn->error);
            }

// file_put_contents( 'Log_guia_esc.txt', 'consulta : '.$consulta."\n", FILE_APPEND);

            // Vincular parámetro y ejecutar
            $stmt->bind_param("i", $numero_factura);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($resultado === false) {
                die("Error al obtener resultados: " . $stmt->error);
            }
            $lafila = $resultado->fetch_assoc();
            $tipodte = $lafila["tipodte"];

// file_put_contents( 'Log_guia_esc.txt', 'tipodte : '.$tipodte."\n", FILE_APPEND);

		}
		
		if ($resultado && $resultado->num_rows > 0) {

			$codvendedor=$lafila["codven"];

// file_put_contents( 'Log_guia_esc.txt', 'codvendedor : '.$codvendedor."\n", FILE_APPEND);

            if ($codvendedor != 0) {
                $query_vendedor = "SELECT nombre FROM vendedores WHERE codvendedor = ?";
                $stmt_vendedor = $conn->prepare($query_vendedor);
                if ($stmt_vendedor) {
                    $stmt_vendedor->bind_param("i", $codvendedor);
                    $stmt_vendedor->execute();
                    $res_vendedor = $stmt_vendedor->get_result();
                    if ($res_vendedor && $res_vendedor->num_rows > 0) {
                        $fila_vendedor = $res_vendedor->fetch_assoc();
                        $nombrevendedor = $fila_vendedor["nombre"];
                    } else {
                        $nombrevendedor = "Sin determinar";
                    }
                    $stmt_vendedor->close();
                } else {
                    $nombrevendedor = "Error en consulta";
                }
            } else {
                $nombrevendedor = "Sin determinar";
            }

// file_put_contents( 'Log_guia_esc.txt', 'nombrevendedor : '.$nombrevendedor."\n", FILE_APPEND);

			$numerofactura=$lafila["numdocimpreso"];	
			$boleta=$lafila["boleta"];	
			$fechapdf = $lafila["fecha"];

//			$fecha = implota($lafila["fecha"]);
			$fecha = $lafila["fecha"];
			$dia1=substr($fecha,0,2);
			$mes1=substr($fecha,3,2);
//			$mes1=mes($mes1);
			$ano1=substr($fecha,6,4);			
//			$tamanoletra=paramx( $rutempresa, $locempresa,   'letrafactura', 'valor' );
//			if ( $tamanoletra=='' ) {
//				$tamanoletra=9;			
//			}

			//====================================================
			//           BUSCA DETALLE DE LA GUIA
			//====================================================
            $cod_doc = $lafila["coddoc"] ?? 0;

// file_put_contents( 'Log_guia_esc.txt', 'cod_doc : '.$cod_doc."\n", FILE_APPEND);

            $stmt = $conn->prepare("SELECT * FROM guias_linea_$rut_cli WHERE coddoc = ? ORDER BY numlinea");
            $stmt->bind_param("i", $cod_doc);
            $stmt->execute();
            $num_productos = $stmt->get_result()->num_rows;

// file_put_contents( 'Log_guia_esc.txt', 'num_productos : '.$num_productos."\n", FILE_APPEND);

			//====================================================
			//    VALIDA SI HAY REFERENCIAS A OTROS DOCUMENTOS
			//====================================================
            $codguia = $lafila["guia"] ?? 0;
            if ($codguia > 0) {
                $filas_adicionales = ($conn->query("SELECT * FROM guias_$rut_cli WHERE numdocimpreso=$codguia AND borrado=0")->num_rows > 0) ? 15 : 0;
            }

// file_put_contents( 'Log_guia_esc.txt', 'filas_adicionales : '.$filas_adicionales."\n", FILE_APPEND);


			$razon_emp=paramx( $rutempresa, $locempresa,   'RAZONS_PDF', 'valor' );			
			$razon2_emp=paramx( $rutempresa, $locempresa,   'RAZONS_PDF2', 'valor' );			
			$giro_emp=paramx( $rutempresa, $locempresa,   'GIROE_PDF', 'valor' );			
			$giro2_emp=paramx( $rutempresa, $locempresa,   'GIROE_PDF2', 'valor' );				
			$direc_emp=paramx( $rutempresa, $locempresa,   'DIRECCION', 'valor' );			
			$ciudad_emp=paramx( $rutempresa, $locempresa,   'CIUDADORIGEN', 'valor' );			
			$comuna_emp=paramx( $rutempresa, $locempresa,   'COMUNAORIGEN', 'valor' );			
			$fonos_emp=paramx( $rutempresa, $locempresa,   'TELEFONOS', 'valor' );			
			$web_emp=paramx( $rutempresa, $locempresa,   'WEB', 'valor' );			
			$rut_emp=paramx( $rutempresa, $locempresa,   'RUT_PDF', 'valor' );			
			$dvrut_emp=paramx( $rutempresa, $locempresa,   'DVRUT', 'valor' );			
			$nombresucsii_emp=paramx( $rutempresa, $locempresa,   'NOMBRE_SUCSII', 'valor' );					

   			$archivo = $directorio_52.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'.txt';
			$numcopias=0;
			$copias=1;
			
			$handle = fopen( $archivo, "w" );		
			fwrite($handle, $reinicia );

// file_put_contents( 'Log_guia_esc.txt', 'archivo : '.$archivo."\n", FILE_APPEND);
			
			fwrite($handle, comando_esc_b("27;82;12;") );
			while( $numcopias<$copias ) { 

				$paginas=0;
				while( $paginas<2 ) { 
					fwrite($handle, $centro ); fwrite($handle, '==========================================' );
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $tamanoletra );
					fwrite($handle, comando_esc_b("29;33;16;") );
					fwrite($handle, $negrita );
					if ( $tipodte==52 ) {					
						fwrite($handle, $centro ); fwrite($handle, 'R.U.T.: '.$rut_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, 'GUIA DE DESPACHO' ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, 'Numero '.$numerofactura ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
					}
					fwrite($handle, $centro ); fwrite($handle, $nombresucsii_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, comando_esc_b("29;33;0;") );
					fwrite($handle, $centro ); fwrite($handle, '==========================================' );
					fwrite($handle, $salta1linea ); 

					//==========================================================
					//                       IMPRIMIR EMISOR
					//==========================================================
					fwrite($handle, $tamanoletra );
					fwrite($handle, $centro ); fwrite($handle, $razon_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, $razon2_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, $giro_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, $giro2_emp ); fwrite($handle, $salta1linea ); 
					$casamatriz_termica=paramx( $rutempresa, $locempresa,   'casamatriz_termica', 'valor' );	
					fwrite($handle, $centro ); fwrite($handle, $casamatriz_termica.$direc_emp.', '.$comuna_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, 'FONO :'.$fonos_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, $web_emp ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $salta1linea ); 
					
                    $codcliente = $lafila["codcliente"] ?? 0;
                    $coddireccion = $lafila["coddir"] ?? 0;
                    $stmt = $conn->prepare("SELECT direccion, dircodprovincia, dircodpostal, dirlocalidad, dirtelefono, dirmovil 
                                            FROM direcciones_$rut_cli 
                                            WHERE codcliente=? AND coddireccion=?");

// file_put_contents( 'Log_guia_esc.txt', 'codcliente : '.$codcliente."\n", FILE_APPEND);

                    $stmt->bind_param("ii", $codcliente, $coddireccion);
                    $stmt->execute();
                    $rs_dir = $stmt->get_result();
                    if ($rs_dir && $rs_dir->num_rows > 0) {
                        $row = $rs_dir->fetch_assoc();
                        $direccion = mb_substr(strtoupper($row['direccion'] ?? ''), 0, 69, 'UTF-8');
                        $provincia = mb_substr(strtoupper($row['dircodprovincia'] ?? ''), 0, 29, 'UTF-8');
                        $dircodpostal = $row['dircodpostal'] ?? '';
                        $dirlocalidad = mb_substr(strtoupper($row['dirlocalidad'] ?? ''), 0, 29, 'UTF-8');
                        $dirtelefono = $row['dirtelefono'] ?? '';
                        $dirmovil = $row['dirmovil'] ?? '';
                    } else {
                        $direccion = $provincia = $dircodpostal = 
                        $dirlocalidad = $dirtelefono = $dirmovil = "SinDireccion";
                    }

					//===========================================
					//      IMPRIME FECHA
					//===========================================	
					fwrite($handle, $centro ); fwrite($handle, strtoupper($ciudad_emp).', '.$dia1.' de '.$mes1.' de '.$ano1 ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $apaganegrita );

					//===========================================
					//      IMPRIME NOMBRE DEL CLIENTE
					//===========================================	
					$nom_cliente=car_especial(strtoupper($lafila["nombre"]));
					fwrite($handle, $izquierda ); fwrite($handle, $negrita );fwrite($handle, 'Senor(es)' ); fwrite($handle, $apaganegrita );
					if ( mb_strlen($nom_cliente,'UTF-8')>30 ) {
						$parte1=mb_substr($nom_cliente,0,29,'UTF-8');
						$parte2=mb_substr($nom_cliente,29,'UTF-8');
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte1 ) ) ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte2 ) ) ); fwrite($handle, $salta1linea ); 
					} else {
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $nom_cliente ) ) ); fwrite($handle, $salta1linea ); 
					}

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

					//======================================
					//   	IMPRIME GIRO CLIENTE
					//======================================	
					$girocliente=car_especial($lafila["girocliente"]);	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Giro' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girocliente,0,55,'UTF-8')) ) ) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME TELEFONO
					//===========================================	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Fono' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.car_especial($dirtelefono) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME RUT
					//===========================================	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'RUT' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.$lafila["nif"] ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME COMUNA
					//===========================================	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Comuna' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($dirlocalidad)) ) ) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME CIUDAD
					//===========================================	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Ciudad' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($provincia)) ) ) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME CONTACTO
					//===========================================	
					$contacto=$lafila["contactof"];
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Contacto' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($contacto) ) ) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME VENDEDOR
					//===========================================	
					fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Vendedor' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($nombrevendedor) ) ) ); fwrite($handle, $salta1linea ); 

					//===========================================
					//      IMPRIME CONDICIONES DE PAGO
					//===========================================	
                    $codfpago = $lafila["codformapago"] ?? 0;
                    $stmt = $conn->prepare("SELECT * FROM formapago WHERE codformapago=?");
                    $stmt->bind_param("i", $codfpago);
                    $stmt->execute();
                    $row_fp = $stmt->get_result()->fetch_assoc() ?: [];
					$formapago = $row_fp["nombrefp"];

// file_put_contents( 'Log_guia_esc.txt', 'codfpago : '.$codfpago."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'nombrefp : '.$formapago."\n", FILE_APPEND);

                    fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Condiciones de venta' ); fwrite($handle, $apaganegrita );
					fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($formapago) ) ) ); fwrite($handle, $salta1linea ); 

					//====================================================
					//           RECUPERA DETALLE DE LA FACTURA
					//====================================================
                    $stmt = $conn->prepare("SELECT * FROM guias_linea_$rut_cli WHERE coddoc=? ORDER BY numlinea");
                    $stmt->bind_param("i", $lafila["coddoc"]);
                    $stmt->execute();
                    $resultado2 = $stmt->get_result();

                    // Initialize variables
                    $contador = $importe = $totpreciosconiva = $totsubtotal = $totiva = $totimpto_ben = $subtot_excento = $subtot_noexcento = $tot_impto = 0;
                    $ivai = $lafila["iva"] ?? 0;			

					//===========================================
					//      ENCABEZADOS DE DETALLE
					//===========================================	
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $negrita );
					fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT      UNIDAD         VALOR" ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, '==========================================' ); fwrite($handle, $salta1linea );
					fwrite($handle, $apaganegrita );

					while ($row = $resultado2->fetch_assoc()) {

                        $codarticulo = $row["codigo"];
                        $codfamilia = $row["codfamilia"];

                        // Consulta preparada para obtener datos del artículo
//                      $stmt_art = $conn->prepare("SELECT descripcion, referencia, impuesto, excento 
//                                                FROM $tab_articulos 
//                                                WHERE codarticulo = ?");
//                        $stmt_art->bind_param("i", $codarticulo);
//                        $stmt_art->execute();
//                        $rs_articulos = $stmt_art->get_result();

						$sql = "SELECT descripcion, referencia, impuesto, excento 
								FROM $tab_articulos 
								WHERE codarticulo = $codarticulo";
						$rs_articulos = $conn->query($sql);

// file_put_contents( 'Log_guia_esc.txt', 'tab_articulos : '.$tab_articulos."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'sql : '.$sql."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'codarticulo : '.$codarticulo."\n", FILE_APPEND);

                        if ( $rs_articulos && $rs_articulos->num_rows > 0 ) {
                            $art = $rs_articulos->fetch_assoc();
                            $acotado = mb_substr($art['descripcion'] ?? '', 0, 45, 'UTF-8');
                            $referencia = $art['referencia'] ?? '';
                            $imptobencina = $art['impuesto'] ?? 0;
                            $excento = $art['excento'] ?? 0;
						} else {
							$acotado = "No existe producto";
							$referencia = "Codigo";
							$imptobencina = 0;	
						}

// file_put_contents( 'Log_guia_esc.txt', 'referencia : '.$referencia."\n", FILE_APPEND);

                        $precio = $row['precio'] ?? 0;
                        $importe = $row['importe'] ?? 0;
                        $cantidad = $row['cantidad'] ?? 0;
                        $cod_impto = $row['cod_impto'] ?? 0;
                        $por_impto = $row['por_impto'] ?? 0;
                        $ret_impto = $row['ret_impto'] ?? 0;
						$refemayuscula=strtoupper($referencia);

                        //===========================================
						//  IMPRIME DESCRIPCION
						//===========================================	
						if ( $refemayuscula<>'GLOSA' ) {
							$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(mb_substr($acotado,0,40,'UTF-8')) ) );
							fwrite($handle, $izquierda ); fwrite($handle, car_especial($descri) ); 
						} else {	
							$acotado=$row['glosa'];
							$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(mb_substr($acotado,0,400,'UTF-8')) ) );
							fwrite($handle, $izquierda ); fwrite($handle, car_especial($descri) ); 
						}	

						//========================================================================
						// CALCULA EL MONTO DEL DESCUENTO DEL PRODUCTO A PARTIR DEL %
						//========================================================================
						$dcto_prod=$row['dcto'];
						$monto_dcto = number_format( $cantidad * $precio * ( $dcto_prod/100 ),0,"","");

						//========================================================================
						// ACUMULA TOTAL EXCENTO O NETO CON DESCUENTO
						//========================================================================
						if ( $excento==1 ) {
							$subtot_excento = $subtot_excento + ( $cantidad * $precio ) - $monto_dcto;	
						} else {
							$subtot_noexcento = $subtot_noexcento + ( $cantidad * $precio ) - $monto_dcto;	
						}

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
						fwrite($handle, $salta1linea );
						$refe_com=car_especial(mb_substr($refemayuscula,0,11,'UTF-8'));
						$largdatao=mb_strlen( $refe_com,'UTF-8' );
						$blancos='                              ';
						$blancos_com=mb_substr($blancos,0,12-$largdatao,'UTF-8');
						if ( $refemayuscula<>'GLOSA' AND $refemayuscula<>'glosa' ) {
							fwrite($handle, $izquierda ); fwrite($handle, $refe_com ); 
							fwrite($handle, $blancos_com ); 
						} else {
							fwrite($handle, $izquierda ); fwrite($handle, '' ); 
						}

						//===========================================
						//  IMPRIME CANTIDAD
						//===========================================	
						$cant_item=$row['cantidad'];
						$cant_item=number_format($cant_item,3,".",",");
						$largdatao=mb_strlen( $cant_item,'UTF-8' );
						$blancos_com=mb_substr($blancos,0,10-$largdatao,'UTF-8');
						if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
							$cant_item=$row['cantidad'];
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
						if ( $row['dcto']==0 ) {
							fwrite($handle, $izquierda ); fwrite($handle, '' ); 
						} else { 
							fwrite($handle, $izquierda ); fwrite($handle, $row['dcto'] . ' %' );  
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

// file_put_contents( 'Log_guia_esc.txt', 'contador : '.$contador."\n", FILE_APPEND);

					}

					//========================================================================
					//     CALCULAMOS EL PRECIO CON IVA A PARTIR DEL NETO MAS IMPTOS
					//========================================================================
					$totiva = ( $subtot_noexcento * 119 / 100 ) + $tot_impto;

					//========================================================================
					//     CALCULAMOS % DE DESCUENTO GLOBAL RESPECTO TOTAL NETO
					//========================================================================
					$dcto=$lafila["descuentototal"];

// file_put_contents( 'Log_guia_esc.txt', 'dcto : '.$dcto."\n", FILE_APPEND);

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
					$ancho_tot=$ancho_codigo+$ancho_cant+$ancho_precio+$ancho_dcto;
					$ancho_totales=$ancho_total;

                    //===========================================
					//            IMPRIME SUB TOTAL
					//===========================================
					if ( $dcto>0 ) {
						fwrite($handle, $salta1linea );
						fwrite($handle, $derecha ); fwrite($handle, 'Sub Total :'.number_format($subtot_noexcento,0,",",".") ); fwrite($handle, $salta1linea ); 
					} else {
						fwrite($handle, $salta1linea ); 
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
					//        IMPRIME MONTO EXCENTO SI > 0
					//===========================================
					if ( $subtot_excento>0 ) {
						fwrite($handle, $derecha ); fwrite($handle, 'Monto Excento :'.number_format($subtot_excento,0,",",".") ); fwrite($handle, $salta1linea ); 
					}			

					//===========================================
					//        IMPRIME IMPUESTOS SI > 0
					//===========================================
					if ( $tot_impto>0 ) {
						fwrite($handle, $derecha ); fwrite($handle, 'Otros Imptos :'.number_format($tot_impto,0,",",".") ); fwrite($handle, $salta1linea ); 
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
					fwrite($handle, $derecha ); fwrite($handle, 'Monto Total :'.number_format($MontoTotal,0,",",".") ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $apaganegrita );

					//===========================================
					//   IMPRIME ORDEN DE COMPRA / OBSERVACION 
					//===========================================
					$oc_observacion=$lafila["observacion"];				

// file_put_contents( 'Log_guia_esc.txt', 'oc_observacion : '.$oc_observacion."\n", FILE_APPEND);

					if ( $oc_observacion<>'' ) {
						$indice_o=0;
						$largo_fila=0;
						$largo_o=mb_strlen( $oc_observacion );
						fwrite($handle, $salta1linea );
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'NOTA :' ); fwrite($handle, $apaganegrita ); fwrite($handle, $salta1linea );
						fwrite($handle, $izquierda );
						while ( $indice_o < $largo_o ) {
							fwrite($handle, utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($oc_observacion[$indice_o]) ) ) ); 
							if ( $largo_fila==41 ) {
								fwrite($handle, $salta1linea );
								fwrite($handle, $izquierda );							
								$largo_fila=0;
							}	
							$indice_o++;
							$largo_fila++;
						}
						fwrite($handle, $salta1linea ); 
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
					}	

// file_put_contents( 'Log_guia_esc.txt', 'directorio_52 : '.$directorio_52."\n", FILE_APPEND);
// file_put_contents( 'Log_guia_esc.txt', 'fechapdf : '.$fechapdf."\n", FILE_APPEND);

					//===========================================
					//       LECTURA DE TED PARA CODIFICAR
					//===========================================
                    $fp = fopen( $directorio_52.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'_TED.xml', "r" );
                    $paracodificar = fread($fp, filesize( $directorio_52.'DTE_'.$tipo_dte.'_'.$numero_factura.'_'.$fechapdf.'_TED.xml' ) );
                    $paracodificar = normalizarTexto($paracodificar);
                    fclose($fp);

					$desa=paramx( $rutempresa, $locempresa,   'AMBIENTE', 'valor' );	
					if ( $desa==1 ) {
						$NumResol=0;
						$FchResol=paramx( $rutempresa, $locempresa,   'FECHARESCERTIFICACION', 'valor' );
					} else {		
						$NumResol=paramx( $rutempresa, $locempresa,   'resolucion', 'valor' );			
						$FchResol=paramx( $rutempresa, $locempresa,   'FECHARESOLUCION', 'valor' );
					}

// file_put_contents( 'Log_guia_esc.txt', 'desa : '.$desa."\n", FILE_APPEND);

// file_put_contents( 'Log_guia_esc.txt', 'paracodificar : '.$paracodificar."\n", FILE_APPEND);

					//======================================
					//       IMPRIME CODIGO PDF417
					//======================================
					fwrite($handle, $reinicia );
                    
					$largo_codigo=mb_strlen( $paracodificar )+3;
					$pL=$largo_codigo%256;

                    if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
					else { $pH=(int)($largo_codigo/256); }

					$pdf417_ancho=paramx( $rutempresa, $locempresa,   'pdf417_ancho', 'valor' );
					$pdf417_alto=paramx( $rutempresa, $locempresa,   'pdf417_alto', 'valor' );

					fwrite($handle, comando_esc_b("29;40;107;$pL;$pH;48;80;48;") );	//  Store the received data in the symbol storage area 
					fwrite($handle, $paracodificar );				
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;65;$pdf417_ancho;") );	//  Specify the number of columns,  When n=0, automatic processing is set 
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;66;3;") );		//  Specify the number of rows,  When n=0, automatic processing is set  
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;67;2;") );		//  Specify the width of module, Default: n = 3  
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;68;$pdf417_alto;") );		//  Specify the module height, Default: n = 3  
					fwrite($handle, comando_esc_b("29;40;107;4;0;48;69;48;48;") );	//  Specify the error correction level 
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;70;0;") );		//  Selecciona codigo pdf417, Default: m = 0, 0 Select the standard PDF417, 1 Select the simplified PDF417   
					fwrite($handle, comando_esc_b("29;40;107;3;0;48;81;48;") );		//  Print the symbol data in the symbol storage area 
					fwrite($handle, $salta1linea );
					fwrite($handle, $centro ); fwrite($handle, 'Timbre Electronico SII' ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, 'Res. Numero '.$NumResol.' del '.$FchResol ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $centro ); fwrite($handle, 'Verifique este documento en: www.sii.cl' ); fwrite($handle, $salta1linea ); 
					if ( $paginas==0 ) { 
						fwrite($handle, $centro ); fwrite($handle, 'CEDIBLE CON SU FACTURA' ); fwrite($handle, $salta1linea ); 
					}

                    $paginas=$paginas+1;
					if ( $paginas==1 ) {
						fwrite($handle, $salta1linea );
						fwrite($handle, $salta1linea );
						fwrite($handle, $salta1linea );
						fwrite($handle, $salta1linea );
						fwrite($handle, $reinicia );
						fwrite($handle, $corteparcial );
					}
				}

				$numcopias=$numcopias+1;
				fwrite($handle, $salta1linea );
				fwrite($handle, $salta1linea );
				fwrite($handle, $salta1linea );
				fwrite($handle, $salta1linea );
				fwrite($handle, $reinicia );
				fwrite($handle, $corteparcial );
			}
			fclose($handle); 

// file_put_contents( 'Log_guia_esc.txt', 'archivo : '.$archivo."\n", FILE_APPEND);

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

	function esp_der( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}

	function esp_izq( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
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

	function normalizarTexto($cadena) {
		$cadena = str_replace(
			['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú', 'ñ', 'Ñ'],
			['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U', 'n', 'N'],
			$cadena
		);
		return $cadena;
	}

?>
