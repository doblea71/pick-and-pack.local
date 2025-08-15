<?php
	// El archivo eco.php debe estar e la raiz de Joomla
	//if (file_exists('../../joomla/eco.php')){
	//	include('../../joomla/eco.php');
	//} 
	//if (file_exists('../joomla/eco.php')){
	//	include('../joomla/eco.php');
	//} 
	if (file_exists('../../eco.php')){
		include('../../eco.php');
	}    
	if (file_exists('../eco.php')){
		include('../eco.php');
	}  	
	//if (file_exists('eco.php')){
	//	include('eco.php');
	//}   

	if (file_exists('descargafirefox.php')){
		$archivofire="descargafirefox.php";
	} else {
		$archivofire="../descargafirefox.php";
	}

	$autentifica=false;
	
	if (JFactory::getUser()->usertype == NULL) {
		if ( $autentifica ) {
			?><script>
				alert("Debe autentificarse en el sistema para utilizarlo ...");
				location.href="<?php echo $archivofire ?>";			
			</script><?php		
			//JError::raiseError(1,"No puede acceder a esta página sin estar logueado en el Sistema.");
		} 
	}	
	
	// Se recupera el Usuario logueado en joomla
	$user = JFactory::getUser();
	$usuarioid=$user->id;
	$usuarionombre=$user->name;
	$usuariouser=$user->username;
	$usuariogrupo="Sin grupo asociado"; 

	// Se recupera el grupo del Usuario
	$busqueda = " SELECT id, name, jos_docman_groups.groups_name ";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN jos_docman_groups ON INSTR(jos_docman_groups.groups_members, jos_users.id )>0";
	$busqueda.= " WHERE jos_users.name='$user->name'";
	$rs_comprobar=mysql_query($busqueda);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$usuariogrupo=mysql_result($rs_comprobar,0,"groups_name");		
	}

	//======================================================================================
	// Se recupera el grupo del Usuario y Permisos (agregamos el campo grupo_id a Joomla
	//======================================================================================
	$busqueda = " SELECT grupo_id, jos_users.id, grupo_usuarios.grupo, grupo_usuarios.modificar, grupo_usuarios.eliminar,  ";
	$busqueda.= " grupo_usuarios.agregar, grupo_usuarios.excel , grupo_usuarios.carga, locales_usuarios.local  ";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN locales_usuarios ON jos_users.id=locales_usuarios.usuario";
	$busqueda.= " LEFT JOIN grupo_usuarios ON grupo_usuarios.id=jos_users.grupo_id";
	$busqueda.= " WHERE jos_users.id=$usuarioid";
	
	$rs_comprobar=mysql_query($busqueda);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$grupo_id=mysql_result($rs_comprobar,0,"grupo_id");		
		$grupo_nombre=mysql_result($rs_comprobar,0,"grupo");		
		$permiso_modificar=mysql_result($rs_comprobar,0,"modificar");		
		$permiso_eliminar=mysql_result($rs_comprobar,0,"eliminar");		
		$permiso_agregar=mysql_result($rs_comprobar,0,"agregar");		
		$permiso_excel=mysql_result($rs_comprobar,0,"excel");		
		$permiso_carga=mysql_result($rs_comprobar,0,"carga");		
		$local_user=mysql_result($rs_comprobar,0,"local");	
	} else {
		$grupo_id=0;		
		$grupo_nombre="";		
		$permiso_modificar=0;		
		$permiso_eliminar=0;		
		$permiso_agregar=0;		
		$permiso_excel=0;		
		$permiso_carga=0;		
		$local_user=0;		
	}
	
	//============================================
	//    VARIABLES PARA HOSTING FACTUREMAS.COM
	//============================================
	//$user = "supervisor";
	//$usuarioid=89;
	//$usuarionombre="supervisor";
	//$usuariouser="supervisor";
	//$usuariogrupo="administradores"; 
	
	//$grupo_id=1;		
	//$grupo_nombre="administradores";		
	//$permiso_modificar=1;		
	//$permiso_eliminar=1;		
	//$permiso_agregar=1;		
	//$permiso_excel=1;		
	//$permiso_carga=1;		
	
?>
