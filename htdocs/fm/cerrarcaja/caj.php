<?php

	$Usuario="root";  
	$Password="mp5252";
	$Servidor="localhost"; 
	$BaseDeDatos="joomla";

	$conexion=mysql_connect($Servidor,$Usuario,$Password) or die("Error: El servidor no puede conectar con la base de datos");
	$descriptor=mysql_select_db($BaseDeDatos,$conexion);
	
	$llena_caja = " TRUNCATE TABLE cajadiaria ";
	$rs_caja=mysql_query($llena_caja);

	$llena_caja = " INSERT INTO cajadiaria ( id, documento, mediopago, nombremp, total ) "; 
	$llena_caja.= " SELECT '', 'boletas', codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
	$llena_caja.= " FROM facturas f ";
	$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
	$llena_caja.= " WHERE boleta>0 AND estado>0 ";
	$llena_caja.= " group by codformapagof ";
	$rs_caja=mysql_query($llena_caja);
	
	$llena_caja = " INSERT INTO cajadiaria ( id, documento, mediopago, nombremp, total ) "; 
	$llena_caja.= " SELECT '', 'facturas', codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
	$llena_caja.= " FROM facturas f ";
	$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
	$llena_caja.= " WHERE numfacturaimpresa>0 AND estado>0 ";
	$llena_caja.= " group by codformapagof ";
	$rs_caja=mysql_query($llena_caja);
	
	return;
?>
