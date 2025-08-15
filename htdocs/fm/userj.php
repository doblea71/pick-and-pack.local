<?php
	
	// Se recupera el grupo del Usuario
	$busqueda = " SELECT id, name, jos_docman_groups.groups_name ";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN jos_docman_groups ON INSTR(jos_docman_groups.groups_members, jos_users.id )>0";
	$busqueda.= " WHERE jos_users.name='$nom_nom_user_j'";
	$rs_comprobar=mysql_query($busqueda);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$usuariogrupo=mysql_result($rs_comprobar,0,"groups_name");		
	}

	//======================================================================================
	// Se recupera el grupo del Usuario y Permisos (agregamos el campo grupo_id a Joomla
	//======================================================================================
	$busqueda = " SELECT grupo_id, jos_users.id, grupo_usuarios.grupo, grupo_usuarios.modificar, grupo_usuarios.eliminar,  ";
	$busqueda.= " grupo_usuarios.agregar, grupo_usuarios.excel , grupo_usuarios.carga  ";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN grupo_usuarios ON grupo_usuarios.id=jos_users.grupo_id";
	$busqueda.= " WHERE jos_users.id=$nom_id_user_j";
	
	$rs_comprobar=mysql_query($busqueda);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$grupo_id=mysql_result($rs_comprobar,0,"grupo_id");		
		$grupo_nombre=mysql_result($rs_comprobar,0,"grupo");		
		$permiso_modificar=mysql_result($rs_comprobar,0,"modificar");		
		$permiso_eliminar=mysql_result($rs_comprobar,0,"eliminar");		
		$permiso_agregar=mysql_result($rs_comprobar,0,"agregar");		
		$permiso_excel=mysql_result($rs_comprobar,0,"excel");		
		$permiso_carga=mysql_result($rs_comprobar,0,"carga");		
	} else {
		$grupo_id=0;		
		$grupo_nombre="";		
		$permiso_modificar=0;		
		$permiso_eliminar=0;		
		$permiso_agregar=0;		
		$permiso_excel=0;		
		$permiso_carga=0;		
	}
	
?>
