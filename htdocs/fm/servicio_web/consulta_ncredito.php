<?php

	include ( "semilla.php" );
	include ( "token.php" );
	
	header('Content-type: text/html; charset=utf-8');
	date_default_timezone_set('America/Santiago');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	 

	$folio = isset($_GET['id']) ? (int)$_GET['id'] : 0;	

	$tipodte = 61; 	
	
	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	
	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_61  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/61/"; 
	
	$dir_file = $directorio_61;

	$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}
	
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	// Consultar datos de la ncredito
	$sqlFactura = "
		Select * 
		from ncred_$rut_cli 
		where 
			numdocimpreso=$folio and 
            tipodte='$tipodte' and 
			borrado=0 
	";
	$resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la Nota de Credito.");
	}
	$lafila = $resultFactura->fetch_assoc();
	$FechaEmision = $lafila["fecha"];

	$nombre_doc = 'DTE_'.$tipodte.'_'.$folio.'_'.$FechaEmision;

	//echo 'sqlFactura :'.$sqlFactura."<BR>"; 	
	//echo 'FechaEmision :'.$lafila["fecha"]."<BR>"; 	
	
	$FechaEm = substr($FechaEmision, 8, 2)."-".substr($FechaEmision, 5, 2)."-".substr($FechaEmision, 0, 4); 
	$FechaEm2 = substr($FechaEmision, 8, 2).substr($FechaEmision, 5, 2).substr($FechaEmision, 0, 4); 

	//echo 'FechaEm :'.$FechaEm."<BR>"; 	
	//echo 'FechaEm2 :'.$FechaEm2."<BR>"; 	
	
//	$boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$trackid = $lafila["trackid"];
	$totalfactura = $lafila["totaldoc"];
	$estado_def = $lafila["estado"];
	$codcliente = $lafila["codcliente"];	
//	$totalboleta = $lafila["totalfactura"];	
	$codfactura = $lafila["coddoc"];	
	
	//====================================================================
	//                  SE OBTIENE SEMILLA Y TOKEN
	//====================================================================		
    $semilla_fir = ObtieneSemilla( $tipodte );
    $token = ObtieneToken( $tipodte, $semilla_fir );
		
	//====================================================================
	//                 CONSULTA ESTADO DEL ENVIO DEL DOCUMENTO A SII
	//====================================================================		
    $RUTdelEmisor=paramx( "$rutempresa", $locempresa,'RUT', 'valor');
    $DVRUTdelEmisor=paramx( "$rutempresa", $locempresa,'DVRUT', 'valor');
	$ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
    $servidor_desa = paramx( "$rutempresa", $locempresa, 'servidor_desa', 'valor');
    $servidor_prod = paramx( "$rutempresa", $locempresa, 'servidor_prod', 'valor');

    $Informados=0;
    $Aceptados=0;
    $Rechazados=0;
    $Reparos=0;		
			
    $dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/QueryEstUp.jws?WSDL';
    $dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/QueryEstUp.jws?WSDL';
    if ( $ambiente==1 ) {
        $client3 = new SoapClient( $dir_servidor_desa, array("trace" => 1, "exception" => 0) );
    } else {
        $client3 = new SoapClient( $dir_servidor_prod, array("trace" => 1, "exception" => 0) );
    }	
    $result = $client3->__soapCall( 'getEstUp', 
            array(	'RutCompania' => $RUTdelEmisor,
                    'DvCompania' => $DVRUTdelEmisor,
                    'TrackId' => "$trackid",
                    'Token' => "$token" ) );
                        
//    file_put_contents( $dir_file.$nombre_doc.'_estado_envio_dte.xml', $result );

/* 
        $dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/services/QueryEstDteAv?wsdl';
        $dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/services/QueryEstDteAv?wsdl';
        if ( $ambiente==1 ) {
            $client2 = new SoapClient( $dir_servidor_desa, array("trace" => 1, "exception" => 0) );
        } else {
            $client2 = new SoapClient( $dir_servidor_prod, array("trace" => 1, "exception" => 0) );
        }	

        $FirmaDte='FirmaDte';
        
        $result = $client2->__soapCall( 'getEstDteAv',
                array(	'RutCompania' => $RUTdelEmisor,
                        'DvCompania' => $DVRUTdelEmisor,
                        'RutReceptor' => '60803000',
                        'DvReceptor' => 'K',
                        'TipoDte' => "$tipodte",
                        'FolioDte' => "$folio",
                        'FechaEmisionDte' => "$FechaEm",
                        'MontoDte' => "$totalfactura",
                        'FirmaDte' => "$FirmaDte",
                        'Token' => "$token" ) );
*/
	//====================================================================
	//                     SE LEE ESTADO DEL PROCESO
	//====================================================================		

//	$result_sin = str_replace( 'SII:', '', $result );

var_dump($result);

// Eliminar el prefijo 'SII:' del XML
$response = str_replace("SII:", "", $result);

// Cargar el contenido XML limpio
$xml = simplexml_load_string($response);

// Mostrar el XML limpio para depuración
echo "<h3>XML Cargado:</h3>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

// Extraer los datos de los nodos XML
$data = [
    'TIPO_DOCTO'   => (string) $xml->RESP_BODY->TIPO_DOCTO,
    'INFORMADOS'    => (int) $xml->RESP_BODY->INFORMADOS,
    'ACEPTADOS'     => (int) $xml->RESP_BODY->ACEPTADOS,
    'RECHAZADOS'    => (int) $xml->RESP_BODY->RECHAZADOS,
    'REPAROS'       => (int) $xml->RESP_BODY->REPAROS,
    'TRACKID'       => (string) $xml->RESP_HDR->TRACKID,
    'ESTADO'        => (string) $xml->RESP_HDR->ESTADO,
    'GLOSA'         => (string) $xml->RESP_HDR->GLOSA,
    'NUM_ATENCION'  => (string) $xml->RESP_HDR->NUM_ATENCION,
];

// Mostrar los datos extraídos
//echo "<h3>Datos extraídos:</h3>";
//echo "<pre>";
//var_dump($data);
//echo "</pre>";

// Mostrar solo los datos que no son vacíos o son 0
echo "<h3>Estado del DTE</h3>";
echo "<ul>";
foreach ($data as $key => $value) {
    // Mostrar siempre Informados, Aceptados, Rechazados y Reparos, incluso si son 0
    if ($key == 'INFORMADOS' || $key == 'ACEPTADOS' || $key == 'RECHAZADOS' || $key == 'REPAROS' || !empty($value)) {
        echo "<li><strong>$key:</strong> " . htmlspecialchars($value) . "</li>";
    }
}

//echo "<li><strong>TOKEN:</strong> " . htmlspecialchars($token) . "</li>";
echo "</ul>";

/* 	
	$xml2 = simplexml_load_string($result_sin);
				
	$TIPO_DOCTO=$xml2->RESP_BODY->TIPO_DOCTO;
	$Informados=$xml2->RESP_BODY->INFORMADOS;
	$Aceptados=$xml2->RESP_BODY->ACEPTADOS;
	$Rechazados=$xml2->RESP_BODY->RECHAZADOS;
	$Reparos=$xml2->RESP_BODY->REPAROS;
	$TRACKID=$xml2->RESP_HDR->TRACKID;
	$GLOSA=$xml2->RESP_HDR->GLOSA;
	$NUM_ATENCION=$xml2->RESP_HDR->NUM_ATENCION;

	echo "<BR> Informados   " . $Informados 
	. "<BR> Aceptados    " . $Aceptados 
	. "<BR> Rechazados   " . $Rechazados 
	. "<BR> Reparos      " . $Reparos . "<BR>"
	. "<BR> TRACKID      " . $TRACKID
	. "<BR> GLOSA        " . $GLOSA
	. "<BR> NUM_ATENCION " . $NUM_ATENCION;

	print_r($result);

       
		if ( $trackid<>'' ) {
			
			//======================================================================
			//                   BUSCA LOS RECHAZADOS Y REPAROS
			//======================================================================

			$query_tmp = "UPDATE facturas_$rut_cli SET estado=1 WHERE trackid='$trackid'";
			$rs_tmp = $mysqli->query($query_tmp);
			
			$folios_rechazados = $result;
			
			$folios_rechazados = str_replace(['{', '}', '[', ']'], '', $folios_rechazados);
			
			$str = explode(',', $folios_rechazados);
			
			$len = count($str);
			$num_rech = 0;
			$num_repa = 0;
			$informados = 0;
			$aceptados = 0;
			for ($i = 0; $i < $len; $i++) {
				$elmalo = $str[$i];
				$pos = strpos($elmalo, 'olio":');
				if ($pos > 0) {
					if ($str[$i + 1] == '"estado":"RCH"') {
						$elmalo = intval(str_replace('"folio":', '', $elmalo));
						echo "Folio rechazado : " . $elmalo . "<BR>";
						$query_tmp = "UPDATE facturas_$rut_cli SET estado=3 WHERE boleta=$elmalo AND trackid='$trackid'";
						$rs_tmp = $mysqli->query($query_tmp);
						$num_rech++;
					}
					if ($str[$i + 1] == '"estado":"RPR"') {
						$elmalo = intval(str_replace('"folio":', '', $elmalo));
						echo "Folio con reparos : " . $elmalo . "<BR>";
						$query_tmp = "UPDATE facturas_$rut_cli SET estado=4 WHERE boleta=$elmalo AND trackid='$trackid'";
						$rs_tmp = $mysqli->query($query_tmp);
						$num_repa++;
					}
				}
				$pos = strpos($elmalo, 'ceptados":');
				if ($pos > 0) {
					$aceptados = intval(str_replace('"aceptados":', '', $elmalo));
				}
				$pos = strpos($elmalo, 'nformados":');
				if ($pos > 0) {
					$informados = intval(str_replace('"informados":', '', $elmalo));
				}
			}
			echo "Total informados ...." . $informados . "<BR>";
			echo "Total aceptados ...." . $aceptados . "<BR>";
			echo "Total rechazados ...." . $num_rech . "<BR>";
			echo "Total con reparos ..." . $num_repa . "<BR>";
			
		}

*/       

	// Ahora realizamos la lógica para actualizar el estado de la factura
	$estado_fact = 0;
	$Aceptados = $data['ACEPTADOS'];
	$Reparos = $data['REPAROS'];
	$Rechazados = $data['RECHAZADOS'];

	// Lógica para actualizar el estado de la factura
	if ($Aceptados > 0 && $Reparos == 0 && $Rechazados == 0) {
		$estado_fact = 1; // Factura aceptada sin reparos ni rechazos
		echo "✅ Nota de Credito actualizada.";
	}
	if ($Reparos == 1) {
		$estado_fact = 4; // Factura con reparos
		echo "✅ Nota de Credito actualizada.";
	}
	if ($Rechazados == 1) {
		$estado_fact = 3; // Factura rechazada
		echo "❌ Nota de Credito rechazada";
	}

	// Si el estado de la factura se ha actualizado, ejecutamos la actualización en la base de datos
	if ($estado_fact != 0) {
		$query_tmp = "
			UPDATE 
			ncred_$rut_cli 
			SET 
			estado=$estado_fact 
			WHERE 
			numdocimpreso=$folio AND 
			tipodte='$tipodte' AND 
			borrado=0
		";
		$rs_tmp = $mysqli->query($query_tmp);
	} else {
		echo "❌ No se actualizo la Nota de Credito";
	}

	// Función para obtener parámetros desde la tabla parametros_fm
	function paramx($empresa, $local, $nombre_parametro, $campo) {	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		$mysqli->set_charset("utf8");
		$res = $mysqli->query("SELECT * FROM parametros_fm WHERE rutemisor='$empresa' and codlocal='$local' and nombre='$nombre_parametro'");

		if ($res->num_rows > 0) {
			$valores = $res->fetch_assoc();
			$valor_parametro = $valores[$campo];
		} else {
			$valor_parametro = 'NOEXISTE';
		} 
		return $valor_parametro;	
	}	

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
	<script>
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
	</script>		
</head><body></body></html>
