<?php
	
	//include ("../conectar.php");
	include ("../conectar_oracle.php");
	include ("../funciones/fechas.php");	
	
	// ===============================	
	//      DIRECTORIOS DE TRABAJO	
	// ===============================	
	$directdatos='../copias/';
	$nombredelarchivo='carga_claves.csv';

	if (file_exists($directdatos.$nombredelarchivo))  {
		
		//=====================================
		//     SE LIMPIA  LA TABLA DE TRABAJO
		//=====================================
		//$sel_insertar =" TRUNCATE carga_articulos ";
		//$rs_insertar=mysql_query($sel_insertar);
			
		//=================================================
		//     LEE ARCHIVO Y CARGA LA TABLA DE TRABAJO
		//=================================================
		$contador=0;
		$separador=';';
		$arc = fopen($directdatos.$nombredelarchivo, "r");
		while($linea = fgetcsv($arc,0,$separador)){
				
			//=============================================
			// CARGA DATOS 
			//=============================================
			$lin0=limpia_var($linea[0]); $lin1=limpia_var($linea[1]); $lin2=limpia_var($linea[2]); $lin3=limpia_var($linea[3]);

			if ( $contador>0 ) {
				$sel_insertar =" INSERT INTO carga_articulos ";
				$sel_insertar.=" ( id, codprod, descrip, familia, prov1, stock, stockmin, precio_bodega, precio_tienda, precio3, ";
				$sel_insertar.="   subfamilia1, subfamilia2, ";
				$sel_insertar.="   preciocompra, fechacompra, embalaje, unidadescaja, imagen, folio, rutproveedor1 )";
				$sel_insertar.=" VALUES ";
				$sel_insertar.=" ( '', '$lin0', UPPER('$lin1'), UPPER('$lin2'), UPPER('$lin3'), '$lin4', '$lin5', '$lin6', '$lin7', '$lin8', ";
				$sel_insertar.="  UPPER('$lin9'), UPPER('$lin10'), ";
				$sel_insertar.="  '$lin11', '$lin12', UPPER('$lin13'), '$lin14', '$lin15', '$lin16', '$lin17' ) ";
				
				$rs_insertar=mysql_query($sel_insertar);
			}
			
			$contador=$contador+1;
			echo $contador;
		}
		fclose($arc);

		//copy ($directdatos.$nombredelarchivo, $directdatos.$nombredelarchivo.);
		unlink($directdatos.$nombredelarchivo); 
		
	} else {
		?><script>
			alert("No existe archivo para carga ... ");
		</script><?	
	}	
	
	function limpia_var( $columna )
	{	
		$limpiecita = str_replace('á','a',$columna);
		$limpiecita = str_replace('é','e',$limpiecita);
		$limpiecita = str_replace('í','i',$limpiecita);
		$limpiecita = str_replace('ó','o',$limpiecita);
		$limpiecita = str_replace('ú','u',$limpiecita);
		$limpiecita = str_replace('ñ','n',$limpiecita);
		$limpiecita = str_replace('Á','A',$limpiecita);
		$limpiecita = str_replace('É','E',$limpiecita);
		$limpiecita = str_replace('Í','I',$limpiecita);
		$limpiecita = str_replace('Ó','O',$limpiecita);
		$limpiecita = str_replace('Ú','U',$limpiecita);
		$limpiecita = str_replace('Ñ','N',$limpiecita);
		$limpiecita = str_replace('"','',$limpiecita);
		$limpiecita = str_replace('*','',$limpiecita);
		$limpiecita = str_replace('/','',$limpiecita);
		
		return $limpiecita;	
	}
	
?>