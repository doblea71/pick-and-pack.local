<?php

    include ( "genera_factura.php" );
    include ( "trae_parametro.php" );

    $idfactura = isset($_GET['idfactura']) ? intval($_GET['idfactura']) : 0;

	genera_xml_factura( $idfactura );

?>   