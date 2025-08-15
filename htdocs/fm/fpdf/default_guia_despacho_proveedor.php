<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");


	$pdf=new PDF();
	$pdf->Open();
	$pdf->AddPage();
	$pdf->Header("default_guia_despacho_proveedor.jpg",0,0,210,295);

	// Se recupera el numero de guia de despacho desde el parametro
	$codalbaran=$_GET["codalbaran"];
	$codproveedor=$_GET["codproveedor"];
	  
	$consulta =" SELECT codfactura, iva, albaranesp.codproveedor as codpro, codalbaran, proveedores.nombre as nombre, proveedores.nif as arut, ";
	$consulta.=" albaranesp.fecha as fecha, albaranesp.observacion as obs, totalalbaran, estado";
    $consulta.=" FROM albaranesp";
    $consulta.=" LEFT JOIN proveedores ON albaranesp.codproveedor=proveedores.codproveedor";
    $consulta.=" WHERE albaranesp.codalbaran='$codalbaran' AND albaranesp.codproveedor='$codproveedor' AND albaranesp.borrado=0";

	$resultado = mysql_query($consulta, $conexion);
	$lafila=mysql_fetch_array($resultado);

	$observacion=$lafila["obs"];

    $fecha = implota($lafila["fecha"]);
	$dia1=substr($fecha,0,2);
	$mes1=substr($fecha,3,2);
	$mes1=mes($mes1);
	$ano1=substr($fecha,6,4);
	
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','B',11);	
	
    $pdf->Ln(20);
	$pdf->Cell(115);
	$pdf->Cell(10,4,$codalbaran,0,0,'L',0);
		
	$pdf->Ln(31);
	$pdf->Cell(120);
	$pdf->Cell(12,4,$dia1." de ",0,0,'L',0);
	$pdf->Cell(30,4,$mes1." de ",0,0,'L',0);
	$pdf->Cell(10,4,$ano1,0,0,'L',0);
	
	$pdf->Ln(6);
	
	$pdf->Cell(22);
    $pdf->Cell(125,5,$lafila["nombre"],0,0,'L',0);
	$pdf->Ln(1);
	$pdf->Cell(22);
    $fecha = implota($lafila["fecha"]);
    	
    //Calculamos la direccion
	$sel_direccion="SELECT * FROM proveedores WHERE codproveedor='$codproveedor'";
	$rs_dir=mysql_query($sel_direccion);
	$direccion=mysql_result($rs_dir,0,"direccion");
	$codigoprovincia=mysql_result($rs_dir,0,"codprovincia");
	$dircodpostal=mysql_result($rs_dir,0,"codpostal");
	$dirlocalidad=mysql_result($rs_dir,0,"localidad");
	$dirtelefono=mysql_result($rs_dir,0,"telefono");
	$dirmovil=mysql_result($rs_dir,0,"movil");
	
    //Consultamos la comuna o localidad
	$pdf->Ln(5);
	$pdf->Cell(22);
	$pdf->Cell(130,4, $direccion,0,0,'L',0);
	$pdf->Cell(50,4, $dirlocalidad,0,0,'L',0);
	
	// Mostramos el ciudad y fono
    $pdf->Ln(6);
	$pdf->Cell(15);	
	$pdf->Cell(57,4, $codigoprovincia,0,0,'L',0);	
	$pdf->Cell(50,4, $dirtelefono ."  Cel: ". $dirmovil,0,0,'L',0);
	
	// Mostramos el Giro Cliente
    $pdf->Ln(6);
	$pdf->Cell(15);
	$pdf->Cell(133,4,$girocliente,0,0,'L',0);
	
	//Imprimimos el rut
	$pdf->Cell(35,4,$lafila["arut"],0,0,'L',0);
	$pdf->Ln(6);
	
	//Imprimimos numero factura
	$pdf->Cell(150);
	$pdf->Cell(35,4,$lafila["codfactura"],0,0,'L',0);
	$pdf->Ln(30);	
	
    //ahora mostramos las lneas de la nota de credito
	$consulta2 = "Select * from albalineap where codalbaran='$codalbaran' AND codproveedor='$codproveedor' order by numlinea";
    $resultado2 = mysql_query($consulta2, $conexion);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
		$pdf->Cell(1);
		$contador++;
		  
		$codarticulo=mysql_result($resultado2,$lineas,"codigo");
		$pdf->Cell(5);
		$pdf->Cell(11,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'R');	
			  
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo'";
		$rs_articulos=mysql_query($sel_articulos);
			  
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
		$referencia = mysql_result($rs_articulos,0,"referencia");
		
		$pdf->Cell(2);		
		$pdf->Cell(36,4,$referencia,0,0,'L');
		
		$pdf->Cell(2);		
		$pdf->Cell(90,4,$acotado,0,0,'L');
			  
		$precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
		$pdf->Cell(11,4,$precio2,0,0,'R');
		  
		if (mysql_result($resultado2,$lineas,"dcto")==0) 
		{
			$pdf->Cell(15,4,"",0,0,'C');
		} 
		else 
		{ 
			$pdf->Cell(15,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'C');
		}
		  
		$importe2= number_format(mysql_result($resultado2,$lineas,"importe"),0,",",".");	  
		  
		$pdf->Cell(13,4,$importe2,0,0,'R');
		$pdf->Ln(5);	

		//vamos acumulando el importe
		$importe=$importe + mysql_result($resultado2,$lineas,"importe");
		$contador=$contador + 1;
		$lineas=$lineas + 1;	    
	}
	$pdf->Cell(10);

	// Parametro global Cantidad de filas en el detalle
	while ($contador<10)
	{
		$pdf->Cell(26,4,"",0,0,'C');
		$pdf->Ln(1);	
		$contador=$contador +1;
	}
		  
	//Calculamos los valores del final de la nota de credito
    $importe4=number_format($importe,0,",",".");	

	$ivai=$lafila["iva"];
	$impo=$importe*($ivai/100);
	$impo=sprintf("%01.2f", $impo); 
	$total=$importe+$impo; 
	$total=sprintf("%01.2f", $total);
	$impo=number_format($impo,0,",",".");	

    $total=sprintf("%01.2f", $total);
	$total2= number_format($total,0,",",".");	

	//Se imprime la observacion
	$largoobs=strlen($observacion);
	if (strlen($observacion)>50) {
		$YY=-1; $sigue=true; $puntero=0;
		while ($sigue and $YY<50) {

			$YY=strpos($observacion," ",$YY+1);
			if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
			
		}
		$linea2=substr($observacion,$puntero+1,$largoobs);
		$observacion=substr($observacion,0,$puntero);
	}
	$pdf->SetY(200);
	$pdf->Cell(10);
	$pdf->Cell(35,4,$observacion,0,0,'L',0);
	$pdf->Ln(8);
	$pdf->Cell(10);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);	
	
	//Calculamos de numero a palabras
	$nw = new Numbers_Words();
	
	$palabras_salto=$nw->toWords(round($total,0), "es");
	$palabras_salto.=" pesos";
	$largopalabra=strlen($palabras_salto);
	if (strlen($palabras_salto)>50) {
		$YY=-1; $sigue=true; $puntero=0;
		while ($sigue and $YY<50) {

			$YY=strpos($palabras_salto," ",$YY+1);
			if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
			
		}
		$linea2=substr($palabras_salto,$puntero+1,$largopalabra);
		$palabras_salto=substr($palabras_salto,0,$puntero);
	}
	
	$pdf->SetY(240);
	$pdf->Cell(10);
	$pdf->Cell(35,4,"Son: ".$palabras_salto,0,0,'L',0);
	$pdf->Ln(8);
	$pdf->Cell(20);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);
	
	$pdf->SetY(210);
	$pdf->Ln(19);		
	$pdf->Cell(150);
    $pdf->Cell(32,4,$importe4,0,0,'R',0);
	$pdf->Ln(5);

	$pdf->Cell(143);
	$pdf->Cell(20,4,"IVA :".$lafila["iva"]."%",0,0,'L',0);
	$pdf->Cell(19,4,$impo,0,0,'R',0);	
	$pdf->Ln(5);
		
	$pdf->Cell(150);
	$pdf->Cell(32,4,$total2,0,0,'R',0);

    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	$pdf->Output();
?> 
