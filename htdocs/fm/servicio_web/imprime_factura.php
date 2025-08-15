<?php

    include ( "factura_esc.php" );
    include ( "trae_parametro.php" );

    $numero_factura = isset($_GET['idfactura']) ? intval($_GET['idfactura']) : 0;

    imprime_factura_esc( $numero_factura );

?>   