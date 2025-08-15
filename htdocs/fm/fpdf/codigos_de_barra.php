<?php
	header('Content-type: text/html; charset=utf-8');

	include("../conectar.php");

	//==========================================================
	//    Este encabezado permite a una rutina selecionar los
	//    registros que se filtraron en la pantalla del
	//    mantenedor
	//==========================================================
	
	//==========================================================
	//                 Recepcion de parámetros
	//==========================================================

	$cadena_busqueda=$_GET["cadena_busqueda"];
	$registro=$_GET["registro"];	
	$id_tabla=$_GET["idtabla"];
	
	//==========================================================

	
	if (!isset($id_tabla)) { 
		echo "No existe la tabla $id_tabla...";
		exit;
	}

	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda_param);

	if ( 0===mysql_num_rows($rs_comprobar) ) { 
		echo "No existen registros en el mantenedor para el codigo de tabla $id_tabla ...";
		exit;
	}	
	 
	//=============================================================
	//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
	//=============================================================
	$contador=0; $ordenlista=0; $join=""; $nombre_funcion="";
	$order=" ORDER BY ";
	$sql_busqueda = "SELECT ";
	$tabla=mysql_result($rs_comprobar,$contador,"tabla");	
	
	$archivodefuncion=mysql_result($rs_comprobar,$contador,"archivodefuncion");	
	$nombrefuncion=mysql_result($rs_comprobar,$contador,"nombrefuncion");	
	
	$habilita_header=trim(mysql_result($rs_comprobar,$contador,"habilita_header"));	
	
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
		$hijo=mysql_result($rs_comprobar,$contador,"hijo");	
		$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
		
		if ( ( $listar==1 or $editar==1 or $indice==1 ) and $origen<>"FUNCION" ) {
			if ( $origen=="JOIN" ) { 
				$sql_busqueda.= $nombre_tabla.".".$campo_descripcion.", ";
				$join.= " LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_campo;				
			} else {
				$sql_busqueda.= $tabla.".".$nombre_campo.", ";
			}			
		}	
		if ( $hijo<>"" ) { $nombre_campo_hijo=$hijo; $nombre_campo_padre=$nombre_campo; } 
		if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
		if ( $tipo=="J" ) { $join=" LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_indice; } 
		if ( $tipo=="K" and $listar==1 ) { $haycheck="SI"; } 
		
		if ( $ordenadopor==1 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." ASC"; } 
		if ( $ordenadopor==2 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." DESC"; } 

		if ( $origen=="FUNCION" ) {
			$nombre_funcion=$nombre_tabla;
		}
		
		$contador++;
	} 
	$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );

	//=================================================================================
	//   Aca se pueden agregar campos adicionales en la sentencia de busqueda
	//=================================================================================
	$sql_busqueda.= ", ".$tabla.".codigobarras ";
	//=================================================================================

	$sql_busqueda.= " FROM ".$tabla;
	
	if ( $nombre_funcion<>"" ) { require_once '../mantenedor/'.$nombre_funcion.'.php'; }
	if ( $join<>"" ) { $sql_busqueda.= $join; }
	
	//=======================================================================
	//                          Configuracion de WHERE    
	//=======================================================================
	$where=" WHERE 1=1"; 
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"" or $puntero_entrada<>"" ) {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		
		$cont_para=1; $contador=0; 
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$busqueda=mysql_result($rs_comprobar,$contador,"busqueda");		
			$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
			$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
			$origen=mysql_result($rs_comprobar,$contador,"origen");	
			$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");	
			$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
			$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");		
			$puntero=mysql_result($rs_comprobar,$contador,"puntero");		
			
			if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
			if ( $puntero==1 and $puntero_entrada<>"" ) { 
				if ( $tipo=="A" or $tipo=="T" or $tipo=="D" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."='".$puntero_entrada."'"; 
				} 
				if ( $tipo=="N" or $tipo=="B" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."=".$puntero_entrada; 
				} 
			} 
			if ( $busqueda==1 ) {
				if ( trim($array_cadena_busqueda[$cont_para])<>"" and trim($array_cadena_busqueda[$cont_para])<>'0' ) {
					if ( $tipo=="A" or $tipo=="T" or $tipo=="K" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND upper(".$nombre_tabla.".".$campo_descripcion.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						} else {
							$where.=" AND upper(".$tabla.".".$nombre_campo.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						}						
					} 					
					if ( $tipo=="D" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."='$array_cadena_busqueda[$cont_para]'"; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."='$array_cadena_busqueda[$cont_para]'"; 
						}
					} 
					if ( $tipo=="N" or $tipo=="B" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."=".$array_cadena_busqueda[$cont_para]; 
						}
					} 
					if ( $tipo=="J" ) {
						$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
					} 
				}
				$cont_para++;
			}
			$contador++;
		} 		
	}

	// Funcion que realiza un filtro al Query principal
	// Se pued eincluir un query para filtrar registros en la tabla que no se requieren
	if ( $archivodefuncion<>"" ) { 
		require_once $archivodefuncion.'.php'; 
		$filtro_where = $nombrefuncion($uj, $id_tabla, $local_user, $tabla);
		$where.=$filtro_where;
	}
	
	if ( $borrado_logico==2 ) { $where.=" AND ".$tabla . ".borrado=0 "; }
	if ( $ordenlista==1 ) { $where.=$order; }
	
	$sql_busqueda.=$where;
	
	//echo $sql_busqueda;

	//=============================================================================================================
	//    										 ACA COMIENZA LA RUTINA 
	//=============================================================================================================
	
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	include("../conectar.php");
	include ("../funciones/ean13.php");		
	include ("../funciones/trae_parametros.php");		

	$busqueda=$sql_busqueda;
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
			if(strlen($barcode)==13) { 
				//$barcode.=$this->GetCheckDigit($barcode);
			}	
			elseif(!$this->TestCheckDigit($barcode)) {
				//$this->Error('Error codigo incorrecto');
			}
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
	$tamanotextodescrip=param( 'tamanotextodescrip', 'valor' );	
	$tamanotextocodigo=param( 'tamanotextocodigo', 'valor' );	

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

			$pdf->SetFont('Arial','',$tamanotextocodigo);    
			$pdf->Text($x,$y,utf8_decode(strtoupper(substr($referencia,0,13)))." (".$unidades_caja.")" );
			$pdf->SetFont('Arial','',8);
			
			if ( $imprimepcompra==1 ) {
				$pdf->Text($x,$y+$cbarrafilaprecio,number_format($precio_compra,0,"","")."COM/".number_format($precio_cataiva,0,"","")."EMB" );
			}
			
			$pdf->SetFont('Arial','',$tamanotextodescrip);    
			$pdf->Text($x,$y+$cbarrafiladesc,utf8_decode(strtoupper(substr($descripcion,0,22))));
			$pdf->SetFont('Arial','',8);
			
			if ( $imprimecodigobarra==1 ) {
				$pdf->EAN13( $x, $y+$cbarrafilacodbarra, $codigobarras, $cbarraaltocodigo, $cbarraanchocodigo );
			}
				
			$pdf->SetFont('Arial','B',12);    
			$pdf->Text($x,$y+$cbarrafilapreciomayor-1,"MAYOR   :");

			$pdf->SetFont('Arial','B',$cbarratamtextoprecio);    
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+22,$y+$cbarrafilapreciomayor,$preciomay);
			$pdf->SetTextColor(0, 0, 0);			

			$pdf->SetFont('Arial','B',12);    
			$pdf->Text($x,$y+$cbarrafilapreciodetalle-1,"DETALLE:");

			$pdf->SetFont('Arial','B',$cbarratamtextoprecio);    
			$pdf->SetTextColor(255, 0, 0);
			$pdf->Text($x+22,$y+$cbarrafilapreciodetalle,$preciodet);
			$pdf->SetTextColor(0, 0, 0);			

			//$pdf->Text($x,$y+16,"C:");
			//$pdf->SetTextColor(255, 0, 0);
			//$pdf->Text($x+14,$y+16,$precio_cataiva );
			//$pdf->SetTextColor(0, 0, 0);	
			
			$i=$i+1;
			$x=$x+$cbarracoancho;
		}
		$x=15; $c=0; $i=$i-1;
		
		if ($filas==$cbarrafilas) {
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
<html>
	<head>
		<title>fpdf</title>
		<meta charset=utf-8">				
	</head>
	<body>
	</body>
</html>	

