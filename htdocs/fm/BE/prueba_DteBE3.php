<?php 

    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: ../servicio_web/login.php");
        exit;
    }
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];   

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);
    
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) die("Error de conexión: " . $mysqli->connect_error);
    
    $descripcion_inicial = "Productos de ferreteria";
    $impresora = 1;

    include("../servicio_web/trae_parametro.php");
    $ambiente_ejecucion = paramx("$rutempresa", $locempresa, 'AMBIENTE', 'valor');
    $titulo_pagina = ($ambiente_ejecucion==1) ? 'BOLETA ELECTRÓNICA (AMBIENTE DE PRUEBAS)' : 'BOLETA ELECTRÓNICA';

    $numero_boleta = 11;     

    include("../servicio_web/DteBE3.php");
    genera_xml_boleta( $numero_boleta );

?>