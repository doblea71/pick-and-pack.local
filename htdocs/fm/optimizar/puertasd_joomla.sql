
DROP TABLE IF EXISTS `albalinea`;
CREATE TABLE IF NOT EXISTS `albalinea` (
  `codalbaran` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codalbaran`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albalineap`;
CREATE TABLE IF NOT EXISTS `albalineap` (
  `codalbaran` varchar(20) NOT NULL default '0',
  `codproveedor` int(5) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codalbaran`,`codproveedor`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albalineaptmp`;
CREATE TABLE IF NOT EXISTS `albalineaptmp` (
  `codalbaran` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codalbaran`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albalineatmp`;
CREATE TABLE IF NOT EXISTS `albalineatmp` (
  `codalbaran` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codalbaran`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albaranes`;
CREATE TABLE IF NOT EXISTS `albaranes` (
  `codalbaran` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totalalbaran` int(11) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codvendedor` int(5) NOT NULL,
  `codtransportef` int(5) default NULL,
  `codformapagof` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numguiaimpresa` int(11) default NULL,
  `observacion` text,
  `tipoguia` char(1) NOT NULL default 'N',
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`codalbaran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albaranesp`;
CREATE TABLE IF NOT EXISTS `albaranesp` (
  `codalbaran` varchar(20) NOT NULL default '0',
  `codproveedor` int(5) NOT NULL default '0',
  `codfactura` varchar(20) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `estado` varchar(1) default '1',
  `totalalbaran` int(11) NOT NULL default '0',
  `descuentototal` int(5) default NULL,
  `observacion` text,
  `codmoneda` int(3) default NULL,
  `borrado` int(1) NOT NULL default '0',
  PRIMARY KEY  (`codalbaran`,`codproveedor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `albaranesptmp`;
CREATE TABLE IF NOT EXISTS `albaranesptmp` (
  `codalbaran` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`codalbaran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de albaranes de proveedores para controlar acceso s' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `albaranestmp`;
CREATE TABLE IF NOT EXISTS `albaranestmp` (
  `codalbaran` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`codalbaran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `articulos`;
CREATE TABLE IF NOT EXISTS `articulos` (
  `codarticulo` int(10) NOT NULL auto_increment,
  `codfamilia` int(5) NOT NULL,
  `codsubfamilia` int(5) NOT NULL,
  `referencia` varchar(20) collate utf8_unicode_ci NOT NULL,
  `descripcion` text collate utf8_unicode_ci NOT NULL,
  `impuesto` float(10,2) NOT NULL default '0.00',
  `codproveedor1` int(5) NOT NULL default '1',
  `codproveedor2` int(5) NOT NULL,
  `descripcion_corta` varchar(30) collate utf8_unicode_ci NOT NULL,
  `codubicacion` int(3) NOT NULL,
  `stock` int(10) NOT NULL,
  `stock_minimo` int(8) NOT NULL,
  `aviso_minimo` varchar(1) collate utf8_unicode_ci NOT NULL default '0',
  `datos_producto` varchar(200) collate utf8_unicode_ci NOT NULL,
  `fecha_alta` date NOT NULL default '0000-00-00',
  `codembalaje` int(3) NOT NULL,
  `unidades_caja` int(8) NOT NULL,
  `precio_ticket` varchar(1) collate utf8_unicode_ci NOT NULL default '0',
  `modificar_ticket` varchar(1) collate utf8_unicode_ci NOT NULL default '0',
  `observaciones` text collate utf8_unicode_ci NOT NULL,
  `precio_compra` float(10,2) default NULL,
  `precio_almacen` float(10,2) default NULL,
  `precio_tienda` float(10,2) default NULL,
  `precio_pvp` float(10,2) default NULL,
  `precio_iva` float(10,2) default NULL,
  `codigobarras` varchar(15) collate utf8_unicode_ci NOT NULL,
  `imagen` varchar(200) collate utf8_unicode_ci NOT NULL,
  `borrado` varchar(1) collate utf8_unicode_ci NOT NULL default '0',
  `codmonedaa` int(5) default NULL,
  `xllegar` int(10) NOT NULL,
  `fechallegada` date NOT NULL,
  `fechacompra` date default NULL,
  `precio_cataiva` float(10,2) default NULL,
  `precio_catalogo` float(10,2) default NULL,
  `subfamilia3` int(5) NOT NULL,
  `calculo` float(5,3) NOT NULL default '0.000',
  PRIMARY KEY  (`codarticulo`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Articulos' AUTO_INCREMENT=71 ;

INSERT INTO `articulos` (`codarticulo`, `codfamilia`, `codsubfamilia`, `referencia`, `descripcion`, `impuesto`, `codproveedor1`, `codproveedor2`, `descripcion_corta`, `codubicacion`, `stock`, `stock_minimo`, `aviso_minimo`, `datos_producto`, `fecha_alta`, `codembalaje`, `unidades_caja`, `precio_ticket`, `modificar_ticket`, `observaciones`, `precio_compra`, `precio_almacen`, `precio_tienda`, `precio_pvp`, `precio_iva`, `codigobarras`, `imagen`, `borrado`, `codmonedaa`, `xllegar`, `fechallegada`, `fechacompra`, `precio_cataiva`, `precio_catalogo`, `subfamilia3`, `calculo`) VALUES
(52, 57, 1, 'BEN97', 'BENCINA 97 OCTANOS', 0.00, 31, 0, 'BEN97', 1, 19, 10, '1', 'BEN97', '2013-05-11', 4, 1, '0', '0', 'BEN97', 934.00, 934.00, 785.00, 934.00, 785.00, '7800000000528', 'ben97.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 934.00, 785.00, 1, 0.000),
(53, 50, 1, 'BIXOLONG-SRP-350', 'IMPRESORA TERMICA BIXOLONG', 0.00, 31, 0, 'BIXOLONG-SRP-350', 2, -77, 10, '1', 'BIXOLONG-SRP-350', '2013-05-13', 1, 4, '0', '0', 'BIXOLONG-SRP-350', 40000.00, 60000.00, 50420.00, 55000.00, 46218.00, '7800000000535', 'foto42.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 50000.00, 42017.00, 1, 0.000),
(54, 58, 1, 'BOLSOTABLET', 'BOLSO PARA TABLET 7 PULGADAS', 0.00, 31, 0, 'BOLSOTABLET', 1, -1, 10, '1', 'BOLSOTABLET', '2013-05-11', 1, 6, '0', '0', 'BOLSOTABLET', 12000.00, 15000.00, 12605.00, 14000.00, 11765.00, '7800000000542', 'foto39.jpg', '0', 7, 1, '2013-05-11', '0000-00-00', 13000.00, 10924.00, 1, 0.000),
(55, 58, 1, 'BOLSOTRANSPARENTE', 'BOLSO TRANSPARENTE TABLET 10 PULGADAS', 0.00, 31, 0, 'BOLSOTRANSPARENTE', 1, 0, 10, '1', 'BOLSOTRANSPARENTE', '2013-05-11', 1, 6, '0', '0', 'BOLSOTRANSPARENTE', 9000.00, 12000.00, 10084.00, 11000.00, 9244.00, '7800000000559', 'foto40.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 10000.00, 8403.00, 1, 0.000),
(56, 59, 34, 'CAMISETA', 'CAMISETA SUPERMAN ROJA TALLA M', 0.00, 31, 0, 'CAMISETA', 1, 0, 10, '1', 'CAMISETA', '2013-05-11', 1, 50, '0', '0', 'CAMISETA', 6500.00, 10000.00, 8403.00, 9000.00, 7563.00, '7800000000566', 'foto35.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 8000.00, 6723.00, 1, 0.000),
(57, 55, 1, 'CODOCOBRE', 'CODO DE COBRE DE MEDIA', 0.00, 31, 0, 'CODOCOBRE', 1, 0, 10, '1', 'CODOCOBRE', '2013-05-11', 1, 50, '0', '0', 'CODOCOBRE', 2000.00, 5000.00, 4202.00, 4000.00, 3361.00, '7800000000573', 'foto36.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 3000.00, 2521.00, 1, 0.000),
(58, 50, 1, 'EPSON-TM-T81', 'IMPRESORA TERMICA EPSON TM-T81', 0.00, 31, 0, 'EPSON-TM-T81', 1, 0, 10, '1', 'EPSON-TM-T81', '2013-05-11', 1, 1, '0', '0', 'EPSON-TM-T81', 90000.00, 110000.00, 92437.00, 105000.00, 88235.00, '7800000000580', 'foto41.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 100000.00, 84034.00, 1, 0.000),
(59, 50, 1, 'GALAXY-TAB', 'GALAXY TAB 7 PULGADAS', 0.00, 31, 0, 'GALAXY-TAB', 1, 0, 10, '1', 'GALAXY-TAB', '2013-05-11', 1, 1, '0', '0', 'GALAXY-TAB', 200000.00, 250000.00, 210084.00, 240000.00, 201681.00, '7800000000597', 'foto45.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 230000.00, 193277.00, 1, 0.000),
(60, 56, 1, 'GLOSA', 'PARA INGRESAR DESCRIPCION EN FACTURA (SERVICIOS)', 0.00, 31, 0, 'GLOSA', 1, 0, 10, '1', 'GLOSA', '2013-05-11', 4, 1, '0', '0', 'GLOSA', 1.00, 10000.00, 8403.00, 10000.00, 8403.00, '7800000000603', 'foto46.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 10000.00, 8403.00, 1, 0.000),
(61, 50, 1, 'LECTOR-CODIGOS', 'LECTOR DE CODIGO DE BARRAS EAN 13', 0.00, 31, 0, 'LECTOR-CODIGOS', 1, 0, 10, '1', 'LECTOR-CODIGOS', '2013-05-11', 1, 6, '0', '0', 'LECTOR-CODIGOS', 40000.00, 60000.00, 50420.00, 50000.00, 42017.00, '7800000000610', 'foto44.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 40000.00, 33613.00, 1, 0.000),
(62, 50, 1, 'OKIDATA-320', 'IMPRESORA MATRIZ DE PUNTO', 0.00, 31, 0, 'OKIDATA-320', 1, 0, 10, '1', 'OKIDATA-320', '2013-05-11', 1, 1, '0', '0', 'OKIDATA-320', 100000.00, 160000.00, 134454.00, 150000.00, 126050.00, '7800000000627', 'foto43.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 140000.00, 117647.00, 1, 0.000),
(63, 54, 1, 'PELUCHEABEJA', 'PELUCHE DE ABEJA', 0.00, 31, 0, 'PELUCHEABEJA', 1, 0, 10, '1', 'PELUCHEABEJA', '2013-05-11', 1, 10, '0', '0', 'PELUCHEABEJA', 3000.00, 6000.00, 5042.00, 5000.00, 4202.00, '7800000000634', 'foto38.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 4000.00, 3361.00, 1, 0.000),
(64, 55, 1, 'PISOF', 'PISO FLOTANTE X M2 (1,5M2 X CAJA)', 0.00, 31, 0, 'PISOF', 1, 0, 10, '1', 'PISOF', '2013-05-11', 1, 1, '0', '0', 'PISOF', 3000.00, 4000.00, 3361.00, 3500.00, 2941.00, '7800000000641', 'foto51.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 3200.00, 2689.00, 1, 0.000),
(65, 50, 1, 'RELOJ', 'RELOJ DE PARED', 0.00, 31, 0, 'RELOJ', 1, 10, 10, '1', 'RELOJ', '2013-05-11', 1, 12, '0', '0', 'RELOJ', 5000.00, 10001.00, 8404.00, 9000.00, 7563.00, '7800000000658', 'reloj.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 8000.00, 6723.00, 1, 0.000),
(66, 55, 1, 'RODAMIENTO', 'RODAMIENTO ACERO INOXIDABLE', 0.00, 31, 0, 'RODAMIENTO', 1, 0, 10, '1', 'RODAMIENTO', '2013-05-11', 1, 50, '0', '0', 'RODAMIENTO', 2500.00, 5000.00, 4202.00, 4000.00, 3361.00, '7800000000665', 'foto33.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 3000.00, 2521.00, 1, 0.000),
(67, 60, 1, 'SHAMPOO', 'SHAMPOO CON ACONDICIONADOR DOVE', 0.00, 31, 0, 'SHAMPOO', 1, 0, 10, '1', 'SHAMPOO', '2013-05-11', 1, 12, '0', '0', 'SHAMPOO', 1900.00, 3000.00, 2521.00, 2500.00, 2101.00, '7800000000672', 'foto37.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 2000.00, 1681.00, 1, 0.000),
(68, 50, 1, 'TABLET', 'TABLET ANDROID 7 PULGADAS', 0.00, 31, 0, 'TABLET', 1, 0, 10, '1', 'TABLET', '2013-05-11', 1, 10, '0', '0', 'TABLET', 30000.00, 60000.00, 50420.00, 50000.00, 42017.00, '7800000000689', 'foto28.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 45000.00, 37815.00, 1, 0.000),
(69, 50, 1, 'TECLADOUSB', 'TECLADO PARA TABLET USB', 0.00, 31, 0, 'TECLADOUSB', 2, 0, 10, '1', 'TECLADOUSB\r\nenter', '2013-08-11', 1, 6, '0', '0', 'TECLADOUSB  enter', 7000.00, 12000.00, 10084.00, 11000.00, 9244.00, '7800000000696', 'foto34.jpg', '0', 7, 0, '2013-05-11', '0000-00-00', 9000.00, 7563.00, 1, 0.000);

DROP TABLE IF EXISTS `artpro`;
CREATE TABLE IF NOT EXISTS `artpro` (
  `codarticulo` varchar(15) NOT NULL,
  `codfamilia` int(3) NOT NULL,
  `codproveedor` int(5) NOT NULL,
  `precio` int(11) NOT NULL,
  PRIMARY KEY  (`codarticulo`,`codfamilia`,`codproveedor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `bodega_usuarios`;
CREATE TABLE IF NOT EXISTS `bodega_usuarios` (
  `id` int(5) NOT NULL auto_increment,
  `ubicacion` int(5) NOT NULL default '1',
  `usuario` int(5) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='bodega_usuarios' AUTO_INCREMENT=12 ;


INSERT INTO `bodega_usuarios` (`id`, `ubicacion`, `usuario`) VALUES
(9, 2, 92),
(7, 2, 88),
(6, 2, 91);

DROP TABLE IF EXISTS `caja`;
CREATE TABLE IF NOT EXISTS `caja` (
  `id` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `monto_inicio` int(5) default '0',
  `monto_cierre` int(5) default '0',
  `monto_deposito` int(5) NOT NULL default '0',
  `modo` char(1) NOT NULL default 'A',
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

INSERT INTO `caja` (`id`, `fecha`, `monto_inicio`, `monto_cierre`, `monto_deposito`, `modo`, `local`) VALUES
(1, '2012-11-12', 50000, 0, 0, 'M', 0),
(2, '2012-12-13', 200000, 200, 0, 'M', 0),
(4, '2012-12-14', 200, 3, 0, 'M', 1),
(5, '2012-12-14', 22222, 0, 0, 'M', 2),
(6, '2012-12-15', 50000, 25000, 25000, 'M', 2),
(7, '2012-12-15', 3000, 3, 0, 'M', 1),
(8, '2012-12-16', 25000, 0, 0, 'M', 2),
(9, '2013-06-29', 50000, 0, 0, 'M', 1),
(10, '2013-08-07', 100000, 0, 0, 'M', 1);

DROP TABLE IF EXISTS `carga_articulos`;
CREATE TABLE IF NOT EXISTS `carga_articulos` (
  `id` int(11) NOT NULL auto_increment,
  `codprod` varchar(50) NOT NULL,
  `descrip` varchar(50) NOT NULL,
  `familia` varchar(50) NOT NULL,
  `prov1` varchar(50) NOT NULL,
  `stock` int(5) NOT NULL,
  `stockmin` int(5) NOT NULL,
  `precio_bodega` int(5) NOT NULL,
  `precio_tienda` int(5) NOT NULL,
  `precio3` int(5) NOT NULL,
  `subfamilia1` varchar(50) NOT NULL,
  `subfamilia2` varchar(50) NOT NULL,
  `preciocompra` int(5) NOT NULL default '0',
  `fechacompra` date NOT NULL default '0000-00-00',
  `embalaje` varchar(30) NOT NULL,
  `unidadescaja` int(8) NOT NULL default '1',
  `imagen` varchar(20) NOT NULL,
  `folio` int(5) NOT NULL,
  `rutproveedor1` varchar(20) NOT NULL,
  `bodega` varchar(80) NOT NULL,
  `codigobarras` varchar(20) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Carga de Articulos' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `carga_usuario_local`;
CREATE TABLE IF NOT EXISTS `carga_usuario_local` (
  `id` int(11) NOT NULL auto_increment,
  `id_usuario` int(11) NOT NULL,
  `id_local` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=23 ;


INSERT INTO `carga_usuario_local` (`id`, `id_usuario`, `id_local`) VALUES
(1, 314, 8),
(6, 89, 0),
(4, 88, 0),
(7, 90, 0),
(9, 91, 0),
(10, 62, 0),
(11, 92, 0),
(12, 92, 0),
(13, 93, 0),
(14, 92, 0),
(15, 93, 0),
(16, 93, 0),
(17, 92, 0),
(18, 92, 0),
(19, 92, 0),
(20, 92, 0),
(21, 92, 0),
(22, 92, 0);

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `codcategoria` int(3) NOT NULL auto_increment,
  `nombrecategoria` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codcategoria`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=11 ;

INSERT INTO `categorias` (`codcategoria`, `nombrecategoria`, `borrado`) VALUES
(1, 'DETALLE', '0'),
(2, 'MAYORISTA', '0'),
(3, 'EMBALAJE', '0');

DROP TABLE IF EXISTS `cheques`;
CREATE TABLE IF NOT EXISTS `cheques` (
  `id` int(5) NOT NULL auto_increment,
  `nombre` varchar(45) NOT NULL,
  `fecha` date NOT NULL,
  `Hora` time NOT NULL,
  `tipopago` varchar(5) NOT NULL default '0',
  `numdoc` varchar(50) default NULL,
  `codbeneficiario` varchar(5) NOT NULL,
  `nombrebeneficiario` varchar(50) NOT NULL default '0',
  `monto` int(11) NOT NULL,
  `comision` int(11) NOT NULL,
  `comisiontotal` int(11) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `banco` varchar(50) NOT NULL,
  `codfactura` int(11) NOT NULL,
  `estado` char(1) NOT NULL default '0',
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `cingresos`;
CREATE TABLE IF NOT EXISTS `cingresos` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `iva` tinyint(4) NOT NULL,
  `codcliente` int(5) NOT NULL,
  `coddir` int(5) NOT NULL,
  `codvendedor` int(5) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `totalfactura` int(11) NOT NULL,
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `borrado` varchar(1) NOT NULL default '0',
  `codtransportef` int(5) default NULL,
  `codformapagof` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numfacturaimpresa` int(11) default NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Comprobantes de ingreso' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `cingresoslinea`;
CREATE TABLE IF NOT EXISTS `cingresoslinea` (
  `codcingreso` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codmediopago` int(11) NOT NULL,
  `codbanco` int(11) NOT NULL,
  `monto` int(11) NOT NULL,
  `serie` varchar(20) NOT NULL,
  `fecha` date NOT NULL,
  `debehaber` char(1) default NULL,
  `factura` int(11) default NULL,
  `montoabono` int(11) NOT NULL,
  PRIMARY KEY  (`codcingreso`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='lineas de comprobante de ingreso' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `cingresoslineatmp`;
CREATE TABLE IF NOT EXISTS `cingresoslineatmp` (
  `codcingreso` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codmediopago` int(11) NOT NULL,
  `codbanco` int(11) NOT NULL,
  `monto` int(11) NOT NULL,
  `serie` varchar(20) NOT NULL,
  `fecha` date NOT NULL,
  `debehaber` char(1) default NULL,
  `factura` int(11) default NULL,
  `montoabono` int(11) NOT NULL,
  PRIMARY KEY  (`codcingreso`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Temporal de linea de comprobantes de ingreso' AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `cingresostmp`;
CREATE TABLE IF NOT EXISTS `cingresostmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='temporal de comprobantes de ingreso' AUTO_INCREMENT=6 ;


INSERT INTO `cingresostmp` (`codfactura`, `fecha`, `observacion`) VALUES
(5, '2011-06-03', NULL);


DROP TABLE IF EXISTS `clientes`;
CREATE TABLE IF NOT EXISTS `clientes` (
  `codcliente` int(5) NOT NULL auto_increment,
  `nombre` varchar(45) NOT NULL,
  `nif` varchar(20) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `codprovincia` int(2) NOT NULL default '0',
  `localidad` varchar(35) NOT NULL,
  `codformapago` int(2) NOT NULL default '0',
  `codentidad` int(2) NOT NULL default '0',
  `cuentabancaria` varchar(25) NOT NULL,
  `codpostal` varchar(5) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `movil` varchar(25) NOT NULL,
  `email` varchar(35) NOT NULL,
  `web` varchar(45) NOT NULL,
  `codvendedor` int(5) NOT NULL,
  `codtransporte` int(5) NOT NULL,
  `codcategoria` int(3) NOT NULL,
  `contacto` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codpais` int(2) NOT NULL,
  `girocliente` varchar(80) NOT NULL,
  `notas` text,
  `dctoc` int(2) NOT NULL default '0',
  `codtarifa` int(2) NOT NULL default '0',
  `userj` int(2) NOT NULL,
  `saldo` int(11) NOT NULL,
  PRIMARY KEY  (`codcliente`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=5 ;


INSERT INTO `clientes` (`codcliente`, `nombre`, `nif`, `direccion`, `codprovincia`, `localidad`, `codformapago`, `codentidad`, `cuentabancaria`, `codpostal`, `telefono`, `movil`, `email`, `web`, `codvendedor`, `codtransporte`, `codcategoria`, `contacto`, `borrado`, `codpais`, `girocliente`, `notas`, `dctoc`, `codtarifa`, `userj`, `saldo`) VALUES
(2, 'COMPRA POR INTERNET', '9.979.452-6', 'Compra por Internet', 0, 'comuna', 1, 1, '', '', '112233', '', '', '', 14, 12, 2, 'oscar', '0', 1, 'COMPRA POR INTERNET', 'carga inicial', 10, 0, 0, 0),
(1, 'VENTA MOSTRADOR', '32-9', 'Venta Mostrador 111', 0, 'comuna', 1, 1, '', '', '', '', '', '', 14, 12, 3, '', '0', 1, 'VENTA MOSTRADOR', 'carga inicial', 0, 0, 0, 0),
(4, 'oscar', '9.123.910-8', 'antuhuenu 7277', 0, '', 1, 1, 'cuenta bancaria', '', '99068908', 'movil contacto', 'o@o.com', 'facturemas.com', 14, 6, 1, 'Contacto', '0', 1, 'ingeniero', 'Observacion ...', 0, 0, 0, 0);


DROP TABLE IF EXISTS `clientesfm`;
CREATE TABLE IF NOT EXISTS `clientesfm` (
  `codcliente` int(5) NOT NULL auto_increment,
  `nombrec` varchar(60) NOT NULL,
  `rut` varchar(20) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `ciudad` int(2) NOT NULL default '0',
  `comuna` varchar(50) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `celular` varchar(25) NOT NULL,
  `mail` varchar(35) NOT NULL,
  `web` varchar(45) NOT NULL,
  `pais` int(2) NOT NULL,
  `girocliente` varchar(80) NOT NULL,
  `teamviewer` varchar(30) NOT NULL,
  `clave_teamv` varchar(30) NOT NULL,
  `url_fm` varchar(50) NOT NULL,
  `usuario_dyndns` varchar(50) NOT NULL,
  `clave_dyndns` varchar(50) NOT NULL,
  `router` varchar(100) NOT NULL,
  PRIMARY KEY  (`codcliente`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='clientesfm' AUTO_INCREMENT=24 ;


INSERT INTO `clientesfm` (`codcliente`, `nombrec`, `rut`, `direccion`, `ciudad`, `comuna`, `telefono`, `celular`, `mail`, `web`, `pais`, `girocliente`, `teamviewer`, `clave_teamv`, `url_fm`, `usuario_dyndns`, `clave_dyndns`, `router`) VALUES
(5, 'Fernando Montes', '', 'OSORNO', 0, 'OSORNO', '', '5410 3191', 'fmontes45@gmail.com', '', 0, '', '', '', 'fmosorno.dyndns.org, fmosorno.myq-see.com', 'fmosorno', 'mp5252', ''),
(6, 'Erardo Ricons', '', 'Osorno', 0, 'Osorno', '64 247516 Casa 247516', '7752 8295', 'dcarpintero@hotmail.com', '', 0, 'Ferreteria', '968 159 167', '16z5tm - etr547', 'fmerardo.dyndns.org', 'fmerardo', 'fmerardo', 'Zyxel  P-660HW-T1 v3 usuario:user clave:user  http:192.168.1.1:8010 '),
(7, 'Fernando Montes', '', 'Entre Lagos', 0, 'Entre Lagos', '', '7798 7030', 'fmontes45@gmail.com', '', 0, '', '802 481 585', '7627 o 7955 o mp5252', 'entrelagos.dyndns.org http://entrelagos.myq-see.co', 'entrelagos', 'entrelagos', ''),
(8, 'CHEN - Peluches', '', 'San Alfonso 46', 0, 'Estacion Central', '6896362', '9699 5899', '', '', 0, '', '208 414 342', '4w44wq', 'fmchen.dyndns.org', '', '', ''),
(9, 'Chen - Ferreteria', '', 'San Alfonso 86', 0, 'Estacion Central', '689 7514', '9699 5899', '', '', 0, '', '', '', 'chen02.dyndns.org', '', '', ' MODEM ADSL DUAL BHS AMPER BHS ASL-26555_CL  Fiberhome HG110 192.168.1.1:8000 user: user  pass: '),
(10, 'Gustavo Montes', '', 'Osorno', 0, 'Osorno', '', '7431 3899', '', '', 0, '', '700 721 325', '3261', 'gmontes.dyndns.org', 'gusmontes', 'gusmontes', ''),
(11, 'Nancy', '', 'Estacion Central', 0, 'Estacion Central', '', '', '', '', 0, 'Chalas al por mayor', '240 092 618', '6kg2z8', 'nancyy.dyndns.org', '', '', ''),
(12, 'Samsonite Inventario', '', 'Santiago', 0, 'Santiago', '', '', '', '', 0, '', '', '', 'http:inventario.saxoline.cl', '', '', ''),
(13, 'Samsonite Servicio Tecnico', '', 'Santiago', 0, 'Santiago', '', '', '', '', 0, '', '', '', 'http:inventario.saxoline.cl', '', '', ''),
(14, 'Hui Min Lu', '', 'San Alfonso 30', 0, 'Estacion central', '689 3430 - 689 0124', '9337 0517', '', '', 0, 'Importadora', '394 860 288', '1043 mp5252', 'fmlu.no-ip.org', 'fmlu@facturemas.com', 'mp5252', 'LinkSys'),
(15, 'JUAN FICA', '', 'Grajales 2980', 0, 'Estacion Central', '', '7216 2544', '', '', 0, 'Venta de Plasticos', '503 360 337', 'mp5252 c492qy', 'fmjuan.no-ip.org ', 'fm@facturemas.com', 'fmjuan', ''),
(16, 'Desarrollo', '', '', 0, '', '', '', '', '', 0, '', '487 101 647', 'mp5252', 'facturem.no-ip.com', 'oscar.pizarro@facturemas.com', 'mp5252', ''),
(17, 'Domingo Martinez Gonzalez  ', '', 'Ronda San Andres 9 06109 ', 0, 'San Rafael de Olivenza Badajoz ESPANA', '', '', 'info@autoluz.es', 'http:www.autoluz.es', 0, '', '685 068 780', '4p3v5e', 'www.autoluz.es', 'fmgonzalo - gonza@facturemas.com ', 'mp5252', 'fmgonzalo.no-ip.org admin admin'),
(18, 'Daniel Perez', '', '', 0, 'Curico', '', '6125 3011', '', '', 0, '', '', '', '', '', '', ''),
(19, 'EMILIO CARLOS CORTES NORAMBUENA', '', '', 0, 'Santiago', '', '9846 8888', 'emilio.cortes@vtr.net', '', 0, '', '', '463 491 453', 'emilio.myq-see.com', 'emilio@facturemas.com', 'emilio', ''),
(20, 'Sergio Acuña G.', '', 'Av. 11 de Septiembre 1881 - Oficina 1515', 0, 'Providencia ', '', '99190905', 'sergioacuna@soportex.cl', 'http://www.soportex.cl', 0, '', '314 891 372', '11 04 81', 'adolfo.no-ip.org  zhuchile.myq-see.com', 'adolfo@facturemas.com', 'adolfo', ''),
(21, 'Giorgio La Pietra H.', '', 'Av. 11 de septiembre 1881 of. 1515', 0, 'Providencia', '', '8443 5706', 'giorgiolapietra@soportex.cl', 'http://www.soportex.cl', 0, '', '314 891 372', '11 04 81', 'adolfo.no-ip.org  zhuchile.myq-see.com', 'adolfo@facturemas.com', 'adolfo', ''),
(22, 'EDUARDO ALEJANDRO VERGARA VILLALOBOS', '14.206.051-5', 'Lorenzo Arenas 419 Chillancito  ', 0, 'Concepcion', '2381372', '6627 1133', '', 'www.disconce.cl', 0, '', '', '', 'http://sequoia.websitewelcome.com/cpanel', 'disconce', 'scl932413', 'Ftp 174.132.164.162'),
(23, 'Samsonite maquina nueva', '', '', 0, '', '', '', '', '', 0, '', '293 178 023', '4017', '', 'siscontec (usuario maquina)', 'siscontec1765 (clave usuario maquina)', '');


DROP TABLE IF EXISTS `cobros`;
CREATE TABLE IF NOT EXISTS `cobros` (
  `id` int(11) NOT NULL auto_increment,
  `codfactura` int(11) NOT NULL,
  `codcliente` int(5) NOT NULL,
  `importe` int(11) NOT NULL,
  `codformapago` int(2) NOT NULL,
  `numdocumento` varchar(30) NOT NULL,
  `fechacobro` date NOT NULL default '0000-00-00',
  `observaciones` text NOT NULL,
  `fecha` date NOT NULL default '0000-00-00',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Cobros de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `dev_factulinea`;
CREATE TABLE IF NOT EXISTS `dev_factulinea` (
  `codfactura` int(11) NOT NULL,
  `factura` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `estadoproducto` int(1) NOT NULL,
  `fechaitem` date default NULL,
  `tipoitem` varchar(1) default NULL,
  `numfacturaimpresa` int(11) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='lineas de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `dev_factulineatmp`;
CREATE TABLE IF NOT EXISTS `dev_factulineatmp` (
  `codfactura` int(11) NOT NULL,
  `factura` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `estadoproducto` int(1) default NULL,
  `fechaitem` date default NULL,
  `tipoitem` varchar(1) default NULL,
  `numfacturaimpresa` int(11) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de linea de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `dev_facturas`;
CREATE TABLE IF NOT EXISTS `dev_facturas` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `iva` tinyint(4) NOT NULL,
  `codcliente` int(5) NOT NULL,
  `coddir` int(5) NOT NULL,
  `codvendedor` int(5) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `totalfactura` int(11) NOT NULL,
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `borrado` varchar(1) NOT NULL default '0',
  `codtransportef` int(5) default NULL,
  `codformapagof` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numnota` int(11) NOT NULL,
  `numguia` int(11) NOT NULL,
  `folionota` int(11) NOT NULL,
  `observacion` text,
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='facturas de ventas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `dev_facturastmp`;
CREATE TABLE IF NOT EXISTS `dev_facturastmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `dibuja_factura`;
CREATE TABLE IF NOT EXISTS `dibuja_factura` (
  `id` int(5) NOT NULL auto_increment,
  `campo` varchar(20) NOT NULL,
  `x` int(5) NOT NULL default '1',
  `y` int(5) NOT NULL default '1',
  `doc` varchar(50) NOT NULL,
  `estado` varchar(2) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='dibuja_factura' AUTO_INCREMENT=317 ;

INSERT INTO `dibuja_factura` (`id`, `campo`, `x`, `y`, `doc`, `estado`) VALUES
(1, 'facturai', 641, 159, 'Factura', 'on'),
(2, 'sresi', 118, 279, 'Factura', 'on'),
(3, 'direccioni', 118, 303, 'Factura', 'on'),
(4, 'giroi', 118, 330, 'Factura', 'on'),
(5, 'diai', 122, 250, 'Factura', 'on'),
(6, 'mesi', 244, 250, 'Factura', 'on'),
(7, 'anoi', 369, 250, 'Factura', 'on'),
(8, 'aruti', 664, 279, 'Factura', 'on'),
(9, 'comunai', 664, 305, 'Factura', 'on'),
(10, 'fonoi', 559, 328, 'Factura', 'on'),
(11, 'ciudadi', 728, 328, 'Factura', 'on'),
(12, 'fpagoi', 555, 362, 'Factura', 'on'),
(13, 'cantidadi', 88, 450, 'Factura', 'on'),
(14, 'codigoi', 145, 450, 'Factura', 'on'),
(15, 'descripcioni', 251, 450, 'Factura', 'on'),
(16, 'precioi', 597, 450, 'Factura', 'on'),
(17, 'dctoi', 676, 450, 'Factura', 'on'),
(18, 'totali', 755, 450, 'Factura', 'on'),
(19, 'totalsinivai', 740, 890, 'Factura', 'on'),
(20, 'descuentototali', 571, 857, 'Factura', 'on'),
(21, 'valornetoi', 740, 835, 'Factura', 'on'),
(22, 'dirempresai', 110, 794, 'Factura', ''),
(23, 'diarecepcioni', 110, 767, 'Factura', ''),
(24, 'mesrecepcioni', 210, 767, 'Factura', ''),
(25, 'anorecepcioni', 299, 767, 'Factura', ''),
(26, 'etiquetaivai', 428, 903, 'Factura', ''),
(27, 'valorivai', 571, 928, 'Factura', 'on'),
(28, 'imponiblei', 740, 928, 'Factura', 'on'),
(29, 'totalfacturai', 740, 967, 'Factura', 'on'),
(30, 'mpalabras1i', 108, 861, 'Factura', 'on'),
(31, 'mpalabras2i', 108, 886, 'Factura', 'on'),
(32, 'montodctotali', 643, 857, 'Factura', 'on'),
(33, 'tamano_pagina', 884, 1471, 'Factura', ''),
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
(93, 'valorivai', 15, 386, 'Boleta', 'on'),
(94, 'imponiblei', 0, 385, 'Boleta', 'on'),
(95, 'totalfacturai', 1, 406, 'Boleta', 'on'),
(96, 'mpalabras1i', 1, 905, 'Boleta', ''),
(97, 'mpalabras2i', 271, 910, 'Boleta', ''),
(98, 'montodctotali', 66, 341, 'Boleta', 'on'),
(99, 'tamano_pagina', 448, 452, 'Boleta', ''),
(100, 'dia_finali', 106, 819, 'FACTURA', ''),
(101, 'mes_finali', 197, 820, 'Factura', ''),
(102, 'ano_finali', 309, 820, 'factura', ''),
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
(120, 'margend', 40, 363, 'facturahtml', 'on'),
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
(139, 'tottot', 31, 1, 'facturahtml', 'on'),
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
(163, 'ancho_pag', 865, 2, 'facturahtml', 'on'),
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


DROP TABLE IF EXISTS `direcciones`;
CREATE TABLE IF NOT EXISTS `direcciones` (
  `coddireccion` int(2) NOT NULL auto_increment,
  `codcliente` int(2) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `dircodpais` int(2) NOT NULL,
  `dircodprovincia` varchar(50) NOT NULL,
  `dirlocalidad` varchar(50) NOT NULL,
  `dircodpostal` varchar(15) NOT NULL default '0',
  `dirtelefono` varchar(35) NOT NULL,
  `dirmovil` varchar(35) NOT NULL,
  `diremail` varchar(35) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codvendedorc` int(2) NOT NULL,
  `coddircliente` varchar(15) NOT NULL,
  PRIMARY KEY  (`coddireccion`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=5 ;

INSERT INTO `direcciones` (`coddireccion`, `codcliente`, `direccion`, `dircodpais`, `dircodprovincia`, `dirlocalidad`, `dircodpostal`, `dirtelefono`, `dirmovil`, `diremail`, `borrado`, `codvendedorc`, `coddircliente`) VALUES
(1, 1, 'VENTA MOSTRADOR 11231', 1, 'Santiago', 'SANTIAGO', '0', '2222', '131231', 'asa@as.com', '0', 14, '1'),
(2, 2, 'DIRECCIóN', 1, 'Santiago', 'SANTIAGO', '0', '0', '0', '0', '0', 14, '1'),
(4, 4, 'antuhuenu 7277', 1, 'santiago', 'huechuraba', '0', '99068908', 'movil contacto', 'o@o.com', '0', 0, '');


DROP TABLE IF EXISTS `dispositivos`;
CREATE TABLE IF NOT EXISTS `dispositivos` (
  `id` int(3) NOT NULL auto_increment,
  `nombre` varchar(50) NOT NULL,
  `ancho_boton_n` int(2) NOT NULL default '0',
  `alto_boton_n` int(2) NOT NULL default '0',
  `tamano_letra_boton_n` int(2) NOT NULL default '0',
  `ancho_boton` int(2) NOT NULL default '0',
  `alto_boton` int(2) NOT NULL default '0',
  `tamano_letra_boton` int(2) NOT NULL default '0',
  `tamano_letra_tabla` int(2) NOT NULL default '0',
  `ancho_icono` int(2) NOT NULL default '0',
  `alto_icono` int(2) NOT NULL default '0',
  `predeterminado` int(1) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='dispositivos' AUTO_INCREMENT=4 ;


INSERT INTO `dispositivos` (`id`, `nombre`, `ancho_boton_n`, `alto_boton_n`, `tamano_letra_boton_n`, `ancho_boton`, `alto_boton`, `tamano_letra_boton`, `tamano_letra_tabla`, `ancho_icono`, `alto_icono`, `predeterminado`) VALUES
(1, 'Galaxy Ace ', 125, 100, 45, 130, 100, 40, 50, 40, 40, 0),
(3, 'Tablet 7p', 43, 44, 25, 65, 50, 25, 25, 30, 30, 1);


DROP TABLE IF EXISTS `embalajes`;
CREATE TABLE IF NOT EXISTS `embalajes` (
  `codembalaje` int(3) NOT NULL auto_increment,
  `nombre` varchar(30) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codembalaje`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Embalajes' AUTO_INCREMENT=5 ;

INSERT INTO `embalajes` (`codembalaje`, `nombre`, `borrado`) VALUES
(1, 'Caja', '0'),
(4, 'Unidad', '0');


DROP TABLE IF EXISTS `entidades`;
CREATE TABLE IF NOT EXISTS `entidades` (
  `codentidad` int(2) NOT NULL auto_increment,
  `nombreentidad` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codentidad`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Entidades Bancarias' AUTO_INCREMENT=13 ;

INSERT INTO `entidades` (`codentidad`, `nombreentidad`, `borrado`) VALUES
(1, 'Banco de Chile', '0'),
(5, 'Banco sudamericano', '0'),
(7, 'itahu bank', '0'),
(10, 'banco santander', '0'),
(11, 'banco bci', '0');


DROP TABLE IF EXISTS `estado_facturas`;
CREATE TABLE IF NOT EXISTS `estado_facturas` (
  `id` int(2) NOT NULL auto_increment,
  `codestado` int(2) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;


INSERT INTO `estado_facturas` (`id`, `codestado`, `descripcion`) VALUES
(1, 1, 'Ingresada'),
(2, 2, 'Pagada'),
(3, 3, 'Anulada'),
(4, 4, 'Impresa');


DROP TABLE IF EXISTS `estado_guias`;
CREATE TABLE IF NOT EXISTS `estado_guias` (
  `id` int(2) NOT NULL auto_increment,
  `codestado` int(2) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

INSERT INTO `estado_guias` (`id`, `codestado`, `descripcion`) VALUES
(1, 1, 'Ingresada'),
(2, 2, 'Facturada'),
(3, 3, 'Anulada'),
(4, 4, 'Impresa');

DROP TABLE IF EXISTS `eventlog`;
CREATE TABLE IF NOT EXISTS `eventlog` (
  `id` int(11) NOT NULL auto_increment,
  `entered` datetime default NULL,
  `page` varchar(100) default NULL,
  `entry` text,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

DROP TABLE IF EXISTS `extractor`;
CREATE TABLE IF NOT EXISTS `extractor` (
  `id` int(11) NOT NULL auto_increment,
  `tabla` varchar(50) default NULL,
  `descripcion` varchar(60) NOT NULL,
  `based` varchar(20) default NULL,
  `estado` int(1) NOT NULL,
  `formato` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='extractor' AUTO_INCREMENT=5 ;

INSERT INTO `extractor` (`id`, `tabla`, `descripcion`, `based`, `estado`, `formato`) VALUES
(1, 'albalinea', 'Tabla de guias de despacho', 'joomla', 1, 0),
(2, 'albaranes', '', 'joomla', 1, 0),
(3, 'carga_articulos', '', 'joomla', 0, 0),
(4, 'factulinea', '', 'joomla', 0, 0);

DROP TABLE IF EXISTS `ext_campos`;
CREATE TABLE IF NOT EXISTS `ext_campos` (
  `id` int(11) NOT NULL auto_increment,
  `orden` int(5) NOT NULL,
  `tabla` varchar(50) NOT NULL,
  `campo` varchar(50) default NULL,
  `tipo` varchar(50) default NULL,
  `formato` varchar(60) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='ext_campos' AUTO_INCREMENT=109 ;

INSERT INTO `ext_campos` (`id`, `orden`, `tabla`, `campo`, `tipo`, `formato`, `titulo`) VALUES
(1, 0, 'albalinea', 'codalbaran', 'int(11)', '', ''),
(2, 0, 'albalinea', 'numlinea', 'int(4)', '', ''),
(3, 0, 'albalinea', 'codfamilia', 'int(3)', '', ''),
(4, 0, 'albalinea', 'codigo', 'varchar(20)', '', ''),
(5, 0, 'albalinea', 'cantidad', 'int(11)', '', ''),
(6, 0, 'albalinea', 'precio', 'int(11)', '', ''),
(7, 0, 'albalinea', 'importe', 'int(11)', '', ''),
(8, 0, 'albalinea', 'dcto', 'tinyint(4)', '', ''),
(9, 0, 'albalinea', 'bodega', 'int(11)', '', ''),
(10, 0, 'albalineaptmp', 'codalbaran', 'int(11)', '', ''),
(11, 0, 'albalineaptmp', 'numlinea', 'int(4)', '', ''),
(12, 0, 'albalineaptmp', 'codfamilia', 'int(3)', '', ''),
(13, 0, 'albalineaptmp', 'codigo', 'varchar(20)', '', ''),
(14, 0, 'albalineaptmp', 'cantidad', 'int(11)', '', ''),
(15, 0, 'albalineaptmp', 'precio', 'int(11)', '', ''),
(16, 0, 'albalineaptmp', 'importe', 'int(11)', '', ''),
(17, 0, 'albalineaptmp', 'dcto', 'tinyint(4)', '', ''),
(18, 0, 'albalineaptmp', 'bodega', 'int(11)', '', ''),
(19, 0, 'articulos', 'codarticulo', 'int(10)', '', ''),
(20, 0, 'articulos', 'codfamilia', 'int(5)', '', ''),
(21, 0, 'articulos', 'codsubfamilia', 'int(5)', '', ''),
(22, 0, 'articulos', 'referencia', 'varchar(20)', '', ''),
(23, 0, 'articulos', 'descripcion', 'text', '', ''),
(24, 0, 'articulos', 'impuesto', 'float', '', ''),
(25, 0, 'articulos', 'codproveedor1', 'int(5)', '', ''),
(26, 0, 'articulos', 'codproveedor2', 'int(5)', '', ''),
(27, 0, 'articulos', 'descripcion_corta', 'varchar(30)', '', ''),
(28, 0, 'articulos', 'codubicacion', 'int(3)', '', ''),
(29, 0, 'articulos', 'stock', 'int(10)', '', ''),
(30, 0, 'articulos', 'stock_minimo', 'int(8)', '', ''),
(31, 0, 'articulos', 'aviso_minimo', 'varchar(1)', '', ''),
(32, 0, 'articulos', 'datos_producto', 'varchar(200)', '', ''),
(33, 0, 'articulos', 'fecha_alta', 'date', '', ''),
(34, 0, 'articulos', 'codembalaje', 'int(3)', '', ''),
(35, 0, 'articulos', 'unidades_caja', 'int(8)', '', ''),
(36, 0, 'articulos', 'precio_ticket', 'varchar(1)', '', ''),
(37, 0, 'articulos', 'modificar_ticket', 'varchar(1)', '', ''),
(38, 0, 'articulos', 'observaciones', 'text', '', ''),
(39, 0, 'articulos', 'precio_compra', 'float(10,2)', '', ''),
(40, 0, 'articulos', 'precio_almacen', 'float(10,2)', '', ''),
(41, 0, 'articulos', 'precio_tienda', 'float(10,2)', '', ''),
(42, 0, 'articulos', 'precio_pvp', 'float(10,2)', '', ''),
(43, 0, 'articulos', 'precio_iva', 'float(10,2)', '', ''),
(44, 0, 'articulos', 'codigobarras', 'varchar(15)', '', ''),
(45, 0, 'articulos', 'imagen', 'varchar(200)', '', ''),
(46, 0, 'articulos', 'borrado', 'varchar(1)', '', ''),
(47, 0, 'articulos', 'codmonedaa', 'int(5)', '', ''),
(48, 0, 'articulos', 'xllegar', 'int(10)', '', ''),
(49, 0, 'articulos', 'fechallegada', 'date', '', ''),
(50, 0, 'articulos', 'fechacompra', 'date', '', ''),
(51, 0, 'articulos', 'precio_cataiva', 'float(10,2)', '', ''),
(52, 0, 'articulos', 'precio_catalogo', 'float(10,2)', '', ''),
(53, 0, 'articulos', 'subfamilia3', 'int(5)', '', ''),
(54, 0, 'albalinea', 'codalbaran', 'int(11)', '', 'codalbaran'),
(55, 0, 'albalinea', 'numlinea', 'int(4)', '', 'numlinea'),
(56, 0, 'albalinea', 'codfamilia', 'int(3)', '', 'codfamilia'),
(57, 0, 'albalinea', 'codigo', 'varchar(20)', '', 'codigo'),
(58, 0, 'albalinea', 'cantidad', 'int(11)', '', 'cantidad'),
(59, 0, 'albalinea', 'precio', 'int(11)', '', 'precio'),
(60, 0, 'albalinea', 'importe', 'int(11)', '', 'importe'),
(61, 0, 'albalinea', 'dcto', 'tinyint(4)', '', 'dcto'),
(62, 0, 'albalinea', 'bodega', 'int(11)', '', 'bodega'),
(63, 0, 'albaranes', 'codalbaran', 'int(11)', '', 'codalbaran'),
(64, 0, 'albaranes', 'codfactura', 'int(11)', '', 'codfactura'),
(65, 0, 'albaranes', 'fecha', 'date', '', 'fecha'),
(66, 0, 'albaranes', 'iva', 'tinyint(4)', '', 'iva'),
(67, 0, 'albaranes', 'codcliente', 'int(5)', '', 'codcliente'),
(68, 0, 'albaranes', 'coddir', 'int(5)', '', 'coddir'),
(69, 0, 'albaranes', 'estado', 'varchar(1)', '', 'estado'),
(70, 0, 'albaranes', 'totalalbaran', 'int(11)', '', 'totalalbaran'),
(71, 0, 'albaranes', 'borrado', 'varchar(1)', '', 'borrado'),
(72, 0, 'albaranes', 'codvendedor', 'int(5)', '', 'codvendedor'),
(73, 0, 'albaranes', 'codtransportef', 'int(5)', '', 'codtransportef'),
(74, 0, 'albaranes', 'codformapagof', 'int(5)', '', 'codformapagof'),
(75, 0, 'albaranes', 'descuentototal', 'int(5)', '', 'descuentototal'),
(76, 0, 'albaranes', 'numguiaimpresa', 'int(11)', '', 'numguiaimpresa'),
(77, 0, 'albaranes', 'observacion', 'text', '', 'observacion'),
(78, 0, 'albaranes', 'tipoguia', 'char(1)', '', 'tipoguia'),
(79, 0, 'albaranes', 'local', 'int(5)', '', 'local'),
(80, 0, 'carga_articulos', 'id', 'int(11)', '', 'id'),
(81, 0, 'carga_articulos', 'codprod', 'varchar(50)', '', 'codprod'),
(82, 0, 'carga_articulos', 'descrip', 'varchar(50)', '', 'descrip'),
(83, 0, 'carga_articulos', 'familia', 'varchar(50)', '', 'familia'),
(84, 0, 'carga_articulos', 'prov1', 'varchar(50)', '', 'prov1'),
(85, 0, 'carga_articulos', 'stock', 'int(5)', '', 'stock'),
(86, 0, 'carga_articulos', 'stockmin', 'int(5)', '', 'stockmin'),
(87, 0, 'carga_articulos', 'precio_bodega', 'int(5)', '', 'precio_bodega'),
(88, 0, 'carga_articulos', 'precio_tienda', 'int(5)', '', 'precio_tienda'),
(89, 0, 'carga_articulos', 'precio3', 'int(5)', '', 'precio3'),
(90, 0, 'carga_articulos', 'subfamilia1', 'varchar(50)', '', 'subfamilia1'),
(91, 0, 'carga_articulos', 'subfamilia2', 'varchar(50)', '', 'subfamilia2'),
(92, 0, 'carga_articulos', 'preciocompra', 'int(5)', '', 'preciocompra'),
(93, 0, 'carga_articulos', 'fechacompra', 'date', '', 'fechacompra'),
(94, 0, 'carga_articulos', 'embalaje', 'varchar(30)', '', 'embalaje'),
(95, 0, 'carga_articulos', 'unidadescaja', 'int(8)', '', 'unidadescaja'),
(96, 0, 'carga_articulos', 'imagen', 'varchar(20)', '', 'imagen'),
(97, 0, 'carga_articulos', 'folio', 'int(5)', '', 'folio'),
(98, 0, 'carga_articulos', 'rutproveedor1', 'varchar(20)', '', 'rutproveedor1'),
(99, 0, 'carga_articulos', 'bodega', 'varchar(80)', '', 'bodega'),
(100, 0, 'factulinea', 'codfactura', 'int(11)', '', 'codfactura'),
(101, 0, 'factulinea', 'numlinea', 'int(4)', '', 'numlinea'),
(102, 0, 'factulinea', 'codfamilia', 'int(3)', '', 'codfamilia'),
(103, 0, 'factulinea', 'codigo', 'varchar(20)', '', 'codigo'),
(104, 0, 'factulinea', 'cantidad', 'int(11)', '', 'cantidad'),
(105, 0, 'factulinea', 'precio', 'int(11)', '', 'precio'),
(106, 0, 'factulinea', 'importe', 'int(11)', '', 'importe'),
(107, 0, 'factulinea', 'dcto', 'tinyint(4)', '', 'dcto'),
(108, 0, 'factulinea', 'bodega', 'int(11)', '', 'bodega');


DROP TABLE IF EXISTS `ext_tablas`;
CREATE TABLE IF NOT EXISTS `ext_tablas` (
  `id` int(11) NOT NULL auto_increment,
  `tabla` varchar(50) default NULL,
  `based` varchar(20) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='ext_tablas' AUTO_INCREMENT=120 ;

INSERT INTO `ext_tablas` (`id`, `tabla`, `based`) VALUES
(1, 'albalinea', 'joomla'),
(2, 'albalineap', 'joomla'),
(3, 'albalineaptmp', 'joomla'),
(4, 'albalineatmp', 'joomla'),
(5, 'albaranes', 'joomla'),
(6, 'albaranesp', 'joomla'),
(7, 'albaranesptmp', 'joomla'),
(8, 'albaranestmp', 'joomla'),
(9, 'articulos', 'joomla'),
(10, 'artpro', 'joomla'),
(11, 'bodega_usuarios', 'joomla'),
(12, 'c1', 'joomla'),
(13, 'c2', 'joomla'),
(14, 'c3', 'joomla'),
(15, 'c4', 'joomla'),
(16, 'caja', 'joomla'),
(17, 'carga_articulos', 'joomla'),
(18, 'carga_usuario_local', 'joomla'),
(19, 'categorias', 'joomla'),
(20, 'cheques', 'joomla'),
(21, 'cingresos', 'joomla'),
(22, 'cingresoslinea', 'joomla'),
(23, 'cingresoslineatmp', 'joomla'),
(24, 'cingresostmp', 'joomla'),
(25, 'clientes', 'joomla'),
(26, 'clientesfm', 'joomla'),
(27, 'cobros', 'joomla'),
(28, 'dev_factulinea', 'joomla'),
(29, 'dev_factulineatmp', 'joomla'),
(30, 'dev_facturas', 'joomla'),
(31, 'dev_facturastmp', 'joomla'),
(32, 'dibuja_factura', 'joomla'),
(33, 'direcciones', 'joomla'),
(34, 'dispositivos', 'joomla'),
(35, 'embalajes', 'joomla'),
(36, 'entidades', 'joomla'),
(37, 'estado_facturas', 'joomla'),
(38, 'estado_guias', 'joomla'),
(39, 'eventlog', 'joomla'),
(40, 'ext_campos', 'joomla'),
(41, 'ext_tablas', 'joomla'),
(42, 'fact_prov', 'joomla'),
(43, 'fact_prov_linea', 'joomla'),
(44, 'fact_prov_lineatmp', 'joomla'),
(45, 'fact_prov_tmp', 'joomla'),
(46, 'factulinea', 'joomla'),
(47, 'factulineap', 'joomla'),
(48, 'factulineaptmp', 'joomla'),
(49, 'factulineatmp', 'joomla'),
(50, 'facturas', 'joomla'),
(51, 'facturasp', 'joomla'),
(52, 'facturasptmp', 'joomla'),
(53, 'facturastmp', 'joomla'),
(54, 'familia_n3', 'joomla'),
(55, 'familias', 'joomla'),
(56, 'formapago', 'joomla'),
(57, 'grupo_usuarios', 'joomla'),
(58, 'guias', 'joomla'),
(59, 'guias_linea', 'joomla'),
(60, 'guias_linea_prov', 'joomla'),
(61, 'guias_lineatmp', 'joomla'),
(62, 'guias_lineatmp_prov', 'joomla'),
(63, 'guias_prov', 'joomla'),
(64, 'guias_tmp', 'joomla'),
(65, 'guias_tmp_prov', 'joomla'),
(66, 'impr_ticket', 'joomla'),
(67, 'impuestos', 'joomla'),
(68, 'inventario', 'joomla'),
(69, 'librodiario', 'joomla'),
(70, 'locales', 'joomla'),
(71, 'locales_usuarios', 'joomla'),
(72, 'man_botones', 'joomla'),
(73, 'man_campos', 'joomla'),
(74, 'man_procesos', 'joomla'),
(75, 'mantenedor', 'joomla'),
(76, 'monedas', 'joomla'),
(77, 'multiplos', 'joomla'),
(78, 'nc_factulinea', 'joomla'),
(79, 'nc_factulineatmp', 'joomla'),
(80, 'nc_facturas', 'joomla'),
(81, 'nc_facturastmp', 'joomla'),
(82, 'ncred', 'joomla'),
(83, 'ncred_linea', 'joomla'),
(84, 'ncred_linea_prov', 'joomla'),
(85, 'ncred_lineatmp', 'joomla'),
(86, 'ncred_lineatmp_prov', 'joomla'),
(87, 'ncred_prov', 'joomla'),
(88, 'ncred_tmp', 'joomla'),
(89, 'ncred_tmp_prov', 'joomla'),
(90, 'numeroboletas', 'joomla'),
(91, 'numerofacturas', 'joomla'),
(92, 'numeroguias', 'joomla'),
(93, 'numeronotac', 'joomla'),
(94, 'oc_albalineap', 'joomla'),
(95, 'oc_albalineaptmp', 'joomla'),
(96, 'oc_albaranesp', 'joomla'),
(97, 'oc_albaranesptmp', 'joomla'),
(98, 'pagos', 'joomla'),
(99, 'paises', 'joomla'),
(100, 'parametros', 'joomla'),
(101, 'parametros_fm', 'joomla'),
(102, 'pedidolinea', 'joomla'),
(103, 'pedidos', 'joomla'),
(104, 'pedidoslineatmp', 'joomla'),
(105, 'pedidostmp', 'joomla'),
(106, 'petroleo', 'joomla'),
(107, 'proveedores', 'joomla'),
(108, 'provincias', 'joomla'),
(109, 'spool', 'joomla'),
(110, 'stock1', 'joomla'),
(111, 'stock_productos', 'joomla'),
(112, 'subfamilias', 'joomla'),
(113, 'tabbackup', 'joomla'),
(114, 'tarifas', 'joomla'),
(115, 'transporte', 'joomla'),
(116, 'ubicaciones', 'joomla'),
(117, 'uf', 'joomla'),
(118, 'users', 'joomla'),
(119, 'vendedores', 'joomla');

DROP TABLE IF EXISTS `factulinea`;
CREATE TABLE IF NOT EXISTS `factulinea` (
  `codfactura` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) collate utf8_unicode_ci NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  `glosa` varchar(150) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='lineas de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `factulineap`;
CREATE TABLE IF NOT EXISTS `factulineap` (
  `codfactura` varchar(20) NOT NULL default '',
  `codproveedor` int(5) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`codproveedor`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='lineas de facturas de proveedores' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `factulineaptmp`;
CREATE TABLE IF NOT EXISTS `factulineaptmp` (
  `codfactura` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='lineas de facturas de proveedores temporal' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `factulineatmp`;
CREATE TABLE IF NOT EXISTS `factulineatmp` (
  `codfactura` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(20) collate utf8_unicode_ci NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  `glosa` varchar(150) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Temporal de linea de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `facturas`;
CREATE TABLE IF NOT EXISTS `facturas` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `iva` tinyint(4) NOT NULL,
  `codcliente` int(5) NOT NULL,
  `coddir` int(5) NOT NULL,
  `codvendedor` int(5) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `totalfactura` int(11) NOT NULL,
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `borrado` varchar(1) NOT NULL default '0',
  `codtransportef` int(5) default NULL,
  `codformapagof` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numfacturaimpresa` int(11) NOT NULL default '0',
  `observacion` text,
  `cuotas` int(1) default '1',
  `boleta` int(11) NOT NULL default '0',
  `local` int(5) NOT NULL,
  `codfactmp` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='facturas de ventas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `facturasp`;
CREATE TABLE IF NOT EXISTS `facturasp` (
  `codfactura` varchar(20) NOT NULL,
  `codproveedor` int(5) NOT NULL,
  `fecha` date NOT NULL,
  `iva` tinyint(4) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `totalfactura` int(11) NOT NULL,
  `codmoneda` int(3) NOT NULL,
  `fechapago` date NOT NULL default '0000-00-00',
  `borrado` varchar(1) NOT NULL default '0',
  `descuentototal` int(5) default NULL,
  `observacion` text,
  `ajuste` float default NULL,
  PRIMARY KEY  (`codfactura`,`codproveedor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='facturas de compras a proveedores';

DROP TABLE IF EXISTS `facturasptmp`;
CREATE TABLE IF NOT EXISTS `facturasptmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas de proveedores' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `facturastmp`;
CREATE TABLE IF NOT EXISTS `facturastmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `fact_prov`;
CREATE TABLE IF NOT EXISTS `fact_prov` (
  `coddoc` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totaldoc` int(11) NOT NULL,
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
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Facturas proveedores' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `fact_prov_linea`;
CREATE TABLE IF NOT EXISTS `fact_prov_linea` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `fact_prov_lineatmp`;
CREATE TABLE IF NOT EXISTS `fact_prov_lineatmp` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `fact_prov_tmp`;
CREATE TABLE IF NOT EXISTS `fact_prov_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de facturas proveedores para controlar acceso simul' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `familias`;
CREATE TABLE IF NOT EXISTS `familias` (
  `codfamilia` int(5) NOT NULL auto_increment,
  `nombre` varchar(20) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codfamilia`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='familia de articulos' AUTO_INCREMENT=61 ;


INSERT INTO `familias` (`codfamilia`, `nombre`, `borrado`) VALUES
(57, 'COMBUSTIBLES', '0'),
(56, 'SERVICIOS', '0'),
(55, 'FERRETERIA', '0'),
(34, 'ACCESORIOS', '0'),
(35, 'OTROS', '0'),
(50, 'ELECTRONICA', '0'),
(54, 'PELUCHES', '0'),
(58, 'BOLSOS', '0'),
(59, 'ROPA', '0'),
(60, 'PERFUMES y FARMACIA', '0');


DROP TABLE IF EXISTS `familia_n3`;
CREATE TABLE IF NOT EXISTS `familia_n3` (
  `cod_familia_n3` int(5) NOT NULL auto_increment,
  `codsubfamilia` int(5) default NULL,
  `codfamilia` int(5) default NULL,
  `nombre` varchar(20) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`cod_familia_n3`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;


DROP TABLE IF EXISTS `formapago`;
CREATE TABLE IF NOT EXISTS `formapago` (
  `codformapago` int(2) NOT NULL auto_increment,
  `nombrefp` varchar(40) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codformapago`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Forma de pago' AUTO_INCREMENT=100 ;


INSERT INTO `formapago` (`codformapago`, `nombrefp`, `borrado`) VALUES
(1, 'Efectivo', '0'),
(5, 'Tarjeta de Debito', '0'),
(3, 'Tarjeta de Credito', '0'),
(2, 'Cheque', '0'),
(99, 'Credito', '0'),
(4, 'Tarjeta Grandes Tiendas', '0');


DROP TABLE IF EXISTS `glosa_cotiza`;
CREATE TABLE IF NOT EXISTS `glosa_cotiza` (
  `id` int(11) NOT NULL auto_increment,
  `texto` text collate utf8_unicode_ci,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=2 ;

INSERT INTO `glosa_cotiza` (`id`, `texto`) VALUES
(1, 'Ejemplo de glosa para condiciones generales de la cotización, los productos no tienengarantía pasado los 30 dias sin boleta.\r\nLas devoluciones solo se reciben en av. los leones 2034 piso 2 oficina 340, favo contactar al señor oscar pizarro al fono 9906 8908 ejemplo de texto oscar ejemplo de actualización de glosa mas\r\nejemplo\r\náéíóú\r\nñ\r\nÑ\r\n');

DROP TABLE IF EXISTS `grupo_usuarios`;
CREATE TABLE IF NOT EXISTS `grupo_usuarios` (
  `id` int(11) NOT NULL auto_increment,
  `grupo` varchar(50) NOT NULL default '',
  `modificar` int(1) NOT NULL default '1',
  `eliminar` int(1) NOT NULL default '1',
  `agregar` int(1) NOT NULL default '1',
  `excel` int(1) NOT NULL default '1',
  `carga` int(1) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;


INSERT INTO `grupo_usuarios` (`id`, `grupo`, `modificar`, `eliminar`, `agregar`, `excel`, `carga`) VALUES
(1, 'administradores', 1, 1, 1, 1, 0),
(2, 'vendedores ', 1, 0, 1, 1, 0),
(3, 'supervisores ', 1, 1, 1, 1, 0);

DROP TABLE IF EXISTS `guias`;
CREATE TABLE IF NOT EXISTS `guias` (
  `coddoc` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totaldoc` int(11) NOT NULL,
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
  `local` int(5) NOT NULL,
  `parafacturar` varchar(1) NOT NULL,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_linea`;
CREATE TABLE IF NOT EXISTS `guias_linea` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_lineatmp`;
CREATE TABLE IF NOT EXISTS `guias_lineatmp` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_lineatmp_prov`;
CREATE TABLE IF NOT EXISTS `guias_lineatmp_prov` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_linea_prov`;
CREATE TABLE IF NOT EXISTS `guias_linea_prov` (
  `coddoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`coddoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_prov`;
CREATE TABLE IF NOT EXISTS `guias_prov` (
  `coddoc` int(11) NOT NULL auto_increment,
  `codfactura` int(11) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `codcliente` int(5) default '0',
  `coddir` int(5) NOT NULL,
  `estado` varchar(1) default '1',
  `totaldoc` int(11) NOT NULL,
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
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_tmp`;
CREATE TABLE IF NOT EXISTS `guias_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `guias_tmp_prov`;
CREATE TABLE IF NOT EXISTS `guias_tmp_prov` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `idioma`;
CREATE TABLE IF NOT EXISTS `idioma` (
  `id` int(11) NOT NULL auto_increment,
  `idioma` int(5) default NULL,
  `descripcion` varchar(80) default NULL,
  `estado` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;


INSERT INTO `idioma` (`id`, `idioma`, `descripcion`, `estado`) VALUES
(1, 1, 'Español', 1),
(2, 2, 'Chino', 0),
(3, 3, 'Ingles', 0);


DROP TABLE IF EXISTS `impr_ticket`;
CREATE TABLE IF NOT EXISTS `impr_ticket` (
  `id` int(3) NOT NULL auto_increment,
  `puerto` varchar(40) NOT NULL,
  `impresora` varchar(50) NOT NULL,
  `estado` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='impr_ticket' AUTO_INCREMENT=3 ;


INSERT INTO `impr_ticket` (`id`, `puerto`, `impresora`, `estado`) VALUES
(1, 'lpt1', 'TERMICA1', 1),
(2, 'lpt2', 'TERMICA2', 1);


DROP TABLE IF EXISTS `impuestos`;
CREATE TABLE IF NOT EXISTS `impuestos` (
  `codimpuesto` int(3) NOT NULL auto_increment,
  `nombre` varchar(20) default NULL,
  `valor` float NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codimpuesto`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='tipos de impuestos' AUTO_INCREMENT=9 ;


INSERT INTO `impuestos` (`codimpuesto`, `nombre`, `valor`, `borrado`) VALUES
(6, 'IVA', 15, '0');


DROP TABLE IF EXISTS `jos_users`;
CREATE TABLE IF NOT EXISTS `jos_users` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(255) collate utf8_unicode_ci NOT NULL,
  `username` varchar(150) collate utf8_unicode_ci NOT NULL,
  `email` varchar(100) collate utf8_unicode_ci NOT NULL,
  `password` varchar(100) collate utf8_unicode_ci NOT NULL,
  `usertype` varchar(25) collate utf8_unicode_ci NOT NULL,
  `block` tinyint(4) NOT NULL default '0',
  `sendEmail` tinyint(4) default '0',
  `gid` tinyint(3) unsigned NOT NULL default '1',
  `registerDate` datetime NOT NULL default '0000-00-00 00:00:00',
  `lastvisitDate` datetime NOT NULL default '0000-00-00 00:00:00',
  `activation` varchar(100) collate utf8_unicode_ci NOT NULL,
  `params` text collate utf8_unicode_ci NOT NULL,
  `grupo_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `usertype` (`usertype`),
  KEY `idx_name` (`name`),
  KEY `gid_block` (`gid`,`block`),
  KEY `username` (`username`),
  KEY `email` (`email`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=323 ;


INSERT INTO `jos_users` (`id`, `name`, `username`, `email`, `password`, `usertype`, `block`, `sendEmail`, `gid`, `registerDate`, `lastvisitDate`, `activation`, `params`, `grupo_id`) VALUES
(62, 'Admin', 'admin', 'admin@facturemas.com', 'c2dfc88566f7cd59e6b9ff2ef65f78e6', 'Super Administrator', 0, 1, 25, '2012-11-05 20:38:37', '2013-09-14 15:01:14', 'e9eb40eb814b166401e89ee4db99447d:$1$6b608e11$', 'page_title=Modificar sus detalles\nshow_page_title=1\nadmin_language=\nlanguage=\neditor=\nhelpsite=\ntimezone=0\n\n', 1),
(91, 'vendedor', 'vendedor', 'a@a.com', '0407e8c8285ab85509ac2884025dcf42', 'Registered', 0, 0, 1, '2012-12-20 09:14:46', '2013-03-01 22:50:34', '', '', 2),
(88, 'administrador', 'administrador', 'administrador@facturemas.com', '91f5167c34c400758115c2a6826ec2e3', 'Registered', 0, 0, 18, '2013-01-13 10:27:35', '2013-01-16 01:09:34', 'a233ebe8492a6d25d13d2d4cc1545824', 'language=\ntimezone=-4\n\n', 1),
(92, 'supervisor', 'supervisor', 'super@super.com', '09348c20a019be0318387c08df7a783d', 'Registered', 0, 0, 1, '2013-03-02 21:54:08', '2013-09-29 01:25:26', '', '', 1);


DROP TABLE IF EXISTS `librodiario`;
CREATE TABLE IF NOT EXISTS `librodiario` (
  `id` int(8) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `tipodocumento` varchar(1) NOT NULL,
  `coddocumento` varchar(20) NOT NULL,
  `codcomercial` int(5) NOT NULL,
  `codformapago` int(2) NOT NULL,
  `numpago` varchar(30) NOT NULL,
  `comision` float(3,2) NOT NULL,
  `total` int(11) NOT NULL,
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Movimientos diarios' AUTO_INCREMENT=1 ;


DROP TABLE IF EXISTS `locales`;
CREATE TABLE IF NOT EXISTS `locales` (
  `codlocal` int(3) NOT NULL auto_increment,
  `nombre` varchar(60) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `fono` varchar(40) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codlocal`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='locales' AUTO_INCREMENT=4 ;

INSERT INTO `locales` (`codlocal`, `nombre`, `direccion`, `fono`, `borrado`) VALUES
(1, 'LOCAL PRINCIPAL', 'SAZIE 46', '6863454', '0');


DROP TABLE IF EXISTS `locales_usuarios`;
CREATE TABLE IF NOT EXISTS `locales_usuarios` (
  `id` int(5) NOT NULL auto_increment,
  `local` int(5) NOT NULL default '1',
  `usuario` int(5) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='locales_usuarios' AUTO_INCREMENT=7 ;


INSERT INTO `locales_usuarios` (`id`, `local`, `usuario`) VALUES
(3, 1, 91),
(2, 1, 92),
(5, 1, 88);

