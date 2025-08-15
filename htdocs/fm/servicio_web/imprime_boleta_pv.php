<?php

    include ( "boleta_esc.php" );
    include ( "trae_parametro.php" );

    $idboleta = isset($_GET['idboleta']) ? intval($_GET['idboleta']) : 0;

    imprime_boleta_esc( $idboleta );

?>   
