<?
	include ("../conectar.php");	
	include ("trae_parametros.php");	

    $handle = fopen("lpt1", "w"); 

	$reinicia = comando_esc(param( 'reinicia', 'valor' ));
	$salta1linea = comando_esc(param( 'salta1linea', 'valor' ));
	$negrita = comando_esc(param( 'negrita', 'valor' ));
	$izquierda = comando_esc(param( 'izquierda', 'valor' ));
	$centro = comando_esc(param( 'centro', 'valor' ));
	$derecha = comando_esc(param( 'derecha', 'valor' ));
	$saltanlineas = comando_esc(param( 'saltanlineas', 'valor' ));
	$codigo1 = comando_esc(param( 'codigo1', 'valor' ));
	$codigo2 = comando_esc(param( 'codigo2', 'valor' ));
	$codigo3 = comando_esc(param( 'codigo3', 'valor' ));
	$corteparcial = comando_esc(param( 'corteparcial', 'valor' ));

    // Reinicia la impresora hay que hacerlo siempre
	fwrite($handle, $reinicia );

	// Negrita	
	fwrite($handle, $negrita );

	fwrite($handle, $centro );
	fwrite($handle, "Ejemplo de Comandos ESC" );	
	fwrite($handle, $salta1linea ); 
	
	// Alinea a la izquierda
	fwrite($handle, $izquierda );
	fwrite($handle, "Alineado a la izquierda..." );	
	fwrite($handle, $salta1linea ); 
	
	// Alinea al centro
	fwrite($handle, $centro );
	fwrite($handle, "Alineado al centro..." );
	fwrite($handle, $salta1linea ); 

	// Alinea a la derecha
	fwrite($handle, $derecha );
	fwrite($handle, "Alineado a la derecha..." );	
	fwrite($handle, $salta1linea ); 

	// Limpia Buffer y salta n lineas
	fwrite($handle, $saltanlineas );
	fwrite($handle, "Salta N lineas..." );	
	
	// Imprime codigo de barras
	fwrite($handle, $salta1linea ); 
	fwrite($handle, $codigo1 );
	fwrite($handle, $codigo2 );
	fwrite($handle, "1234567890123" );	
	fwrite($handle, $codigo3 );

	// Limpia Buffer y salta n lineas
	fwrite($handle, $saltanlineas );
	fwrite($handle, "Salta N lineas..." );	
	
	// Corte Papel
	// Se requiere estar en el inicio de la linea para que funcione chr(10)
	fwrite($handle, $salta1linea ); 
	fwrite($handle, $corteparcial );
	
	fwrite($handle, $reinicia );
    fclose($handle); 
	
	// $salida = shell_exec('type opc > lpt1'); 
	
	function comando_esc( $parametro ) {
		$array_reinicia = split(";",$parametro);	
		$i = substr_count($parametro, ';'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
