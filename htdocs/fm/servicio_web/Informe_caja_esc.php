<?php

function imprime_informe_caja_esc($fechainforme) {
    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];    
    $nombreusuario = $_SESSION['datos_sesion']['nombreusuario'];    

    $rut_cli = limpiarRut($rutempresa);

    // Comandos de impresión (los mismos que en el código original)
    $reinicia = comando_esc_b(paramx($rutempresa, $locempresa, 'reinicia', 'valor'));
    $salta1linea = comando_esc_b(paramx($rutempresa, $locempresa, 'salta1linea', 'valor'));
    $negrita = comando_esc_b(paramx($rutempresa, $locempresa, 'negrita', 'valor'));
    $izquierda = comando_esc_b(paramx($rutempresa, $locempresa, 'izquierda', 'valor'));
    $centro = comando_esc_b(paramx($rutempresa, $locempresa, 'centro', 'valor'));
    $derecha = comando_esc_b(paramx($rutempresa, $locempresa, 'derecha', 'valor'));
    $saltanlineas = comando_esc_b(paramx($rutempresa, $locempresa, 'saltanlineas', 'valor'));
    $corteparcial = comando_esc_b(paramx($rutempresa, $locempresa, 'corteparcial', 'valor'));
    $apaganegrita = comando_esc_b(paramx($rutempresa, $locempresa, 'apaganegrita', 'valor'));
    $tamanoletra = comando_esc_b(paramx($rutempresa, $locempresa, 'tamanoletra', 'valor'));

    // Obtener datos de la empresa (los mismos que en el código original)
    $razon_emp = paramx($rutempresa, $locempresa, 'RAZONS_PDF', 'valor');            
    $razon2_emp = paramx($rutempresa, $locempresa, 'RAZONS_PDF2', 'valor');            
    $giro_emp = paramx($rutempresa, $locempresa, 'GIROE_PDF', 'valor');            
    $direc_emp = paramx($rutempresa, $locempresa, 'DIRECCION', 'valor');            
    $ciudad_emp = paramx($rutempresa, $locempresa, 'CIUDADORIGEN', 'valor');            
    $comuna_emp = paramx($rutempresa, $locempresa, 'COMUNAORIGEN', 'valor');            
    $fonos_emp = paramx($rutempresa, $locempresa, 'TELEFONOS', 'valor');            
    $rut_emp = paramx($rutempresa, $locempresa, 'RUT_PDF', 'valor');            
    $nombresucsii_emp = paramx($rutempresa, $locempresa, 'NOMBRE_SUCSII', 'valor');                    

    $directorio_33  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 
    $archivo = $directorio_33."INFORME_CAJA_".date('YmdHis').'.txt';

    // Crear archivo de salida
    $handle = fopen($archivo, "w");  
    fwrite($handle, $reinicia );
    fwrite($handle, $salta1linea );
    fwrite($handle, $salta1linea );
    fwrite($handle, $corteparcial );
    fwrite($handle, comando_esc_b("27;82;12;"));

    // Encabezado del informe
    fwrite($handle, $centro); fwrite($handle, '==========================================');
    fwrite($handle, $salta1linea); 
    fwrite($handle, $tamanoletra);
    fwrite($handle, comando_esc_b("29;33;16;"));
    fwrite($handle, $negrita);
    fwrite($handle, $centro); fwrite($handle, 'INFORME DE CAJA');
    fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, 'Fecha: '.$fechainforme);
    fwrite($handle, $salta1linea); 
    fwrite($handle, comando_esc_b("29;33;0;"));
    fwrite($handle, $centro); fwrite($handle, '==========================================');
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 

    // Datos de la empresa
    fwrite($handle, comando_esc_b("29;33;16;"));
    fwrite($handle, $tamanoletra);
    fwrite($handle, $centro); fwrite($handle, $razon_emp); fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, $razon2_emp); fwrite($handle, $salta1linea); 

    $consulta_loc = "
        SELECT *
        FROM locales 
        WHERE 
            borrado = '0' AND 
            rut_emi = '$rutempresa' AND
            numlocal = $locempresa
    ";
    $resultado_loc = $conn->query($consulta_loc);
    $numlocal_loc = '';
    $nombre_loc = '';
    $comuna_loc = '';
    $ciudad_loc = '';
    $celular_loc = '';
    $direccion_loc = '';
    if ($resultado_loc->num_rows > 0) {
        $datos_loc = $resultado_loc->fetch_assoc();
        $numlocal_loc = $datos_loc['numlocal'];
        $nombre_loc = $datos_loc['nombre'];
        $comuna_loc = $datos_loc['comuna'];
        $ciudad_loc = $datos_loc['ciudad'];
        $celular_loc = $datos_loc['celular'];
        $direccion_loc = $datos_loc['direccion'];
    }

    fwrite($handle, $centro); fwrite($handle, 'LOC: '.$direccion_loc.', '.$comuna_loc); fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, 'FONO: '.$celular_loc); fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 

    // Consulta para obtener los movimientos de caja de la fecha especificada
    $consulta = "SELECT * FROM caja_".$rut_cli." 
                 WHERE DATE(fecha) = '".$fechainforme."' 
                 AND codloc = ".$locempresa." 
                 ORDER BY fecha ASC";
    $resultado = $conn->query($consulta);

    // Totales
    $total_ingresos = 0;
    $total_egresos = 0;

    if ($resultado->num_rows > 0) {
        // Encabezados de la tabla
        fwrite($handle, $negrita);
        fwrite($handle, $izquierda); fwrite($handle, "HORA   TP  FP  NRO     RUT           MONTO");
        fwrite($handle, $salta1linea); 
        fwrite($handle, $centro );   fwrite($handle, '==========================================' );
        fwrite($handle, $salta1linea);
        fwrite($handle, $apaganegrita);

        while ($movimiento = $resultado->fetch_assoc()) {

            $hora = date('H:i', strtotime($movimiento['fecha']));
            $tipo_doc = str_pad($movimiento['tipodoc'], 3, ' ', STR_PAD_LEFT);
            $codfp = str_pad($movimiento['codforp'], 2, ' ', STR_PAD_LEFT);
            $num_doc = str_pad($movimiento['numdoc'], 6, ' ', STR_PAD_LEFT);
            $rut = str_pad(substr($movimiento['rutdoc'], 0, 12), 12, ' ', STR_PAD_RIGHT);
            $razon_social = str_pad(substr($movimiento['rznsoc'], 0, 25), 25, ' ', STR_PAD_RIGHT);
            $monto = str_pad(number_format($movimiento['totciva'], 0, '', '.'), 9, ' ', STR_PAD_LEFT);

            // Determinar si es ingreso o egreso (ejemplo: facturas son ingresos, boletas pueden ser egresos)
            if  ( $movimiento['tipodoc'] == '33' || 
                  $movimiento['tipodoc'] == '39' || 
                  $movimiento['tipodoc'] == '99' || 
                  $movimiento['tipodoc'] == '98' 
                ) 
            {
                $total_ingresos += $movimiento['totciva'];
            } else {
                $total_egresos += $movimiento['totciva'];
            }

            fwrite($handle, $izquierda); 
            fwrite($handle, $hora.' '.$tipo_doc.' '.$codfp.' '.$num_doc.' '.$rut.' '.$monto);
            fwrite($handle, $salta1linea); 
        }

        // Totales
        fwrite($handle, $centro );   fwrite($handle, '==========================================' );
        fwrite($handle, $salta1linea); 
        fwrite($handle, $negrita);

        $tot_ingresos = str_pad( 'TOTAL INGRESOS: '.number_format($total_ingresos, 0, '', '.'), 38, ' ', STR_PAD_LEFT );
        $tot_egresos  = str_pad( 'TOTAL EGRESOS: '.number_format($total_egresos, 0, '', '.'), 38, ' ', STR_PAD_LEFT );
        $tot_saldof   = str_pad( 'SALDO FINAL: '.number_format(($total_ingresos - $total_egresos), 0, '', '.'), 38, ' ', STR_PAD_LEFT );

        fwrite($handle, $derecha); fwrite($handle, $tot_ingresos );
        fwrite($handle, $salta1linea); 
        fwrite($handle, $derecha); fwrite($handle, $tot_egresos );
        fwrite($handle, $salta1linea); 
        fwrite($handle, $derecha); fwrite( $handle, $tot_saldof );
        fwrite($handle, $salta1linea); 
        fwrite($handle, $apaganegrita);
    } else {
        fwrite($handle, $centro); fwrite($handle, 'NO HAY MOVIMIENTOS PARA ESTA FECHA');
        fwrite($handle, $salta1linea); 
    }

    // ==========================================
    // NUEVO: RESUMEN POR FORMA DE PAGO
    // ==========================================
    fwrite($handle, $centro); fwrite($handle, '==========================================');
    fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, 'RESUMEN POR FORMA DE PAGO');
    fwrite($handle, $salta1linea);
    fwrite($handle, $centro); fwrite($handle, '==========================================');
    fwrite($handle, $salta1linea);
    
    // Consulta para obtener totales por forma de pago
    $consulta_fp = "SELECT codforp, SUM(totciva) as total 
                    FROM caja_".$rut_cli." 
                    WHERE DATE(fecha) = '".$fechainforme."' 
                    AND codloc = ".$locempresa." 
                    GROUP BY codforp 
                    ORDER BY codforp";
    $resultado_fp = $conn->query($consulta_fp);
    
    if ($resultado_fp->num_rows > 0) {
        fwrite($handle, $negrita);
        fwrite($handle, $izquierda); fwrite($handle, "COD.  FORMA DE PAGO            MONTO");
        fwrite($handle, $salta1linea); 
        fwrite($handle, $centro); fwrite($handle, '------------------------------------------');
        fwrite($handle, $salta1linea);
        fwrite($handle, $apaganegrita);
        
        while ($fp = $resultado_fp->fetch_assoc()) {
            // Formatear código y nombre de forma de pago (puedes personalizar según tus necesidades)
            $codfp = str_pad($fp['codforp'], 2, ' ', STR_PAD_LEFT);
            $nombre_fp = str_pad(obtenerNombreFormaPago($fp['codforp']), 22, ' ', STR_PAD_RIGHT); // Función ficticia
            $monto_fp = str_pad(number_format($fp['total'], 0, '', '.'), 13, ' ', STR_PAD_LEFT);
            
            fwrite($handle, $izquierda); 
            fwrite($handle, $codfp.'   '.$nombre_fp.' '.$monto_fp);
            fwrite($handle, $salta1linea); 
        }
    } else {
        fwrite($handle, $centro); fwrite($handle, 'NO HAY DATOS POR FORMA DE PAGO');
        fwrite($handle, $salta1linea); 
    }

    // Pie de página
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, 'FIRMA RESPONSABLE: _______________________');
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 
    fwrite($handle, $centro); fwrite($handle, 'FECHA: '.date('d-m-Y H:i:s'));
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 
    fwrite($handle, $salta1linea); 

    // Asegurar que todo se envía antes de cortar
    fflush($handle);  // Forzar el envío del buffer

    // Ahora el corte parcial
    fwrite($handle, $corteparcial);
    fflush($handle); 

    fclose($handle); 

    // Descargar el archivo
    if (file_exists($archivo)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($archivo));
        readfile($archivo);
        exit;
    }

    return 1;
}

    function obtenerNombreFormaPago($codforp) {
        // Ejemplo básico - deberías adaptarlo a tu sistema
        $formas_pago = [
            1 => 'EFECTIVO',
            2 => 'TARJETA DEBITO',
            3 => 'TARJETA CREDITO',
            4 => 'TRANSFERENCIA',
            5 => 'CHEQUE',
            // Agrega más según tus códigos
        ];
        
        return isset($formas_pago[$codforp]) ? $formas_pago[$codforp] : 'DESCONOCIDA ('.$codforp.')';
    }

	function comando_esc_b( $parametro ) {
		$array_reinicia = explode(";",$parametro);	
		$i = mb_substr_count($parametro, ';','UTF-8'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}	
	
	function esp_derecha( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}
	
	function esp_izquierda( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
	}
		
	function normalizarTexto($cadena) {
		$cadena = str_replace(
			['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú', 'ñ', 'Ñ'],
			['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U', 'n', 'N'],
			$cadena
		);
		return $cadena;
	}

	function car_especial( $entrada ) {
		$entrada = str_replace( 'á', 'a', $entrada );
		$entrada = str_replace( 'é', 'e', $entrada );
		$entrada = str_replace( 'í', 'i', $entrada );
		$entrada = str_replace( 'ó', 'o', $entrada );
		$entrada = str_replace( "ú", 'u', $entrada );
		$entrada = str_replace( "Á", 'A', $entrada );
		$entrada = str_replace( "É", 'E', $entrada );
		$entrada = str_replace( "Í", 'I', $entrada );
		$entrada = str_replace( "Ó", 'O', $entrada );
		$entrada = str_replace( "Ú", 'U', $entrada );
		$entrada = str_replace( "Ñ", 'N', $entrada );
		$entrada = str_replace( "ñ", 'n', $entrada );
		$entrada = str_replace( "°", '', $entrada );
		return $entrada;
	}

    function limpiarRut($rut) {
		// Eliminar puntos y guion
		$rut = preg_replace('/[.\-]/', '', $rut);
		// Eliminar el último carácter (dígito verificador)
		return substr($rut, 0, -1);
	}

?>

