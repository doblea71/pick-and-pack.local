<?php

function formatearCelular($numero) {
    // Elimina todos los caracteres no numéricos
    $numero = preg_replace('/\D/', '', $numero);
    
    // Verifica si el número comienza con +56 y el 9 (como +569)
    if (substr($numero, 0, 3) === '569') {
        // Si tiene +569, lo elimina y lo formatea
        $numero = substr($numero, 3);
    } elseif (substr($numero, 0, 2) === '56') {
        // Si tiene 56 sin el 9, lo elimina también
        $numero = substr($numero, 2);
    }
    
    // Verifica si el número tiene la longitud correcta (9 dígitos)
    if (strlen($numero) == 8) {
        // Formatea el número correctamente
        return "+56 9 " . substr($numero, 0, 4) . " " . substr($numero, 4, 4);
    } else {
        // Si el número no tiene la longitud correcta, devuelve un mensaje de error
        return "Sin celular";
    }
}

function genera_dte_pdf( $numero_folio, $ambiente_ejecucion ) {

    include('tcpdf.php');
  //  include("../funciones/fechas.php");
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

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

    class MYPDF extends TCPDF {
        // Función para agregar texto en diagonal y centrado
        public function addDiagonalStamp( $text, $xx, $yy ) {
            $this->SetFont('Helvetica', 'B', 48 ); // Fuente grande y en negrita
            $this->SetTextColor(255, 0, 0); // Color rojo
            $this->SetAlpha(0.2); // Transparencia
    
            // Obtener dimensiones de la página
            $pageWidth = $this->getPageWidth();
            $pageHeight = $this->getPageHeight();
    
            // Posicionar el texto en el centro
            $x = ( $pageWidth / 2 ) + $xx;
            $y = ( $pageHeight / 2 ) + $yy;

            // Aplicar rotación
            $this->StartTransform();
            $this->Rotate(45, $x, $y); // Rotación de 45 grados
            $this->SetXY($x - 50, $y); // Ajustar la posición del texto
            $this->Cell(0, 10, $text, 0, 0, 'C'); // Escribir el texto centrado
            $this->StopTransform();
    
            $this->SetAlpha(1); // Restaurar opacidad normal
        }
    }

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_33  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 
	
    if (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: /home/usuario/public_html
    } else {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: C:\xampp\htdocs
    }
    $directorio_ws = $directorio_base . "/dte/";

	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);
	
	if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    $debug=0;

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    $direccionempresa = '';
    $ancho_lin = 4; $ancho_car = 4; $lcampo_numero = 11;

    //======================================
    //   	SE BUSCA LA FACTURA
    //======================================
    $codfactura = $numero_folio;
    $tipodte = 33;

    if ( $codfactura > 0 ) {
        $consulta = "Select 
            f.codvendedor AS codvendedor_f, 
            c.codvendedor AS codvendedor_c,
            f.*, 
            c.* 
			from facturas_$rut_cli as f, clientes_$rut_cli as c
			where 
				f.numfacturaimpresa=$codfactura and 
				f.tipodte=$tipodte and 
				f.codcliente=c.codcliente and
				f.rut_emi = '$rutempresa' AND 
				f.loc_emi = $locempresa 
		";
        $resultado = mysqli_query($mysqli, $consulta);
        $lafila = mysqli_fetch_array($resultado);
        $telefono = $lafila["telefono"];
    } else {
        $telefono = '';
    }

if ( $debug==1 ) { 
    echo "telefono : ".$telefono."<BR>";
}

    if ( mysqli_num_rows($resultado) > 0 ) {

        //======================================
        //   	SE BUSCA VENDEDOR
        //======================================
        $codvendedor = $lafila["codvendedor_f"];
        if ( $codvendedor <> 0 ) {
            $query_vendedor = "SELECT * 
                FROM users 
                WHERE 
                    id='$codvendedor' 
            ";
            $res_vendedor = mysqli_query($mysqli, $query_vendedor);
            if (mysqli_num_rows($res_vendedor) > 0) {
                $row_vendedor = mysqli_fetch_assoc($res_vendedor);
                $nombrevendedor = substr($row_vendedor["nombre"],0,17);
            } else {
                $nombrevendedor = "Sin determinar";
            }
        } else {
            $nombrevendedor = "Sin determinar";
        }

if ( $debug==1 ) { 
    echo "nombrevendedor : ".$nombrevendedor."<BR>";
}
        //======================================
        //   	SE GENERA NUMERO DE FACTURA
        //======================================
        $numerofactura = $lafila["numfacturaimpresa"];
        $boleta = $lafila["boleta"];
        $fecha = implota($lafila["fecha"]);
        $dia1 = substr($fecha, 0, 2);
        $mes1 = substr($fecha, 3, 2);
        $mes1 = mes($mes1);
        $ano1 = substr($fecha, 6, 4);

        $tamano_letra_razons = paramx( "$rutempresa", $locempresa, 'tamano_letra_razons', 'valor');

        $letra_factura_elec = paramx( "$rutempresa", $locempresa, 'letra_factura_elec', 'valor');
        if ($letra_factura_elec == '') {
            $letra_factura_elec = 9;
        }

        $fechapdf = $lafila["fecha"];

        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(False, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $posicion_logo_x = paramx( "$rutempresa", $locempresa, 'posicion_logo_x', 'valor');
        $posicion_logo_y = paramx( "$rutempresa", $locempresa, 'posicion_logo_y', 'valor');
        $nombre_logo = paramx( "$rutempresa", $locempresa, 'nombre_logo', 'valor');
        $link_logo = paramx( "$rutempresa", $locempresa, 'link_logo', 'valor');
        $habilita_logo_factura = paramx( "$rutempresa", $locempresa, 'habilita_logo_factura', 'estado');
        $columna_x_emisor = paramx( "$rutempresa", $locempresa, 'columna_x_datosfactura', 'valor');
        $fila_y_emisor = paramx( "$rutempresa", $locempresa, 'fila_y_datosfactura', 'valor');

        $paginas = 0;
		while ($paginas < 2) {

if ( $debug==1 ) { 
    echo "paginas : ".$paginas."<BR>";
}
            
            $pdf->AddPage('P', 'LETTER');
            $pdf->SetFont('helvetica', 'B', 10);

            if ( $ambiente_ejecucion==1 ) {
                // Agregar el sello diagonal
                $pdf->addDiagonalStamp("FACTURA NO VÁLIDA", -40, 20 );
                $pdf->addDiagonalStamp("PRUEBA", 0, 40 );
                $pdf->SetTextColor(0, 0, 0);
            }

            if ($habilita_logo_factura == 1) {
                $pdf->Image('../img/' . $nombre_logo, $posicion_logo_x, $posicion_logo_y, 25, 0, 'JPG', $link_logo, '', true, 150, '', false, false, 0, false, false, false);
            }

            $pdf->SetFillColor(255, 255, 255);
            $columna_x = 10;
            $pdf->SetY(10);
            $pdf->Cell(0, 260, '', 1, 0, 'C', false);

            $pdf->SetLineWidth(0.4);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetY(64);
            $pdf->Cell(5);
            $pdf->Cell(186, 28, '', 1, 0, 'C', false);
            $pdf->SetLineWidth(1);

            $razon_emp = paramx( "$rutempresa", $locempresa, 'RAZONS_PDF', 'valor');
            $razon2_emp = paramx( "$rutempresa", $locempresa, 'RAZONS_PDF2', 'valor');
            $giro_emp = paramx( "$rutempresa", $locempresa, 'GIROE_PDF', 'valor');
            $giro2_emp = paramx( "$rutempresa", $locempresa, 'GIROE_PDF2', 'valor');

            $direc_emp = paramx( "$rutempresa", $locempresa, 'DIRECCION', 'valor');
            $ciudad_emp = paramx( "$rutempresa", $locempresa, 'CIUDADORIGEN', 'valor');
            $comuna_emp = paramx( "$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor');
            $fonos_emp = paramx( "$rutempresa", $locempresa, 'TELEFONOS', 'valor');
            $web_emp = paramx( "$rutempresa", $locempresa, 'WEB', 'valor');
            
            $rut_emp = paramx( "$rutempresa", $locempresa, 'RUT', 'valor');
            $dvrut_emp = paramx( "$rutempresa", $locempresa, 'DVRUT', 'valor');
            $nombresucsii_emp = paramx( "$rutempresa", $locempresa, 'NOMBRE_SUCSII', 'valor');

            //=====================================
            //  BUSCA DIRECCION DE LA SUCURSAL
            //=====================================
            $query_sucursal = "
                SELECT * 
                FROM locales 
                WHERE 
                    rut_emi='$rutempresa' AND
                    numlocal=$locempresa
            ";
            $res_local = mysqli_query( $mysqli, $query_sucursal );
            if ( mysqli_num_rows($res_local) > 0) {
                $row_locales = mysqli_fetch_assoc($res_local);
                $direc_emp = $row_locales["direccion"];
                $comuna_emp = $row_locales["comuna"];
                $ciudad_emp = $row_locales["ciudad"];
                $web_emp = $row_locales["email"];
                $fonos_emp = $row_locales["celular"];
            } else {
                $direc_emp = 'Sin direccion';
                $comuna_emp = 'Sin comuna';
                $ciudad_emp = 'Sin ciudad';
                $web_emp = 'Sin email';
                $fonos_emp = 'Sin celular';
            }
            //=====================================
            //  FIN BUSCA DIRECCION DE LA SUCURSAL
            //=====================================

            if ( $debug==1 ) { 
                echo "razon_emp : ".$razon_emp."<BR>";
                echo "razon2_emp : ".$razon2_emp."<BR>";
                echo "giro_emp : ".$giro_emp."<BR>";
                echo "giro2_emp : ".$giro2_emp."<BR>";
                echo "direc_emp : ".$direc_emp."<BR>";
                echo "ciudad_emp : ".$ciudad_emp."<BR>";
                echo "comuna_emp : ".$comuna_emp."<BR>";
                echo "web_emp : ".$web_emp."<BR>";
                echo "rut_emp : ".$rut_emp."<BR>";
                echo "dvrut_emp : ".$dvrut_emp."<BR>";
                echo "nombresucsii_emp : ".$nombresucsii_emp."<BR>";
            }

            $provincia = $comuna_emp;

            $pdf->SetFontSize($tamano_letra_razons);

            $pdf->SetY($fila_y_emisor);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, $razon_emp, 0, 0, 'C', false);
            $pdf->SetY($fila_y_emisor + 5);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, $razon2_emp, 0, 0, 'C', false);
            
            $pdf->SetFontSize($letra_factura_elec);

            $pdf->SetY($fila_y_emisor + 10);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, $giro_emp, 0, 0, 'C', false);
            $pdf->SetY($fila_y_emisor + 15);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, $giro2_emp, 0, 0, 'C', false);
            $pdf->SetY($fila_y_emisor + 20);
            $pdf->Cell($columna_x_emisor);
            $casamatriz = paramx( "$rutempresa", $locempresa, 'casamatriz', 'valor');
            $pdf->Cell(60, 6, $casamatriz . $direc_emp . ', ' . $comuna_emp, 0, 0, 'C', false);
            $pdf->SetY($fila_y_emisor + 25);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, 'TELÉFONO :' . $fonos_emp, 0, 0, 'C', false);
            $pdf->SetY($fila_y_emisor + 30);
            $pdf->Cell($columna_x_emisor);
            $pdf->Cell(60, 6, $web_emp, 0, 0, 'C', false);

            $columna_x = 126;
            $pdf->SetY(15);
            $pdf->Cell($columna_x - 5);
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(255, 0, 0);
            $pdf->SetDrawColor(255, 0, 0);
            $pdf->SetLineWidth(1);
            $pdf->Cell(70, 30, '', 1, 0, 'C', 'true');
            $pdf->SetDrawColor(0, 0, 0);

            if ($tipodte == 33) {
                $pdf->SetY(18);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, 'R.U.T.: ' . $rut_emp . '-' . $dvrut_emp, 0, 0, 'C', false);
                $pdf->SetY(25);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, 'FACTURA ELECTRÓNICA', 0, 0, 'C', false);
                $pdf->SetY(32);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, '     N° ' . $numerofactura, 0, 0, 'C', false);
            }
            if ($tipodte == 34) {
                $pdf->SetY(18);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, 'R.U.T.: ' . $rut_emp . '-' . $dvrut_emp, 0, 0, 'C', false);
                $pdf->SetY(23);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, 'FACTURA NO AFECTA O', 0, 0, 'C', false);
                $pdf->SetY(28);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, 'EXENTA  ELECTRONICA', 0, 0, 'C', false);
                $pdf->SetY(33);
                $pdf->Cell($columna_x);
                $pdf->Cell(60, 10, '     N° ' . $numerofactura, 0, 0, 'C', false);
            }

            $pdf->SetY(46);
            $pdf->Cell($columna_x);
            $pdf->Cell(60, 8, $nombresucsii_emp, 0, 0, 'C', false);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetLineWidth(0.5);
            $pdf->SetFont('helvetica', '', 10);

            //==========================================================================================
            //==========================================================================================
            //==========================================================================================

            //===========================================
            //      IMPRIME CIUDAD
            //===========================================
            $pdf->SetY(52);
            $pdf->Cell(119);
            $pdf->Cell(75, 8, utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper($ciudad_emp))) . ', ' . $dia1 . ' de ' . $mes1 . ' de ' . $ano1, 0, 0, 'C', false);

            //===========================================
            //      IMPRIME RUT
            //===========================================
            $pdf->SetY(64);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'RUT', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . $lafila["nif"], 0, 0, 'L', false);

        //===========================================
            //      IMPRIME NOMBRE DEL CLIENTE
            //===========================================
            $pdf->SetY(68);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'Señor(es)', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper($lafila["nombre"]))), 0, 0, 'L', false);

            //======================================
            //   	IMPRIME GIRO CLIENTE
            //======================================
            $girocliente = $lafila["girocliente"];
            $pdf->SetY(72);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'Giro', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper(mb_substr($girocliente, 0, 55, 'UTF-8')))), 0, 0, 'L', false);

            //===========================================
            //      IMPRIME DIRECCION
            //===========================================
            $codcliente = $lafila["codcliente"];
            $coddireccion = $lafila["coddir"];
            $sel_direccion = "SELECT * FROM direcciones_$rut_cli WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
            $rs_dir = mysqli_query($mysqli, $sel_direccion);
            if (mysqli_num_rows($rs_dir) > 0) {
                $row_dir = mysqli_fetch_assoc($rs_dir);
                $direccion = $row_dir["direccion"];
                $direccion = strtoupper(mb_substr($direccion, 0, 69, 'UTF-8'));
                $provincia = $row_dir["dircodprovincia"];
                $provincia = strtoupper(mb_substr($provincia, 0, 16, 'UTF-8'));
                $dircodpostal = $row_dir["dircodpostal"];
                $dirlocalidad = $row_dir["dirlocalidad"];
                $dirlocalidad = strtoupper(mb_substr($dirlocalidad, 0, 16, 'UTF-8'));
                $dirtelefono = $row_dir["dirtelefono"];
                $dirmovil = $row_dir["dirmovil"];
            } else {
                $direccion = "SinDireccion";
                $provincia = "SinDireccion";
                $dircodpostal = "SinDireccion";
                $dirlocalidad = "SinDireccion";
                $dirtelefono = "SinDireccion";
                $dirmovil = "SinDireccion";
            }
            $pdf->SetY(76);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'Dirección', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper($direccion))), 0, 0, 'L', false);

            //===========================================
            //      IMPRIME TELEFONO
            //===========================================
            $pdf->SetY(64);
            $pdf->Cell(135);
            $pdf->Cell(16, 8, 'Teléfono', 0, 0, 'L', false);
            $pdf->Cell(30, 8, ': ' . formatearCelular($telefono), 0, 0, 'L', false);

            //===========================================
            //      IMPRIME COMUNA
            //===========================================
            $pdf->SetY(80);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'Comuna', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper($dirlocalidad))), 0, 0, 'L', false);

            //===========================================
            //      IMPRIME VENDEDOR
            //===========================================
            $pdf->SetY(80);
            $pdf->Cell(135);
            $pdf->Cell(16, 8, 'Vendedor', 0, 0, 'L', false);
            $pdf->Cell(30, 8, ': ' . $nombrevendedor, 0, 0, 'L', false);

			            //===========================================
            //      IMPRIME CIUDAD
            //===========================================
            $pdf->SetY(84);
            $pdf->Cell(8);
            $pdf->Cell(18, 8, 'Ciudad', 0, 0, 'L', false);
            $pdf->Cell(60, 8, ': ' . utf8_decode(iconv("iso-8859-9", "utf-8", strtoupper($provincia))), 0, 0, 'L', false);

            //===========================================
            //      IMPRIME FORMA DE PAGO
            //===========================================
            $codfpago = $lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
            $consulta = "select * from formapago where codformapago='$codfpago'";
            $query2 = mysqli_query($mysqli, $consulta);
            $row2 = mysqli_fetch_array($query2);
            $pdf->SetY(84);
            $pdf->Cell(135);
            $pdf->Cell(16, 8, 'Forma P.', 0, 0, 'L', false);
            $pdf->Cell(30, 8, ': ' . strtoupper($row2["nombrefp"]), 0, 0, 'L', false);

            //==========================================================================================
            //==========================================================================================
            //==========================================================================================

            //====================================================
            //           BUSCA DETALLE DE LA FACTURA
            //====================================================
            $consulta2 = "Select * from factulinea_$rut_cli where codfactura=" . $lafila["codfactura"] . " order by numlinea";
            $resultado2 = mysqli_query($mysqli, $consulta2);

            $contador = 0;
            $importe = 0;
            $totpreciosconiva = 0;
            $totsubtotal = 0;
            $totiva = 0;
            $totimpto_ben = 0;
            $ivai = $lafila["iva"];
            $subtot_excento = 0;
            $subtot_noexcento = 0;

            $pdf->SetY(95);
            $ancho_margen = 5;
            $ancho_item = 7;
            $ancho_codigo = 30;
            $ancho_descri = 79;
            $ancho_cant = 17;
            $ancho_precio = 21;
            $ancho_dcto = 11;
            $ancho_total = 21;
            $alto_linea = 10;

            $pdf->SetLineWidth(0.1);

            $pdf->SetFillColor(224, 224, 224);
            $pdf->MultiCell($ancho_margen, $alto_linea, '', 0, 'L', false, 0, '', '', true);
            $pdf->MultiCell($ancho_item, $alto_linea, 'N°', 1, 'L', true, 0, '', '', true);
            $pdf->MultiCell($ancho_codigo, $alto_linea, 'Código', 1, 'L', true, 0, '', '', true);
            $pdf->MultiCell($ancho_descri, $alto_linea, 'Descripción', 1, 'L', true, 0, '', '', true);
            $pdf->MultiCell($ancho_cant, $alto_linea, 'Cantidad', 1, 'R', true, 0, '', '', true);
            $pdf->MultiCell($ancho_precio, $alto_linea, 'Precio', 1, 'R', true, 0, '', '', true);
            $pdf->MultiCell($ancho_dcto, $alto_linea, 'Dcto.', 1, 'R', true, 0, '', '', true);
            $pdf->MultiCell($ancho_total, $alto_linea, 'Total', 1, 'R', true, 0, '', '', true);
            $pdf->SetFillColor(255, 255, 255);

            $cantidadi_y = 97 + $ancho_lin;
            $pdf->SetFontSize($letra_factura_elec);

			while ($contador < mysqli_num_rows($resultado2)) {
				$linea = $cantidadi_y + ($contador * $ancho_lin);
			
				// Obtener la fila actual
				mysqli_data_seek($resultado2, $contador);
				$row_resultado2 = mysqli_fetch_assoc($resultado2);
			
				$codarticulo = $row_resultado2["codigo"];
				$codfamilia = $row_resultado2["codfamilia"];
				$sel_articulos = "SELECT * FROM $tab_articulos WHERE codarticulo=$codarticulo";
				$rs_articulos = mysqli_query($mysqli, $sel_articulos);
			
				if (mysqli_num_rows($rs_articulos) > 0) {
					$row_articulos = mysqli_fetch_assoc($rs_articulos);
					$acotado = mb_substr($row_articulos["descripcion"], 0, 45, 'UTF-8');
					$referencia = $row_articulos["referencia"];
					$imptobencina = $row_articulos["impuesto"];
					$excento = $row_articulos["excento"];
				} else {
					$acotado = "No existe producto";
					$referencia = "Codigo";
					$imptobencina = 0;
				}
			
				$precio = $row_resultado2["precio"];
				$importe = $row_resultado2["importe"];
			
				$refemayuscula = strtoupper($referencia);
			
				//===========================================
				//  IMPRIME ITEM
				//===========================================
				$pdf->SetY($linea);
				$pdf->MultiCell($ancho_margen, 5, '', 0, 'L', 1, 0, '', '', true);
				$pdf->MultiCell($ancho_item, 5, $contador + 1, 1, 'L', 1, 0, '', '', true);
			
				//===========================================
				//  IMPRIME REFERENCIA
				//===========================================
				if ($refemayuscula <> 'GLOSA' && $refemayuscula <> 'glosa') {
					$pdf->MultiCell($ancho_codigo, 5, mb_substr($referencia, 0, 11, 'UTF-8'), 1, 'L', 1, 0, '', '', true);
				} else {
					$pdf->MultiCell($ancho_codigo, 5, '', 1, 'L', 1, 0, '', '', true);
				}
			
				//===========================================
				//  IMPRIME DESCRIPCION
				//===========================================
				if ($refemayuscula <> 'GLOSA') {
					$descri = utf8_decode(iconv("iso-8859-9", "utf-8", mb_substr($acotado, 0, 36, 'UTF-8')));
					$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true);
				} else {
					$acotado = $row_resultado2["glosa"];
					$descri = utf8_decode(iconv("iso-8859-9", "utf-8", mb_substr($acotado, 0, 400, 'UTF-8')));
					$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true);
				}
			
				//===========================================
				//  IMPRIME CANTIDAD
				//===========================================
				if ($refemayuscula <> 'GLOSA' || ($refemayuscula == 'GLOSA' && $precio > 0)) {
					$cant_item = $row_resultado2["cantidad"];
					$pdf->MultiCell($ancho_cant, 5, number_format($cant_item, 2, ",", "."), 1, 'R', 1, 0, '', '', true);
				} else {
					$pdf->MultiCell($ancho_cant, 5, '', 1, 'R', 1, 0, '', '', true);
				}
			
				//======================================
				//   CALCULAMOS VALORES DEL PRODUCTO
				//======================================
				$subtot_prod = ($importe * 100) / 119;
				$baseiva_prod = ($subtot_prod * $ivai) / 100;
			
				//===============================================
				//    SI EL PRODUCTO TIENE DEFINIDO IMPUESTO 
				//    CALCULAMOS VALOR DEL IMP COMBUSTIBLE
				//===============================================
				if ($imptobencina > 0) {
					$precio = $row_articulos["precio_pvp"];
					$monto_impuesto_bencina = ($importe / $precio) * $imptobencina;
					$monto_impuesto_bencina = round($monto_impuesto_bencina, 0);
					$subtot_prod = (($importe - $monto_impuesto_bencina) * 100) / 119;
					$baseiva_prod = ($subtot_prod * $ivai) / 100;
					$baseiva_prod = round($baseiva_prod, 0);
				}
			
				//===========================================
				//  IMPRIME PRECIO
				//===========================================
				if ($refemayuscula <> 'GLOSA' || ($refemayuscula == 'GLOSA' && $precio > 0)) {
					$pdf->MultiCell($ancho_precio, 5, number_format($precio, 2, ",", "."), 1, 'R', 1, 0, '', '', true);
				} else {
					$pdf->MultiCell($ancho_precio, 5, '', 1, 'R', 1, 0, '', '', true);
				}
			
				//===========================================
				//  IMPRIME DESCUENTO
				//===========================================
				if ($row_resultado2["dcto"] == 0) {
					$pdf->MultiCell($ancho_dcto, 5, '', 1, 'R', 1, 0, '', '', true);
				} else {
					$pdf->MultiCell($ancho_dcto, 5, $row_resultado2["dcto"] . ' %', 1, 'R', 1, 0, '', '', true);
				}
			
				//===========================================
				//  IMPRIME TOTAL
				//===========================================
				if ($refemayuscula <> 'GLOSA' || ($refemayuscula == 'GLOSA' && $precio > 0)) {
					$pdf->MultiCell($ancho_total, 5, number_format($importe, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
				} else {
					$pdf->MultiCell($ancho_total, 5, '', 1, 'R', 1, 0, '', '', true);
				}
			
				if ($excento == 1) {
					$subtot_excento = $subtot_excento + $importe; // Acumula el valor total sin IVA de productos excentos
				} else {
					$subtot_noexcento = $subtot_noexcento + $importe; // Acumula el valor total sin IVA de productos NO excentos
				}
				$contador++;
			}
			
            $dcto = $lafila["descuentototal"];

            //==============================================================================
            $subtot_noexcento_dcto = 0;
            $subtot_excento_dcto = 0;

            if ($subtot_noexcento > 0) {
                $subtot_noexcento_dcto = $subtot_noexcento - $dcto;
                $MontoNeto = $subtot_noexcento_dcto;
            }

            $totiva = $MontoNeto * ($ivai / 100);
            $totiva = number_format($totiva, 0, "", "");
            $MontoNeto = number_format($MontoNeto, 0, ",", "");

            if ($subtot_excento > 0) {
                $subtot_excento_dcto = $subtot_excento;
            }

            //$MontoNeto = $subtot_noexcento_dcto;
            $MontoTotal = $MontoNeto + $totiva + $subtot_excento_dcto;
            $ValorIVA = number_format($totiva, 0, ",", ".");
            //==============================================================================
            if ($subtot_noexcento > 0) {
                $Tipo_de_DTE = '33'; // 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito
            } else {
                $Tipo_de_DTE = '34'; // 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito
            }
			$Tipo_de_DTE=33;

            //=====================================================
            //     SI EXISTE REFERENCIA A UNA GUIA DE DESPACHO
            //=====================================================
            $codguia = $lafila["guia"];
            if ($codguia > 0) {

				$busca_factura = "SELECT * FROM guias WHERE numdocimpreso=$codguia AND borrado=0";
				$result_factura = mysqli_query($mysqli, $busca_factura);
				
				if ($result_factura && mysqli_num_rows($result_factura) > 0) {
					$row_factura = mysqli_fetch_assoc($result_factura); // Obtener la primera fila del resultado
					$fecha_dte = $row_factura["fecha"];
					$tipo_dtef = $row_factura["tipodte"];
				
					// Determinar el nombre del DTE según el tipo
					if ($tipo_dtef == 56) {
						$nombre_dte = "Nota de debito electronica";
					} elseif ($tipo_dtef == 52) {
						$nombre_dte = "Guia de despacho electronica";
					} elseif ($tipo_dtef == 61) {
						$nombre_dte = "Nota de credito electronica";
					} elseif ($tipo_dtef == 33) {
						$nombre_dte = "Factura electronica";
					} elseif ($tipo_dtef == 34) {
						$nombre_dte = "factura excenta electronica";
					} else {
						$nombre_dte = "Tipo de documento desconocido"; // Manejo de casos no esperados
					}
				} else {
					// Manejo de errores si no se encuentra la factura
					$fecha_dte = "Fecha no disponible";
					$tipo_dtef = "Tipo no disponible";
					$nombre_dte = "Documento no encontrado";
				}

                $pdf->Ln(8);
                $pdf->SetFillColor(224, 224, 224);
                $pdf->MultiCell($ancho_margen, 5, '', 0, 'L', false, 0, '', '', true);
                $pdf->MultiCell(186, 5, 'Referencias a otros documentos', 1, 'C', true, 0, '', '', true);
                $pdf->Ln(5);
                $pdf->MultiCell($ancho_margen, 5, '', 0, 'L', false, 0, '', '', true);
                $pdf->MultiCell(66, 5, 'Tipo Documento', 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(20, 5, 'Folio', 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(30, 5, 'Fecha', 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(70, 5, 'Razón referencia', 1, 'C', true, 0, '', '', true);
                $pdf->SetFillColor(255, 255, 255);
                $pdf->Ln(5);

                $pdf->MultiCell($ancho_margen, 6, '', 0, 'L', false, 0, '', '', true);
                $pdf->MultiCell(66, 6, $nombre_dte, 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(20, 6, $codguia, 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(30, 6, $fecha_dte, 1, 'C', true, 0, '', '', true);
                $pdf->MultiCell(70, 6, "Factura Guía de Despacho", 1, 'C', true, 0, '', '', true);
            }

            //===========================================
            //            IMPRIME SUB TOTAL
            //===========================================
            if ($dcto > 0) {
                $pdf->Ln(8);
                $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(27, 5, 'Sub Total', 1, 'R', 1, 0, '', '', true);
                $pdf->MultiCell($ancho_total, 5, number_format($subtot_noexcento, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
                $pdf->Ln(5);
            } else {
                $pdf->Ln(8);
            }

            //===========================================
            //     IMPRIME % DESCUENTO y MONTO DCTO.
            //===========================================
            if ($totpreciosconiva > 0) {
                $porc_desc = ($dcto * 100) / $totpreciosconiva;
            } else {
                $porc_desc = 0;
            }
            if ($dcto > 0) {
                //$totsubtotal = (($totpreciosconiva-$dcto)*100)/119;
                //$totiva=$totsubtotal*($ivai/100);
                $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(27, 5, 'Descuento', 1, 'R', 1, 0, '', '', true);
                $pdf->MultiCell($ancho_total, 5, number_format($dcto, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
                $pdf->Ln(5);
            }

            //===========================================
            //      		IMPRIME NETO
            //===========================================
            if ($MontoNeto > 0) {
                $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(27, 5, 'Monto Neto', 1, 'R', 1, 0, '', '', true);
                $pdf->MultiCell($ancho_total, 5, number_format($MontoNeto, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
            }

            //===========================================
            //        IMPRIME MONTO EXCENTO SI > 0
            //===========================================
            if ($subtot_excento > 0) {
                $pdf->Ln(5);
                $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(27, 5, 'Monto Excento', 1, 'R', 1, 0, '', '', true);
                $pdf->MultiCell($ancho_total, 5, number_format($subtot_excento, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
            }

            //===========================================
            //      		IMPRIME IVA 
            //===========================================
            if ($ivai > 0 and $MontoNeto > 0) {
                $pdf->Ln(5);
                $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(27, 5, 'IVA(19%)', 1, 'R', 1, 0, '', '', true);
                $pdf->MultiCell($ancho_total, 5, number_format($totiva, 0, ",", "."), 1, 'R', 1, 0, '', '', true);
            }

            //===========================================
            //              IMPRIME TOTAL 
            //===========================================
            $pdf->Ln(5);
            $pdf->MultiCell(143, 5, '', 0, 'R', 1, 0, '', '', true);
            $pdf->MultiCell(27, 5, 'Monto Total', 1, 'R', 1, 0, '', '', true);
            $pdf->MultiCell($ancho_total, 5, number_format($MontoTotal, 0, ",", "."), 1, 'R', 1, 0, '', '', true);

           //===========================================
            //   IMPRIME ORDEN DE COMPRA / OBSERVACION 
            //===========================================
            $oc_observacion = $lafila["comentario"];
            if ($oc_observacion <> '') {
                $pdf->Ln(-7);
                $pdf->MultiCell($ancho_margen - 1, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
                $pdf->Ln(4);
                $pdf->MultiCell($ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
            } else {
                $oc_observacion = $lafila["observacion"];
                if ($oc_observacion <> '') {

					list($ref, $cod_referencia, $cod_hes, $fecha_ref, $fecha_hes) = explode(';', $lafila["observacion"]);

                    $fecha_ref = str_replace(' ', '/', $fecha_ref);
                    $fecha_hes = str_replace(' ', '/', $fecha_hes);

                    $fecha_ref = explota($fecha_ref);
                    $fecha_hes = explota($fecha_hes);

                    if ($cod_referencia == 801) {
                        $oc_observacion = 'Orden de Compra:' . $ref . ' FOC:' . $fecha_ref;
                    }
                    if ($cod_hes <> '') {
                        $oc_observacion = $oc_observacion . ' HES:' . $cod_hes . ' FHES:' . $fecha_hes;
                    }

                    $pdf->Ln(-7);
                    $pdf->MultiCell($ancho_margen - 1, 5, '', 0, 'R', 1, 0, '', '', true);
                    $pdf->MultiCell(60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
                    $pdf->Ln(4);
                    $pdf->MultiCell($ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
                    $pdf->MultiCell(70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
                }
            }

            //===========================================
            //              IMPRIME CEDENTE 
            //===========================================
            if ($paginas == 0) {
                $pdf->SetY(222);
                $pdf->Cell(100, 5, '', 0, 0, 'C', false);
                $pdf->Cell(90, 42, '', 1, 0, 'C', false);
                $pdf->Ln(3);
                $pdf->MultiCell(102, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(16, 5, 'Nombre:', 0, 'L', 1, 0, '', '', true);
                $pdf->MultiCell(69, 5, '', 'B', 'L', 1, 0, '', '', true);
                $pdf->Ln(6);
                $pdf->MultiCell(102, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(16, 5, 'Rut:', 0, 'L', 1, 0, '', '', true);
                $pdf->MultiCell(30, 5, '', 'B', 'L', 1, 0, '', '', true);
                $pdf->MultiCell(15, 5, 'Fecha:', 0, 'L', 1, 0, '', '', true);
                $pdf->MultiCell(24, 5, '', 'B', 'L', 1, 0, '', '', true);
                $pdf->Ln(6);
                $pdf->MultiCell(102, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(16, 5, 'Recinto:', 0, 'L', 1, 0, '', '', true);
                $pdf->MultiCell(69, 5, '', 'B', 'L', 1, 0, '', '', true);
                $pdf->Ln(8);
                $pdf->MultiCell(102, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(16, 5, 'Firma:', 0, 'L', 1, 0, '', '', true);
                $pdf->MultiCell(69, 5, '', 0, 'L', 1, 0, '', '', true);

                $pdf->Ln(7);
                $pdf->SetFontSize(6);
                $pdf->MultiCell(102, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->MultiCell(86, 5, 'El acuse de recibo que se declara en este acto, de acuerdo a lo dispuesto en la letra b) del Art. 4° y la letra c) del Art. 5° de la Ley 19.983, acredita que la entrega de mercaderia(s) o servicio(s) prestado(s) ha(n) sido recibido(s).', 0, 'J', 1, 0, '', '', true);

                $pdf->Ln(13);
                $pdf->SetFontSize(8);
                $pdf->MultiCell(172, 5, '', 0, 'R', 1, 0, '', '', true);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->MultiCell(95, 5, 'CEDIBLE', 0, 'L', 1, 0, '', '', true);
                $pdf->SetFont('helvetica', '', 10);
            }

            //===========================================
            //      IMPRIME DIRECCION EMPRESA
            //===========================================
            //if ( $dirempresai_y>0 ) { $pdf->Text( $dirempresai_x, $dirempresai_y, strtoupper($direccionempresa) ); }

            $style = array(
				'border' => false,
				'vpadding' => 'auto',
				'hpadding' => 'auto',
				'fgcolor' => array(0, 0, 0), // Color del código de barras
				'bgcolor' => false, // Fondo transparente
				'module_width' => 1, // Ancho del módulo
				'module_height' => 1 // Alto del módulo
            );

            //       LECTURA DE TED PARA CODIFICAR

            $fp = fopen( $directorio_33.'DTE_' . $Tipo_de_DTE . '_' . $numero_folio . '_' . $fechapdf . '_TED.xml', "r");
            $paracodificar = fread($fp, filesize( $directorio_33.'DTE_' . $Tipo_de_DTE . '_' . $numero_folio . '_' . $fechapdf . '_TED.xml'));
            fclose($fp);

			$ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
            if ($ambiente == 1) {
                $NumResol = 0;
                $FchResol = paramx( "$rutempresa", $locempresa, 'FECHARESCERTIFICACION', 'valor');
            } else {
                $NumResol = paramx( "$rutempresa", $locempresa, 'resolucion', 'valor');
                $FchResol = paramx( "$rutempresa", $locempresa, 'FECHARESOLUCION', 'valor');
            }
			
            $columnax = 38;
            $columnay = 259;

			try {
				$pdf->write2DBarcode( $paracodificar, 'PDF417', $columnax - 24.5, 221, 95, 39, $style, 'N', true);
			} catch (Exception $e) {
				echo "Error al generar el código de barras: " . $e->getMessage();
			}

			$pdf->SetFontSize(7);
            $pdf->SetY($columnay);
            $pdf->Cell($columnax);
            $pdf->Cell(25, 5, '           Timbre Electrónico SII                 ', 0, 0, 'C');
            $pdf->SetY($columnay + 2.5);
            $pdf->Cell($columnax);
            $pdf->Cell(25, 5, 'Res. N° ' . $NumResol . ' del ' . $FchResol . ' - verifique documento: www.sii.cl', 0, 0, 'C');
            $pdf->SetY($columnay + 4.5);
            $pdf->Cell($columnax);

            if ( $paginas == 0 ) {
                $cedente = '_cedente';
            } else {
                $cedente = '';
                $paginas = 99;
            }
            $paginas = $paginas + 1;

		}
		$pdf->Output( $directorio_ws . $rut_cli . '_33_' . $numero_folio . '.pdf', 'F' );
		return( $directorio_ws . $rut_cli . '_33_' . $numero_folio . '.pdf' );
    }
}
?>