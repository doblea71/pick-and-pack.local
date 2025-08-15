<?php
	// Conexión a la BD Oracle
	
	$prefijo='hfc.';
	$mysql="NO";	
	
	$Usuario="hpena"; 
	$Password="javitopc98";
	$Servidor='cl-procesosdata.cl.attla.corp/xe';	

	//$conexion = oci_connect( $Usuario, $Password, $Servidor );
	
	$Usuario="vf"; 
	$Password="vf";
	$Servidor='cl-ealegria/vf';
	
	//$conexion = oci_connect( $Usuario, $Password, $Servidor );
	
	$Usuario="hfc_cons"; 
	$Password="hfc08";
	$Servidor='hestia/hfc';
	
	$conexion = oci_connect( $Usuario, $Password, $Servidor );
?>