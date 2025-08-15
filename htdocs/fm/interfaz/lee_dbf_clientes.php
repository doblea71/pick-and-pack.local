<?php

	include( "../conectar.php" ); 

	$rut_cliente='';
	$Nombre_cliente='';
	$Direccion_cliente='';
	$NumDoc_cliente='';
	$FechaDoc_cliente='';
	$ObservDoc_cliente='';

	// open in read-only mode
	
	//===============================================
	//     CABECERA DE GUIA DE PEDIDO
	//===============================================
	$cabecera_guia = dbase_open('KTA1.DBF', 0);

	//===============================================
	//     DETALLE DE GUIA DE PEDIDO
	//===============================================
	$detalle_guia = dbase_open('DOCL1.DBF', 0);

	//===============================================
	//     CLIENTES
	//===============================================
	$dbclie = dbase_open('CLIENTES.DBF', 0);
 
	if ($cabecera_guia) {
		$record_cabecera = dbase_numrecords($cabecera_guia);
		for ($i = 1; $i <= $record_cabecera; $i++) {

			$row = dbase_get_record_with_names($cabecera_guia, $i);
			if ( $row['TIPODOC']==1 and $row['FECDOC']=='20200206' and $row['NUMDOC']>'13440' ) {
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
						
						//===========================================================
						//   SE BUSCA EL CLIENTE Y SE INGRESA AL MYSQL SI NO EXISTE
						//===========================================================
						$codigo_cliente=buscar_cliente( "$rut_cliente", "$cli_nombre", "$cli_Direccion", "$cli_Giro", "$cli_CLITEL", "$cli_CLICIU", "$cli_EMAIL", "$cli_WEB", "$cli_CLICOM", "$cli_CLICONT" );
						Break;
					}	

				}
				echo "<BR>";
				
				/*
				//===========================================================
				//   SE OBTIENE EL DETALLE DE LA GUIA
				//===========================================================
				$record_detalle = dbase_numrecords($detalle_guia);
				for ($i_det = 1; $i_det <= $record_detalle; $i_det++) {
				
					$row_det = dbase_get_record_with_names($detalle_guia, $i_det);
					if ( $row_det['NUMDOC']==$NumDoc_cliente ) {
					
						echo 'CODPRO-----> '.trim($row_det['CODPRO']) . "<BR>";				
						echo 'VENDIDO----> '.trim($row_det['VENDIDO']) . "<BR>";				
						echo 'CANTDOC----> '.trim($row_det['CANTDOC']) . "<BR>";				

						//===========================================================
						//   SE INGRESA EL DETALLE DEL PEDIDO PARA EL CLIENTE
						//===========================================================
						ingresar_pedido( "$rut_cliente","$codigo_cliente" );
						
					}
				}
				echo "<BR>";
				echo "=======================================================<BR>";
				*/
			
			}
		}
	}
	dbase_close($cabecera_guia);
	dbase_close($detalle_guia);
	dbase_close($dbclie);

	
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
			
			$query_operacion = " INSERT INTO clientes ";
			$query_operacion.= " (codcliente, nombre, nif, direccion, codprovincia, localidad, codentidad, cuentabancaria,";
			$query_operacion.= " codpostal, telefono, movil, email, web, borrado, codpais, codcategoria, codvendedor, ";
			$query_operacion.= " codtransporte, codformapago, contacto, notas, girocliente, dctoc, codtarifa )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$cli_nombre', '$rut_conpuntos', '$cli_Direccion', '$cli_CLICIU', '$cli_CLICOM', '1', '',";
			$query_operacion.= " '', '$cli_CLITEL', '$cli_CLITEL', '$cli_EMAIL', '$cli_WEB', '0', '4', '1', '0',";
			$query_operacion.= " '1', '2', '$cli_CLICONT', '', '$cli_Giro', '0', '0' )";					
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
	
	function ingresar_pedido( $rut_cliente ) {
	
		echo " Pedido OK  ".$rut_cliente;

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