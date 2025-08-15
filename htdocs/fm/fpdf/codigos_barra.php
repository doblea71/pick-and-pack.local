<?php
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	include("../conectar.php");
	include ("../funciones/ean13.php");		
	include ("../funciones/trae_parametros.php");		
	
	$referencia=$_GET["referencia"];
	$codproproveedor=$_GET["codproproveedor"];
	$codoriginal=$_GET["codoriginal"];
	$descripcion=$_GET["descripcion"];
	$codfamilia=$_GET["codfamilia"];
	$codsubfamilia=$_GET["codsubfamilia"];
	$codproveedor=$_GET["codproveedor"];
	$codpais=$_GET["codpais"];

	$cadena_busqueda=$_GET["cadena_busqueda"];

	$where="1=1";
	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	if ($codproveedor <> 0) { $where.=" AND (articulos.codproveedor1='$codproveedor' OR articulos.codproveedor2='$codproveedor')"; }
	if ($codpais <> 0) { $where.=" AND proveedores.codpais='$codpais'"; }	
	
	$where.=" ORDER BY referencia ASC";
	$busqueda="SELECT articulos.observaciones, articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, ";
	$busqueda.=" articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,";
	$busqueda.=" articulos.precio_almacen, articulos.precio_pvp, articulos.precio_iva, precio_compra, precio_cataiva,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1, ";
	$busqueda.=" unidades_caja, codigobarras ";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
    $busqueda.=" Where articulos.borrado=0 AND ".$where;		
	
	//==========================================================================
	//                            ACTUALIZA LOS CODIGOS DE BARRAS
	//==========================================================================		
	$consulta = " SELECT * from articulos where borrado=0 ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
	
		$codarticulo=mysql_result($rs_tabla,$contador,"codarticulo");
		$codigobarras=mysql_result($rs_tabla,$contador,"codigobarras");
		
		if ( $codigobarras=="" ) {
			$codigobarras=genera_ean13($codarticulo);			
			$agrega = " UPDATE articulos SET codigobarras='$codigobarras' ";
			$agrega.= " WHERE codarticulo='$codarticulo' and borrado=0 ";
			$rs_agrega=mysql_query($agrega);
		}	

		$contador++;
	}		
	
	class PDF extends FPDF
	{
		var $javascript;
		var $n_js;

		function IncludeJS($script) {
			$this->javascript=$script;
		}

		function _putjavascript() {
			$this->_newobj();
			$this->n_js=$this->n;
			$this->_out('<<');
			$this->_out('/Names [(EmbeddedJS) '.($this->n+1).' 0 R]');
			$this->_out('>>');
			$this->_out('endobj');
			$this->_newobj();
			$this->_out('<<');
			$this->_out('/S /JavaScript');
			$this->_out('/JS '.$this->_textstring($this->javascript));
			$this->_out('>>');
			$this->_out('endobj');
		}

		function _putresources() {
			parent::_putresources();
			if (!empty($this->javascript)) {
				$this->_putjavascript();
			}
		}

		function _putcatalog() {
			parent::_putcatalog();
			if (!empty($this->javascript)) {
				$this->_out('/Names <</JavaScript '.($this->n_js).' 0 R>>');
			}
		}
	
		function AutoPrint($dialog=false)
		{
			//Open the print dialog or start printing immediately on the standard printer
			$param=($dialog ? 'true' : 'false');
			$script="print($param);";
			$this->IncludeJS($script);
		}	
		
		function AutoPrintToPrinter($server, $printer, $dialog=false)
		{
			//Print on a shared printer (requires at least Acrobat 6)
			$script = "var pp = getPrintParams();";
			if($dialog)
				$script .= "pp.interactive = pp.constants.interactionLevel.full;";
			else
				$script .= "pp.interactive = pp.constants.interactionLevel.automatic;";
			$script .= "pp.printerName = '\\\\\\\\".$server."\\\\".$printer."';";
			$script .= "print(pp);";
			$this->IncludeJS($script);
		}		
	
		//function EAN13($x,$y,$barcode,$h,$w=.3)
		function EAN13( $x,$y,$barcode,$h,$w )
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
				//$this->Error('Error codigo incorrecto');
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
			$this->SetFont('Arial','',5);
			$this->Text($x+7,$y+$h+6/$this->k,substr($barcode,-$len));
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

	//=================================================
	//    SE RECUPERAN PARAMETROS
	//=================================================

	$cbarracolumnas=param( 'cbarracolumnas', 'valor' );	
	$cbarracoancho=param( 'cbarracoancho', 'valor' );	
	$cbarracoalto=param( 'cbarracoalto', 'valor' );	
	$cbarrafilas=param( 'cbarrafilas', 'valor' );	
	$cbarratamtextoprecio=param( 'cbarratamtextoprecio', 'valor' );	
	$cbarrafilapreciodetalle=param( 'cbarrafilapreciodetalle', 'valor' );	
	$cbarrafilaprecio=param( 'cbarrafilaprecio', 'valor' );	
	$cbarrafiladesc=param( 'cbarrafiladesc', 'valor' );	
	$cbarrafilacodbarra=param( 'cbarrafilacodbarra', 'valor' );	
	$cbarrafilapreciomayor=param( 'cbarrafilapreciomayor', 'valor' );	
	$cbarraaltocodigo=param( 'cbarraaltocodigo', 'valor' );	
	$cbarraanchocodigo=param( 'cbarraanchocodigo', 'valor' );	
	$imprimecodigobarra=param( 'imprimecodigobarra', 'estado' );	
	$imprimepcompra=param( 'imprimepcompra', 'estado' );	

	//=================================================
	
	//$pdf=new PDF(); 
	define('EURO',$simbolomoneda);
	$pdf=new PDF (P,mm,array(216,279) );
	$pdf->Open();
	$pdf->AddPage();
	$pdf->SetFont('Arial','',5);
	
	$rs_articulo=mysql_query($busqueda);
	$filas=1; $x=15; $y=15; $c=0;
	
	//$ancho=50; $cbarracoalto=25;

	for ($i = 0; $i<mysql_num_rows($rs_articulo); $i++) {

		for ($c = 0; $c<$cbarracolumnas && $i<mysql_num_rows($rs_articulo); $c++ ) {
			$descripcion=mysql_result($rs_articulo,$i,"descripcion");
			$referencia=mysql_result($rs_articulo,$i,"referencia");
			$codigobarras=mysql_result($rs_articulo,$i,"codigobarras");
			$unidades_caja=mysql_result($rs_articulo,$i,"unidades_caja");
			$descripcion=substr($descripcion,0,31);
			$preciodet=mysql_result($rs_articulo,$i,"precio_almacen");
			$preciomay=mysql_result($rs_articulo,$i,"precio_pvp");
			$precio_cataiva=mysql_result($rs_articulo,$i,"precio_cataiva");
			$precio_compra=mysql_result($rs_articulo,$i,"precio_compra");
			$preciodet=number_format($preciodet,0,",",".");
			$preciomay=number_format($preciomay,0,",",".");
		
			$pdf->SetFont('Arial','',8);

			$pdf->Text($x,$y,$referencia." (".$unidades_caja.")" );
			
			if ( $imprimepcompra==1 ) {
				$pdf->Text($x,$y+$cbarrafilaprecio,number_format($precio_compra,0,"","")."AB/".number_format($precio_cataiva,0,"","")."CD" );
			}
			
			$pdf->Text($x,$y+$cbarrafiladesc,$descripcion);
			
			if ( $imprimecodigobarra==1 ) {
				$pdf->EAN13( $x, $y+$cbarrafilacodbarra, $codigobarras, $cbarraaltocodigo, $cbarraanchocodigo );
			}
				
			$pdf->SetFont('Arial','',$cbarratamtextoprecio);    
		
			$pdf->Text($x,$y+$cbarrafilapreciomayor,"M:");
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+14,$y+$cbarrafilapreciomayor,$preciomay);
			$pdf->SetTextColor(0, 0, 0);			

			$pdf->Text($x,$y+$cbarrafilapreciodetalle,"D:");
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+14,$y+$cbarrafilapreciodetalle,$preciodet);
			$pdf->SetTextColor(0, 0, 0);			

			//$pdf->Text($x,$y+16,"C:");
			//$pdf->SetTextColor(255, 0, 0);
			//$pdf->Text($x+14,$y+16,$precio_cataiva );
			//$pdf->SetTextColor(0, 0, 0);	
			
			$i=$i+1;
			$x=$x+$cbarracoancho;
		}
		$x=15; $c=0; $i=$i-1;
		
		if ( $filas==$cbarrafilas ) {
			$pdf->AddPage();
			$filas=1; $x=15; $y=15; $c=0;
		} else {
			$filas=$filas+1;
			$y=$y+$cbarracoalto;
		}	

	}		
	//$pdf->AutoPrint(true);
	//$pdf->AutoPrintToPrinter('desapc', 'termica', true);
	
	$pdf->Output('Codbarras.pdf',D);

?>
