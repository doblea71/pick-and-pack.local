<?php 

//	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	include ( "C:/xampp/conectar_ir.php" ); 
	
	set_time_limit(0); // Sin límite de tiempo
	
	$serverName = $Servidor_r;
	$connectionOptions = array( "Database" => "$BaseDeDatos_r", "Uid" => "$Usuario_r",  "PWD" => "$Password_r" );  
	$conn_sqlsrv = sqlsrv_connect( $serverName, $connectionOptions );

	if ( $conn_sqlsrv ) {

		$query = " SELECT mp.KOPR as codpro, mp.NOKOPR as nombpro, cb.KOPRAL as codbarra ";  	// Tabla de STOCK RANDOM
		$query.= " FROM rd112bd01.dbo.MAEPR mp ";  										 		// Tabla de STOCK RANDOM
		$query.= " LEFT JOIN rd112bd01.dbo.TABCODAL cb ON mp.KOPR = cb.KOPR ";           		// Tabla de CODIGO BARRAS RANDOM

		$result = sqlsrv_query($conn_sqlsrv, $query);
		if ($result === false) {
			echo "Error en la consulta: " . print_r(sqlsrv_errors(), true);
		} else {
			$numRows = sqlsrv_has_rows($result);

			if ( $numRows>0 ) {

				$conn_local = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );
					
				$contador=0;	
				while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {

					$codpro=strtoupper($row['codpro']);
					$nombpro=$row['nombpro'];
					$codbarra=$row['codbarra'];

					$contador=$contador+1;	
					
					echo "contador :".$contador." codpro :".$codpro." nombpro : ".$nombpro." codbarra : ".$codbarra."<BR>";	

/*					$remplaza_prod = " REPLACE INTO maestro_productos ( id, codigobarra, sku, descripcion, foto ) ";
					$remplaza_prod.= " VALUES ( '', '$codbarra', '$codpro', '$nombpro', 0 ) ";
					$result_prod = $conn_local->query($remplaza_prod);
*/					
					$remplaza_prod = " REPLACE INTO maestro_productos ( id, codigobarra, sku, descripcion, foto, categoria ) ";
					$remplaza_prod.= " SELECT id, '$codbarra', sku, '$nombpro', foto, categoria ";
					$remplaza_prod.= " FROM maestro_productos ";
					$remplaza_prod.= " WHERE upper(sku)='$codpro' ";
					$result_prod = $conn_local->query($remplaza_prod);					

				}
			}	
		}
	}

	/*

		SELECT ca.bodega, ca.sku as sku_captura, mp.sku as sku_maestro, ca.codcaptura, mp.codigobarra 
		FROM captura as ca
		LEFT JOIN maestro_productos as mp ON ca.codigobarra=mp.codigobarra
		WHERE upper(ca.sku)!=upper(mp.sku) 
		ORDER BY sku_captura ASC
		
		UPDATE captura as ca
		LEFT JOIN maestro_productos as mp ON ca.codigobarra=mp.codigobarra
		SET ca.sku = mp.sku
		WHERE upper(ca.sku)!=upper(mp.sku);

		PARA LA LLAMADA DESDE LINEA DE COMANDOS:
		
		C:\xampp\htdocs\fm\ir> c:\xampp\php\php.exe  c:\xampp\htdocs\fm\ir\actualiza_maestro.php

	*/

?>

