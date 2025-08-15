<?php

    include ( "DteBE3.php" );
    include ( "trae_parametro.php" );

    $idboleta = isset($_GET['id']) ? intval($_GET['id']) : 0;

    genera_xml_boleta( $idboleta );

?>   