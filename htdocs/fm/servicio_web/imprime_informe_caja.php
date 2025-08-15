
<?php

    include ( "Informe_caja_esc.php" );
    include ( "trae_parametro.php" );

    $fechainforme = isset($_GET['fechainforme']) ? $_GET['fechainforme'] : '';

    imprime_informe_caja_esc( $fechainforme );

?>   
