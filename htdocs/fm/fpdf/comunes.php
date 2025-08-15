<?
class PDF extends FPDF
{
	function Header($imagenfacguia,$equis,$yy,$anch,$alt)
	{
		//Logo
		//$this->Image('./logo/logo.jpg',20,8,150);

		//$this->Image('./logo/' . $imagenfacguia, $equis, $yy, $anch, $alt);
		//$this->Image( './logo/footer_informe_tecnico.jpg', 20, 300, 500, 100 );
		//$this->Cell(0,10,'Facturación y Control de Inventario WEB - www.facturemas.com - 2010',0,0,'C');
		
		//$this->Ln(5);	
	}

	//Pie de pgina
	function Footer()
	{
		// $this->SetFont('Arial','',6);
		//$this->SetY(-10);
		//$this->Cell(0,10,'Facturación y Control de Inventario WEB - www.facturemas.com - 2010',0,0,'C');
		
		//$this->Image( './logo/footer_informe_tecnico.jpg', 20, 300, 500, 100 );
		
	}

}
?>