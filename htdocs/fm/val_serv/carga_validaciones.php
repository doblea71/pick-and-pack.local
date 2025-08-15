<?php

	
	include ("../navegador.php");
	
	include ("../conectar_oracle.php");

	$parametro=$_GET["parametro"];
	$llave=$_GET["llave"];
	$fechaproceso=$_GET["fechaproceso"];

	$array_llave=split("_",$llave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;		

	$llamadaproceso='VACIO'; 
	
	//=======================================
	//  ACTIVA PROCESO DE CARGA Y VALIDACION
	//=======================================
	if ( $parametro=='SI' ) {
	
		// SE REVISA PRIMERO SI HAY PROCESOS EN ESPERA DE EJECUCION
		//============================================================
		$busqueda =" SELECT * FROM ".$prefijo."vf_log_procesos where estado=99 or estado=1";
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);

		if ( $nrows==0 ) { 
		
			$busqueda =" SELECT * FROM ".$prefijo."vf_procesos order by COLV ASC";

			$parsed = ociparse($conexion, $busqueda);
			ociexecute($parsed);
			$nrows = ocifetchstatement($parsed, $results);

			$contador=0; 
			while ( $contador < $nrows ) { 
			
				$estadovalidacion=$results["ESTADO"][$contador];
				$codproceso=$results["CODPROCESO"][$contador];
				$descripcion=$results["DESCRIPCION"][$contador];
				$colv=$results["COLV"][$contador];
				
				// LOS REGISTROS CON ESTADO = 1 SON LAS VALIDACIONES ASOCIADAS A LA CARGA
				// SON INVOCADOS DESDE EL TRABAJO "CargaValida" EN FORMA SECUENCIAL
				// POR LO CUAL SE DEBE SOLO ACTIVAR EL PROCESO DE CARGA
				// LOS REGISTROS CON ESTADO>1 SON PROCESOS QUE NO SE EJECUTAN EN FORMA ENCADENADA A LA CARGA
					
				if ( $estadovalidacion==1 && $colv!='PP' && $colv!='CV' && $colv!='CA' ) { 
					$query_operacion = " BEGIN ";
					$query_operacion.= " INSERT INTO ".$prefijo."VF_LOG_PROCESOS ";
					$query_operacion.= " ( ANO, PERIODO, CICLO, VERSION, CODPROCESO, DESCRIPCION, ESTADO, ";
					$query_operacion.= "  USUARIO, PLSQL, SIGUIENTE, REPETIBLE, FECHAI, FECHAPROCESO ) ";
					$query_operacion.= "  VALUES ";
					$query_operacion.= " ('$ano', '$per', '$cic',  99, '$codproceso', '$descripcion', 99, ";
					$query_operacion.= "  'opizarro', '$dts', '0', '0', sysdate, to_date('".$fechaproceso."','DD-MM-YYYY') ) ;";					
					$query_operacion.= " COMMIT; END; ";					
			
					$parse_insert = ociparse($conexion, $query_operacion);
					ociexecute($parse_insert);
				}
				if ( $estadovalidacion==1 && $colv=='CV' ) {
					$llamadaproceso=$results["DTS"][$contador];
					
					$query_operacion = " BEGIN ";
					$query_operacion.= " INSERT INTO ".$prefijo."VF_LOG_PROCESOS ";
					$query_operacion.= " ( ANO, PERIODO, CICLO, VERSION, CODPROCESO, DESCRIPCION, ESTADO, ";
					$query_operacion.= "  USUARIO, PLSQL, SIGUIENTE, REPETIBLE, FECHAI, FECHAPROCESO ) ";
					$query_operacion.= "  VALUES ";
					$query_operacion.= " ('$ano', '$per', '$cic',  99, 99, '$descripcion', 99, ";
					$query_operacion.= "  'opizarro', '$dts', '0', '0', sysdate, to_date('".$fechaproceso."','DD-MM-YYYY') ) ;";					
					$query_operacion.= " COMMIT; END; ";					
			
					$parse_insert = ociparse($conexion, $query_operacion);
					ociexecute($parse_insert);					
					
				}	
				$contador++;
			}
			
			if (  $llamadaproceso!='VACIO' ) {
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
			}
				
		} else {
			?><script>
				alert("Hay procesos en espera de ejecución ... ");
				location.href="index.php";
			</script><?	
		}
		
	} else {

		//=======================================
		// EJECUTA UNA VALIDACION EN PARTICULAR
		//=======================================
		
		// SE REVISA PRIMERO SI HAY PROCESOS EN ESPERA DE EJECUCION
		//============================================================
		$busqueda =" SELECT * FROM ".$prefijo."vf_log_procesos where estado=99 or estado=1";
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);

		if ( $nrows==0 ) { 

			//=======================================
			//    SE VALIDA QUE YA ESTE PROCESADO
			//=======================================
			$bus_repetido =" SELECT * FROM ".$prefijo."vf_log_procesos ";
			$bus_repetido.=" where ";
			$bus_repetido.=" CODPROCESO=$parametro and ";
			$bus_repetido.=" CICLO=$cic and ";
			$bus_repetido.=" ANO=$ano and ";
			$bus_repetido.=" PERIODO=$per and ";
			$bus_repetido.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";
			
			$parsed = ociparse($conexion, $bus_repetido);
			ociexecute($parsed);
			$nrows_repe = ocifetchstatement($parsed, $results_repe);

			if ( $nrows_repe==0 ) {
				$envia_a_validar=true;
			} else {
				if ( $parametro<>99 and $parametro<>98 and  $parametro<>97 ) {
					$envia_a_validar=false;
					?><script>
						alert("Este proceso ya se ejecuto anteriormente...");
					</script><?				
				} else {
					$envia_a_validar=true;
				}
			}

			if ( $envia_a_validar===true ) {		
		
				$busqueda =" SELECT * FROM ".$prefijo."vf_procesos where CODPROCESO='$parametro' AND ESTADO>0 ";

				$parsed = ociparse($conexion, $busqueda);
				ociexecute($parsed);
				$nrows = ocifetchstatement($parsed, $results);
				
				if ( $nrows>0 ) { 
				
					$estadovalidacion=$results["ESTADO"][0];
					$codproceso=$results["CODPROCESO"][0];
					$descripcion=$results["DESCRIPCION"][0];
					
					$colv=$results["COLV"][0];
					if ( $colv=='PP' || $colv=='CA' || $colv=='CV' ) {
						$llamadaproceso=$results["DTS"][0];
						$version=99;
					} else {
						$llamadaproceso=$results["DTS"][0];
						$version=1;
					}	
				
					$query_operacion = " BEGIN ";
					$query_operacion.= " INSERT INTO ".$prefijo."VF_LOG_PROCESOS ";
					$query_operacion.= " ( ANO, PERIODO, CICLO, VERSION, CODPROCESO, DESCRIPCION, ESTADO, ";
					$query_operacion.= "  USUARIO, PLSQL, SIGUIENTE, REPETIBLE, FECHAI, FECHAPROCESO ) ";
					$query_operacion.= "  VALUES ";
					$query_operacion.= " ('$ano', '$per', '$cic',  $version, '$codproceso', '$descripcion', 99, ";
					$query_operacion.= "  'opizarro', '$dts', '0', '0', sysdate, to_date('".$fechaproceso."','DD-MM-YYYY') ) ;";					
					$query_operacion.= " COMMIT; END; ";					
				
					$parse_insert = ociparse($conexion, $query_operacion);
					ociexecute($parse_insert);
					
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
					
				} else {
				
					?><script>
						alert("Proceso deshabilitado <? echo $parametro ?>... ");
						location.href="index.php";
					</script><?				
				
				}
				
			}	
			
		} else {
			?><script>
				alert("Hay procesos en espera de ejecución ... ");
				location.href="index.php";
			</script><?	
		}	
	
	}

	?><script>
		location.href="index.php";
	</script><?	
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
