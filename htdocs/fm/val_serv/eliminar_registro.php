<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar_oracle.php");

	$lallave=$_GET["lallave"];
	$codproceso=$_GET["codproceso"];
	
	$array_llave=split("_",$lallave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;	
	$fpr=$array_llave[3];	
	$ver=$array_llave[4]*1;	

	$busqueda =" BEGIN ";
	$busqueda.=" DELETE FROM ".$prefijo."VF_LOG_PROCESOS ";
	$busqueda.=" WHERE ";
	$busqueda.=" ANO='$ano' AND ";
	$busqueda.=" PERIODO='$per' AND ";
	$busqueda.=" CICLO='$cic' AND ";
	$busqueda.=" FECHAPROCESO=to_date('$fpr','DD-MM-YYYY') AND ";
	
	$busqueda.=" VERSION='$ver' AND ";
	$busqueda.=" CODPROCESO='$codproceso' ;";
	$busqueda.=" COMMIT; END; ";
	
	$stmt = OCIParse($conexion, $busqueda);
	ociexecute($stmt);
	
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
