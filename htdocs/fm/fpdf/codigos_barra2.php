<?php
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	include("../conectar.php");
	include ("../funciones/ean13.php");		
	
	$id_tabla=$_GET["idtabla"];
	if (!isset($id_tabla)) { 
		exit;
	}
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY id_campo ASC ";
	$rs_comprobar=mysql_query($busqueda_param);	
	$tabla=mysql_result($rs_comprobar,0,"tabla");		

	//=============================================================
	//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
	//=============================================================
	$contador=0; $ordenlista=0; $join="";
	$order=" ORDER BY ";
	$sql_busqueda = "SELECT ";
	$descripcion=mysql_result($rs_comprobar,$contador,"descripcion");		
	$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");		
	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$listar=mysql_result($rs_comprobar,$contador,"listar");		
		$editar=mysql_result($rs_comprobar,$contador,"editar");		
		$indice=mysql_result($rs_comprobar,$contador,"indice");		
		$ordenadopor=mysql_result($rs_comprobar,$contador,"ordenadopor");	
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
		$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
		$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
		$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
		$origen=mysql_result($rs_comprobar,$contador,"origen");	
		
		if ( $tipo<>"J" ) {
			if ( $origen=="JOIN" ) { 
				$sql_busqueda.= $nombre_tabla.".".$nombre_campo.", ";
			} else {
				$sql_busqueda.= $tabla.".".$nombre_campo.", ";
			}
		}	

		if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
		if ( $tipo=="J" ) { $join=" LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_indice; } 
		
		if ( $ordenadopor==1 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." ASC"; } 
		if ( $ordenadopor==2 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." DESC"; } 
		$contador++;
	} 
	$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
	$sql_busqueda.= " FROM ".$tabla;
	
	if ( $join<>"" ) { $sql_busqueda.= $join; }	
	
	//=======================================================================
	//     Recepcion de parametros de busqueda y configuracion de WHERE    
	//=======================================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		
		$cont_para=1; $contador=0; $where=" WHERE 1=1";
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$busqueda=mysql_result($rs_comprobar,$contador,"busqueda");		
			$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
			$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
			$origen=mysql_result($rs_comprobar,$contador,"origen");	
			$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
			$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");		
			if ( $busqueda==1 ) {
				if ( trim($array_cadena_busqueda[$cont_para])<>"" and trim($array_cadena_busqueda[$cont_para])<>'0' ) {
					if ( $tipo=="A" or $tipo=="T" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND upper(".$nombre_tabla.".".$nombre_campo.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						} else {
							$where.=" AND upper(".$tabla.".".$nombre_campo.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						}
					} 					
					if ( $tipo=="D" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$nombre_campo."='$array_cadena_busqueda[$cont_para]'"; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."='$array_cadena_busqueda[$cont_para]'"; 
						}
					} 
					if ( $tipo=="N" or $tipo=="B"   ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$nombre_campo."=".$array_cadena_busqueda[$cont_para]; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."=".$array_cadena_busqueda[$cont_para]; 
						}
					} 
					if ( $tipo=="J" ) {
						//$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
					} 
				}
				$cont_para++;
			}
			$contador++;
		} 		
	}
	
    $sql_busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $sql_busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $sql_busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $sql_busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
	
	$sql_busqueda.=$where;	

	$busqueda = $sql_busqueda;	
	
	//==========================================================================
	//                            ACTUALIZA LOS CODIGOS DE BARRAS
	//==========================================================================		
	$consulta = " SELECT * from articulos where borrado=0 ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
	
		$codarticulo=mysql_result($rs_tabla,$contador,"codarticulo");
	
		$codigobarras=genera_ean13($codarticulo);			
		$agrega = " UPDATE articulos SET codigobarras='$codigobarras' ";
		$agrega.= " WHERE codarticulo='$codarticulo' and borrado=0 ";
		$rs_agrega=mysql_query($agrega);

		$contador++;
	}		
	
	class PDF extends FPDF
	{
		function EAN13($x,$y,$barcode,$h=5,$w=.3)
		{
			$this->Barcode($x,$y,$barcode,$h,$w,11);
		}

		function Barcode($x,$y,$barcode,$h,$w,$len)
		{
			//Padding
			$barcode=str_pad($barcode,$len-1,'0',STR_PAD_LEFT);
			if($len==12)
				$barcode='0'.$barcode;
			//Add or control the check digit
			if(strlen($barcode)==13) {}
				//$barcode.=$this->GetCheckDigit($barcode);
			elseif(!$this->TestCheckDigit($barcode))
				$this->Error('Error codigo incorrecto');
			//Convert digits to bars
			$codes=array(
				'A'=>array(
					'0'=>'0001101','1'=>'0011001','2'=>'0010011','3'=>'0111101','4'=>'0100011',
					'5'=>'0110001','6'=>'0101111','7'=>'0111011','8'=>'0110111','9'=>'0001011'),
				'B'=>array(
					'0'=>'0100111','1'=>'0110011','2'=>'0011011','3'=>'0100001','4'=>'0011101',
					'5'=>'0111001','6'=>'0000101','7'=>'0010001','8'=>'0001001','9'=>'0010111'),
				'C'=>array(
					'0'=>'1110010','1'=>'1100110','2'=>'1101100','3'=>'1000010','4'=>'1011100',
					'5'=>'1001110','6'=>'1010000','7'=>'1000100','8'=>'1001000','9'=>'1110100')
				);

			$parities=array(
				'0'=>array('A','A','A','A','A','A'),
				'1'=>array('A','A','B','A','B','B'),
				'2'=>array('A','A','B','B','A','B'),
				'3'=>array('A','A','B','B','B','A'),
				'4'=>array('A','B','A','A','B','B'),
				'5'=>array('A','B','B','A','A','B'),
				'6'=>array('A','B','B','B','A','A'),
				'7'=>array('A','B','A','B','A','B'),
				'8'=>array('A','B','A','B','B','A'),
				'9'=>array('A','B','B','A','B','A')
				);
			$code='101';
			$p=$parities[$barcode{0}];
			for($i=1;$i<=6;$i++)
				$code.=$codes[$p[$i-1]][$barcode{$i}];
			$code.='01010';
			for($i=7;$i<=12;$i++)
				$code.=$codes['C'][$barcode{$i}];
			$code.='101';
			//Draw bars
			for($i=0;$i<strlen($code);$i++)
			{
				if($code{$i}=='1')
					$this->Rect($x+$i*$w,$y,$w,$h,'F');
			}
			//Print text uder barcode
			//$this->SetFont('Arial','',5);
			//$this->Text($x+7,$y+$h+6/$this->k,substr($barcode,-$len));
		}

		function GetCheckDigit($barcode)
		{
			//Compute the check digit
			$sum=0;
			for($i=1;$i<=11;$i+=2)
				$sum+=3*$barcode{$i};
			for($i=0;$i<=10;$i+=2)
				$sum+=$barcode{$i};
			$r=$sum%10;
			if($r>0)
				$r=10-$r;
			return $r;
		}

		function TestCheckDigit($barcode)
		{
			//Test validity of check digit
			$sum=0;
			for($i=1;$i<=11;$i+=2)
				$sum+=3*$barcode{$i};
			for($i=0;$i<=10;$i+=2)
				$sum+=$barcode{$i};
			return ($sum+$barcode{12})%10==0;
		}

		function UPC_A($x,$y,$barcode,$h=8,$w=.25)
		{
			$this->Barcode($x,$y,$barcode,$h,$w,12);
		}		
	}

	//$pdf=new PDF(); 
	define('EURO',$simbolomoneda);
	$pdf=new PDF (P,mm,array(216,279) );
	$pdf->Open();
	$pdf->AddPage();
	$pdf->SetFont('Arial','',5);
	
	$rs_articulo=mysql_query($busqueda);
	$filas=1; $x=15; $y=15; $c=0;
	
	$ancho=40; $alto=20;

	for ($i = 0; $i<mysql_num_rows($rs_articulo); $i++) {

		for ($c = 0; $c<5 && $i<mysql_num_rows($rs_articulo); $c++ ) {
			$descripcion=mysql_result($rs_articulo,$i,"descripcion_corta");
			$referencia=mysql_result($rs_articulo,$i,"referencia");
			$codigobarras=mysql_result($rs_articulo,$i,"codigobarras");
			$unidades_caja=mysql_result($rs_articulo,$i,"unidades_caja");
			$descripcion=substr($descripcion,$i,31);
			$preciodet=mysql_result($rs_articulo,$i,"precio_almacen");
			$preciomay=mysql_result($rs_articulo,$i,"precio_pvp");
			$preciodet=number_format($preciodet,0,",",".");
			$preciomay=number_format($preciomay,0,",",".");
		
			$pdf->SetFont('Arial','',8);
			$pdf->Text($x,$y,$referencia." (".$unidades_caja.")" );

			$pdf->EAN13($x,$y+2,$codigobarras);

			$pdf->SetFont('Arial','',8);    
		
			$pdf->Text($x,$y+10,"M:");
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+14,$y+10,$preciomay);
			$pdf->SetTextColor(0, 0, 0);			
			$pdf->Text($x,$y+13,"D:");
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+14,$y+13,$preciodet);
			$pdf->SetTextColor(0, 0, 0);			
			
			$i=$i+1;
			$x=$x+$ancho;
		}
		$x=15; $c=0; $i=$i-1;
		
		if ($filas==10) {
			$pdf->AddPage();
			$filas=1; $x=15; $y=15; $c=0;
		} else {
			$filas=$filas+1;
			$y=$y+$alto;
		}	

	}		
	$pdf->Output('Codbarras.pdf',D);

?>
