<?php 

	function guarda_boleta_rapida ( $numero_boleta, $detalleventa, $totalventa, $impresora ) {

		header('Content-type: text/html; charset=utf-8');
		date_default_timezone_set('America/Santiago');
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	
		
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}
		
		$formapago=1;
		$fecha=date("Y-m-d");
		$iva=19;
		$codcliente=1;
		$coddireccion=1;
		$codvendedor=1;
		$observacion='Boleta electronica';
		$mondesc=0;
		$cuotas=1;
		$local=1;
		$codfacturatmp=0;
		$contacto='Vendedor';
		$comentario='BOLETARAPIDA';			
		
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];		
		$idusuario = $_SESSION['datos_sesion']['idusuario'];
		
		$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
		$rut_cli = substr($rut_cli, 0, -1);
		
		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

		$query_operacion = " INSERT INTO facturas_$rut_cli ";
		$query_operacion.= " (codfactura, rut_emi, loc_emi, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$rutempresa', $locempresa, '$formapago', '$fecha', '$iva', '$codcliente', '$coddireccion', $codvendedor, '0', '0', '$observacion', $mondesc, '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario' )";					
		$rs_operacion = $mysqli->query($query_operacion);
		$codfactura=$mysqli->insert_id;

		if ( $numero_boleta>0 ) {
		
			$numlinea=1;
			$codfamilia=1;
			$cantidad=1;
			$precio=$totalventa;
			$importe=$totalventa;
			$dcto=0;
			$bodega=1;
			$pre_iva=$totalventa;
			$importe_iva=$totalventa;
			$glosa=$detalleventa;
			$cod_impto=0;
			$por_impto=0;
			$ret_impto=0;

			$totalneto = ( $totalventa * 100 ) / 119;
			$totaliva  = ( $totalneto * 19/100 );

			//===================================================
			//     El PRODUCTO GLOSA DEBE EXISTIR EN EL SISTEMA
			//===================================================
			$sel_act=" SELECT * FROM $tab_articulos WHERE upper(referencia)='GLOSA' ";
			
			$rs_act=$mysqli->query($sel_act);
			if ( $rs_act->num_rows > 0 ) {
				$lafila = $rs_act->fetch_assoc();
				$codarticulo = $lafila["codarticulo"];
			} else {
				?><script>
					alert( "No existe producto GLOSA..." );
				</script><?php			
			}	
			
			//===================================================
			//     El CLIENTE NUMERO 1 ES LA MISMA EMPRESA
			//===================================================
			$nombre_cli = '';
			$rut_cliente = '9999999-9';
			$sel_act="SELECT * FROM clientes_$rut_cli WHERE codcliente=1 ";
			$rs_act=$mysqli->query($sel_act);
			if ( $rs_act->num_rows > 0 ) {
				$lafila = $rs_act->fetch_assoc();
				$nombre_cli = $lafila["nombre"];
				$rut_cliente = $lafila["nif"];
			} else {
				?><script>
					alert( "No existe cliente codigo 1 ..." );
				</script><?php			
			}	

			$sel_insertar =" INSERT INTO factulinea_$rut_cli ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa,cod_impto,por_impto,ret_impto) ";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codarticulo','$cantidad','$precio','$importe','$dcto', $bodega, '$pre_iva', $importe_iva, '$glosa',$cod_impto,$por_impto,$ret_impto)";
			$rs_insertar=$mysqli->query($sel_insertar);
			
			$sel_act="UPDATE facturas_$rut_cli SET totalfactura=$totalventa, descuentototal=0, tipodte=39, observacion='boleta', boleta=$numero_boleta, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
			$rs_act=$mysqli->query($sel_act);

			//==========================================================================
			//====  GUARDA EL PAGO  ====================================================
			//==========================================================================

			$datosPago = [
				'codloc' => $locempresa,
				'codforp' => $formapago,
				'totciva' => $totalventa,
				'tipodoc' => 39,
				'numdoc' => $numero_boleta,
				'rutdoc' => $rut_cliente,
				'rznsoc' => $nombre_cli,
				'coduser' => $idusuario,
				'ambiente' => 0
			];

			$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
			$rut_cli = substr($rut_cli, 0, -1);

			registrarPago( $datosPago, $mysqli, $rut_cli );

			//==========================================================================
			//====  FIN GUARDA EL PAGO  ================================================
			//==========================================================================

			return( 1 );

		} else {
		
			return( -1 );
			
		}	

	}

	function registrarPago( $datos, $conexion, $rut_cli ) {
		// Validar conexión a BD
		if (!$conexion) {
			return false;
		}

		// Definir campos esperados
		$campos = [
			'fecha' => 'NOW()',  // Valor por defecto si no se especifica
			'codloc', 'codforp', 'totciva', 'tipodoc', 
			'numdoc', 'rutdoc', 'rznsoc', 'coduser', 'ambiente'
		];

		// Preparar datos para la consulta
		$columnas = [];
		$valores = [];
		
		foreach ($campos as $campo => $valorDefecto) {
			if (is_numeric($campo)) { // Para campos sin valor por defecto
				$campo = $valorDefecto;
				$valorDefecto = null;
			}
			
			if (isset($datos[$campo])) {
				$columnas[] = $campo;
				$valores[] = "'" . mysqli_real_escape_string($conexion, $datos[$campo]) . "'";
			} elseif ($valorDefecto !== null) {
				$columnas[] = $campo;
				$valores[] = $valorDefecto;
			}
		}
		$sql = "INSERT INTO caja_$rut_cli (" . implode(', ', $columnas) . ") 
				VALUES (" . implode(', ', $valores) . ")";
		return mysqli_query($conexion, $sql);
		
	}

?>