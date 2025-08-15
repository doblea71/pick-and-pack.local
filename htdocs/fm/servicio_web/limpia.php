<?php

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

    $directorio_99 = dirname($_SERVER['DOCUMENT_ROOT'])."/public_html/dte"; 

    limpiarArchivosAntiguos( $directorio_99 );

    function limpiarArchivosAntiguos($directorio) {
        $hoy = date('Ymd');

//      echo "<h3>Archivos en $directorio (se borrarán los que no son de hoy $hoy):</h3>";
//      echo "<table border='1' cellpadding='5'>";
//      echo "<tr><th>Archivo</th><th>Fecha</th><th>¿Borrar?</th></tr>";

        foreach (glob($directorio.'/*') as $archivo) {
            if (is_file($archivo) && date('Ymd', filemtime($archivo)) !== $hoy) {

                $fechaArchivo = date('Ymd', filemtime($archivo));
                $debeBorrar = ($fechaArchivo !== $hoy) ? 'SÍ' : 'NO';
                $fechaFormateada = date('d/m/Y H:i:s', filemtime($archivo));
                
//              echo "<tr>";
//              echo "<td>".basename($archivo)."</td>";
//              echo "<td>$fechaFormateada</td>";
//              echo "<td style='color: ".($debeBorrar == 'SÍ' ? 'red' : 'green')."'>$debeBorrar</td>";
//              echo "</tr>";

//                unlink($archivo);
            }
        }

//      echo "</table>";
//      echo "<p><strong>Nota:</strong> Esta es solo una simulación. Los archivos marcados en rojo serían borrados al ejecutar la función real.</p>";
    }

?>
