<?
	header('Content-Type: text/html; charset=UTF-8');

	//==========================================================================================
	//       Elimina caracteres especiales de los string leidos por pantalla antes de grabar en la base de datos
	// =========================================================================================
	
	function valida_caracteres( $datoingresado )
	{	
		$varsalida="";
		for($i=0; $i<strlen($datoingresado); $i++) {
			$caracter=$datoingresado[$i];
			switch($caracter) {
				case '/'; case '"';	case "'"; case '?'; case '`'; case '&'; 
				case '%'; case '!'; case '^'; case '`'; case '´'; case '°'; case '¬'; case '\\n'; case '/n'; case '\r';
					$varsalida=$varsalida.' ';
				break;
			    default:
					$varsalida=$varsalida.$caracter;
				break;
			}
		}	
		return $varsalida;	
	}
	
	function valida_caracteres_ok( $datoingresado )
	{	
		$varsalida="";
		for($i=0; $i<strlen($datoingresado); $i++) {
			$caracter=$datoingresado[$i];
		
			switch($caracter) {
				case 'a'; case 'b';	case 'c'; case 'd'; case 'e'; case 'f'; case 'g'; case 'h'; case 'i'; case 'j'; case 'k';
				case 'l'; case 'm';	case 'n'; case 'o'; case 'p'; case 'q'; case 'r'; case 's'; case 't'; case 'u'; case 'v';
				case 'w'; case 'x';	case 'y'; case 'z'; 
				case 'A'; case 'B';	case 'C'; case 'D'; case 'E'; case 'F'; case 'G'; case 'H'; case 'I'; case 'J'; case 'K';
				case 'L'; case 'M';	case 'N'; case 'O'; case 'P'; case 'Q'; case 'R'; case 'S'; case 'T'; case 'U'; case 'V';
				case 'W'; case 'X';	case 'Y'; case 'Z'; 
				case '0'; case '1'; case '2'; case '3'; case '4'; case '5'; case '6'; case '7'; case '8'; case '9';
				case '-'; case ':'; case ';'; case '+'; case '.'; case '@'; case '='; case '*'; case '?'; 
				case ' '; case '$'; case '%'; case '('; case ')'; case '_'; 
				case 'á'; case 'é'; case 'í'; case 'ó'; case 'ú';  
				case 'Á'; case 'É'; case 'Í'; case 'Ó'; case 'Ú'; case 'ñ'; case 'Ñ';  
					$varsalida=$varsalida.$caracter;
				break;
			    default:
					$varsalida=$varsalida.' ';
				break;
			}
		}	
		return $varsalida;	
	}	
	
	function limpia_var( $columna )
	{	
		//$limpiecita = str_replace('á','a',$columna);
		//$limpiecita = str_replace('é','e',$limpiecita);
		//$limpiecita = str_replace('í','i',$limpiecita);
		//$limpiecita = str_replace('ó','o',$limpiecita);
		//$limpiecita = str_replace('ú','u',$limpiecita);
		//$limpiecita = str_replace('Á','A',$limpiecita);
		//$limpiecita = str_replace('É','E',$limpiecita);
		//$limpiecita = str_replace('Í','I',$limpiecita);
		//$limpiecita = str_replace('Ó','O',$limpiecita);
		//$limpiecita = str_replace('Ú','U',$limpiecita);
		$limpiecita = str_replace('"','',$limpiecita);
		//$limpiecita = str_replace('*','',$limpiecita);
		$limpiecita = str_replace('/','',$limpiecita);
		
		return $limpiecita;	
	}	
	
?>
