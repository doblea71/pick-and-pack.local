<?php

	include( "../conectar.php" ); 
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ean13.php");		
	
	$rut_cliente='';
	$Nombre_cliente='';
	$Direccion_cliente='';
	$NumDoc_cliente='';
	$FechaDoc_cliente='';
	$ObservDoc_cliente='';

	$fecha=date('Y-m-d');
	$fecha_hoy=date('Ymd');
	
//	$rs_comprobar=mysql_query("TRUNCATE TABLE clientes");
//	$rs_comprobar=mysql_query("TRUNCATE TABLE direcciones");
//	$rs_comprobar=mysql_query("TRUNCATE TABLE pedidos");
//	$rs_comprobar=mysql_query("TRUNCATE TABLE pedidolinea");
//	$rs_comprobar=mysql_query("TRUNCATE TABLE articulos");
//	$rs_comprobar=mysql_query("TRUNCATE TABLE stock_productos");
	
	$rs_max_cod_ped_dbf=mysql_query( "SELECT fecha FROM pedidos group by fecha Order by fecha DESC" );
	if ( mysql_num_rows($rs_max_cod_ped_dbf) > 0 ) {
		$maximo_dbf = mysql_result($rs_max_cod_ped_dbf,1,"fecha");		
		$maximo_dbf = date('Ymd',strtotime($maximo_dbf));
	} else {
   	    $maximo_dbf = $fecha_hoy;
	}

	echo 'fecha_inicio------> '. $maximo_dbf . "<BR>";
    echo "<BR>";
	
	//===============================================
	//     CABECERA DE GUIA DE PEDIDO
	//===============================================
	// open in read-only mode
	$cabecera_guia = dbase_open('KTA1.DBF', 2);
	dbase_pack($cabecera_guia);

	//===============================================
	//     DETALLE DE GUIA DE PEDIDO
	//===============================================
	// open in read y write mode
	$detalle_guia = dbase_open('DOCL1.DBF', 2);
	dbase_pack($detalle_guia);
	
	//===============================================
	//     CLIENTES
	//===============================================
	$dbclie = dbase_open('CLIENTES.DBF', 2);
	dbase_pack($dbclie);
  
 	//===============================================
	//     SE RRECORRE ARCHIVO DE GUIAS
	//===============================================
	if ($cabecera_guia) {
		$record_cabecera = dbase_numrecords($cabecera_guia);
		for ($i = 1; $i <= $record_cabecera; $i++) {

			$row = dbase_get_record_with_names($cabecera_guia, $i);
			
			$tipo_doc_dbf=$row['TIPODOC'];
			$fecha_doc_dbf=$row['FECDOC'];
			$NumDoc_cliente=$row['NUMDOC'];
			
			$fecha_doc_dbf = date('Ymd',strtotime($fecha_doc_dbf));

			//============================================================
			//     SI LA GUIA ES TIPO 1 Y MAYOR QUE LA ULTIMA SE LEE 
			//============================================================
			if ( $tipo_doc_dbf==1 and $fecha_doc_dbf>=$maximo_dbf and $fecha_doc_dbf<=$fecha_hoy ) {
				echo 'NUMDOC------> '.trim($row['NUMDOC']) . "<BR>";
				echo 'CODCLI------> '.trim($row['CODCLI']) . "<BR>";
				echo 'FECDOC------> '.trim($row['FECDOC']) . "<BR>";
				echo 'K_TOTAL-----> '.trim($row['K_TOTAL']) . "<BR>";
				echo 'OBSERVA-----> '.trim($row['OBSERVA']) . "<BR>";
				echo "<BR>";
				$NumDoc_cliente=trim($row['NUMDOC']);
				$FechaDoc_cliente=trim($row['FECDOC']);
				$ObservDoc_cliente=trim($row['OBSERVA']);
				$codigo_cliente=trim($row['CODCLI']);

				//============================================================
				//     SE OBTIENE LA INFORMACIÓN DEL CLIENTE DE LA GUIA 
				//============================================================
				$record_clie = dbase_numrecords($dbclie);
				for ($i_cli = 1; $i_cli <= $record_clie; $i_cli++) {
					$row_clie = dbase_get_record_with_names($dbclie, $i_cli);
					if ( $row_clie['CODCLI']==$codigo_cliente ) {
						echo 'CLIRUT-----> '.trim($row_clie['CLIRUT']) . "-" . trim($row_clie['CLIDV']) . "<BR>";
						echo 'CLINOM-----> '.trim($row_clie['CLINOM']) . "<BR>";
						echo 'CLIDIR-----> '.trim($row_clie['CLIDIR']) . "<BR>";
						echo 'CLIGIR-----> '.trim($row_clie['CLIGIR']) . "<BR>";
						echo 'CLICIU-----> '.trim($row_clie['CLICIU']) . "<BR>";
						echo 'EMAIL------> '.trim($row_clie['EMAIL']) . "<BR>";
						echo 'WEB--------> '.trim($row_clie['WEB']) . "<BR>";
						echo 'CLICOM-----> '.trim($row_clie['CLICOM']) . "<BR>";
						echo 'CLICONT----> '.trim($row_clie['CLICONT']) . "<BR>";
						
						$rut_cliente=trim($row_clie['CLIRUT']) . "-" . trim($row_clie['CLIDV']);
						$cli_nombre=trim($row_clie['CLINOM']);
						$cli_Direccion=trim($row_clie['CLIDIR']);
						$cli_Giro=trim($row_clie['CLIGIR']);
						$cli_CLITEL=trim($row_clie['CLITEL']);
						$cli_CLICIU=trim($row_clie['CLICIU']);
						$cli_EMAIL=trim($row_clie['EMAIL']);
						$cli_WEB=trim($row_clie['WEB']);
						$cli_CLICOM=trim($row_clie['CLICOM']);
						$cli_CLICONT=trim($row_clie['CLICONT']);
						
						if (trim($cli_CLICIU)=='') {
							if (trim($cli_CLICOM)<>'') {
								$cli_CLICIU=$cli_CLICOM;
							}
						}
						if (trim($cli_CLICOM)=='') {
							if (trim($cli_CLICIU)<>'') {
								$cli_CLICOM=$cli_CLICIU;
							}
						}
						
						//===========================================================
						//   SE BUSCA EL CLIENTE Y SE INGRESA AL MYSQL SI NO EXISTE
						//===========================================================
						$codigo_cli=buscar_cliente( "$rut_cliente", "$cli_nombre", "$cli_Direccion", "$cli_Giro", "$cli_CLITEL", "$cli_CLICIU", "$cli_EMAIL", "$cli_WEB", "$cli_CLICOM", "$cli_CLICONT" );
						
						//===================================================================================================
						//   SE INGRESA CABECERA DEL PEDIDO; SI EL PEDIDO EXISTE SE ELIMINA ANTES DE INGRESARLO NUEVAMENTE
						//===================================================================================================
						$codigo_pedido=ingresar_cabecera_pedido( "$rut_cliente", "$codigo_cli", "$fecha_doc_dbf", "$NumDoc_cliente" );
						
						//===========================================================
						//   SE OBTIENE EL DETALLE DE LA GUIA
						//===========================================================
						$baseimponible=0; $numlinea=1; $totalconiva=0;
						$record_detalle = dbase_numrecords($detalle_guia);
						for ($i_det = 1; $i_det <= $record_detalle; $i_det++) {
						
							$row_det = dbase_get_record_with_names($detalle_guia, $i_det);
							if ( $row_det['NUMDOC']==$NumDoc_cliente and $row_det['TIPODOC']==1 ) {
							
								$cod_prod=trim($row_det['CODPRO']);			
								$precio=trim($row_det['VENDIDO']);				
								$cantidad=trim($row_det['CANTDOC']);		

								// $precio_siniva = number_format( ( $precio * 100 ) / 119, 2, ".", "" );
								// $importe=$precio_siniva*$cantidad;
								// $importe_coniva=$precio*$cantidad;
								
								//======================================
								//               CON IVA
								//======================================
								$precio_siniva = $precio;
								$importe=$precio_siniva*$cantidad;
								$precio_coniva=($precio*(119/100));
								$importe_coniva=($precio*(119/100))*$cantidad;
								
								echo 'CODPRO-----> '.trim($row_det['CODPRO']) . "<BR>";				
								echo 'VENDIDO----> '.trim($row_det['VENDIDO']) . "<BR>";				
								echo 'CANTDOC----> '.trim($row_det['CANTDOC']) . "<BR>";		
								
								if ( rtrim($cod_prod)<>'' ) {
								
									//===========================================================
									//   CONSULTA SI EXISTE EL ARTICULO, SI NO EXISTE LO INGRESA
									//===========================================================
									$query_comp_articulo="SELECT * FROM articulos WHERE referencia='$cod_prod' AND borrado=0";
									$rs_comp_arciculo=mysql_query($query_comp_articulo);
									if (mysql_num_rows($rs_comp_arciculo) == 0 ) {
									
										$query_operacion = " INSERT INTO articulos ";
										$query_operacion.= " ( codarticulo, referencia,	descripcion_corta, observaciones, codfamilia, codsubfamilia , ";
										$query_operacion.= " codproveedor1, codproveedor2, codubicacion, stock, stock_minimo, aviso_minimo, fecha_alta, ";
										$query_operacion.= " codembalaje, unidades_caja, precio_compra, precio_almacen, precio_tienda, precio_iva,  ";
										$query_operacion.= " descripcion, datos_producto, imagen, codigobarras, codmonedaa, xllegar, fechallegada, precio_pvp, ";
										$query_operacion.= " precio_catalogo, precio_cataiva, subfamilia3 ) ";
										$query_operacion.= " VALUES ";
										$query_operacion.= " ('', '$cod_prod', '$cod_prod', '$cod_prod', '1', '0' , ";
										$query_operacion.= " '5', '0', '1', '500', '10', '0', '$fecha' , ";
										$query_operacion.= " '1', '1', '0', '$precio_coniva', '$precio_siniva', '$precio_siniva',  ";
										$query_operacion.= " '$cod_prod', '$cod_prod', 'nuevaimagen.jpg', '', '1', '0', '$fecha', '$precio_coniva', ";
										$query_operacion.= " '$precio_siniva', '$precio_coniva', '0' )";
										$rs_oper=mysql_query($query_operacion);

	//						precio_almacen=1000
	//						precio_tienda=840.34
	//						
	//						precio_pvp=2000
	//						precio_iva=1680.67
	//						
	//						recio_cataiva=3000
	//						precio_catalogo=2521.01
										
										$sel_max_cod_pro="SELECT max(codarticulo) as maximo_cod FROM articulos";
										$rs_max_cod_pro=mysql_query($sel_max_cod_pro);
										$codarticulo=mysql_result($rs_max_cod_pro,0,"maximo_cod");	
										cambia_stock( $codarticulo, 1, 'CAMBIA', 500 );
									
									} else {
									
										$codarticulo=mysql_result($rs_comp_arciculo,0,"codarticulo");	
									
									}			
									
									//===========================================================
									//   SE INGRESA EL DETALLE DEL PEDIDO
									//===========================================================
									$baseimponible = $baseimponible + $importe;				// Acumula el valor total sin IVA de productos NO excentos	
									$totalconiva = $totalconiva + $importe_coniva;			
									$sel_insertar = " INSERT INTO pedidolinea ";
									$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, pre_iva, importe_iva,cod_impto,por_impto,ret_impto) ";
									$sel_insertar.= " VALUES "; 
									$sel_insertar.= " ('$codigo_pedido','$numlinea','1','$codarticulo', '$cantidad', '$precio_siniva','$importe','0', '1', '', '$precio_coniva', $importe_coniva,'0','0','0')";
									$rs_insertar=mysql_query($sel_insertar);		
									
									//======================================
									//  CALCULAMOS EL NETO A PARTIR DEL
									//  TOTAL CON IVA
									//======================================
									$baseneto = ( $totalconiva * 100 ) / 119;
									$subtot = number_format( ( $totalconiva * 100 ) / 119, 0, "", "" );

									//======================================
									//  CALCULAMOS EL IVA
									//======================================
									$iva=19;
									$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		

									$sel_act="UPDATE pedidos SET totalfactura='$totalconiva', numfacturaimpresa='$NumDoc_cliente' WHERE codpedido='$codigo_pedido'";
									$rs_act=mysql_query($sel_act);

									$numlinea++;
								}
							}
						}
						Break;
					}	
				}
				echo "<BR>";
			}
		}
		
		//==================================================
		//  SE AGREGAN LAS DESCRIPCIONES DE LOS ARTICULOS
		//==================================================
		$descrip_articulo = dbase_open('PRODUCTO.DBF', 2);
		dbase_pack($descrip_articulo);
		$record_articulo = dbase_numrecords($descrip_articulo);
				
		$query_comp_articulo="SELECT * FROM articulos WHERE borrado=0 ";
		$rs_comp_arciculo=mysql_query($query_comp_articulo);
		if ( mysql_num_rows($rs_comp_arciculo) > 0 ) {
		
			$contador=0;
			$contador2=1;
			while ( $contador < mysql_num_rows($rs_comp_arciculo) ) {
			
				$referencia=mysql_result( $rs_comp_arciculo,$contador,"referencia" );
				$codarticulo=mysql_result( $rs_comp_arciculo,$contador,"codarticulo" );
				$descripcion=mysql_result( $rs_comp_arciculo,$contador,"descripcion" );

				if ( (trim($descripcion)=='') OR (trim($descripcion)==trim($referencia)) ) {
					for ($i = 1; $i <= $record_articulo; $i++) {
						$row = dbase_get_record_with_names($descrip_articulo, $i);
						$CODPRO=$row['CODPRO'];
						$NOMPRO=$row['NOMPRO'];		

						if ( trim($referencia)==trim($CODPRO) ) {
							$sel_act="UPDATE articulos SET descripcion='$NOMPRO', datos_producto='$NOMPRO', descripcion_corta='$NOMPRO' WHERE codarticulo='$codarticulo' ";
							$rs_act=mysql_query($sel_act);
							echo $contador2."---".$NOMPRO."<BR>";
							$contador2++;
							break;
						}
					}
				}
				
				$contador++;
			}
		}
		
		//==========================================================================
		//                      ACTUALIZA LOS CODIGOS DE BARRAS
		//==========================================================================		
		$consulta = " SELECT * from articulos where borrado=0 AND codigobarras='' ";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		while ($contador < mysql_num_rows($rs_tabla)) { 
		
			$codarticulo=mysql_result($rs_tabla,$contador,"codarticulo");
			$codigobarras=mysql_result($rs_tabla,$contador,"codigobarras");
			
			if ( $codigobarras=="" ) {
				$codigobarras=genera_ean13($codarticulo);			
				$agrega = " UPDATE articulos SET codigobarras='$codigobarras' ";
				$agrega.= " WHERE codarticulo='$codarticulo' and borrado=0 ";
				$rs_agrega=mysql_query($agrega);
			}	

			$contador++;
		}		
		
	}
	dbase_close($descrip_articulo);
	dbase_close($cabecera_guia);
	dbase_close($detalle_guia);
	dbase_close($dbclie);
	
	
	function ingresar_cabecera_pedido( $rut_cliente, $cod_cliente, $fecha_doc, $NumDoccli ) {
	
		$fecha=date('Y-m-d');
	
		$query_comprobar="SELECT * FROM pedidos WHERE numfacturaimpresa='$NumDoccli' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {

			$codpedido=mysql_result($rs_comprobar,0,"codpedido");

			$query_comprobar="DELETE FROM pedidolinea WHERE codpedido=$codpedido ";
			$rs_comprobar=mysql_query($query_comprobar);
			
			$query_comprobar="DELETE FROM pedidos WHERE codpedido=$codpedido ";
			$rs_comprobar=mysql_query($query_comprobar);
		}
	
		$query_operacion = " INSERT INTO pedidos ";
		$query_operacion.= " (codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, local, impresora)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$fecha_doc', '19', '$cod_cliente', '$coddireccion', '$codvendedor', '1', '0', 'FMAS', '0', '1', '' )";					
		$rs_ope=mysql_query($query_operacion);
		$codpedido=mysql_insert_id();

		return $codpedido;
	}
	
	function buscar_cliente( $rut_cliente, $cli_nombre, $cli_Direccion, $cli_Giro, $cli_CLITEL, $cli_CLICIU, $cli_EMAIL, $cli_WEB, $cli_CLICOM, $cli_CLICONT ) {
	
		$largo_rut=strlen($rut_cliente);
		$posicion=strpos($rut_cliente,"-");
		$dv_rut=substr($rut_cliente,$posicion+1);
		$cuerpo_rut=substr($rut_cliente,0,$posicion);
		$rut_conpuntos=number_format( $cuerpo_rut, 0 ,"," ,"." )."-".$dv_rut;
		
		$query_comprobar="SELECT * FROM clientes WHERE nif='$rut_conpuntos' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {

			$nombre=mysql_result($rs_comprobar,0,"nombre");
			$codcliente=mysql_result($rs_comprobar,0,"codcliente");
			$nif=mysql_result($rs_comprobar,0,"nif");
			
			echo " nombre ".$nombre;
			echo "<BR>";
			echo " rut_conpuntos ".$nif;
		
		} else {
		
			echo "<BR>";
			echo " Se agrega cliente ";
			echo "<BR>";
			echo " cli_EMAIL ".$cli_EMAIL;
			
			$query_operacion = " INSERT INTO clientes ";
			$query_operacion.= " (codcliente, nombre, nif, direccion, codprovincia, localidad, codentidad, cuentabancaria,";
			$query_operacion.= " codpostal, telefono, movil, email, web, borrado, codpais, codcategoria, codvendedor, ";
			$query_operacion.= " codtransporte, codformapago, contacto, notas, girocliente, dctoc, codtarifa )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$cli_nombre', '$rut_conpuntos', '$cli_Direccion', '$cli_CLICIU', '$cli_CLICOM', '1', '',";
			$query_operacion.= " '', '$cli_CLITEL', '$cli_CLITEL', '$cli_EMAIL', '$cli_WEB', '0', '1', '1', '14',";
			$query_operacion.= " '14', '1', '$cli_CLICONT', '', '$cli_Giro', '0', '0' )";					
			$rs_operacion=mysql_query($query_operacion);
			if ($rs_operacion) {
			
				$sel_maximo="SELECT max(codcliente) as maximo FROM clientes";
				$rs_maximo=mysql_query($sel_maximo);
				$codcliente=mysql_result($rs_maximo,0,"maximo");			
				
				//======================================
				//         SE GRABA LA DIRECION
				//======================================
				$query_operacion = " INSERT INTO direcciones ";
				$query_operacion.= " ( coddireccion, codcliente, direccion, dircodprovincia, ";
				$query_operacion.= "  dirtelefono, dirmovil, ";
				$query_operacion.= "  borrado, dircodpais, dirlocalidad, diremail, rut ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', '$codcliente', '$cli_Direccion', '$cli_CLICIU', ";
				$query_operacion.= "  '$cli_CLITEL', '$cli_CLITEL', ";
				$query_operacion.= "  0, 1, '$cli_CLICOM', '$cli_EMAIL', '$rut_conpuntos' )";	
				$rs_operacion=mysql_query($query_operacion);					
			
			}	
		
		}
		echo "<BR>";
		echo " codcliente ".$codcliente;
		echo "<BR>";
		echo "=======================================================<BR>";
		return $codcliente;
	}
	
	/*
	// abrir en modo lectura-escritura
$db = dbase_open('/tmp/test.dbf', 2);

if ($db) {
  // obtiene la fila antigua
  $fila = dbase_get_record_with_names($db, 1);
  
  // eliminar la entrada 'deleted'
  unset($fila['deleted']);
  
  // Actualizar el campo de fecga con la fecha actual
  $fila['date'] = date('Ymd');
  
  // Reemplazar el registro
  dbase_replace_record($db, $fila, 1);
  dbase_close($db);
  
  dbase_add_record() - Añade un registro a una base de datos
dbase_delete_record() - Borra un registro de una base de datos

Make sure you opened the database for WRITE!
dbase_open( "yourfile.dbf", 2)
	
	*/
	
	
	
?>