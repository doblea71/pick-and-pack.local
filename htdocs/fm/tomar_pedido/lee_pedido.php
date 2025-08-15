<?php
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	// ===============================	
	//      DIRECTORIOS DE TRABAJO	
	// ===============================	
	$directdatos='../xml_dte/pedidos/';
	$nombredelarchivo='carga_pedido.csv';
	$nombredelarchivo=$_GET["nombre_archivo"];

	if (file_exists($directdatos.$nombredelarchivo))  {
		
		//=====================================
		//     SE LIMPIA  LA TABLA DE TRABAJO
		//=====================================
		//$sel_insertar =" TRUNCATE carga_pedidos ";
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
			$lin0=$linea[0]; $lin1=limpia_var($linea[1]); $lin2=$linea[2];  
			
			if ( $contador>0 ) {
				$sel_insertar =" INSERT INTO carga_pedidos ";
				$sel_insertar.=" ( id, archivo, codigo, descripcion, cantidad )";
				$sel_insertar.=" VALUES ";
				$sel_insertar.=" ( '', '$nombredelarchivo', '$lin0', '$lin1', $lin2 ) ";
				$rs_insertar=mysql_query($sel_insertar);
			}
			
			$contador=$contador+1;
			echo $contador;
		}
		fclose($arc);

		//copy ($directdatos.$nombredelarchivo, $directdatos.$nombredelarchivo.);
		//unlink($directdatos.$nombredelarchivo); 
		
	} else {
		?><script>
			alert("No existe archivo ... ");
		</script><?	
	}	
	
	function limpia_var( $columna )	{	
		//$limpiecita = str_replace('á','a',$columna);
		//$limpiecita = str_replace('é','e',$limpiecita);
		//$limpiecita = str_replace('í','i',$limpiecita);
		//$limpiecita = str_replace('ó','o',$limpiecita);
		//$limpiecita = str_replace('ú','u',$limpiecita);
		//$limpiecita = str_replace('ñ','n',$limpiecita);
		//$limpiecita = str_replace('Á','A',$limpiecita);
		//$limpiecita = str_replace('É','E',$limpiecita);
		//$limpiecita = str_replace('Í','I',$limpiecita);
		//$limpiecita = str_replace('Ó','O',$limpiecita);
		//$limpiecita = str_replace('Ú','U',$limpiecita);
		//$limpiecita = str_replace('Ñ','N',$limpiecita);
		$limpiecita = str_replace('"','',$columna);
		$limpiecita = str_replace('*','',$limpiecita);
		$limpiecita = str_replace('/','',$limpiecita);
		
		return $limpiecita;	
	}
	
?>