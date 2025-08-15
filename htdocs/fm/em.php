<?php

	include ("conectar.php");
	include ("funciones/enviar_mail.php"); 
	require "../includes/phpmailer/class.phpmailer.php";
	
    // envia_mail(
    // $host, 
    // $usermail,
    // $userpass,
	// $desde,
	// $nombredesde,
	// $destino,
	// $tema,
	// $texto,
	// $adjunto )
	
	$id_orden=2343;
	
	//mauricio.garcia@saxoline.cl
	//stecnico.chile@samsonite.com
	//naun.bravo@samsonite.com

	
	//envia_mail( 'smtp.intercity.cl', 'servicio.tecnico@saxoline.cl', 'st1765', 'servicio.tecnico@saxoline.cl', 'ST Saxoline Consulta Cliente', 'oscar.pizarro@facturemas.com', 'Servicio Tecnico', 'Estimados, por la OR: favor consultar aprobacion al cliente por el cosot asociado para terminar reparacion.', '' );
	envia_mail( 'smtp.intercity.cl', 'servicio.tecnico@saxoline.cl', 'st1765', 'servicio.tecnico@saxoline.cl', 'SisTec Saxoline', 'oscar.pizarro@facturemas.com', 'Consulta Cliente OR:'.$id_orden, "Estimados, por la OR:".$id_orden." favor solicitar aprobacion al cliente por el costo asociado para terminar reparacion.", '' );
	
	//Usuario: servicio.tecnico@saxoline.cl
	//Clave: st1765
	//Servidor SMTP: smtp.intercity.cl
	
?>