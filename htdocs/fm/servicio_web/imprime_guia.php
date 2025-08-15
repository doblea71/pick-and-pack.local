<?php
    include ( "guia_esc.php" );
    include ( "trae_parametro.php" );

    $numero_guia = isset($_GET['idguia']) ? intval($_GET['idguia']) : 0;

    imprime_guia_esc( $numero_guia );
?>   