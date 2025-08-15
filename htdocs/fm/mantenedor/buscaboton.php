<?
	function imagen_boton($val_estado) {
		$nom_imagen = "interroga.png";
		// Correo enviado
		if ( $val_estado==7 ) { $nom_imagen = "sem_mail.png";  }	// Aceptada por SII y mail enviado
		// Factura aceptada
		if ( $val_estado==1 ) { $nom_imagen = "sem_ok.png";  }		// Aceptada por SII
		// Factura enviada
		if ( $val_estado==2 ) { $nom_imagen = "sem_pro.png"; }		// Coneparos del SII
		// Factura rechazada
		if ( $val_estado==3 ) { $nom_imagen = "sem_err.png"; }		// Rechazada por SII
		// Factura aceptada con reparos
		if ( $val_estado==4 ) { $nom_imagen = "error2.png";  }		// Anulada
		return($nom_imagen);
	}
?>
