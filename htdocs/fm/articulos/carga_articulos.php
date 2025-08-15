<?php
	header('Content-Type: text/html; charset=UTF-8');
	define( '_JEXEC', 1 );
	define('JPATH_BASE', 'C:\xampplite\htdocs' );
	define( 'DS', '\\' );
	require_once ( 'C:\xampplite\htdocs\includes\defines.php' );
	require_once ( 'C:\xampplite\htdocs\includes\framework.php' );
	
	$mainframe =& JFactory::getApplication('site');  
	
	if ( JFactory::getUser()->usertype == NULL ) {
		?><script>
			alert( "Ingrese usuario y clave para utilizar el sistema ..." );
			location.href="fm/descargafirefox.php";			
		</script><?php		
	} 
	$user = JFactory::getUser();
	$nom_id_user_j=$user->id;
	$uj=$user->id;
	$nom_nom_user_j=$user->name;
	$usuarionombre=$user->name;
	$usuariouser=$user->username;

	include ("../conectar.php");
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ean13.php");		

	$p_inicio=$_GET["p_inicio"];	
	
	if ( $p_inicio==3 ) {
	
		echo "<br>Se inicia el proceso de actualizacion de stock ... <br><br><br>";	

		//==========================================================================
		//     ACTUALIZA EL ARTICULO O LO INGRESA SI ES NUEVO
		//==========================================================================
		// Campo xllegar queda en 1;
		// xllegar==2 se actualizo stock	
		// xllegar==3 se actualizo stock y codigo de barras	
		// xllegar==4 se actualizo stock, codigo de barras y kardex			

		$fechacarga=date("Y-m-d");		
		$act_fac= " SELECT * FROM articulos WHERE xllegar=1 and borrado=0 ";
		$rs_tabla=mysql_query($act_fac);
		$contador=0; $registrokardex=0; $nuevocodigobarra=0; 
		$numproductos=mysql_num_rows($rs_tabla); 
		while ( $contador < $numproductos ) { 

			$codarticulo= mysql_result($rs_tabla,$contador,codarticulo); 
			$codubicacion= mysql_result($rs_tabla,$contador,codubicacion); 
			$stock= mysql_result($rs_tabla,$contador,stock); 
			$codprod= mysql_result($rs_tabla,$contador,referencia); 
			$descrip= mysql_result($rs_tabla,$contador,descripcion); 
			$descrip= mysql_result($rs_tabla,$contador,descripcion); 
			$codproveedor= mysql_result($rs_tabla,$contador,codproveedor1); 
			$codigobarras= mysql_result($rs_tabla,$contador,codigobarras); 
			
			if ( $codigobarras=='' ) {
				$codigobarras=genera_ean13($codarticulo);	
				$nuevocodigobarra=$nuevocodigobarra+1;	
				$agrega = " UPDATE articulos SET codigobarras='$codigobarras' WHERE codarticulo=$codarticulo and borrado=0 ";
				$rs_agrega=mysql_query($agrega);
			}
			
			//=====================================================================		
			//     ACTUALIZA EL KARDEX EN LA BODEGA INDICADA
			//=====================================================================		
			$fecha_kardex = date("Y-m-d H:i:s");
			$query_kardex = " INSERT INTO kardex ";
			$query_kardex.= " ( id, refe, descrip, coda, fech, codm, cant, bode, prov, user ) ";
			$query_kardex.= " VALUES ";
			$query_kardex.= " ( '', '$codprod', '$descrip', $codarticulo, '$fecha_kardex', 'CA', $stock, $codubicacion, $codproveedor, 0 )";
			$rs_kardex=mysql_query($query_kardex);
			if ( $rs_kardex==true ) { $registrokardex=$registrokardex+1; }
			
			//=====================================================================		
			//     ACTUALIZA EL STOCK EN LA BODEGA INDICADA
			//     SI NO EXISTE EL ARTICULO EN LA BODEGA, LA FUNCION LO AGREGA
			//=====================================================================		
			cambia_stock( $codarticulo, $codubicacion, 'CAMBIA', $stock );
		
			$contador++;
		}	
		echo "<br>Se generaron $nuevocodigobarra nuevos codigos de barra ... <br><br>";	
		echo "<br>Se registraron $registrokardex productos en kardex... <br><br>";	
	
		$agrega = " UPDATE articulos SET xllegar=4 WHERE xllegar=1 ";
		$rs_agrega=mysql_query($agrega);	
	}

	if ( $p_inicio==2 ) {
	
		echo "<br>Se inicia el proceso de actualización de familias ... <br><br><br>";	

		//==========================================================================
		//     ACTUALIZA LOS EMBALJES
		//==========================================================================		
		$consulta = " SELECT DISTINCT embalaje FROM carga_articulos WHERE trim(embalaje)<>'' ";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		$nuevaembalaje=0; 
		$numembalajes=mysql_num_rows($rs_tabla); 
		
		while ( $contador < $numembalajes ) { 
			$embalaje=strtoupper(trim(mysql_result($rs_tabla,$contador,embalaje))); 

			$consulta = " SELECT * FROM embalajes WHERE UPPER(trim(nombre))='$embalaje' and borrado=0";
			$rs_doble = mysql_query($consulta);
			
			if ( 0 == mysql_num_rows($rs_doble)) { 
				$agrega= " INSERT INTO embalajes VALUES ('', '$embalaje', 0)";
				$rs_agrega=mysql_query($agrega);
				$nuevaembalaje=$nuevaembalaje+1;
			}	
			$contador++;
		}	
		echo "Se ingresaron ".$nuevaembalaje."/".$numembalajes." nuevos embalajes ... <br>";
		
		//==========================================================================
		//     ACTUALIZA LAS FAMILIAS
		//==========================================================================		
		$consulta = " SELECT DISTINCT familia FROM carga_articulos WHERE trim(familia)<>'' ";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		$nuevafamilia=0; 
		$numfamilias=mysql_num_rows($rs_tabla); 

		while ( $contador < $numfamilias ) { 
			$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

			$consulta = " SELECT * FROM familias WHERE UPPER(trim(nombre))='$familia' and borrado=0 ";
			$rs_doble = mysql_query($consulta);
			
			if ( 0 == mysql_num_rows($rs_doble) ) { 
				$agrega= " INSERT INTO familias VALUES ('', '$familia', 0)";
				$rs_agrega=mysql_query($agrega);
				$nuevafamilia=$nuevafamilia+1;
			}	
			$contador++;
		}	
		echo "Se ingresaron ".$nuevafamilia."/".$numfamilias." nuevas familias ... <br>";

		//==========================================================================
		//     ACTUALIZA LAS SUB-FAMILIAS NIVEL 2
		//==========================================================================		
		$consulta = "SELECT DISTINCT familia, subfamilia1 FROM carga_articulos WHERE trim(familia)<>'' and trim(subfamilia1)<>'' ";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		$nuevasubfamilia=0; 
		$numsubfamilias=mysql_num_rows($rs_tabla); 
		while ( $contador < $numsubfamilias ) { 
			$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
			$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

			$consulta = " SELECT ";
			$consulta.= " sf.codsubfamilia, sf.codfamilia, sf.nombre, sf.borrado, ";
			$consulta.= " f.codfamilia, f.nombre ";
			$consulta.= " FROM subfamilias sf ";
			$consulta.= " LEFT JOIN familias f on f.codfamilia=sf.codfamilia";
			$consulta.= " WHERE UPPER(trim(sf.nombre))='$subfamilia1' and UPPER(trim(f.nombre))='$familia' and sf.borrado=0 ";
			$rs_doble = mysql_query($consulta);
			
			if ( 0 == mysql_num_rows($rs_doble)) { 
				$act_subf11 = " SELECT * ";
				$act_subf11.= " FROM familias";
				$act_subf11.= " WHERE upper(trim(nombre))='$familia' and borrado=0 ";
				$rs_subf11=mysql_query($act_subf11);
				$codfamilia=strtoupper(trim(mysql_result($rs_subf11,0,codfamilia))); 

				$agrega= " INSERT INTO subfamilias VALUES ('', '$codfamilia', '$subfamilia1', 0)";
				$rs_agrega_sf=mysql_query($agrega);
				$nuevasubfamilia=$nuevasubfamilia+1;
			}		

			$contador++;
		}	
		echo "Se ingresaron ".$nuevasubfamilia."/".$numsubfamilias." nuevas sub-familias ... <br>";

		//==========================================================================
		//     ACTUALIZA LAS SUB-FAMILIAS NIVEL 3
		//==========================================================================		
		$consulta = " SELECT DISTINCT familia, subfamilia1, subfamilia2 FROM carga_articulos ";
		$consulta.= " WHERE ";
		$consulta.= " trim(familia)<>'' and trim(subfamilia1)<>'' and trim(subfamilia2)<>'' ";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		$nuevasubfamilian3=0; 
		$numsubfamiliasn3=mysql_num_rows($rs_tabla); 
		while ( $contador < $numsubfamiliasn3 ) { 
			$subfamilia2=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia2))); 
			$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
			$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

			$consulta = " SELECT ";
			$consulta.= " fn3.cod_familia_n3, fn3.codsubfamilia, fn3.codfamilia, fn3.nombre, fn3.borrado, ";
			$consulta.= " sf.codsubfamilia, sf.codfamilia, sf.nombre, sf.borrado, ";
			$consulta.= " f.codfamilia, f.nombre ";
			$consulta.= " FROM familia_n3 fn3 ";
			$consulta.= " LEFT JOIN familias f on f.codfamilia=fn3.codfamilia";
			$consulta.= " LEFT JOIN subfamilias sf on sf.codsubfamilia=fn3.codsubfamilia";
			$consulta.= " WHERE UPPER(trim(f.nombre))='$familia' and UPPER(trim(sf.nombre))='$subfamilia1' and UPPER(trim(fn3.nombre))='$subfamilia2' and sf.borrado=0 ";
			$rs_doble = mysql_query($consulta);
			
			if ( 0 == mysql_num_rows($rs_doble)) { 
				$act_subf12 = " SELECT * ";
				$act_subf12.= " FROM familias";
				$act_subf12.= " WHERE upper(trim(nombre))='$familia' and borrado=0 ";
				$rs_subf12=mysql_query($act_subf12);
				$codfamilia=strtoupper(trim(mysql_result($rs_subf12,0,codfamilia))); 
				
				$act_subf12 = " SELECT * ";
				$act_subf12.= " FROM subfamilias";
				$act_subf12.= " WHERE upper(trim(nombre))='$subfamilia1' and codfamilia='$codfamilia' and borrado=0 ";
				$rs_subf12=mysql_query($act_subf12);
				$codsubfamilia=strtoupper(trim(mysql_result($rs_subf12,0,codsubfamilia))); 
				
				$agrega= " INSERT INTO familia_n3 VALUES ('', '$codsubfamilia', '$codfamilia', '$subfamilia2', 0)";
				$rs_agrega_sf=mysql_query($agrega);
				$nuevasubfamilian3=$nuevasubfamilian3+1;
				
			}	
			$contador++;
		}	
		echo "Se ingresaron ".$nuevasubfamilian3."/".$numsubfamiliasn3." nuevas sub-familias n3 ... <br>";
		
		//==========================================================================
		//     ACTUALIZA PROVEEDORES
		//==========================================================================		
		$consulta = " SELECT DISTINCT prov1, rutproveedor1 FROM carga_articulos";
		$consulta.= " WHERE trim(prov1)<>''";
		$rs_tabla = mysql_query($consulta);

		$contador=0; 
		$nuevaproveedor=0; 
		$actualizaproveedor=0; 
		$numproveedores=mysql_num_rows($rs_tabla); 
		while ( $contador < $numproveedores ) { 
			$prov1=strtoupper(trim(mysql_result($rs_tabla,$contador,prov1))); 
			$rutproveedor1=strtoupper(trim(mysql_result($rs_tabla,$contador,rutproveedor1))); 

			$act_fac= " SELECT * FROM proveedores WHERE upper(trim(nombre))='$prov1' and borrado=0 ";
			$rs_fac=mysql_query($act_fac);
			if ( 0 < mysql_num_rows($rs_fac) ) { 
				$agrega = " UPDATE proveedores ";
				$agrega.= " SET nif='$rutproveedor1' ";
				$agrega.= " WHERE upper(trim(nombre))='$prov1' and borrado=0 ";
				$rs_agrega=mysql_query($agrega);
				$actualizaproveedor=$actualizaproveedor+1;
			} else {
				$agrega = " INSERT INTO proveedores ";
				$agrega.= " VALUES ( '', '$prov1', '$rutproveedor1', '', 'Ciudad', 'comuna', 'banco', 'cuenta', ";
				$agrega.= " 'cod postal', '2345432', '', 'a@a.com', 'a.com', 0, 0, 1, '', 1, '', 1, '', '', '' ) ";
				$rs_agrega=mysql_query($agrega);
				$nuevaproveedor=$nuevaproveedor+1;
			}
			$contador++;
		}		
		echo "Se ingresaron ".$nuevaproveedor."/".$numproveedores." nuevos proveedores ... <br>";
		echo "Se actualizaron ".$actualizaproveedor."/".$numproveedores." proveedores ... <br>";
	
	}
	
	if ( $p_inicio==1 ) {
	
		echo "<br>Se inicia el proceso de carga de articulos ... <br><br><br>";	

		//==========================================================================
		//     ACTUALIZA STOCK, CODIGO DE BARRAS, PRECIO Y FAMILIA
		//     SE ACTUALIZAN ARTICULOS SOLO SI EXISTE LA BODEGA QUE SE INDICA
		//==========================================================================		
		$consulta = " SELECT * FROM carga_articulos";
		$consulta.= " WHERE ";
		$consulta.= " trim(embalaje)<>'' AND ";
		$consulta.= " trim(familia)<>'' AND ";
		$consulta.= " trim(prov1)<>'' AND ";
		$consulta.= " trim(codprod)<>'' AND ";
		$consulta.= " trim(bodega)<>'' ";
		$rs_tabla = mysql_query($consulta);
		$fechacarga=date("Y-m-d");

		$contador=0; 
		$nuevoarticulo=0; 
		$actualizaarticulo=0; 
		$articulo_otra_bodega=0; 
		$bodega_no_existe=0; 
		$nuevocodigobarra=0; 
		$numproductos=mysql_num_rows($rs_tabla); 

		while ( $contador < $numproductos ) { 

			$bodega=strtoupper(trim(mysql_result($rs_tabla,$contador,bodega))); 
			
			$consulta_bodega_nueva= " SELECT * FROM ubicaciones WHERE upper(trim(nombre))='$bodega' and borrado=0";
			$rs_bodega_nueva=mysql_query($consulta_bodega_nueva);
			if ( 0 < mysql_num_rows($rs_bodega_nueva) ) { 
			
				$codubicacion= mysql_result($rs_bodega_nueva,0,codubicacion); 

				//===========================================================================
				//     VALIDA USUARIO v/s BODEGA
				//===========================================================================
				$con_bode = " SELECT * FROM bodega_usuarios WHERE usuario=$uj AND ubicacion=$codubicacion ";
				$rs_bode_usu = mysql_query($con_bode);
				
				if ( 0 < mysql_num_rows($rs_bode_usu) ) { 
				
					$codprod=strtoupper(trim( mysql_result($rs_tabla,$contador,codprod) )); 
					$descrip=mysql_result($rs_tabla,$contador,descrip); 
					$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 
					$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
					$subfamilia2=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia2))); 
					$codigobarras=trim(mysql_result($rs_tabla,$contador,codigobarras)); 
					
					$preciocompra=mysql_result($rs_tabla,$contador,preciocompra); 
					$fechacompra=mysql_result($rs_tabla,$contador,fechacompra); 
					$embalaje=strtoupper(trim(mysql_result($rs_tabla,$contador,embalaje))); 
					$unidadescaja=mysql_result($rs_tabla,$contador,unidadescaja); 
					
					$prov1=strtoupper(trim(mysql_result($rs_tabla,$contador,prov1))); 
					$rutproveedor1=strtoupper(trim(mysql_result($rs_tabla,$contador,rutproveedor1))); 
					$stock=mysql_result($rs_tabla,$contador,stock); 
					$stockmin=mysql_result($rs_tabla,$contador,stockmin); 
					
					$imagen=mysql_result($rs_tabla,$contador,imagen); 
					$folio=mysql_result($rs_tabla,$contador,folio); 
					$excento=mysql_result($rs_tabla,$contador,excento); 
					
					$precio_bodega=mysql_result($rs_tabla,$contador,precio_bodega); 
					$precio_bodega_siva=($precio_bodega*1)/(1+($ivaimp/100));
					$precio_bodega_siva=number_format($precio_bodega_siva,0,"","");	
					
					$precio_tienda=mysql_result($rs_tabla,$contador,precio_tienda); 
					$precio_tienda_siva=($precio_tienda*1)/(1+($ivaimp/100));					
					$precio_tienda_siva=number_format($precio_tienda_siva,0,"","");	

					$precio_cataiva=mysql_result($rs_tabla,$contador,precio3); 
					$precio_cataiva_siva=($precio_cataiva*1)/(1+($ivaimp/100));					
					$precio_cataiva_siva=number_format($precio_cataiva_siva,0,"","");	
					
					$act_emb= " SELECT * FROM embalajes WHERE upper(trim(nombre))='$embalaje' and borrado=0";
					$rs_emb=mysql_query($act_emb);
					if ( 0 < mysql_num_rows($rs_emb) ) { 
						$codembalaje= mysql_result($rs_emb,0,codembalaje); 
					} else {
						$codembalaje = 1; 
					}	

					$act_fam= " SELECT * FROM familias WHERE upper(trim(nombre))='$familia' and borrado=0";
					$rs_fam=mysql_query($act_fam);
					if ( 0 < mysql_num_rows($rs_fam) ) { 
						$codfamilia= mysql_result($rs_fam,0,codfamilia); 
					} else {
						$codfamilia = 1; 
					}	

					$act_fam= " SELECT * FROM subfamilias WHERE upper(trim(nombre))='$subfamilia1' and codfamilia=$codfamilia and borrado=0";
					$rs_fam=mysql_query($act_fam);
					if ( 0 < mysql_num_rows($rs_fam) ) { 
						$codsubfamilia= mysql_result($rs_fam,0,codsubfamilia); 
					} else {
						$codsubfamilia = 1; 
					}	
					
					$act_fam= " SELECT * FROM familia_n3 WHERE upper(trim(nombre))='$subfamilia2' and codsubfamilia=$codsubfamilia and codfamilia=$codfamilia and borrado=0";
					$rs_fam=mysql_query($act_fam);
					if ( 0 < mysql_num_rows($rs_fam) ) { 
						$cod_familia_n3= mysql_result($rs_fam,0,cod_familia_n3); 
					} else {
						$cod_familia_n3 = 1; 
					}			
					
					$act_prov= " SELECT * FROM proveedores WHERE upper(trim(nombre))='$prov1' and borrado=0";
					$rs_prov=mysql_query($act_prov);
					if ( 0 < mysql_num_rows($rs_prov) ) { 
						$codproveedor= mysql_result($rs_prov,0,codproveedor); 
					} else {
						$codproveedor = 1; 
					}			
							
					//============================================================================================
					//                    ACTUALIZA EL ARTICULO O LO INGRESA SI ES NUEVO
					//============================================================================================	
					// Campo xllegar queda en 1;
					// xllegar==2 se actualizo stock	
					// xllegar==3 se actualizo stock y codigo de barras	
					// xllegar==4 se actualizo stock, codigo de barras y kardex	
					//
					// NO FUNCIONA ------PARA EJECUCION CORRECTA LA TABLA ARTICULOS DEBE TENER LOS SIGUIENTES INDICES
					// DEFINIDOS:
					//
					//            INDICE TIPO PRIMARY PARA EL CAMPO codarticulo
					//            INDICE TIPO UNIQUE  PARA EN CAMPO referencia
					//
					//
					
					$act_fac_art = " SELECT * FROM articulos WHERE referencia = '$codprod' and codubicacion = '$codubicacion' ";
					$rs_ta_art=mysql_query($act_fac_art);
				
					if ( 0 < mysql_num_rows($rs_ta_art) ) { 
					
						$agrega = " UPDATE articulos ";
						$agrega.= " SET codigobarras='$codigobarras', codubicacion=$codubicacion, fechallegada='$fechacarga', xllegar=1, descripcion='$descrip', codfamilia=$codfamilia, codsubfamilia=$codsubfamilia, subfamilia3=$cod_familia_n3, stock=$stock, stock_minimo=$stockmin, precio_almacen=$precio_tienda, precio_tienda=$precio_tienda_siva, precio_pvp=$precio_bodega, precio_iva=$precio_bodega_siva, precio_catalogo=$precio_cataiva_siva, precio_cataiva=$precio_cataiva, fechacompra='$fechacompra', precio_compra=$preciocompra, codembalaje=$codembalaje, unidades_caja=$unidadescaja, imagen='$imagen', codproveedor1=$codproveedor, excento=$excento ";
						$agrega.= " WHERE referencia = '$codprod' and codubicacion = '$codubicacion' ";
						$actualizaarticulo=$actualizaarticulo+1; 

					} else {

						$agrega = " INSERT INTO articulos ";
						$agrega.= " VALUES ('', $codfamilia, $codsubfamilia, '$codprod', '$descrip', 0, $codproveedor, 0, ";
						$agrega.= " '$codprod', $codubicacion, $stock, $stockmin, 1, '$codprod', '$fechacarga', $codembalaje, $unidadescaja, ";
						$agrega.= " 0, 0, '$codprod',  $preciocompra, $precio_tienda, $precio_tienda_siva, $precio_bodega, $precio_bodega_siva, '$codigobarras', '$imagen', 0, 7,"; 
						$agrega.= " 1, '$fechacarga', '$fechacompra', $precio_cataiva, $precio_cataiva_siva, $cod_familia_n3, 0, 30, 20, 15, $excento )";
						$nuevoarticulo=$nuevoarticulo+1; 

					}			
					$rs_agrega=mysql_query($agrega);
					
/*					
					$agrega = " INSERT INTO articulos ";
					$agrega.= " VALUES ('', $codfamilia, $codsubfamilia, '$codprod', '$descrip', 0, $codproveedor, 0, ";
					$agrega.= " '$codprod', $codubicacion, $stock, $stockmin, 1, '$codprod', '$fechacarga', $codembalaje, $unidadescaja, ";
					$agrega.= " 0, 0, '$codprod',  $preciocompra, $precio_tienda, $precio_tienda_siva, $precio_bodega, $precio_bodega_siva, '$codigobarras', '$imagen', 0, 7,"; 
					$agrega.= " 1, '$fechacarga', '$fechacompra', $precio_cataiva, $precio_cataiva_siva, $cod_familia_n3, 0, 30, 20, 15, $excento )";
					$agrega.= " ON DUPLICATE KEY ";
					$agrega.= " UPDATE codigobarras='$codigobarras', codubicacion=$codubicacion, fechallegada='$fechacarga', xllegar=1, descripcion='$descrip', codfamilia=$codfamilia, codsubfamilia=$codsubfamilia, subfamilia3=$cod_familia_n3, stock=$stock, stock_minimo=$stockmin, precio_almacen=$precio_tienda, precio_tienda=$precio_tienda_siva, precio_pvp=$precio_bodega, precio_iva=$precio_bodega_siva, precio_catalogo=$precio_cataiva_siva, precio_cataiva=$precio_cataiva, fechacompra='$fechacompra', precio_compra=$preciocompra, codembalaje=$codembalaje, unidades_caja=$unidadescaja, imagen='$imagen', codproveedor1=$codproveedor, excento=$excento ";
					$rs_agrega=mysql_query($agrega);
					$result_insert=mysql_affected_rows();
					if ( $result_insert==1 ) { 
						$nuevoarticulo=$nuevoarticulo+1; 
					} 
					if ( $result_insert==0 or $result_insert==2 ) { 
						$actualizaarticulo=$actualizaarticulo+1; 
					} 
*/					
					
				} else {
					$articulo_otra_bodega=$articulo_otra_bodega+1;
				}
			} else {
				$bodega_no_existe=$bodega_no_existe+1;
			}
			$contador++;
		}	
		
		//==============================
		//	   BORRA TABLA DE CARGA
		//==============================
		$consulta = " TRUNCATE carga_articulos ";
		$rs_tabla = mysql_query($consulta);

		echo "<br><br>";
		if ( $articulo_otra_bodega>0 ) { echo "Se encontraron ".$articulo_otra_bodega." productos de bodega de otro usuario... <br>"; }
		if ( $bodega_no_existe>0 ) { echo "Se encontraron ".$bodega_no_existe." productos para bodega que no existe... <br>"; }
		if ( $actualizaarticulo>0 ) { echo "Se actualizaron ".$actualizaarticulo."/".$numproductos." productos ... <br>"; }
		if ( $nuevoarticulo>0 ) { echo "Se ingresaron ".$nuevoarticulo."/".$numproductos." nuevos productos ... <br>"; }
		if ( $nuevocodigobarra>0 ) { echo "Se crearon ".$nuevocodigobarra."/".$numproductos." nuevos codigos de barra ... <br>"; }
		echo "<br>";
		echo "Fin de actualizacion de productos ... <br>";

	}
	
?>
		
					

