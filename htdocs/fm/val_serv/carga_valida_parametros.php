<?php
	include ("../navegador.php");
	include ("../conectar_oracle.php");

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
		
		$tsql = 'EXEC xp_cmdshell ';
		$tsql.= "'dtexec /f ";
		$tsql.= '"E:\Procesos_EALEGRIA\VF_DTS\VF_DTS\parametro.dtsx"';
		$tsql.= "';";

		$stmt = sqlsrv_query( $conn, $tsql);
		sqlsrv_close( $conn);		
			
	} else {
		?><script>
			alert("Hay procesos en espera de ejecución ... ");
			location.href="index.php";
		</script><?	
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
