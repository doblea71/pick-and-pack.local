<?php

    include ( "ticket_esc.php");

    $idticket = isset($_GET['idticket']) ? intval($_GET['idticket']) : 0;
    $copias = isset($_GET['copias']) ? intval($_GET['copias']) : 0;

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    if ( $copias==0 ) {
        $copias=paramx( "$rut_emis", $loc_emp,  'numeroticket', 'valor' );			
        imprime_ticket_esc( $idticket, $copias );
    } else {
        imprime_ticket_esc( $idticket, $copias );
    }

?>   
