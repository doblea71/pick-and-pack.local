
<?

INSERT INTO `mantenedor` (`id`, `tabla`, `descripcion`, `color_fondo`, `color_texto`, `borrado_logico`, `habilita_ver`, `habilita_modificar`, `habilita_eliminar`, `habilita_excel`, `habilita_nuevo`, `habilita_carga`, `habilita_header`) VALUES
( 24, 'guias', 'Guias de Despacho', '', '', 2, 0, 0, 0, 1, 0, 0, ''),
( 25, 'ncred', 'Notas de Credito', '', '', 2, 0, 0, 0, 1, 0, 0, ''),
( 26, 'bodega_usuarios', 'Usuarios bodegas', '', '', 0, 1, 1, 1, 1, 1, 0, '');

INSERT INTO `man_botones` (`id`, `id_tabla`, `tipo`, `nombre`, `script`, `ejecuta_script`, `ancho`, `alto`, `habilitado`, `titulo`, `campo`, `idtabla`) VALUES
('', 24, 0, 'Crear documento', 'cdoc_crea', 'F', 50, 50, 1, '', '', 0),
('', 24, 1, 'modificar.png', 'cdoc_mod', 'F', 0, 0, 1, '', '', 0),
('', 24, 1, 'imprimir.png', 'fm/crea_documento/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
('', 24, 1, 'error2.png', 'fm/crea_documento/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
('', 24, 0, 'Numeracion de Guias ', 'fm/crea_documento/numeracion', 'W', 600, 80, 1, '', '', 0),
('', 24, 1, 'eliminar.jpg', 'fm/crea_documento/cdoc_elimina', 'F', 500, 200, 1, '', '', 0);

INSERT INTO `man_botones` (`id`, `id_tabla`, `tipo`, `nombre`, `script`, `ejecuta_script`, `ancho`, `alto`, `habilitado`, `titulo`, `campo`, `idtabla`) VALUES
('', 25, 0, 'Crear documento', 'cdoc_crea', 'F', 50, 50, 1, '', '', 0),
('', 25, 1, 'modificar.png', 'cdoc_mod', 'F', 0, 0, 1, '', '', 0),
('', 25, 1, 'imprimir.png', 'fm/crea_documento/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
('', 25, 1, 'error2.png', 'fm/crea_documento/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
('', 25, 0, 'Numeracion de Notas de C.', 'fm/crea_documento/numeracion_ncred', 'W', 600, 80, 1, '', '', 0),
('', 25, 1, 'eliminar.jpg', 'fm/crea_documento/cdoc_elimina', 'F', 500, 200, 1, '', '', 0);

INSERT INTO `man_campos` (`id`, `id_tabla`, `id_campo`, `orden`, `nombre_campo`, `titulo`, `editar`, `busqueda`, `listar`, `tipo`, `indice`, `obligatorio`, `modificable`, `repetido`, `repetido_modificar`, `ordenadopor`, `origen`, `nombre_tabla`, `campo_id`, `campo_descripcion`, `validacion`, `hijo`, `padre`, `puntero`, `largo`, `linkk`, `tipo_link`, `dato_link`, `ancho_link`, `alto_link`) VALUES
('', 24, 1, 1, 'coddoc', 'Folio', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 24, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 24, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
('', 24, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
('', 24, 5, 4, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
('', 24, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
('', 24, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
('', 24, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 24, 14, 2, 'numdocimpreso', 'Guia', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 24, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
('', 24, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0);

INSERT INTO `man_campos` (`id`, `id_tabla`, `id_campo`, `orden`, `nombre_campo`, `titulo`, `editar`, `busqueda`, `listar`, `tipo`, `indice`, `obligatorio`, `modificable`, `repetido`, `repetido_modificar`, `ordenadopor`, `origen`, `nombre_tabla`, `campo_id`, `campo_descripcion`, `validacion`, `hijo`, `padre`, `puntero`, `largo`, `linkk`, `tipo_link`, `dato_link`, `ancho_link`, `alto_link`) VALUES
('', 25, 1, 1, 'coddoc', 'Folio', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 25, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 25, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
('', 25, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
('', 25, 5, 4, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
('', 25, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
('', 25, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
('', 25, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 25, 14, 2, 'numdocimpreso', 'NotaC', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
('', 25, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
('', 25, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0);

INSERT INTO `man_campos` (`id`, `id_tabla`, `id_campo`, `orden`, `nombre_campo`, `titulo`, `editar`, `busqueda`, `listar`, `tipo`, `indice`, `obligatorio`, `modificable`, `repetido`, `repetido_modificar`, `ordenadopor`, `origen`, `nombre_tabla`, `campo_id`, `campo_descripcion`, `validacion`, `hijo`, `padre`, `puntero`, `largo`, `linkk`, `tipo_link`, `dato_link`, `ancho_link`, `alto_link`) VALUES
('', 26, 1, 1, 'id', 'Id', 1, 1, 1, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 26, 2, 5, 'ubicacion', 'Bodega', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'ubicaciones', 'codubicacion', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
('', 26, 3, 6, 'usuario', 'Usuario', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 1, 'TABLA', 'jos_users', 'id', 'name', '', '', '', 0, 5, 0, '', '', 0, 0);



CREATE TABLE IF NOT EXISTS `guias` (
  `coddoc` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totaldoc` float NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codvendedor` int(5) NOT NULL,
  `codtransporte` int(5) default NULL,
  `codformapago` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numdocimpreso` int(11) default NULL,
  `observacion` text,
  `tipodoc` varchar(1) NOT NULL default 'A',
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `cuotas` int(1) NOT NULL default '1',
  `boleta` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1 ;



CREATE TABLE IF NOT EXISTS `guias_linea` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` float NOT NULL default '0',
  `precio` float NOT NULL default '0',
  `importe` float NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;



CREATE TABLE IF NOT EXISTS `guias_lineatmp` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` float NOT NULL default '0',
  `precio` float NOT NULL default '0',
  `importe` float NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


CREATE TABLE IF NOT EXISTS `guias_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;




CREATE TABLE IF NOT EXISTS `ncred` (
  `coddoc` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totaldoc` float NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codvendedor` int(5) NOT NULL,
  `codtransporte` int(5) default NULL,
  `codformapago` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numdocimpreso` int(11) default NULL,
  `observacion` text,
  `tipodoc` varchar(1) NOT NULL default 'A',
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `cuotas` int(1) NOT NULL default '1',
  `boleta` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Notas de credito' AUTO_INCREMENT=1 ;



CREATE TABLE IF NOT EXISTS `ncred_linea` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` float NOT NULL default '0',
  `precio` float NOT NULL default '0',
  `importe` float NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;



CREATE TABLE IF NOT EXISTS `ncred_lineatmp` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` float NOT NULL default '0',
  `precio` float NOT NULL default '0',
  `importe` float NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;



CREATE TABLE IF NOT EXISTS `ncred_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de notas de credito para controlar acceso simultane' AUTO_INCREMENT=1 ;


CREATE TABLE IF NOT EXISTS `bodega_usuarios` (
  `id` int(5) NOT NULL auto_increment,
  `ubicacion` int(5) NOT NULL default '1',
  `usuario` int(5) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='bodega_usuarios' AUTO_INCREMENT=1 ;



INSERT INTO `dibuja_factura` (`id`, `campo`, `x`, `y`, `doc`, `estado`) VALUES
(1, 'facturai', 583, 135, 'Factura', 'on'),
(2, 'sresi', 110, 304, 'Factura', 'on'),
(3, 'direccioni', 110, 322, 'Factura', 'on'),
(4, 'giroi', 110, 362, 'Factura', 'on'),
(5, 'diai', 490, 232, 'Factura', 'on'),
(6, 'mesi', 584, 232, 'Factura', 'on'),
(7, 'anoi', 788, 232, 'Factura', 'on'),
(8, 'aruti', 555, 304, 'Factura', 'on'),
(9, 'comunai', 555, 322, 'Factura', 'on'),
(10, 'fonoi', 555, 342, 'Factura', 'on'),
(11, 'ciudadi', 110, 342, 'Factura', 'on'),
(12, 'fpagoi', 555, 362, 'Factura', 'on'),
(13, 'cantidadi', 109, 416, 'Factura', 'on'),
(14, 'codigoi', 134, 416, 'Factura', 'on'),
(15, 'descripcioni', 245, 416, 'Factura', 'on'),
(16, 'precioi', 675, 416, 'Factura', 'on'),
(17, 'dctoi', 752, 416, 'Factura', 'on'),
(18, 'totali', 809, 416, 'Factura', 'on'),
(19, 'totalsinivai', 809, 668, 'Factura', 'on'),
(20, 'descuentototali', 695, 644, 'Factura', 'on'),
(21, 'valornetoi', 809, 619, 'Factura', 'on'),
(22, 'dirempresai', 110, 794, 'Factura', 'on'),
(23, 'diarecepcioni', 110, 767, 'Factura', 'on'),
(24, 'mesrecepcioni', 210, 767, 'Factura', 'on'),
(25, 'anorecepcioni', 299, 767, 'Factura', 'on'),
(26, 'etiquetaivai', 649, 692, 'Factura', 'on'),
(27, 'valorivai', 740, 692, 'Factura', 'on'),
(28, 'imponiblei', 809, 692, 'Factura', 'on'),
(29, 'totalfacturai', 809, 715, 'Factura', 'on'),
(30, 'mpalabras1i', 110, 644, 'Factura', 'on'),
(31, 'mpalabras2i', 110, 668, 'Factura', 'on'),
(32, 'montodctotali', 809, 644, 'Factura', 'on'),
(33, 'tamano_pagina', 880, 1165, 'Factura', ''),
(34, 'facturai', 555, 154, 'Guia', 'on'),
(35, 'sresi', 110, 304, 'Guia', 'on'),
(36, 'direccioni', 110, 322, 'Guia', 'on'),
(37, 'giroi', 110, 362, 'Guia', 'on'),
(38, 'diai', 490, 232, 'Guia', 'on'),
(39, 'mesi', 584, 232, 'Guia', 'on'),
(40, 'anoi', 788, 232, 'Guia', 'on'),
(41, 'aruti', 555, 304, 'Guia', 'on'),
(42, 'comunai', 555, 322, 'Guia', 'on'),
(43, 'fonoi', 555, 342, 'Guia', 'on'),
(44, 'ciudadi', 110, 342, 'Guia', 'on'),
(45, 'fpagoi', 555, 362, 'Guia', 'on'),
(46, 'cantidadi', 109, 416, 'Guia', 'on'),
(47, 'codigoi', 134, 416, 'Guia', 'on'),
(48, 'descripcioni', 245, 416, 'Guia', 'on'),
(49, 'precioi', 675, 416, 'Guia', 'on'),
(50, 'dctoi', 752, 416, 'Guia', 'on'),
(51, 'totali', 809, 416, 'Guia', 'on'),
(52, 'totalsinivai', 809, 668, 'Guia', 'on'),
(53, 'descuentototali', 695, 644, 'Guia', 'on'),
(54, 'valornetoi', 809, 619, 'Guia', 'on'),
(55, 'dirempresai', 110, 794, 'Guia', 'on'),
(56, 'diarecepcioni', 110, 767, 'Guia', 'on'),
(57, 'mesrecepcioni', 210, 767, 'Guia', 'on'),
(58, 'anorecepcioni', 299, 767, 'Guia', 'on'),
(59, 'etiquetaivai', 649, 692, 'Guia', 'on'),
(60, 'valorivai', 740, 692, 'Guia', 'on'),
(61, 'imponiblei', 809, 692, 'Guia', 'on'),
(62, 'totalfacturai', 809, 715, 'Guia', 'on'),
(63, 'mpalabras1i', 110, 644, 'Guia', 'on'),
(64, 'mpalabras2i', 110, 668, 'Guia', 'on'),
(65, 'montodctotali', 809, 644, 'Guia', 'on'),
(66, 'tamano_pagina', 880, 1165, 'Guia', ''),
(67, 'facturai', 612, 866, 'Boleta', ''),
(68, 'sresi', 109, 898, 'Boleta', ''),
(69, 'direccioni', 111, 958, 'Boleta', ''),
(70, 'giroi', 109, 1003, 'Boleta', ''),
(71, 'diai', 8, 23, 'Boleta', 'on'),
(72, 'mesi', 69, 23, 'Boleta', 'on'),
(73, 'anoi', 138, 23, 'Boleta', 'on'),
(74, 'aruti', 802, 204, 'Boleta', ''),
(75, 'comunai', 791, 178, 'Boleta', ''),
(76, 'fonoi', 795, 149, 'Boleta', ''),
(77, 'ciudadi', 110, 980, 'Boleta', ''),
(78, 'fpagoi', 795, 122, 'Boleta', ''),
(79, 'cantidadi', 13, 80, 'Boleta', 'on'),
(80, 'codigoi', 54, 80, 'Boleta', 'on'),
(81, 'descripcioni', 112, 81, 'Boleta', 'on'),
(82, 'precioi', 281, 87, 'Boleta', 'on'),
(83, 'dctoi', 323, 87, 'Boleta', 'on'),
(84, 'totali', 364, 87, 'Boleta', 'on'),
(85, 'totalsinivai', 190, 363, 'Boleta', 'on'),
(86, 'descuentototali', 125, 341, 'Boleta', 'on'),
(87, 'valornetoi', 76, 320, 'Boleta', 'on'),
(88, 'dirempresai', 73, 819, 'Boleta', ''),
(89, 'diarecepcioni', 83, 866, 'Boleta', ''),
(90, 'mesrecepcioni', 42, 866, 'Boleta', ''),
(91, 'anorecepcioni', 64, 866, 'Boleta', ''),
(92, 'etiquetaivai', 59, 386, 'Boleta', 'on'),
(93, 'valorivai', 5, 386, 'Boleta', 'on'),
(94, 'imponiblei', 1, 385, 'Boleta', 'on'),
(95, 'totalfacturai', 1, 406, 'Boleta', 'on'),
(96, 'mpalabras1i', 1, 905, 'Boleta', ''),
(97, 'mpalabras2i', 271, 910, 'Boleta', ''),
(98, 'montodctotali', 66, 341, 'Boleta', 'on'),
(99, 'tamano_pagina', 448, 452, 'Boleta', ''),
(100, 'dia_finali', 107, 848, 'FACTURA', 'on'),
(101, 'mes_finali', 210, 848, 'Factura', 'on'),
(102, 'ano_finali', 299, 848, 'factura', 'on'),
(103, 'linea1', 1, 33, 'facturahtml', 'on'),
(104, 'linea2', 1, 72, 'facturahtml', 'on'),
(105, 'linea3', 1, 21, 'facturahtml', 'on'),
(106, 'nfactura', 790, 1, 'facturahtml', 'on'),
(107, 'dia', 665, 1, 'facturahtml', 'on'),
(108, 'mes', 73, 1, 'facturahtml', 'on'),
(109, 'ano', 73, 1, 'facturahtml', 'on'),
(110, 'camp1', 221, 1, 'facturahtml', 'on'),
(111, 'camp2', 351, 1, 'facturahtml', 'on'),
(112, 'camp3', 120, 1, 'facturahtml', 'on'),
(113, 'margeni', 68, 122, 'facturahtml', ''),
(114, 'cantidad', 37, 80, 'facturahtml', 'on'),
(115, 'codigo', 150, 80, 'facturahtml', 'on'),
(116, 'descripcion', 265, 81, 'facturahtml', 'on'),
(117, 'precio', 96, 87, 'facturahtml', 'on'),
(118, 'dcto', 101, 87, 'facturahtml', 'on'),
(119, 'total', 104, 87, 'facturahtml', 'on'),
(120, 'margend', 50, 363, 'facturahtml', 'on'),
(121, 'campo1', 1, 1, 'facturahtml', 'on'),
(122, 'campo2', 2, 1, 'facturahtml', 'on'),
(134, 'margi', 108, 1, 'facturahtml', 'on'),
(124, 'campo3', 6, 1, 'facturahtml', 'on'),
(125, 'campo4', 7, 1, 'facturahtml', 'on'),
(126, 'campo5', 4, 1, 'facturahtml', 'on'),
(127, 'campo6', 5, 1, 'facturahtml', 'on'),
(128, 'campo7', 6, 1, 'facturahtml', 'on'),
(129, 'campo8', 8, 1, 'facturahtml', 'on'),
(130, 'campo9', 0, 1, 'facturahtml', 'on'),
(131, 'campo10', 0, 1, 'facturahtml', 'on'),
(132, 'campo11', 0, 1, 'facturahtml', 'on'),
(133, 'campo12', 0, 1, 'facturahtml', 'on'),
(135, 'lineast1', 27, 1, 'facturahtml', 'on'),
(136, 'dctotot', 25, 1, 'facturahtml', 'on'),
(137, 'subtt2', 25, 1, 'facturahtml', 'on'),
(138, 'ivatot', 25, 1, 'facturahtml', 'on'),
(139, 'tottot', 42, 1, 'facturahtml', 'on'),
(140, 'linea4', 1, 31, 'facturahtml', 'on'),
(141, 'maritot', 300, 1, 'facturahtml', 'on'),
(142, 'margpali', 296, 1, 'facturahtml', 'on'),
(143, 'margpal2i', 296, 1, 'facturahtml', 'on'),
(144, 'altopal', 26, 25, 'facturahtml', 'on'),
(145, 'altopal2', 26, 25, 'facturahtml', 'on'),
(146, 'totpal1', 0, 27, 'facturahtml', 'on'),
(147, 'totpal2', 0, 27, 'facturahtml', 'on'),
(148, 'totpal3', 1, 27, 'facturahtml', 'on'),
(149, 'totpal4', 2, 27, 'facturahtml', 'on'),
(150, 'totpal5', 0, 27, 'facturahtml', 'on'),
(151, 'totpal6', 0, 27, 'facturahtml', 'on'),
(152, 'totpal7', 0, 27, 'facturahtml', 'on'),
(153, 'altocabec1', 26, 36, 'facturahtml', 'on'),
(154, 'altocabec2', 26, 31, 'facturahtml', 'on'),
(155, 'altocabec3', 26, 31, 'facturahtml', 'on'),
(156, 'altocabec4', 26, 30, 'facturahtml', 'on'),
(157, 'maritot', 300, 2, 'facturahtml', 'on'),
(158, 'col2tot', 314, 2, 'facturahtml', 'on'),
(159, 'col3tot', 94, 2, 'facturahtml', 'on'),
(160, 'col4tot', 109, 2, 'facturahtml', 'on'),
(161, 'col5tot', 102, 2, 'facturahtml', 'on'),
(162, 'alto_pag', 1137, 2, 'facturahtml', 'on'),
(163, 'ancho_pag', 871, 2, 'facturahtml', 'on'),
(164, 'linea1', 1, 33, 'guiahtml', 'on'),
(165, 'linea2', 1, 54, 'guiahtml', 'on'),
(166, 'linea3', 1, 21, 'guiahtml', 'on'),
(167, 'nfactura', 500, 1, 'guiahtml', 'on'),
(168, 'dia', 665, 1, 'guiahtml', 'on'),
(169, 'mes', 73, 1, 'guiahtml', 'on'),
(170, 'ano', 73, 1, 'guiahtml', 'on'),
(171, 'camp1', 221, 1, 'guiahtml', 'on'),
(172, 'camp2', 351, 1, 'guiahtml', 'on'),
(173, 'camp3', 120, 1, 'guiahtml', 'on'),
(174, 'margeni', 68, 122, 'guiahtml', ''),
(175, 'cantidad', 37, 80, 'guiahtml', 'on'),
(176, 'codigo', 150, 80, 'guiahtml', 'on'),
(177, 'descripcion', 265, 81, 'guiahtml', 'on'),
(178, 'precio', 96, 87, 'guiahtml', 'on'),
(179, 'dcto', 101, 87, 'guiahtml', 'on'),
(180, 'total', 104, 87, 'guiahtml', 'on'),
(181, 'margend', 50, 363, 'guiahtml', 'on'),
(182, 'campo1', 1, 1, 'guiahtml', 'on'),
(183, 'campo2', 2, 1, 'guiahtml', 'on'),
(184, 'margi', 108, 1, 'guiahtml', 'on'),
(185, 'campo3', 6, 1, 'guiahtml', 'on'),
(186, 'campo4', 7, 1, 'guiahtml', 'on'),
(187, 'campo5', 4, 1, 'guiahtml', 'on'),
(188, 'campo6', 5, 1, 'guiahtml', 'on'),
(189, 'campo7', 6, 1, 'guiahtml', 'on'),
(190, 'campo8', 8, 1, 'guiahtml', 'on'),
(191, 'campo9', 0, 1, 'guiahtml', 'on'),
(192, 'campo10', 0, 1, 'guiahtml', 'on'),
(193, 'campo11', 0, 1, 'guiahtml', 'on'),
(194, 'campo12', 0, 1, 'guiahtml', 'on'),
(195, 'lineast1', 27, 1, 'guiahtml', 'on'),
(196, 'dctotot', 25, 1, 'guiahtml', 'on'),
(197, 'subtt2', 25, 1, 'guiahtml', 'on'),
(198, 'ivatot', 25, 1, 'guiahtml', 'on'),
(199, 'tottot', 42, 1, 'guiahtml', 'on'),
(200, 'linea4', 1, 31, 'guiahtml', 'on'),
(201, 'maritot', 300, 1, 'guiahtml', 'on'),
(202, 'margpali', 296, 1, 'guiahtml', 'on'),
(203, 'margpal2i', 296, 1, 'guiahtml', 'on'),
(204, 'altopal', 26, 25, 'guiahtml', 'on'),
(205, 'altopal2', 26, 25, 'guiahtml', 'on'),
(206, 'totpal1', 0, 27, 'guiahtml', 'on'),
(207, 'totpal2', 0, 27, 'guiahtml', 'on'),
(208, 'totpal3', 1, 27, 'guiahtml', 'on'),
(209, 'totpal4', 2, 27, 'guiahtml', 'on'),
(210, 'totpal5', 0, 27, 'guiahtml', 'on'),
(211, 'totpal6', 0, 27, 'guiahtml', 'on'),
(212, 'totpal7', 0, 27, 'guiahtml', 'on'),
(213, 'altocabec1', 26, 25, 'guiahtml', 'on'),
(214, 'altocabec2', 26, 31, 'guiahtml', 'on'),
(215, 'altocabec3', 26, 31, 'guiahtml', 'on'),
(216, 'altocabec4', 26, 30, 'guiahtml', 'on'),
(217, 'maritot', 300, 2, 'guiahtml', 'on'),
(218, 'col2tot', 314, 2, 'guiahtml', 'on'),
(219, 'col3tot', 94, 2, 'guiahtml', 'on'),
(220, 'col4tot', 109, 2, 'guiahtml', 'on'),
(221, 'col5tot', 102, 2, 'guiahtml', 'on'),
(222, 'alto_pag', 1137, 2, 'guiahtml', 'on'),
(223, 'ancho_pag', 871, 2, 'guiahtml', 'on'),
(224, 'linea1', 1, 61, 'ncredhtml', 'on'),
(225, 'linea2', 1, 72, 'ncredhtml', 'on'),
(226, 'linea3', 1, 21, 'ncredhtml', 'on'),
(227, 'nfactura', 790, 1, 'ncredhtml', 'on'),
(228, 'dia', 665, 1, 'ncredhtml', 'on'),
(229, 'mes', 73, 1, 'ncredhtml', 'on'),
(230, 'ano', 73, 1, 'ncredhtml', 'on'),
(231, 'camp1', 221, 1, 'ncredhtml', 'on'),
(232, 'camp2', 351, 1, 'ncredhtml', 'on'),
(233, 'camp3', 120, 1, 'ncredhtml', 'on'),
(234, 'margeni', 68, 122, 'ncredhtml', ''),
(235, 'cantidad', 37, 80, 'ncredhtml', 'on'),
(236, 'codigo', 150, 80, 'ncredhtml', 'on'),
(237, 'descripcion', 265, 81, 'ncredhtml', 'on'),
(238, 'precio', 96, 87, 'ncredhtml', 'on'),
(239, 'dcto', 101, 87, 'ncredhtml', 'on'),
(240, 'total', 104, 87, 'ncredhtml', 'on'),
(241, 'margend', 50, 363, 'ncredhtml', 'on'),
(242, 'campo1', 1, 1, 'ncredhtml', 'on'),
(243, 'campo2', 2, 1, 'ncredhtml', 'on'),
(244, 'margi', 108, 1, 'ncredhtml', 'on'),
(245, 'campo3', 6, 1, 'ncredhtml', 'on'),
(246, 'campo4', 7, 1, 'ncredhtml', 'on'),
(247, 'campo5', 4, 1, 'ncredhtml', 'on'),
(248, 'campo6', 5, 1, 'ncredhtml', 'on'),
(249, 'campo7', 6, 1, 'ncredhtml', 'on'),
(250, 'campo8', 8, 1, 'ncredhtml', 'on'),
(251, 'campo9', 0, 1, 'ncredhtml', 'on'),
(252, 'campo10', 0, 1, 'ncredhtml', 'on'),
(253, 'campo11', 0, 1, 'ncredhtml', 'on'),
(254, 'campo12', 0, 1, 'ncredhtml', 'on'),
(255, 'lineast1', 27, 1, 'ncredhtml', 'on'),
(256, 'dctotot', 25, 1, 'ncredhtml', 'on'),
(257, 'subtt2', 25, 1, 'ncredhtml', 'on'),
(258, 'ivatot', 25, 1, 'ncredhtml', 'on'),
(259, 'tottot', 42, 1, 'ncredhtml', 'on'),
(260, 'linea4', 1, 31, 'ncredhtml', 'on'),
(261, 'maritot', 300, 1, 'ncredhtml', 'on'),
(262, 'margpali', 296, 1, 'ncredhtml', 'on'),
(263, 'margpal2i', 296, 1, 'ncredhtml', 'on'),
(264, 'altopal', 26, 25, 'ncredhtml', 'on'),
(265, 'altopal2', 26, 25, 'ncredhtml', 'on'),
(266, 'totpal1', 0, 27, 'ncredhtml', 'on'),
(267, 'totpal2', 0, 27, 'ncredhtml', 'on'),
(268, 'totpal3', 1, 27, 'ncredhtml', 'on'),
(269, 'totpal4', 2, 27, 'ncredhtml', 'on'),
(270, 'totpal5', 0, 27, 'ncredhtml', 'on'),
(271, 'totpal6', 0, 27, 'ncredhtml', 'on'),
(272, 'totpal7', 0, 27, 'ncredhtml', 'on'),
(273, 'altocabec1', 26, 36, 'ncredhtml', 'on'),
(274, 'altocabec2', 26, 31, 'ncredhtml', 'on'),
(275, 'altocabec3', 26, 31, 'ncredhtml', 'on'),
(276, 'altocabec4', 26, 30, 'ncredhtml', 'on'),
(277, 'maritot', 300, 2, 'ncredhtml', 'on'),
(278, 'col2tot', 314, 2, 'ncredhtml', 'on'),
(279, 'col3tot', 94, 2, 'ncredhtml', 'on'),
(280, 'col4tot', 109, 2, 'ncredhtml', 'on'),
(281, 'col5tot', 102, 2, 'ncredhtml', 'on'),
(282, 'alto_pag', 1137, 2, 'ncredhtml', 'on'),
(283, 'ancho_pag', 871, 2, 'ncredhtml', 'on'),
(284, 'facturai', 583, 135, 'Notcredito', 'on'),
(285, 'sresi', 110, 304, 'Notcredito', 'on'),
(286, 'direccioni', 110, 322, 'Notcredito', 'on'),
(287, 'giroi', 110, 362, 'Notcredito', 'on'),
(288, 'diai', 490, 232, 'Notcredito', 'on'),
(289, 'mesi', 584, 232, 'Notcredito', 'on'),
(290, 'anoi', 788, 232, 'Notcredito', 'on'),
(291, 'aruti', 555, 304, 'Notcredito', 'on'),
(292, 'comunai', 555, 322, 'Notcredito', 'on'),
(293, 'fonoi', 555, 342, 'Notcredito', 'on'),
(294, 'ciudadi', 110, 342, 'Notcredito', 'on'),
(295, 'fpagoi', 555, 362, 'Notcredito', 'on'),
(296, 'cantidadi', 109, 416, 'Notcredito', 'on'),
(297, 'codigoi', 134, 416, 'Notcredito', 'on'),
(298, 'descripcioni', 245, 416, 'Notcredito', 'on'),
(299, 'precioi', 675, 416, 'Notcredito', 'on'),
(300, 'dctoi', 752, 416, 'Notcredito', 'on'),
(301, 'totali', 809, 416, 'Notcredito', 'on'),
(302, 'totalsinivai', 808, 666, 'Notcredito', 'on'),
(303, 'descuentototali', 695, 644, 'Notcredito', 'on'),
(304, 'valornetoi', 809, 619, 'Notcredito', 'on'),
(305, 'dirempresai', 110, 794, 'Notcredito', 'on'),
(306, 'diarecepcioni', 110, 767, 'Notcredito', 'on'),
(307, 'mesrecepcioni', 210, 767, 'Notcredito', 'on'),
(308, 'anorecepcioni', 299, 767, 'Notcredito', 'on'),
(309, 'etiquetaivai', 649, 692, 'Notcredito', 'on'),
(310, 'valorivai', 740, 692, 'Notcredito', 'on'),
(311, 'imponiblei', 805, 691, 'Notcredito', 'on'),
(312, 'totalfacturai', 805, 735, 'Notcredito', 'on'),
(313, 'mpalabras1i', 110, 644, 'Notcredito', 'on'),
(314, 'mpalabras2i', 110, 668, 'Notcredito', 'on'),
(315, 'montodctotali', 809, 644, 'Notcredito', 'on'),
(316, 'tamano_pagina', 880, 1165, 'Notcredito', '');



INSERT INTO `parametros_fm` (`id_parametro`, `nombre`, `descripcion`, `valor`, `estado`, `tipo`) VALUES
(1, 'emitefactura', 'RESTA inventario x factura ingresada o modificada ', '', 1, 'INVENTARIO'),
(2, 'emiteguia', 'RESTA  inventario x guia ingresada o modificada', '', 1, 'INVENTARIO'),
(3, 'emitepedido', 'RESTA inventario x pedido ingresado', '', 0, 'INVENTARIO'),
(6, 'facturaproveedor', 'SUMA inventario x factura proveedor ingresada o modificada', '', 1, 'INVENTARIO'),
(7, 'guiaproveedor', 'SUMA inventario x guia proveedor ingresada o modificada', '', 1, 'INVENTARIO'),
(8, 'ticketenpedido', 'Habilita imprimir ticket en toma de pedido', '', 1, 'TICKET'),
(9, 'numeroticket', 'Indica la cantidad de ticket a imprimir en toma pedido', '1', 1, 'TICKET'),
(19, 'tickettablet', 'Habilita imprimir ticket en toma de pedido por tablet', '2', 1, 'TICKET'),
(11, 'numticketcaja', 'Indica la cantidad de ticket a imprimir en caja', '2', 1, 'TICKET'),
(12, 'numeracionfactura', 'SE UTILIZA PARA LA NUMERACION DE LAS FACTURAS', '32344', 0, 'FACTURA'),
(13, 'FilasDetalleFactura', 'CANTIDAD DE FILAS EN LA FACTURA', '10', 0, 'FACTURA'),
(14, 'ivaimp', 'PORCENTAJE DE IVA', '19', 0, 'EMPRESA'),
(15, 'nomempresa', 'NOMBRE DE LA EMPRESA', 'ASESORIAS INFORMATICAS OSCAR PIZARRO CRUZ e.i.r.l.', 0, 'EMPRESA'),
(16, 'facturaencaja', 'RESTA inventario x factura ingresada en caja', '', 1, 'INVENTARIO'),
(17, 'boletaencaja', 'RESTA inventario x boleta en caja', '', 1, 'INVENTARIO'),
(18, 'pedidotablet', 'RESTA inventario x pedido ingresado en tablet', '', 0, 'INVENTARIO'),
(20, 'letraboleta', 'Tamano letra de la boleta', '9', 1, 'BOLETA'),
(21, 'imprimeboleta', 'Habilita imprimir boleta en caja', '', 1, 'BOLETA'),
(22, 'letrafactura', 'Tamano letra de la factura', '9', 1, 'FACTURA'),
(23, 'letraguia', 'Tamano letra de la Guia de despacho', '9', 1, 'GUIA'),
(24, 'cbarracolumnas', 'Indica la cantidad de columnas a imprimir con codigos de barra', '3', 1, 'CODIGOBARRA'),
(25, 'cbarracoancho', 'Indica el ancho de la etiqueta', '60', 1, 'CODIGOBARRA'),
(26, 'cbarracoalto', 'Indica el alto de la etiqueta', '40', 1, 'CODIGOBARRA'),
(27, 'cbarrafilas', 'Indica la cantidad de filas de codigos de barra a imprimir', '6', 1, 'CODIGOBARRA'),
(28, 'cbarratamtextoprecio', 'Tamano del texto de los precios', '14', 1, 'CODIGOBARRA'),
(29, 'cbarrafilapreciodetalle', 'Indica la fila del precio detalle', '25', 1, 'CODIGOBARRA'),
(30, 'cbarrafilaprecio', 'indica la fila del precio de compra', '4', 1, 'CODIGOBARRA'),
(31, 'cbarrafiladesc', 'Indica la fila de la descripcion', '7', 1, 'CODIGOBARRA'),
(32, 'cbarrafilacodbarra', 'Indica la fila del codigo de barras', '9', 1, 'CODIGOBARRA'),
(33, 'cbarrafilapreciomayor', 'Indica la fila del precio al por mayor', '20', 1, 'CODIGOBARRA'),
(34, 'cbarraaltocodigo', 'indica el alto de la barra del codigo de barras', '6', 1, 'CODIGOBARRA'),
(35, 'cbarraanchocodigo', 'Ancho del los codigos de barra', '0.4', 1, 'CODIGOBARRA'),
(36, 'reinicia', 'Reinicia impresora', '27;64;', 1, 'IMPRESORA TERMICA'),
(37, 'salta1linea', 'Salta 1 linea', '10;', 1, 'IMPRESORA TERMICA'),
(38, 'negrita', 'Prende  Letra negrita', '27;69;1;', 1, 'IMPRESORA TERMICA'),
(39, 'izquierda', 'Alineacion a la izquierda', '27;97;0;', 1, 'IMPRESORA TERMICA'),
(40, 'centro', 'Alineacion al centro', '27;97;1;', 1, 'IMPRESORA TERMICA'),
(41, 'derecha', 'Alineacion a la derecha', '27;97;2;', 1, 'IMPRESORA TERMICA'),
(42, 'saltanlineas', 'Salta n lineas', '27;100;3;', 1, 'IMPRESORA TERMICA'),
(43, 'codigo1', 'Selecciona impresion de codigo de barras', '27;97;1;', 1, 'IMPRESORA TERMICA'),
(44, 'codigo2', 'Imprime codigo de barras', '29;107;2;', 1, 'IMPRESORA TERMICA'),
(45, 'codigo3', 'Cierra impresion codigo de barras', '0;', 1, 'IMPRESORA TERMICA'),
(46, 'corteparcial', 'Corte parcial del papel', '29;86;49;', 1, 'IMPRESORA TERMICA'),
(47, 'apaganegrita', 'Apaga letra negrita', '27;69;0;', 1, 'IMPRESORA TERMICA'),
(48, 'altocodigobarras', 'Define el alto del codigo de barras en Puntos', '29;104;70;', 1, 'IMPRESORA TERMICA'),
(49, 'habilitaticketpdf', 'Imprime Ticket en PDF (Falso en ESC)', '', 0, 'TICKET'),
(50, 'facturahtml', 'Si esta habilitado el formato de impresion es PDF  en caso contrario HTML', '', 1, 'FACTURA'),
(51, 'notacredito', 'SUMA inventario x Nota de credito ingresada', '', 1, 'INVENTARIO');
