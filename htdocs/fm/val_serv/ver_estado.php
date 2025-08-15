<?php
	
	//=================================================
	// ESTADO DE LA EJECUICON DE DTS EN SQLSERVER
	//=================================================
	//		0,  Error
	//		1,  Correcto
	//		2,	Reintento (sólo pasos)
	//		3,	Cancelado
	//		4,  Mensaje en curso
	//		5,	Desconocido
	//=================================================
	
	include ("../navegador.php");
	include ("../conectar_oracle.php");

	$parametro=$_GET["parametro"];
	$lallave=$_GET["lallave"];
	$fechainicio=$_GET["fechainicio"];
	
	$array_llave=split("_",$lallave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;	
	$fechaproceso=$array_llave[3];	
	$ver=$array_llave[4]*1;	

	$busqueda =" SELECT * FROM ".$prefijo."vf_procesos where CODPROCESO=$parametro AND ESTADO>0 ";

	$parsed = ociparse($conexion, $busqueda);
	ociexecute($parsed);
	$nrows = ocifetchstatement($parsed, $results);
				
	if ( $nrows>0 ) { 
			
		$val=$results["COLV"][0];
		$validacion=$val;
		
		if ( $val=='CA' ) { $validacion='CFA'; }
		if ( $val=='CV' ) { $validacion='CVF'; }
		if ( $val=='PP' ) { $validacion='VF'; }
					
		$serverName = "chistgsit054";
		$connectionInfo = array( "Database"=>"msdb", 'ReturnDatesAsStrings'=>true );
		$conn = sqlsrv_connect( $serverName, $connectionInfo);

		if( $conn === false ) {
			echo "No puedo conectarme a SQLServer...</br>";
			die( print_r( sqlsrv_errors(), true));
		}
				
		$tsql = " select "; 
		$tsql.= " start_execution_date, ";
		$tsql.= " last_executed_step_date, j.name, "; 
		$tsql.= " step_name, message, run_status ";
		$tsql.= " from dbo.sysjobactivity a ";
		$tsql.= " left join msdb.dbo.sysjobs j on a.job_id=j.job_id ";
		$tsql.= " left join dbo.sysjobhistory h on a.job_history_id=h.instance_id ";
		$tsql.= " where j.name='$validacion' ";
		$tsql.= " and DATEDIFF(DAY, convert(datetime, start_execution_date,126), convert(datetime, '$fechainicio', 126)) = 0  ";
		$tsql.= " order by start_execution_date DESC ";				
				
		$getReview = sqlsrv_query( $conn, $tsql);

		$reviewCount = 0;
		if ( sqlsrv_fetch( $getReview ) ) {
		
			echo 'Fecha de Inicio Ejecucion: '.sqlsrv_get_field( $getReview, 0, SQLSRV_PHPTYPE_STRING("UTF-8") ) ;
			echo "<br><br>"; 
			echo 'Fecha Ejecucion ultimo paso: '.sqlsrv_get_field( $getReview, 1, SQLSRV_PHPTYPE_STRING("UTF-8") ) ;
			echo "<br><br>"; 
			echo 'Nombre del Proceso :'.sqlsrv_get_field( $getReview, 2 ) ;
			echo "<br><br>"; 
			echo 'Descripcion :'.sqlsrv_get_field( $getReview, 3 ) ;
			echo "<br><br>"; 
			$estado=sqlsrv_get_field( $getReview, 4 );
			
			if ( $estado===1 ) { echo 'Estado: '.$estado.' Proceso termino corectamente...'; }
			if ( $estado===0 ) { echo 'Estado: '.$estado.' Proceso NO termino corectamente...'; }

			if ( $last_executed_step_date===NULL AND $estado===NULL ) { echo 'Estado: En ejecucion ...'; }
					
			$reviewCount++;
		} else {
			?><script>
				alert("Proceso no esta ingresado para ejecucion en SQL Server...");
			//	location.href="index.php";			
			</script><?	
		}	

		sqlsrv_free_stmt( $getReview);
		sqlsrv_close( $conn);	

		?><script>
			//alert("Llama proceso <? echo  $tsql ?>");
			//	location.href="index.php";			
		</script><?	
					
	} else {
				
		?><script>
			alert("No hay registros para este proceso ... ");
			//location.href="index.php";
		</script><?				
	}		
	
	if ( $parametro==1 ) {
		echo "<br>"; 
		echo 'Fecha de Alta<br>';
		echo '=============<br>';
		echo 'Valida que la Fecha de Alta tenga un valor valido y distinto de 1950, la cual se utiliza para las fechas de baja.';
	}
	if ( $parametro==2 ) {
		echo "<br>"; 
		echo 'Fecha de Baja<br>';
		echo '=============<br>';
		echo 'Valida que la fecha de baja del servicio tenga un valor válido y distinto de nulo';
	}
	if ( $parametro==3 ) {
		echo "<br>"; 
		echo 'Importe<br>';
		echo '=============<br>';
		echo 'Valida que el importe tenga un valor distinto de nulo';
	}
	if ( $parametro==4 ) {
		echo "<br>"; 
		echo 'RUT<br>';
		echo '=============<br>';
		echo 'Valida que el RUT no sea nulo y el largo no sea mayor que 8';
	}
	if ( $parametro==5 ) {
		echo "<br>"; 
		echo 'ASB TV<br>';
		echo '=============<br>';
		echo 'Valida si el cliente tiene algún cobro por adicional de TV (Ejemplo Canal Premiun, Deco adicional, etc.), también tenga cobro por base del servicio TV.';
	}
	if ( $parametro==6 ) {
		echo "<br>"; 
		echo 'ASB INT<br>';
		echo '=============<br>';
		echo 'Valida si el cliente tiene algún cobro por adicional de Internet (Ejemplo Mayor Banda Ancha, etc.), también tenga cobro por base del servicio Internet.';
	}
	if ( $parametro==7 ) {
		echo "<br>"; 
		echo 'ASB Telefonia<br>';
		echo '=============<br>';
		echo 'Valida si el cliente tiene algún cobro por adicional de Telefonía (Ejemplo Paquete de minutos, etc.), también tenga cobro por base del servicio telefonia.';
	}
	if ( $parametro==8 ) {
		echo "<br>"; 
		echo 'Traslape de Fechas<br>';
		echo '=============<br>';
		echo 'Valida que la fecha de alta no sea mayor a la fecha de baja. ';
	}
	if ( $parametro==9 ) {
		echo "<br>"; 
		echo 'Facturacion Negativa<br>';
		echo '=============<br>';
		echo 'Valida que la suma del Importe mas el Prorrateo de cada servicio del cliente el valor sea positivo. Si el resultado es negativo no puede ser emitida la factura ya que en Chile no se permite la generación de boletas con valores negativos. ';
	}
	if ( $parametro==10 ) {
		echo "<br>"; 
		echo 'Inconsistencia de Play<br>';
		echo '=============<br>';
		echo 'Está deshabilitada esta validación';
	}
	if ( $parametro==11 ) {
		echo "<br>"; 
		echo 'Cargos Duplicados<br>';
		echo '=============<br>';
		echo 'Valida todos los Planes, a excepción de los DECOS debido a que el cliente puede tener más de uno y de la suspensión de éstos. Actualmente los planes que no se analizan son: "tv_deco2"; "tv_deco3"; "tv_setopb"; "RecEAdi01"; “tv_stbredu”; “tv_decoent”; “deco_enthd”; “deco_sphd”; “RecTvAdi01”.Se cuentan los registros que poseen los siguientes campos iguales: Rut - Plan – Combo – Fecha Alta – Fecha Baja – Importe - Prorrateo. Si la cuenta es mayor que 1 se informan para que sean corregidos.';
	}
	if ( $parametro==12 ) {
		echo "<br>"; 
		echo 'DECOS Duplicados<br>';
		echo '=============<br>';
		echo 'Valida que el cliente tenga servicio de TV, que la clave sea “setopb” y el grupo sea “TV_equip” y que tenga más de 4 registros iguales, donde se repita RUT, nombre de cliente, clave, grupo, fecha alta y fecha baja. Un cliente puede tener  hasta 4 Decos.';
	}
	if ( $parametro==13 ) {
		echo "<br>"; 
		echo 'Mas de una Base vigente<br>';
		echo '=============<br>';
		echo 'Valida los clientes que tienen repetidos servicios del tipo de servicio base y que la fecha de baja del producto es 1 del 1 de 1950.';
	}
	if ( $parametro==14 ) {
		echo "<br>"; 
		echo 'Clientes con Saldo<br>';
		echo '=============<br>';
		echo 'Valida que la facturación anterior menos los pagos mas los ajustes no sea mayor que cero.';
	}
	if ( $parametro==16 ) {
		echo "<br>"; 
		echo 'Fecha llamada v/s fecha alta<br>';
		echo '=============<br>';
		echo 'Valida que  el tráfico telefónico informado en el archivo de Tráfico de los clientes no esté fuera del período que tiene contratado y facturado.';
	}
	if ( $parametro==17 ) {
		echo "<br>"; 
		echo 'Paquete de Minutos<br>';
		echo '=============<br>';
		echo 'Hay llamadas de Servicio Local Medido que deben ir en cero, debido a que el cliente tiene un paquete de minutos. Se revisa que se esté cobrando correctamente, es decir, si el cliente tiene 400 minutos libres que sólo tenga 400 minutos a valor cero y el resto se esté cobrando. También se controla que los clientes no tengan cobros si no han utilizado todos los minutos del plan. ';
	}
	if ( $parametro==18 ) {
		echo "<br>"; 
		echo 'Mas de un mes de Cobro<br>';
		echo '=============<br>';
		echo 'Se valida que  lo facturado no se mayor de un mes';
	}
	if ( $parametro==19 ) {
		echo "<br>"; 
		echo 'Anteriores al Proceso<br>';
		echo '=============<br>';
		echo 'Se valida los productos cuya fecha de baja es anterior a la fecha del rango de la facturación (16 al 15).';
	}
	if ( $parametro==21 ) {
		echo "<br>"; 
		echo 'Facturación Abultada<br>';
		echo '=============<br>';
		echo 'Se valida que el monto de la facturación por cliente no sea mayor a 100.000 pesos ';
	}
	if ( $parametro==22 ) {
		echo "<br>"; 
		echo 'Prorrateo con Problemas<br>';
		echo '=============<br>';
		echo 'Valida que el valor del prorrateo sea distinto de cero y los días de prorrateo sean mayor a cero. También que el prorrateo sea igual a cero y entonces los días de prorrateo deben ser cero.';
	}
	if ( $parametro==24 ) {
		echo "<br>"; 
		echo 'Repactaciones no Aplicadas<br>';
		echo '=============<br>';
		echo 'Valida los clientes que están ingresados en el archivo de repactaciones y no están en el archivo de servicios facturados.';
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
