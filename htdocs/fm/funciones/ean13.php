<?
	function genera_ean13($codigoin)
	{	
		$codaux=$codigoin;
		while (strlen($codaux)<6) {
			$codaux="0".$codaux;
		}

		// 780 representa a CHILE, 000 representa la empresa y los siguientes representan el producto
		// Mas informacion en: http://www.planetacodigo.com/planeta/4009/ean-13/
				
		$codigoean13="780000".$codaux;
		$pares=$codigoean13[0] + $codigoean13[2] + $codigoean13[4] + $codigoean13[6] + $codigoean13[8] + $codigoean13[10];
		$impares=$codigoean13[1] + $codigoean13[3] + $codigoean13[5] + $codigoean13[7] + $codigoean13[9] + $codigoean13[11];
		$impares=$impares * 3;
		$total=$impares + $pares;
		$resto = $total % 10;
		if($resto == 0){
			$valor = 0;
		} else {
			$valor = 10 - $resto;
		}
		$codigoean13=$codigoean13."".$valor;		

		return $codigoean13;	
	}
?>
