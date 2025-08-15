<?
	function implota($fecha) // bd2local
	{
		if (($fecha == "") || ($fecha == "0000-00-00"))
			return "";
		$vector_fecha = explode("-",$fecha);
		$aux = $vector_fecha[2];
		$vector_fecha[2] = $vector_fecha[0];
		$vector_fecha[0] = $aux;
		return implode("/",$vector_fecha);
	}

	function explota($fecha) // local2bd
	{
		$vector_fecha = explode("/",$fecha);
		$aux = $vector_fecha[2];
		$vector_fecha[2] = $vector_fecha[0];
		$vector_fecha[0] = $aux;
		return implode("-",$vector_fecha);
	};

	function mes($mes) 
	{
		if ($mes == "01") return "Enero";
		if ($mes == "02") return "Febrero";
		if ($mes == "03") return "Marzo";
		if ($mes == "04") return "Abril";
		if ($mes == "05") return "Mayo";
		if ($mes == "06") return "Junio";
		if ($mes == "07") return "Julio";
		if ($mes == "08") return "Agosto";
		if ($mes == "09") return "Septiembre";
		if ($mes == "10") return "Octubre";
		if ($mes == "11") return "Noviembre";
		if ($mes == "12") return "Diciembre";
	};

	function restaFechas($dFecIni, $dFecFin)
	{
		$dFecIni = str_replace("-","",$dFecIni);
		$dFecIni = str_replace("/","",$dFecIni);
		$dFecFin = str_replace("-","",$dFecFin);
		$dFecFin = str_replace("/","",$dFecFin);

		ereg( "([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecIni, $aFecIni);
		ereg( "([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecFin, $aFecFin);

		$date1 = mktime(0,0,0,$aFecIni[2], $aFecIni[1], $aFecIni[3]);
		$date2 = mktime(0,0,0,$aFecFin[2], $aFecFin[1], $aFecFin[3]);

		return round(($date2 - $date1) / (60 * 60 * 24));
	}

?>
