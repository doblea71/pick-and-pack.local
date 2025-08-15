<?php
	
	include ("../navegador.php");
	
	include ("../conectar_oracle.php");

	$parametro=$_GET["parametro"];
	$lallave=$_GET["lallave"];
	
	$array_llave=split("_",$lallave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;	
	$fechaproceso=$array_llave[3];	
	$ver=$array_llave[4]*1;	
	
	
	// SE REVISA PRIMERO SI HAY PROCESOS EN ESPERA DE EJECUCION DISTINTOS AL REGISTRO SELECCIONADO
	//===============================================================================================
	$busqueda =" SELECT * FROM ".$prefijo."vf_log_procesos ";
	$busqueda.=" where ";
	$busqueda.=" ( estado=99 or estado=1 ) and ";
	$busqueda.=" CODPROCESO<>$parametro and ";
	$busqueda.=" CICLO<>$cic and ";
	$busqueda.=" ANO<>$ano and ";
	$busqueda.=" PERIODO<>$per and ";
	$busqueda.=" VERSION<>$ver AND ";
	$busqueda.=" FECHAPROCESO<>to_date('".$fechaproceso."','DD-MM-YYYY') ";
	
	$parsed = ociparse($conexion, $busqueda);
	ociexecute($parsed);
	$nrows = ocifetchstatement($parsed, $results);

	if ( $nrows==0 ) { 
	
		$busqueda =" SELECT * FROM ".$prefijo."vf_procesos where CODPROCESO=$parametro AND ESTADO>0 ";

		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
				
		if ( $nrows>0 ) { 
		
			// SE ACTUALIZA EL ESTADO A 99 PARA REINICIARLO
			$sql =" BEGIN ";
			$sql.=" UPDATE ".$prefijo."VF_LOG_PROCESOS ";
			$sql.=" SET ";
			$sql.=" ESTADO=99 ";
			$sql.=" WHERE ";
			$sql.=" CODPROCESO=$parametro and ";
			$sql.=" CICLO=$cic and ";
			$sql.=" ANO=$ano and ";
			$sql.=" PERIODO=$per and ";
			$sql.=" VERSION=$ver AND ";
			$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ; ";
			$sql.=" COMMIT; END; ";
			$parsedr = OCIParse($conexion, $sql);			
			ociexecute($parsedr);
			//$nrowsr = ocifetchstatement($parsedr, $resultsccli);		
			
			$estadovalidacion=$results["ESTADO"][0];
			$codproceso=$results["CODPROCESO"][0];
			$descripcion=$results["DESCRIPCION"][0];
					
			$colv=$results["COLV"][0];
			if ( $colv=='PP' ) {
				$llamadaproceso=$results["DTS"][0];
				//$llamadaproceso=$llamadaproceso."'CargaVF';";
				//$llamadaproceso="exce dbo.sp_start_job N'CargaVF';";
			} else {
				$llamadaproceso=$results["DTS"][0];
			}	
					
			//========================================
			//     INVOCA PROCESO DTS EN SQL SERVER
			//========================================
			$serverName = "chistgsit054";
			$connectionInfo = array( "Database"=>"msdb");
			$conn = sqlsrv_connect( $serverName, $connectionInfo);

			if( $conn === false ) {
				echo "Unable to connect.</br>";
				die( print_r( sqlsrv_errors(), true));
			}
			$tsql = $llamadaproceso;
		
			$stmt = sqlsrv_query( $conn, $tsql);
			sqlsrv_close( $conn);		

			?><script>
				//alert("Llama proceso <? echo  $tsql ?>");
				location.href="index.php";			
			</script><?	
					
		} else {
				
			?><script>
				alert("Proceso deshabilitado <? echo $parametro ?>... ");
				location.href="index.php";
			</script><?				
		}

	} else {
				
		?><script>
			alert("Hay procesos en ejecución o espera de inicio ... ");
			location.href="index.php";
		</script><?				
	}		

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
