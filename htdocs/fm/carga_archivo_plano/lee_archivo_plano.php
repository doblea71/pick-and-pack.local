<?php
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	// ===============================	
	//      DIRECTORIOS DE TRABAJO	
	// ===============================	
	$directdatos='../copias/';
	$nombredelarchivo='archivo_de_paso.csv';

	if (file_exists($directdatos.$nombredelarchivo))  {
		
		//=====================================
		//     SE LIMPIA  LA TABLA DE TRABAJO
		//=====================================
		$sel_insertar =" TRUNCATE carga_archivo_plano ";
		$rs_insertar=mysql_query($sel_insertar);
			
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
				$sel_insertar =" INSERT INTO carga_archivo_plano ";
				$sel_insertar.=" ( id, c001, c002, c003, c004 ) ";
				$sel_insertar.=" VALUES ";
				$sel_insertar.=" ( '', '$lin0', '$lin1', '$lin2', '$lin3' ) ";
				
				$rs_insertar=mysql_query($sel_insertar);
			}
			
			$contador=$contador+1;
			echo $contador;
		}
		fclose($arc);

		//copy ($directdatos.$nombredelarchivo, $directdatos.$nombredelarchivo.);
		unlink($directdatos.$nombredelarchivo); 

		?><script>
			alert( "Se ha cargado archivo de paso ... " );
		</script><?	
		
	} else {
		?><script>
			alert( "No existe archivo para carga ... ");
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