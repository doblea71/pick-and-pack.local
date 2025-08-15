<?php
	
	//======================================================================================
	// Se recupera el grupo del Usuario y Permisos (agregamos el campo grupo_id a Joomla)
	// Se recupera el local del usuario
	//======================================================================================
	$busqueda = " SELECT grupo_id, jos_users.id, jos_users.username, jos_users.name, grupo_usuarios.grupo, grupo_usuarios.modificar, grupo_usuarios.eliminar,  ";
	$busqueda.= " grupo_usuarios.agregar, grupo_usuarios.excel , grupo_usuarios.carga, locales_usuarios.local  ";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN locales_usuarios ON jos_users.id=locales_usuarios.usuario";
	$busqueda.= " LEFT JOIN grupo_usuarios ON grupo_usuarios.id=jos_users.grupo_id";
	$busqueda.= " WHERE jos_users.id=$uj";
	
	$rs_comprobar=mysql_query($busqueda);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$grupo_id=mysql_result($rs_comprobar,0,"grupo_id");		
		$grupo_nombre=mysql_result($rs_comprobar,0,"grupo");		
		$permiso_modificar=mysql_result($rs_comprobar,0,"modificar");		
		$permiso_eliminar=mysql_result($rs_comprobar,0,"eliminar");		
		$permiso_agregar=mysql_result($rs_comprobar,0,"agregar");		
		$permiso_excel=mysql_result($rs_comprobar,0,"excel");		
		$permiso_carga=mysql_result($rs_comprobar,0,"carga");		
		$usuarionombre=mysql_result($rs_comprobar,0,"name");	
		$usuariouser=mysql_result($rs_comprobar,0,"username");	
		$local_user=mysql_result($rs_comprobar,0,"local");	
	} else {
		$grupo_id=0;		
		$grupo_nombre="";		
		$permiso_modificar=0;		
		$permiso_eliminar=0;		
		$permiso_agregar=0;		
		$permiso_excel=0;		
		$permiso_carga=0;		
		$usuarionombre='';		
		$usuariouser='';		
		$local_user='';		
	}
	
	if ( $local_user=='' ) {
		?><script>
			alert( "\n\n El usuario no tiene asociado un local ...\n\n Debe asignar un local al usuario para utilizar el sistema ...\n\n" );
		</script><?php
	}
	
?>
