
--
-- Estructura de tabla para la tabla `albalinea`
--

DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albalinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albalineap`
--

DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albalineap`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albalineaptmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albalineaptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albalineatmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albalineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albaranes`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albaranes`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albaranesp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `albaranesp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albaranesptmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `albaranesptmp` (
  `codalbaran` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`codalbaran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de albaranes de proveedores para controlar acceso s' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `albaranesptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albaranestmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `albaranestmp` (
  `codalbaran` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`codalbaran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `albaranestmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `articulos` (
  `codarticulo` int(10) NOT NULL auto_increment,
  `codfamilia` int(5) NOT NULL,
  `codsubfamilia` int(5) NOT NULL,
  `referencia` varchar(20) NOT NULL,
  `descripcion` text NOT NULL,
  `impuesto` float NOT NULL,
  `codproveedor1` int(5) NOT NULL default '1',
  `codproveedor2` int(5) NOT NULL,
  `descripcion_corta` varchar(30) NOT NULL,
  `codubicacion` int(3) NOT NULL,
  `stock` int(10) NOT NULL,
  `stock_minimo` int(8) NOT NULL,
  `aviso_minimo` varchar(1) NOT NULL default '0',
  `datos_producto` varchar(200) NOT NULL,
  `fecha_alta` date NOT NULL default '0000-00-00',
  `codembalaje` int(3) NOT NULL,
  `unidades_caja` int(8) NOT NULL,
  `precio_ticket` varchar(1) NOT NULL default '0',
  `modificar_ticket` varchar(1) NOT NULL default '0',
  `observaciones` text NOT NULL,
  `precio_compra` float(10,2) default NULL,
  `precio_almacen` float(10,2) default NULL,
  `precio_tienda` float(10,2) default NULL,
  `precio_pvp` float(10,2) default NULL,
  `precio_iva` float(10,2) default NULL,
  `codigobarras` varchar(15) NOT NULL,
  `imagen` varchar(200) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codmonedaa` int(5) default NULL,
  `xllegar` int(10) NOT NULL,
  `fechallegada` date NOT NULL,
  `fechacompra` date default NULL,
  `precio_cataiva` float(10,2) default NULL,
  `precio_catalogo` float(10,2) default NULL,
  `subfamilia3` int(5) NOT NULL,
  PRIMARY KEY  (`codarticulo`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Articulos' AUTO_INCREMENT=46 ;

--
-- Volcar la base de datos para la tabla `articulos`
--
DROP TABLE IF EXISTS 
INSERT INTO `articulos` (`codarticulo`, `codfamilia`, `codsubfamilia`, `referencia`, `descripcion`, `impuesto`, `codproveedor1`, `codproveedor2`, `descripcion_corta`, `codubicacion`, `stock`, `stock_minimo`, `aviso_minimo`, `datos_producto`, `fecha_alta`, `codembalaje`, `unidades_caja`, `precio_ticket`, `modificar_ticket`, `observaciones`, `precio_compra`, `precio_almacen`, `precio_tienda`, `precio_pvp`, `precio_iva`, `codigobarras`, `imagen`, `borrado`, `codmonedaa`, `xllegar`, `fechallegada`, `fechacompra`, `precio_cataiva`, `precio_catalogo`, `subfamilia3`) VALUES
(1, 50, 0, '13001', 'RELOJ DE MUJER', 0, 31, 0, '13001', 2, 57, 10, '1', '13001', '2013-03-11', 1, 12, '0', '0', '13001', 5000.00, 10000.00, 8403.00, 9000.00, 7563.00, '7800000000016', 'foto1.jpg', '0', 0, 20, '2010-11-07', '0000-00-00', 8000.00, 6723.00, 0),
(28, 50, 0, 'tablet', 'Tablet Android 7 Pulgadas', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 10, '0', '0', '', 30000.00, 60000.00, 50420.00, 50000.00, 42017.00, '7800000000283', 'foto28.jpg', '0', 0, 0, '0000-00-00', NULL, 45000.00, 37815.00, 0),
(33, 35, 0, 'Rodamiento', 'Rodamiento acero inoxidable', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 50, '0', '0', '', 2500.00, 5000.00, 4202.00, 4000.00, 3361.00, '7800000000337', 'foto33.jpg', '0', 0, 0, '0000-00-00', NULL, 3000.00, 2521.00, 0),
(34, 50, 0, 'TecladoUSB', 'Teclado para tablet USB', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 6, '0', '0', '', 7000.00, 12000.00, 10084.00, 11000.00, 9244.00, '7800000000344', 'foto34.jpg', '0', 0, 0, '0000-00-00', NULL, 9000.00, 7563.00, 0),
(35, 35, 0, 'camiseta', 'Camiseta superman roja talla m', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 50, '0', '0', '', 6500.00, 10000.00, 8403.00, 9000.00, 7563.00, '7800000000351', 'foto35.jpg', '0', 0, 0, '0000-00-00', NULL, 8000.00, 6723.00, 0),
(36, 35, 0, 'codocobre', 'Codo de cobre de media', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 50, '0', '0', '', 2000.00, 5000.00, 4202.00, 4000.00, 3361.00, '7800000000368', 'foto36.jpg', '0', 0, 0, '0000-00-00', NULL, 3000.00, 2521.00, 0),
(37, 35, 0, 'shampoo', 'Shampoo con acondicionador dove', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 12, '0', '0', '', 1900.00, 3000.00, 2521.00, 2500.00, 2101.00, '7800000000375', 'foto37.jpg', '0', 0, 0, '0000-00-00', NULL, 2000.00, 1681.00, 0),
(38, 35, 0, 'pelucheabeja', 'Peluche de abeja', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 10, '0', '0', '', 3000.00, 6000.00, 5042.00, 5000.00, 4202.00, '7800000000382', 'foto38.jpg', '0', 0, 0, '0000-00-00', NULL, 4000.00, 3361.00, 0),
(39, 35, 0, 'bolsotablet', 'Bolso para tablet 7 pulgadas', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 0, 6, '0', '0', '', 12000.00, 15000.00, 12605.00, 14000.00, 11765.00, '7800000000399', 'foto39.jpg', '0', 0, 0, '0000-00-00', NULL, 13000.00, 10924.00, 0),
(40, 35, 0, 'bolsotransparente', 'Bolso transparente tablet 10 pulgadas', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-11', 1, 6, '0', '0', '', 9000.00, 12000.00, 10084.00, 11000.00, 9244.00, '7800000000405', 'foto40.jpg', '0', 0, 0, '0000-00-00', NULL, 10000.00, 8403.00, 0),
(41, 50, 0, 'epson-tm-t81', 'Impresora termica epson tm-t81', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-13', 1, 1, '0', '0', '', 90000.00, 110000.00, 92437.00, 105000.00, 88235.00, '7800000000412', 'foto41.jpg', '0', 0, 0, '0000-00-00', NULL, 100000.00, 84034.00, 0),
(42, 50, 0, 'bixolong-srp-350', 'Impresora termica Bixolong', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-13', 1, 4, '0', '0', '', 90000.00, 110000.00, 9.00, 105000.00, 0.00, '7800000000429', 'foto42.jpg', '0', 0, 0, '0000-00-00', NULL, 100000.00, 0.00, 0),
(43, 50, 0, 'okidata-320', 'Impresora Matriz de punto', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-13', 1, 1, '0', '0', '', 100000.00, 160000.00, 134454.00, 150000.00, 126050.00, '7800000000436', 'foto43.jpg', '0', 0, 0, '0000-00-00', NULL, 140000.00, 117647.00, 0),
(44, 50, 0, 'lector-codigos', 'Lector de codigo de barras EAN 13', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-13', 1, 6, '0', '0', '', 40000.00, 60000.00, 50420.00, 50000.00, 42017.00, '7800000000443', 'foto44.jpg', '0', 0, 0, '0000-00-00', NULL, 40000.00, 33613.00, 0),
(45, 50, 0, 'galaxy-tab', 'Galaxy Tab 7 pulgadas', 0, 31, 31, '', 2, 0, 1, '1', '', '2013-03-13', 1, 1, '0', '0', '', 200000.00, 250000.00, 210084.00, 240000.00, 201681.00, '7800000000450', 'foto45.jpg', '0', 0, 0, '0000-00-00', NULL, 230000.00, 193277.00, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artpro`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `artpro` (
  `codarticulo` varchar(15) NOT NULL,
  `codfamilia` int(3) NOT NULL,
  `codproveedor` int(5) NOT NULL,
  `precio` int(11) NOT NULL,
  PRIMARY KEY  (`codarticulo`,`codfamilia`,`codproveedor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `artpro`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bodega_usuarios`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `bodega_usuarios` (
  `id` int(5) NOT NULL auto_increment,
  `ubicacion` int(5) NOT NULL default '1',
  `usuario` int(5) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='bodega_usuarios' AUTO_INCREMENT=11 ;

--
-- Volcar la base de datos para la tabla `bodega_usuarios`
--

INSERT INTO `bodega_usuarios` (`id`, `ubicacion`, `usuario`) VALUES
(10, 1, 92),
(9, 2, 92),
(7, 2, 88),
(6, 2, 91);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `c1`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `c1` (
  `cod` int(1) NOT NULL default '0',
  `fecha` int(1) default NULL,
  `cantidad` int(1) default NULL,
  KEY `cod` (`cod`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `c1`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `c2`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `c2` (
  `cod` int(1) NOT NULL default '0',
  `fecha` int(1) default NULL,
  `cantidad` int(1) default NULL,
  KEY `cod` (`cod`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `c2`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `c3`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `c3` (
  `cod` int(1) NOT NULL default '0',
  `fecha` int(1) default NULL,
  `cantidad` int(1) default NULL,
  KEY `cod` (`cod`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `c3`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `c4`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `c4` (
  `cod` int(1) NOT NULL default '0',
  `fecha` int(1) default NULL,
  `cantidad` int(1) default NULL,
  KEY `cod` (`cod`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `c4`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `caja` (
  `id` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `monto_inicio` int(5) default '0',
  `monto_cierre` int(5) default '0',
  `monto_deposito` int(5) NOT NULL default '0',
  `modo` char(1) NOT NULL default 'A',
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

--
-- Volcar la base de datos para la tabla `caja`
--

INSERT INTO `caja` (`id`, `fecha`, `monto_inicio`, `monto_cierre`, `monto_deposito`, `modo`, `local`) VALUES
(1, '2012-11-12', 50000, 0, 0, 'M', 0),
(2, '2012-12-13', 200000, 200, 0, 'M', 0),
(4, '2012-12-14', 200, 3, 0, 'M', 1),
(5, '2012-12-14', 22222, 0, 0, 'M', 2),
(6, '2012-12-15', 50000, 25000, 25000, 'M', 2),
(7, '2012-12-15', 3000, 3, 0, 'M', 1),
(8, '2012-12-16', 25000, 0, 0, 'M', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga_articulos`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `carga_articulos`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga_usuario_local`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `carga_usuario_local` (
  `id` int(11) NOT NULL auto_increment,
  `id_usuario` int(11) NOT NULL,
  `id_local` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=23 ;

--
-- Volcar la base de datos para la tabla `carga_usuario_local`
--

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `categorias` (
  `codcategoria` int(3) NOT NULL auto_increment,
  `nombrecategoria` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codcategoria`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=11 ;

--
-- Volcar la base de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`codcategoria`, `nombrecategoria`, `borrado`) VALUES
(1, 'DETALLE', '0'),
(2, 'MAYORISTA', '0'),
(3, 'CATALOGO', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cheques`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `cheques`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cingresos`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `cingresos`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cingresoslinea`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `cingresoslinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cingresoslineatmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `cingresoslineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cingresostmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `cingresostmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='temporal de comprobantes de ingreso' AUTO_INCREMENT=6 ;

--
-- Volcar la base de datos para la tabla `cingresostmp`
--

INSERT INTO `cingresostmp` (`codfactura`, `fecha`, `observacion`) VALUES
(5, '2011-06-03', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--
DROP TABLE IF EXISTS 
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
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=13331 ;

--
-- Volcar la base de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`codcliente`, `nombre`, `nif`, `direccion`, `codprovincia`, `localidad`, `codformapago`, `codentidad`, `cuentabancaria`, `codpostal`, `telefono`, `movil`, `email`, `web`, `codvendedor`, `codtransporte`, `codcategoria`, `contacto`, `borrado`, `codpais`, `girocliente`, `notas`, `dctoc`, `codtarifa`, `userj`, `saldo`) VALUES
(2, 'COMPRA POR INTERNET', '9.979.452-6', 'Compra por Internet', 0, 'comuna', 1, 1, '', '', '112233', '', '', '', 14, 12, 2, 'oscar', '0', 1, 'COMPRA POR INTERNET', 'carga inicial', 10, 0, 0, 0),
(1, 'VENTA MOSTRADOR', '32-9', 'Venta Mostrador 111', 0, 'comuna', 1, 1, '', '', '', '', '', '', 14, 12, 1, '', '0', 1, 'VENTA MOSTRADOR', 'carga inicial', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientesfm`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `clientesfm`
--

INSERT INTO `clientesfm` (`codcliente`, `nombrec`, `rut`, `direccion`, `ciudad`, `comuna`, `telefono`, `celular`, `mail`, `web`, `pais`, `girocliente`, `teamviewer`, `clave_teamv`, `url_fm`, `usuario_dyndns`, `clave_dyndns`, `router`) VALUES
(5, 'Fernando Montes', '', 'OSORNO', 0, 'OSORNO', '', '5410 3191', 'fmontes45@gmail.com', '', 0, '', '', '', 'fmosorno.dyndns.org', 'fmosorno', 'mp5252', ''),
(6, 'Erardo Ricons', '', 'Osorno', 0, 'Osorno', '64 247516 Casa 247516', '7752 8295', 'dcarpintero@hotmail.com', '', 0, 'Ferreteria', '968 159 167', '16z5tm - etr547', 'fmerardo.dyndns.org', 'fmerardo', 'fmerardo', 'Zyxel  P-660HW-T1 v3 usuario:user clave:user  http:192.168.1.1:8010 '),
(7, 'Fernando Montes', '', 'Entre Lagos', 0, 'Entre Lagos', '', '7798 7030', 'fmontes45@gmail.com', '', 0, '', '802 481 585', '7627 o 7955 o mp5252', 'entrelagos.dyndns.org', 'entrelagos', 'entrelagos', ''),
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cobros`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `cobros`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dev_factulinea`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `dev_factulinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dev_factulineatmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `dev_factulineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dev_facturas`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `dev_facturas`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dev_facturastmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `dev_facturastmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `dev_facturastmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dibuja_factura`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `dibuja_factura` (
  `id` int(5) NOT NULL auto_increment,
  `campo` varchar(20) NOT NULL,
  `x` int(5) NOT NULL default '1',
  `y` int(5) NOT NULL default '1',
  `doc` varchar(50) NOT NULL,
  `estado` varchar(2) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='dibuja_factura' AUTO_INCREMENT=317 ;

--
-- Volcar la base de datos para la tabla `dibuja_factura`
--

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
(93, 'valorivai', 15, 386, 'Boleta', 'on'),
(94, 'imponiblei', 0, 385, 'Boleta', 'on'),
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--
DROP TABLE IF EXISTS 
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
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=13329 ;

--
-- Volcar la base de datos para la tabla `direcciones`
--

INSERT INTO `direcciones` (`coddireccion`, `codcliente`, `direccion`, `dircodpais`, `dircodprovincia`, `dirlocalidad`, `dircodpostal`, `dirtelefono`, `dirmovil`, `diremail`, `borrado`, `codvendedorc`, `coddircliente`) VALUES
(1, 1, 'VENTA MOSTRADOR 11231', 1, 'Santiago', 'SANTIAGO', '0', '2222', '131231', 'asa@as.com', '0', 14, '1'),
(2, 2, 'COMPRA POR INTERNET', 1, 'Santiago', 'SANTIAGO', '0', '0', '0', '0', '0', 14, '1'),
(13321, 13323, 'antu 7277', 1, 'stgo', 'huechuraba', '0', '7769287', '099068908', 'o@o com', '0', 0, ''),
(13322, 13324, 'antu 7277', 1, 'santiago', 'huechuraba', '0', '222222', '3333333', 'ale@ale.com', '0', 0, ''),
(13323, 13325, 'SAN ALFONSO 46', 1, 'ciudad', 'COMUNA', '0', '222222', 'movil contacto', 'ale@ale.comm', '0', 0, ''),
(13324, 13326, 'DIRECCION', 1, 'ciudad', 'COMUNA', '0', 'telefono', 'movil contacto', 'mail', '0', 0, ''),
(13325, 13327, 'direccion', 1, 'ciudad', 'comuna', '0', 'telefono', 'movil contacto', 'mail', '0', 0, ''),
(13326, 13328, 'direccion', 1, 'ciudad', 'comuna', '0', 'telefono', 'movil contacto', 'mail', '0', 0, ''),
(13327, 13329, 'DIRECCION', 1, 'ciudad', 'COMUNA', '0', 'telefonoo', 'movil contacto', 'mail', '0', 0, ''),
(13328, 13330, 'D', 1, '', 'C', '0', 'f', '', 'mail@mail.com', '0', 0, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispositivos`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `dispositivos`
--

INSERT INTO `dispositivos` (`id`, `nombre`, `ancho_boton_n`, `alto_boton_n`, `tamano_letra_boton_n`, `ancho_boton`, `alto_boton`, `tamano_letra_boton`, `tamano_letra_tabla`, `ancho_icono`, `alto_icono`, `predeterminado`) VALUES
(1, 'Galaxy Ace ', 125, 100, 45, 130, 100, 40, 50, 40, 40, 0),
(3, 'Tablet 7p', 155, 120, 60, 155, 120, 60, 60, 60, 60, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `embalajes`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `embalajes` (
  `codembalaje` int(3) NOT NULL auto_increment,
  `nombre` varchar(30) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codembalaje`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Embalajes' AUTO_INCREMENT=5 ;

--
-- Volcar la base de datos para la tabla `embalajes`
--

INSERT INTO `embalajes` (`codembalaje`, `nombre`, `borrado`) VALUES
(1, 'Caja', '0'),
(4, 'Unidad', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entidades`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `entidades` (
  `codentidad` int(2) NOT NULL auto_increment,
  `nombreentidad` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codentidad`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Entidades Bancarias' AUTO_INCREMENT=13 ;

--
-- Volcar la base de datos para la tabla `entidades`
--

INSERT INTO `entidades` (`codentidad`, `nombreentidad`, `borrado`) VALUES
(1, 'Banco de Chile', '0'),
(5, 'Banco sudamericano', '0'),
(7, 'itahu bank', '0'),
(10, 'banco santander', '0'),
(11, 'banco bci', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_facturas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `estado_facturas` (
  `id` int(2) NOT NULL auto_increment,
  `codestado` int(2) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

--
-- Volcar la base de datos para la tabla `estado_facturas`
--

INSERT INTO `estado_facturas` (`id`, `codestado`, `descripcion`) VALUES
(1, 1, 'Ingresada'),
(2, 2, 'Pagada'),
(3, 3, 'Anulada'),
(4, 4, 'Impresa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_guias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `estado_guias` (
  `id` int(2) NOT NULL auto_increment,
  `codestado` int(2) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

--
-- Volcar la base de datos para la tabla `estado_guias`
--

INSERT INTO `estado_guias` (`id`, `codestado`, `descripcion`) VALUES
(1, 1, 'Ingresada'),
(2, 2, 'Facturada'),
(3, 3, 'Anulada'),
(4, 4, 'Impresa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventlog`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `eventlog` (
  `id` int(11) NOT NULL auto_increment,
  `entered` datetime default NULL,
  `page` varchar(100) default NULL,
  `entry` text,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `eventlog`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extractor`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `extractor` (
  `id` int(11) NOT NULL auto_increment,
  `tabla` varchar(50) default NULL,
  `descripcion` varchar(60) NOT NULL,
  `based` varchar(20) default NULL,
  `estado` int(1) NOT NULL,
  `formato` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='extractor' AUTO_INCREMENT=5 ;

--
-- Volcar la base de datos para la tabla `extractor`
--

INSERT INTO `extractor` (`id`, `tabla`, `descripcion`, `based`, `estado`, `formato`) VALUES
(1, 'albalinea', 'Tabla de guias de despacho', 'joomla', 1, 0),
(2, 'albaranes', '', 'joomla', 1, 0),
(3, 'carga_articulos', '', 'joomla', 0, 0),
(4, 'factulinea', '', 'joomla', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ext_campos`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `ext_campos`
--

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ext_tablas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ext_tablas` (
  `id` int(11) NOT NULL auto_increment,
  `tabla` varchar(50) default NULL,
  `based` varchar(20) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='ext_tablas' AUTO_INCREMENT=120 ;

--
-- Volcar la base de datos para la tabla `ext_tablas`
--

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factulinea`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `factulinea` (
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='lineas de facturas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `factulinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factulineap`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `factulineap`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factulineaptmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `factulineaptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factulineatmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `factulineatmp` (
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de linea de facturas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `factulineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--
DROP TABLE IF EXISTS 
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
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='facturas de ventas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `facturas`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturasp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `facturasp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturasptmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `facturasptmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas de proveedores' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `facturasptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturastmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `facturastmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='temporal de facturas a clientes' AUTO_INCREMENT=2 ;

--
-- Volcar la base de datos para la tabla `facturastmp`
--

INSERT INTO `facturastmp` (`codfactura`, `fecha`, `observacion`) VALUES
(1, '2013-03-13', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fact_prov`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `fact_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fact_prov_linea`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `fact_prov_linea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fact_prov_lineatmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `fact_prov_lineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fact_prov_tmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `fact_prov_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de facturas proveedores para controlar acceso simul' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `fact_prov_tmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `familias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `familias` (
  `codfamilia` int(5) NOT NULL auto_increment,
  `nombre` varchar(20) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codfamilia`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='familia de articulos' AUTO_INCREMENT=54 ;

--
-- Volcar la base de datos para la tabla `familias`
--

INSERT INTO `familias` (`codfamilia`, `nombre`, `borrado`) VALUES
(34, 'ACCESORIOS', '0'),
(35, 'OTROS', '0'),
(50, 'ELECTRONICA', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `familia_n3`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `familia_n3` (
  `cod_familia_n3` int(5) NOT NULL auto_increment,
  `codsubfamilia` int(5) default NULL,
  `codfamilia` int(5) default NULL,
  `nombre` varchar(20) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`cod_familia_n3`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

--
-- Volcar la base de datos para la tabla `familia_n3`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formapago`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `formapago` (
  `codformapago` int(2) NOT NULL auto_increment,
  `nombrefp` varchar(40) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codformapago`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Forma de pago' AUTO_INCREMENT=100 ;

--
-- Volcar la base de datos para la tabla `formapago`
--

INSERT INTO `formapago` (`codformapago`, `nombrefp`, `borrado`) VALUES
(1, 'Efectivo', '0'),
(2, 'Tarjeta de Debito', '0'),
(3, 'Tarjeta de Credito', '0'),
(4, 'Cheque', '0'),
(99, 'Credito', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo_usuarios`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `grupo_usuarios`
--

INSERT INTO `grupo_usuarios` (`id`, `grupo`, `modificar`, `eliminar`, `agregar`, `excel`, `carga`) VALUES
(1, 'administradores', 1, 1, 1, 1, 0),
(2, 'vendedores ', 1, 0, 1, 1, 0),
(3, 'supervisores ', 1, 1, 1, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias`
--
DROP TABLE IF EXISTS 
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
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `guias`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_linea`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `guias_linea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_lineatmp`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `guias_lineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_lineatmp_prov`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `guias_lineatmp_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_linea_prov`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `guias_linea_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_prov`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `guias_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_tmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `guias_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `guias_tmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `guias_tmp_prov`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `guias_tmp_prov` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de albaranes para controlar acceso simultaneo' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `guias_tmp_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `idioma`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `idioma` (
  `id` int(11) NOT NULL auto_increment,
  `idioma` int(5) default NULL,
  `descripcion` varchar(80) default NULL,
  `estado` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Volcar la base de datos para la tabla `idioma`
--

INSERT INTO `idioma` (`id`, `idioma`, `descripcion`, `estado`) VALUES
(1, 1, 'Español', 1),
(2, 2, 'Chino', 0),
(3, 3, 'Ingles', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `impr_ticket`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `impr_ticket` (
  `id` int(3) NOT NULL auto_increment,
  `puerto` varchar(40) NOT NULL,
  `impresora` varchar(50) NOT NULL,
  `estado` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='impr_ticket' AUTO_INCREMENT=3 ;

--
-- Volcar la base de datos para la tabla `impr_ticket`
--

INSERT INTO `impr_ticket` (`id`, `puerto`, `impresora`, `estado`) VALUES
(1, 'lpt1', 'TERMICA1', 1),
(2, 'lpt2', 'TERMICA2', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `impuestos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `impuestos` (
  `codimpuesto` int(3) NOT NULL auto_increment,
  `nombre` varchar(20) default NULL,
  `valor` float NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codimpuesto`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='tipos de impuestos' AUTO_INCREMENT=9 ;

--
-- Volcar la base de datos para la tabla `impuestos`
--

INSERT INTO `impuestos` (`codimpuesto`, `nombre`, `valor`, `borrado`) VALUES
(6, 'IVA', 15, '0');

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `librodiario`
--
DROP TABLE IF EXISTS 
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

--
-- Volcar la base de datos para la tabla `librodiario`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `locales`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `locales` (
  `codlocal` int(3) NOT NULL auto_increment,
  `nombre` varchar(60) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `fono` varchar(40) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codlocal`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='locales' AUTO_INCREMENT=4 ;

--
-- Volcar la base de datos para la tabla `locales`
--

INSERT INTO `locales` (`codlocal`, `nombre`, `direccion`, `fono`, `borrado`) VALUES
(1, 'LOCAL PRINCIPAL', 'SAZIE 46', '6863454', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `locales_usuarios`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `locales_usuarios` (
  `id` int(5) NOT NULL auto_increment,
  `local` int(5) NOT NULL default '1',
  `usuario` int(5) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='locales_usuarios' AUTO_INCREMENT=7 ;

--
-- Volcar la base de datos para la tabla `locales_usuarios`
--

INSERT INTO `locales_usuarios` (`id`, `local`, `usuario`) VALUES
(3, 1, 91),
(2, 1, 92),
(5, 1, 88);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenedor`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `mantenedor` (
  `id` int(10) NOT NULL auto_increment,
  `tabla` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `color_fondo` varchar(20) NOT NULL,
  `color_texto` varchar(20) NOT NULL,
  `borrado_logico` int(1) NOT NULL default '1',
  `habilita_ver` int(1) NOT NULL default '1',
  `habilita_modificar` int(1) NOT NULL default '1',
  `habilita_eliminar` int(1) NOT NULL default '1',
  `habilita_excel` int(1) NOT NULL default '1',
  `habilita_nuevo` int(1) NOT NULL default '1',
  `habilita_carga` int(1) NOT NULL default '0',
  `habilita_header` varchar(50) NOT NULL,
  `archivodefuncion` varchar(50) NOT NULL,
  `nombrefuncion` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='mantenedor' AUTO_INCREMENT=46 ;

--
-- Volcar la base de datos para la tabla `mantenedor`
--

INSERT INTO `mantenedor` (`id`, `tabla`, `descripcion`, `color_fondo`, `color_texto`, `borrado_logico`, `habilita_ver`, `habilita_modificar`, `habilita_eliminar`, `habilita_excel`, `habilita_nuevo`, `habilita_carga`, `habilita_header`, `archivodefuncion`, `nombrefuncion`) VALUES
(1, 'paises', 'Tabla de paises', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(2, 'articulos', 'tabla de articulos', '', '', 2, 1, 0, 1, 1, 0, 0, '', '', ''),
(3, 'formapago', 'Formas de Pago', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(4, 'familias', 'FAMILIAS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(5, 'grupo_usuarios', 'Perfiles', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(6, 'entidades', 'Bancos', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(7, 'transporte', 'TRANSPORTES', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(8, 'proveedores', 'PROVEEDORES', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(9, 'vendedores', 'VENDEDORES', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(10, 'subfamilias', 'SUB-FAMILIAS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(11, 'tarifas', 'TARIFAS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(12, 'impuestos', 'IMPUESTOS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(13, 'ubicaciones', 'BODEGAS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(14, 'embalajes', 'EMBALAJES', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(15, 'monedas', 'MONEDAS', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(16, 'categorias', 'TIPO DE CLIENTES', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(17, 'man_campos', 'MANTENEDOR', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(19, 'clientes', 'CLIENTES', '', '', 2, 1, 1, 1, 1, 1, 1, '', '', ''),
(20, 'direcciones', 'Direcciones', '', '', 2, 1, 1, 1, 1, 1, 1, '', '', ''),
(21, 'articulos', 'articulos', '', '', 2, 0, 0, 0, 0, 0, 0, '', '', ''),
(22, 'dispositivos', 'Dispositivos', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(23, 'parametros_fm', 'Parametros', '', '', 1, 1, 1, 0, 1, 1, 0, '', '', ''),
(24, 'guias', 'Guias de Despacho', '', '', 2, 0, 0, 0, 1, 0, 0, '', '', ''),
(25, 'ncred', 'Notas de Credito', '', '', 2, 0, 0, 0, 1, 0, 0, '', '', ''),
(26, 'bodega_usuarios', 'Usuarios bodegas', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(27, 'clientes', 'Clientes', '', '', 2, 1, 0, 1, 1, 0, 0, '', '', ''),
(28, 'direcciones', 'Direcciones', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(29, 'stock_productos', 'Stock Productos', '', '', 1, 1, 1, 1, 1, 0, 0, '', '', ''),
(30, 'cheques', 'cheques por cobrar', '', '', 2, 1, 1, 0, 1, 1, 0, '', '', ''),
(31, 'facturas', 'facturas y boletas', '', '', 2, 0, 0, 0, 1, 0, 0, '', '', ''),
(32, 'locales', 'Locales', '', '', 2, 1, 1, 1, 1, 1, 0, '', '', ''),
(33, 'locales_usuarios', 'Locales_Usuarios', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(34, 'jos_users', 'Usuarios', '', '', 1, 1, 0, 0, 0, 0, 0, '', '', ''),
(35, 'fact_prov', 'Facturas proveedores', '', '', 2, 0, 0, 0, 1, 0, 0, '', '', ''),
(36, 'guias_prov', 'Guias de Despacho Proveedores', '', '', 2, 0, 0, 0, 1, 0, 0, '', '', ''),
(37, 'facturas', 'Libro diario VENTAS CON FACTURAS IVA SEPARADO', '', '', 1, 0, 0, 0, 0, 0, 0, '', 'funciones_de_campos', 'filtroinicial'),
(38, 'impr_ticket', 'impresoras termicas', '', '', 1, 0, 1, 0, 0, 1, 0, '', '', ''),
(39, 'clientesfm', 'Clientes FM', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', ''),
(40, 'pedidos', 'Pedidos', '', '', 2, 0, 0, 1, 1, 0, 0, '', '', ''),
(41, 'ext_tablas', 'de Seleccion de Tablas', '', '', 1, 0, 0, 1, 0, 0, 0, '', '', ''),
(42, 'extractor', 'Extractor de Datos', '', '', 1, 0, 1, 0, 0, 0, 0, '', '', ''),
(43, 'ext_campos', 'Campos', '', '', 1, 0, 1, 1, 0, 1, 0, '', '', ''),
(44, 'idioma', 'Idiomas', '', '', 1, 1, 1, 0, 1, 1, 0, '', '', ''),
(45, 'traductor', 'Traductor', '', '', 1, 1, 1, 1, 1, 1, 0, '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `man_botones`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `man_botones` (
  `id` int(10) NOT NULL auto_increment,
  `id_tabla` int(10) NOT NULL,
  `tipo` int(2) NOT NULL default '0',
  `nombre` varchar(100) NOT NULL,
  `script` varchar(100) NOT NULL,
  `ejecuta_script` varchar(10) NOT NULL,
  `ancho` int(2) NOT NULL default '50',
  `alto` int(2) NOT NULL default '50',
  `habilitado` int(1) NOT NULL default '1',
  `titulo` varchar(50) NOT NULL,
  `campo` varchar(40) NOT NULL,
  `idtabla` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='man_botones' AUTO_INCREMENT=67 ;

--
-- Volcar la base de datos para la tabla `man_botones`
--

INSERT INTO `man_botones` (`id`, `id_tabla`, `tipo`, `nombre`, `script`, `ejecuta_script`, `ancho`, `alto`, `habilitado`, `titulo`, `campo`, `idtabla`) VALUES
(1, 19, 1, 'NuevaDireccion.png', '../direcciones/index', 'P', 50, 50, 1, 'Direcciones del cliente', '', 0),
(2, 21, 1, 'convertir.png', '../mantenedor/busca_articulo', 'B', 50, 50, 1, 'Seleccione el registro', '', 0),
(15, 24, 0, 'Numeracion de Guias ', '/fm/crea_documento/numeracion', 'W', 600, 80, 1, '', '', 0),
(14, 24, 1, 'error2.png', '/fm/crea_documento/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
(13, 24, 1, 'imprimir.png', '/fm/crea_documento/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
(12, 24, 1, 'modificar.png', '/cdoc_mod', 'F', 0, 0, 1, '', '', 0),
(11, 24, 0, 'Ingresar nueva guia de despacho', '/cdoc_crea', 'F', 50, 50, 1, '', '', 0),
(16, 24, 1, 'eliminar.jpg', '/fm/crea_documento/cdoc_elimina', 'F', 500, 200, 1, '', '', 0),
(17, 25, 0, 'Ingresar nueva Nota de Credito', '/cdoc_crea', 'F', 50, 50, 1, '', '', 0),
(18, 25, 1, 'modificar.png', '/cdoc_mod', 'F', 0, 0, 1, '', '', 0),
(19, 25, 1, 'imprimir.png', '/fm/crea_documento/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
(20, 25, 1, 'error2.png', '/fm/crea_documento/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
(21, 25, 0, 'Numeracion de Notas de C.', '/fm/crea_documento/numeracion_ncred', 'W', 600, 80, 1, '', '', 0),
(22, 25, 1, 'eliminar.jpg', '/fm/crea_documento/cdoc_elimina', 'F', 500, 200, 1, '', '', 0),
(23, 27, 0, 'Ingresar nuevo cliente', '../clientes/nuevo_cliente', 'F', 50, 50, 1, '', '', 0),
(24, 27, 1, 'modificar.png', '../clientes/modifica_cliente', 'F', 50, 50, 1, '', '', 0),
(25, 31, 0, 'Ingresar nueva factura', '/cdoc_crea', 'F', 50, 50, 1, '', '', 0),
(26, 31, 1, 'modificar.png', '/cdoc_mod', 'F', 0, 0, 1, 'Modificar documento', '', 0),
(27, 31, 1, 'imprimir.png', '/fm/crea_doc_factura/cdoc_imprime', 'B', 50, 50, 1, 'Imprimir Factura', '', 0),
(28, 31, 1, 'error2.png', '/fm/crea_doc_factura/cdoc_anula', 'W', 500, 300, 1, 'Bloquear documento', '', 0),
(29, 31, 0, 'Numeracion de Facturas', '/fm/crea_doc_factura/numeracion', 'W', 600, 80, 1, '', '', 0),
(30, 31, 1, 'eliminar.jpg', '/fm/crea_doc_factura/cdoc_elimina', 'F', 500, 200, 1, 'Eliminar documento', '', 0),
(31, 31, 1, 'convertir.png', '/fm/crea_doc_factura/estado_factura', 'W', 500, 200, 1, 'Cambiar estado', '', 0),
(37, 35, 1, 'error2.png', '/fm/crea_documento_prov/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
(38, 35, 1, 'imprimir.png', '/fm/crea_documento_prov/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
(39, 35, 1, 'modificar.png', '/cdoc_mod', 'F', 0, 0, 1, '', '', 0),
(40, 35, 0, 'Ingresar nueva factura proveedor', '/cdoc_crea', 'F', 50, 50, 1, '', '', 0),
(41, 35, 1, 'eliminar.jpg', '/fm/crea_documento_prov/cdoc_elimina', 'F', 500, 200, 1, '', '', 0),
(42, 36, 1, 'error2.png', '/fm/crea_documento_prov/cdoc_anula', 'W', 500, 300, 1, '', '', 0),
(43, 36, 1, 'imprimir.png', '/fm/crea_documento_prov/cdoc_imprime', 'B', 50, 50, 1, '', '', 0),
(44, 36, 1, 'modificar.png', '/cdoc_mod', 'F', 0, 0, 1, '', '', 0),
(45, 36, 0, 'Ingresar nueva guia proveedor', '/cdoc_crea', 'F', 50, 50, 1, '', '', 0),
(46, 36, 1, 'eliminar.jpg', '/fm/crea_documento_prov/cdoc_elimina', 'F', 500, 200, 1, '', '', 0),
(47, 34, 0, 'Ingresar nuevo usuario', '/fm/usuarios/nuevo', 'F', 50, 50, 1, '', '', 0),
(48, 34, 1, 'modificar.png', '/fm/usuarios/modifica', 'F', 50, 50, 1, '', '', 0),
(49, 34, 1, 'eliminar.jpg', '/fm/usuarios/elimina', 'F', 50, 50, 1, '', '', 0),
(50, 37, 0, 'Imprimir Libro Diario', '/fm/librodiario/imprime_ldiario', 'W', 600, 150, 1, '', '', 0),
(51, 2, 1, 'modificar.png', '/fm/articulos/edita_prod_fm', 'F', 50, 50, 1, '', '', 0),
(52, 2, 0, 'Ingresar nuevo articulo', '/fm/articulos/edita_prod_fm', 'F', 50, 50, 1, '', '', 0),
(53, 2, 1, 'barras.png', '../fpdf/codigo_barra_fm', 'W', 500, 500, 1, '', '', 0),
(54, 29, 0, 'Ingresar nuevo Stock', '../articulos/edita_stock', 'F', 50, 50, 1, '', '', 0),
(55, 31, 1, 'boleta.png', '../crea_doc_factura/imprime_boleta', 'W', 500, 500, 1, 'Imprime boleta', '', 0),
(56, 37, 0, 'Genera excel libro diario', '/fm/librodiario/excel_ldiario', 'W', 600, 150, 1, '', '', 0),
(57, 40, 1, 'imprimir.png', '/fm/ver_pedidos/imprimir_ticket_pdf', 'W', 50, 50, 1, 'Imprimir ticket', '', 0),
(58, 40, 1, 'pdfv2.png', '/fm/fpdf/imprime_cotizacion', 'W', 500, 500, 1, 'Imprime cotizacion pdf', '', 0),
(59, 40, 1, 'modificar.png', '/modifica_pedido', 'F', 50, 50, 1, 'Modifica pedido', '', 0),
(60, 2, 0, 'Formato de Carga Excel', '../excel/articulos', 'P', 50, 50, 1, 'Descarga formato de carga ', '', 0),
(61, 2, 0, 'Imprime etiquetas de precios con codigo de barra', '../fpdf/codigos_de_barra', 'W', 500, 500, 1, '', '', 0),
(62, 41, 0, 'Carga tablas', '../extractor/carga_tablas', 'F', 500, 500, 1, '', '', 0),
(63, 41, 1, 'convertir.png', '../extractor/llena_campos', 'F', 50, 50, 1, 'Carga campos al extractor', '', 0),
(64, 42, 1, 'restaurar.png', '../extractor/ver_campos', 'F', 50, 50, 1, 'Modificar campos', '', 0),
(65, 42, 1, 'excel.jpg', '', 'F', 50, 50, 1, 'Genera archivo', '', 0),
(66, 44, 0, 'Actualiza menu con idioma', '../traductor/carga_idioma', 'F', 50, 50, 1, '', '', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `man_campos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `man_campos` (
  `id` int(10) NOT NULL auto_increment,
  `id_tabla` int(10) NOT NULL,
  `id_campo` int(10) NOT NULL,
  `orden` int(2) NOT NULL default '0',
  `nombre_campo` varchar(50) NOT NULL,
  `titulo` varchar(40) NOT NULL,
  `editar` int(1) NOT NULL,
  `busqueda` int(1) NOT NULL default '0',
  `listar` int(1) NOT NULL default '0',
  `tipo` varchar(1) NOT NULL default 'T',
  `indice` int(1) NOT NULL default '0',
  `obligatorio` int(1) NOT NULL default '0',
  `modificable` int(1) NOT NULL default '1',
  `repetido` int(1) NOT NULL default '0',
  `repetido_modificar` int(1) NOT NULL default '0',
  `ordenadopor` int(1) NOT NULL default '0',
  `origen` varchar(20) NOT NULL,
  `nombre_tabla` varchar(100) NOT NULL,
  `campo_id` varchar(20) NOT NULL,
  `campo_descripcion` varchar(100) NOT NULL,
  `validacion` varchar(50) NOT NULL,
  `hijo` varchar(40) NOT NULL,
  `padre` varchar(40) NOT NULL,
  `puntero` int(1) NOT NULL default '0',
  `largo` int(2) NOT NULL,
  `linkk` int(1) NOT NULL,
  `tipo_link` char(1) NOT NULL,
  `dato_link` varchar(50) NOT NULL,
  `ancho_link` int(2) NOT NULL,
  `alto_link` int(2) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='man_campos' AUTO_INCREMENT=1762 ;

--
-- Volcar la base de datos para la tabla `man_campos`
--

INSERT INTO `man_campos` (`id`, `id_tabla`, `id_campo`, `orden`, `nombre_campo`, `titulo`, `editar`, `busqueda`, `listar`, `tipo`, `indice`, `obligatorio`, `modificable`, `repetido`, `repetido_modificar`, `ordenadopor`, `origen`, `nombre_tabla`, `campo_id`, `campo_descripcion`, `validacion`, `hijo`, `padre`, `puntero`, `largo`, `linkk`, `tipo_link`, `dato_link`, `ancho_link`, `alto_link`) VALUES
(1, 1, 1, 1, 'codpais', 'CODIGO', 1, 1, 1, 'N', 1, 0, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(2, 1, 2, 2, 'nombrepais', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(3, 1, 3, 3, 'borrado', 'BORR', 0, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(4, 2, 1, 1, 'codarticulo', 'codarticulo', 1, 0, 0, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(5, 2, 2, 9, 'codfamilia', 'Familia', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'familias', 'codfamilia', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(6, 2, 3, 3, 'codsubfamilia', 'codsubfamilia', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(7, 2, 4, 4, 'referencia', 'Codigo', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(8, 2, 5, 5, 'descripcion', 'descripcion', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(9, 2, 6, 6, 'impuesto', 'impuesto', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(10, 2, 7, 9, 'codproveedor1', 'Proveedor', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'proveedores', 'codproveedor', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(11, 2, 8, 8, 'codproveedor2', 'codproveedor2', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(12, 2, 9, 9, 'descripcion_corta', 'descripcion_corta', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(13, 2, 10, 10, 'codubicacion', 'codubicacion', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(14, 2, 11, 11, 'stock', 'stock', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(15, 2, 12, 12, 'stock_minimo', 'stock_minimo', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(16, 2, 13, 13, 'aviso_minimo', 'aviso_minimo', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(17, 2, 14, 14, 'datos_producto', 'datos_producto', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(18, 2, 15, 15, 'codigobarras', 'codigo barras', 1, 0, 1, 'D', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 14, 0, '', '', 0, 0),
(19, 2, 16, 16, 'codembalaje', 'codembalaje', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(20, 2, 17, 17, 'unidades_caja', 'UC', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(21, 2, 18, 8, 'precio_cataiva', 'CAT', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(22, 2, 19, 7, 'precio_pvp', 'MAY', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(23, 2, 20, 20, 'observaciones', 'observaciones', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(24, 2, 21, 21, 'precio_compra', 'PC', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(25, 2, 22, 6, 'precio_almacen', 'DET', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(26, 3, 23, 23, 'codformapago', 'CODIGO', 1, 1, 1, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(27, 3, 24, 24, 'nombrefp', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 40, 0, '', '', 0, 0),
(28, 3, 25, 25, 'borrado', 'BORR', 0, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(189, 10, 4, 4, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(178, 5, 2, 2, 'grupo', 'PERFIL', 1, 1, 1, 'A', 0, 1, 1, 1, 0, 1, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(179, 5, 3, 3, 'modificar', 'modificar', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 0, 0, '', '', 0, 0),
(180, 5, 4, 4, 'eliminar', 'eliminar', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 0, 0, '', '', 0, 0),
(181, 5, 5, 5, 'agregar', 'agregar', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 0, 0, '', '', 0, 0),
(182, 5, 6, 6, 'excel', 'excel', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 0, 0, '', '', 0, 0),
(183, 4, 1, 1, 'codfamilia', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(184, 4, 2, 2, 'nombre', 'FAMILIA', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(185, 4, 3, 3, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(186, 10, 1, 1, 'codsubfamilia', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(187, 10, 2, 2, 'codfamilia', 'FAMILIA', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, 'TABLA', 'familias', 'codfamilia', 'nombre', '2', '', '', 0, 20, 0, '', '', 0, 0),
(188, 10, 3, 3, 'nombre', 'SUB-FAMILIA', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(177, 5, 1, 1, 'id', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(123, 6, 2, 2, 'nombreentidad', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(122, 6, 1, 1, 'codentidad', 'CODIGO', 1, 1, 1, 'N', 1, 0, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(124, 6, 3, 3, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(125, 7, 1, 1, 'codtransporte', 'CODIGO', 1, 1, 0, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(126, 7, 2, 2, 'nombre', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(127, 7, 3, 3, 'fono', 'fono', 1, 0, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(128, 7, 4, 4, 'emailt', 'email', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(129, 7, 5, 5, 'direccion1', 'DIRECCION', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(130, 7, 6, 6, 'direccion2', 'direccion2', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(131, 7, 7, 7, 'contactot', 'contacto', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 40, 0, '', '', 0, 0),
(132, 7, 8, 8, 'celulart', 'celular', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(133, 7, 9, 9, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(134, 8, 1, 1, 'codproveedor', 'CODIGO', 0, 1, 0, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(135, 8, 2, 2, 'nombre', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 2, 0, 2, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(136, 8, 3, 3, 'nif', 'RUT', 1, 1, 1, 'A', 0, 1, 0, 1, 0, 0, '', '', '', '', 'valida_rut', '', '', 0, 20, 0, '', '', 0, 0),
(137, 8, 4, 4, 'direccion', 'direccion', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(138, 8, 5, 5, 'codprovincia', 'CIUDAD', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(139, 8, 6, 6, 'localidad', 'COMUNA', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(140, 8, 7, 7, 'codentidad', 'Banco', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'entidades', 'codentidad', 'nombreentidad', '', '', '', 0, 40, 0, '', '', 0, 0),
(141, 8, 8, 8, 'cuentabancaria', 'cuentabancaria', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(142, 8, 9, 9, 'codpostal', 'codpostal', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(143, 8, 10, 10, 'telefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(144, 8, 11, 11, 'movil', 'movil', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(145, 8, 12, 12, 'email', 'email', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(146, 8, 13, 13, 'web', 'web', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(147, 8, 14, 14, 'giro', 'giro', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 60, 0, '', '', 0, 0),
(148, 8, 15, 15, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(149, 8, 16, 16, 'codmoneda', 'codmoneda', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'monedas', 'codmoneda', 'nombremoneda', '', '', '', 0, 2, 0, '', '', 0, 0),
(150, 8, 17, 17, 'swiftentidad', 'swiftentidad', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 15, 0, '', '', 0, 0),
(151, 8, 18, 18, 'codintermediario', 'codintermediario', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(152, 8, 19, 19, 'swiftintermediario', 'swiftintermediario', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 15, 0, '', '', 0, 0),
(153, 8, 20, 20, 'codpais', 'PAIS', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'paises', 'codpais', 'nombrepais', '', '', '', 0, 2, 0, '', '', 0, 0),
(154, 8, 21, 21, 'notasp', 'notasp', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 200, 0, '', '', 0, 0),
(155, 8, 22, 22, 'contactop', 'contacto proveedor', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 40, 0, '', '', 0, 0),
(156, 9, 1, 1, 'codvendedor', 'CODIGO', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(157, 9, 2, 2, 'nombre', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 1, 0, 2, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(158, 9, 3, 3, 'nif', 'RUT', 1, 1, 1, 'A', 0, 1, 0, 0, 0, 0, '', '', '', '', 'valida_rut', '', '', 0, 20, 0, '', '', 0, 0),
(159, 9, 4, 4, 'direccion', 'direccion', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(160, 9, 5, 5, 'codprovincia', 'codprovincia', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(161, 9, 6, 6, 'localidad', 'localidad', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(162, 9, 7, 7, 'codpostal', 'codpostal', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(163, 9, 8, 8, 'telefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 14, 0, '', '', 0, 0),
(164, 9, 9, 9, 'movil', 'movil', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 14, 0, '', '', 0, 0),
(165, 9, 10, 10, 'email', 'email', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(166, 9, 11, 11, 'comision', 'comision', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 10, 0, '', '', 0, 0),
(167, 9, 12, 12, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(168, 9, 13, 13, 'userj', 'userj', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 10, 0, '', '', 0, 0),
(195, 11, 2, 2, 'nombretarifa', 'NOMBRE TARIFA', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(194, 11, 1, 1, 'codtarifa', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(196, 11, 3, 3, 'tarifa', 'TARIFA', 1, 1, 1, 'N', 0, 1, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(197, 11, 4, 4, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(198, 12, 1, 1, 'codimpuesto', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(199, 12, 2, 2, 'nombre', 'NOMBRE IMPUESTO', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(200, 12, 3, 3, 'valor', 'IMPUESTO', 1, 1, 1, 'N', 0, 1, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(201, 12, 4, 4, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(202, 13, 1, 1, 'codubicacion', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(203, 13, 2, 2, 'nombre', 'NOMBRE BODEGA', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(204, 13, 3, 3, 'borrado', 'IMPUESTO', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(205, 14, 1, 1, 'codembalaje', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(206, 14, 2, 2, 'nombre', 'NOMBRE EMBALAJE', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(207, 14, 3, 3, 'borrado', 'borrado', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(208, 15, 1, 1, 'codmoneda', 'CODIGO', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(209, 15, 2, 2, 'codpais', 'PAIS', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, 'TABLA', 'paises', 'codpais', 'nombrepais', '2', '', '', 0, 3, 0, '', '', 0, 0),
(210, 15, 3, 3, 'pais', 'NOMBRE PAIS', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(211, 15, 4, 4, 'nombremoneda', 'nombremoneda', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(212, 15, 5, 5, 'cambio', 'cambio', 1, 0, 1, 'N', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(213, 15, 6, 6, 'fechacambio', 'fechacambio', 1, 0, 1, 'D', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(214, 15, 7, 7, 'simbolo', 'simbolo', 1, 0, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 10, 0, '', '', 0, 0),
(215, 15, 8, 8, 'estado', 'estado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(216, 15, 9, 9, 'borrado', 'borrado', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(217, 16, 1, 1, 'codcategoria', 'CODIGO', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(218, 16, 2, 2, 'nombrecategoria', 'NOMBRE ', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 1, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(219, 16, 3, 3, 'borrado', 'borrado', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(220, 17, 1, 1, 'id', 'CODIGO', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(221, 17, 2, 2, 'id_tabla', 'NOMBRE ', 1, 1, 1, 'N', 0, 1, 1, 1, 1, 1, 'TABLA', 'mantenedor', 'id', 'tabla', '', '', '', 0, 0, 0, '', '', 0, 0),
(222, 17, 3, 3, 'id_campo', 'id_campo', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(223, 17, 4, 4, 'orden', 'orden', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(224, 17, 5, 5, 'nombre_campo', 'nombre_campo', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(225, 17, 6, 6, 'titulo', 'titulo', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(226, 17, 7, 7, 'editar', 'editar', 1, 0, 1, 'N', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(227, 17, 8, 8, 'busqueda', 'busqueda', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(228, 17, 9, 9, 'listar', 'listar', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(229, 17, 10, 10, 'tipo', 'tipo', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(230, 17, 11, 11, 'indice', 'indice', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(231, 17, 12, 12, 'obligatorio', 'obligatorio', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(232, 17, 13, 13, 'modificable', 'modificable', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(233, 17, 14, 14, 'repetido', 'repetido', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(234, 17, 15, 15, 'repetido_modificar', 'repetido_modificar', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(235, 17, 16, 16, 'ordenadopor', 'ordenadopor', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(236, 17, 17, 17, 'origen', 'origen', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(237, 17, 18, 18, 'nombre_tabla', 'nombre_tabla', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(238, 17, 19, 19, 'campo_id', 'campo_id', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(239, 17, 20, 20, 'campo_descripcion', 'campo_descripcion', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(240, 17, 21, 21, 'validacion', 'validacion', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(754, 20, 7, 7, 'dircodpostal', 'FORMAPAGO', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(753, 20, 6, 6, 'dirlocalidad', 'LOCALIDAD', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(755, 20, 8, 8, 'dirtelefono', 'TELEFONO', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(757, 20, 10, 10, 'diremail', 'MAIL', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(756, 20, 9, 9, 'dirmovil', 'CELULAR', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(758, 20, 11, 11, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(759, 20, 12, 12, 'codvendedorc', 'Vendedor', 0, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'vendedores', 'codvendedor', 'nombre', '', '', '', 0, 0, 0, '', '', 0, 0),
(760, 20, 13, 13, 'coddircliente', 'coddircliente', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(252, 19, 24, 7, 'dctoc', 'DCTO', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(253, 19, 23, 8, 'codtarifa', 'TARIFA', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'tarifas', 'codtarifa', 'nombretarifa', '2', '', '', 0, 2, 0, '', '', 0, 0),
(254, 19, 21, 21, 'girocliente', 'girocliente', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(255, 19, 22, 22, 'notas', 'notas', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(256, 19, 18, 6, 'contacto', 'contacto', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(257, 19, 19, 19, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(258, 19, 20, 4, 'codpais', 'PAIS', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'paises', 'codpais', 'nombrepais', '2', '', '', 0, 2, 0, '', '', 0, 0),
(259, 19, 17, 3, 'codcategoria', 'CATEGORIA', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'categorias', 'codcategoria', 'nombrecategoria', '2', '', '', 0, 3, 0, '', '', 0, 0),
(260, 19, 16, 16, 'codtransporte', 'TRANSPORTE', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, 'TABLA', 'transporte', 'codtransporte', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(261, 19, 15, 15, 'codvendedor', 'VENDEDOR', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, 'TABLA', 'vendedores', 'codvendedor', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(262, 19, 12, 12, 'movil', 'movil', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(263, 19, 13, 13, 'email', 'email', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(264, 19, 14, 14, 'web', 'web', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(265, 19, 11, 5, 'telefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(266, 19, 4, 4, 'direccion', 'direccion', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(267, 19, 5, 5, 'codprovincia', 'codprovincia', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(268, 19, 6, 6, 'localidad', 'localidad', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '~INGRESADA~CON_GUIA~', '2', '~1~2~', '', '', '', 0, 35, 0, '', '', 0, 0),
(269, 19, 7, 7, 'codformapago', 'FORMAPAGO', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'formapago', 'codformapago', 'nombrefp', '', '', '', 0, 2, 0, '', '', 0, 0),
(270, 19, 8, 8, 'codentidad', 'Banco', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'entidades', 'codentidad', 'nombreentidad', '', '', '', 0, 2, 0, '', '', 0, 0),
(271, 19, 9, 9, 'cuentabancaria', 'cuentabancaria', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(272, 19, 10, 10, 'codpostal', 'codpostal', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(273, 19, 3, 2, 'nif', 'RUT', 1, 1, 1, 'A', 0, 0, 1, 1, 1, 0, '', '', '', '', 'valida_rut', '', '', 0, 20, 0, '', '', 0, 0),
(274, 19, 2, 3, 'nombre', 'NOMBRE', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 1, '', 'proveedores', 'codproveedor', 'nombre', '', '', '', 0, 45, 0, '', '', 0, 0),
(275, 19, 1, 1, 'codcliente', 'CODIGO', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(752, 20, 5, 5, 'dircodprovincia', 'PROVINCIA', 1, 0, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(751, 20, 4, 4, 'dircodpais', 'PAIS', 1, 0, 1, 'N', 0, 1, 1, 0, 0, 0, 'TABLA', 'paises', 'codpais', 'nombrepais', '', '', '', 0, 0, 0, '', '', 0, 0),
(750, 20, 3, 3, 'direccion', 'direccion ', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(748, 20, 1, 1, 'coddireccion', 'CODIGO', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(749, 20, 2, 2, 'codcliente', 'CLIENTE', 1, 1, 1, 'N', 0, 1, 1, 0, 0, 1, 'TABLA', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 0, 0, '', '', 0, 0),
(761, 5, 7, 3, 'carga', 'carga', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 0, 0, '', '', 0, 0),
(762, 21, 1, 1, 'codarticulo', 'CODIGO', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(763, 21, 2, 4, 'codfamilia', 'familia', 1, 1, 1, 'N', 0, 1, 1, 0, 0, 0, 'TABLA', 'familias', 'codfamilia', 'nombre', '', '', '', 0, 0, 0, '', '', 0, 0),
(764, 21, 3, 5, 'codsubfamilia', 'subfamilia', 1, 0, 0, 'N', 0, 1, 1, 0, 0, 0, 'TABLA', 'subfamilias', 'codsubfamilia', 'nombre', '', '', '', 0, 0, 0, '', '', 0, 0),
(765, 21, 4, 2, 'referencia', 'CODIGO', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(766, 21, 5, 3, 'descripcion', 'DESCRIPCION', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(767, 21, 6, 6, 'impuesto', 'impuesto', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(768, 21, 7, 7, 'codproveedor1', 'PROVEEDOR1', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'proveedores', 'codproveedor', 'nombre', '', '', '', 1, 0, 0, '', '', 0, 0),
(769, 21, 8, 8, 'codproveedor2', 'PROVEEDOR2', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'proveedores', 'codproveedor', 'nombre', '', '', '', 0, 0, 0, '', '', 0, 0),
(770, 21, 9, 9, 'descripcion_corta', 'descripcion', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(771, 21, 10, 10, 'codubicacion', 'ubicación', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(772, 21, 11, 6, 'stock', 'stock', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(773, 21, 12, 12, 'stock_minimo', 'stock_minimo', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(774, 21, 13, 13, 'aviso_minimo', 'aviso_minimo', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(775, 21, 14, 14, 'datos_producto', 'datos_producto', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(776, 21, 15, 15, 'fecha_alta', 'fecha de alta', 1, 0, 0, 'D', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(777, 21, 16, 16, 'codembalaje', 'embalaje', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(778, 21, 17, 3, 'unidades_caja', 'unidades_caja', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(779, 21, 18, 6, 'precio_ticket', 'precio_ticket', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(780, 21, 19, 19, 'modificar_ticket', 'modificar_ticket', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(781, 21, 20, 4, 'observaciones', 'observaciones', 1, 0, 0, 'M', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(782, 21, 21, 21, 'precio_compra', 'precio_compra', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(783, 21, 22, 22, 'precio_almacen', 'precio_almacen', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(784, 21, 23, 5, 'precio_tienda', 'precio_tienda', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(785, 21, 24, 7, 'precio_pvp', 'precio', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(786, 21, 25, 8, 'precio_iva', 'precio_iva', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(787, 21, 26, 9, 'codigobarras', 'codigobarras', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(788, 21, 27, 10, 'imagen', 'imagen', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(789, 21, 28, 11, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(790, 21, 29, 12, 'codmonedaa', 'codmonedaa', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(791, 21, 30, 13, 'xllegar', 'xllegar', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(792, 21, 31, 14, 'fechallegada', 'fechallegada', 1, 0, 0, 'D', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(793, 21, 32, 15, 'fechacompra', 'fechacompra', 1, 0, 0, 'D', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(794, 21, 33, 16, 'precio_cataiva', 'precio_cataiva', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(795, 21, 34, 17, 'precio_catalogo', 'precio_catalogo', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(796, 21, 35, 18, 'subfamilia3', 'subfamilia3', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 0, 0, '', '', 0, 0),
(797, 21, 36, 6, 'STOCK', 'STOCK', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, 'FUNCION', 'funciones_de_campos', 'codarticulo', 'saca_stock', '', '', '', 0, 0, 0, '', '', 0, 0),
(845, 22, 12, 12, 'predeterminado', 'Habilitado', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, '', 'T', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(844, 22, 11, 11, 'alto_icono', 'Alto Icono', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(841, 22, 8, 8, 'tamano_letra_boton', 'Letra Boton', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(843, 22, 10, 10, 'ancho_icono', 'Ancho Icono', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(842, 22, 9, 9, 'tamano_letra_tabla', 'Letra Tabla', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(840, 22, 7, 7, 'alto_boton', 'Alto Boton', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(838, 22, 5, 5, 'tamano_letra_boton_n', 'Letra B Numeros', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(839, 22, 6, 6, 'ancho_boton', 'Ancho Boton', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(837, 22, 4, 4, 'alto_boton_n', 'Alto Boton Numeros', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(836, 22, 3, 3, 'ancho_boton_n', 'Ancho Boton Numeros', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(834, 22, 1, 1, 'id', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(835, 22, 2, 2, 'nombre', 'Dispositivo', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(846, 23, 3, 3, 'descripcion', 'Descripcion', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(847, 23, 2, 2, 'nombre', 'Parametro', 1, 1, 1, 'A', 0, 1, 1, 1, 1, 0, '', '', '', '', '', '', '', 0, 30, 0, '', '', 0, 0),
(848, 23, 1, 1, 'id_parametro', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(849, 23, 4, 4, 'estado', 'Estado', 1, 0, 1, 'B', 0, 0, 1, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~1~0~', '', '', '', 0, 30, 0, '', '', 0, 0),
(850, 23, 5, 4, 'valor', 'valor', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 500, 500),
(851, 23, 6, 1, 'tipo', 'TIPO PARAMETRO', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 2, '', '', '', '', '', '', '', 0, 30, 0, '', '', 0, 0),
(880, 24, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(879, 24, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(878, 24, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(877, 24, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(876, 24, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(875, 24, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(874, 24, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(873, 24, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '', '', '', 0, 5, 0, '', '', 0, 0),
(872, 24, 5, 4, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(871, 24, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(870, 24, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(869, 24, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(868, 24, 1, 1, 'coddoc', 'Folio', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(881, 24, 14, 2, 'numdocimpreso', 'Guia', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(882, 24, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(883, 24, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(884, 25, 1, 1, 'coddoc', 'Folio', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(885, 25, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(886, 25, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(887, 25, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(888, 25, 5, 4, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(889, 25, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '2', '', '', 0, 5, 0, '', '', 0, 0),
(890, 25, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(891, 25, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(892, 25, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(893, 25, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(894, 25, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(895, 25, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(896, 25, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(897, 25, 14, 2, 'numdocimpreso', 'NotaC', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(898, 25, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(899, 25, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(900, 26, 1, 1, 'id', 'Id', 1, 1, 1, 'N', 1, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(901, 26, 2, 5, 'ubicacion', 'Bodega', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'ubicaciones', 'codubicacion', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(902, 26, 3, 6, 'usuario', 'Usuario', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 1, 'TABLA', 'jos_users', 'id', 'name', '', '', '', 0, 5, 0, '', '', 0, 0),
(1122, 28, 12, 99, 'codvendedorc', 'vendedor', 0, 0, 0, 'B', 0, 0, 1, 0, 0, 0, 'TABLA', 'vendedores', 'codvendedor', 'nombre', '2', '', '', 0, 2, 0, '', '', 0, 0),
(1123, 28, 13, 99, 'coddircliente', 'coddircliente', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 15, 0, '', '', 0, 0),
(1174, 27, 25, 99, 'userj', 'userj', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(1121, 28, 11, 99, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1120, 28, 10, 6, 'diremail', 'mail', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(1119, 28, 9, 5, 'dirmovil', 'celular', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(1118, 28, 8, 4, 'dirtelefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(1117, 28, 7, 99, 'dircodpostal', 'codpostal', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 15, 0, '', '', 0, 0),
(1116, 28, 6, 99, 'dirlocalidad', 'comuna', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1114, 28, 4, 99, 'dircodpais', 'Pais', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'paises', 'codpais', 'nombrepais', '2', '', '', 0, 2, 0, '', '', 0, 0),
(1115, 28, 5, 3, 'dircodprovincia', 'Ciudad', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1173, 27, 24, 99, 'codtarifa', 'Tarifa', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'tarifas', 'codtarifa', 'nombretarifa', '', '', '', 0, 2, 0, '', '', 0, 0),
(1112, 28, 2, 1, 'codcliente', 'Cliente', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'clientes', 'codcliente', 'nombre', '2', '', '', 0, 2, 0, '', '', 0, 0),
(1171, 27, 22, 99, 'notas', 'notas', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(1170, 27, 21, 99, 'girocliente', 'Giro', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(1176, 29, 1, 99, 'id', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1169, 27, 20, 5, 'codpais', 'Pais', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'paises', 'codpais', 'nombrepais', '', '', '', 0, 2, 0, '', '', 0, 0),
(1167, 27, 18, 7, 'contacto', 'contacto', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1168, 27, 19, 99, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1166, 27, 17, 4, 'codcategoria', 'Categoria', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'categorias', 'codcategoria', 'nombrecategoria', '', '', '', 0, 3, 0, '', '', 0, 0),
(1165, 27, 16, 99, 'codtransporte', 'Transporte', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'transporte', 'codtransporte', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1160, 27, 11, 6, 'telefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(1161, 27, 12, 99, 'movil', 'celular', 1, 0, 0, 'B', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(1162, 27, 13, 99, 'email', 'email', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(1163, 27, 14, 99, 'web', 'web', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1164, 27, 15, 99, 'codvendedor', 'Vendedor', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'vendedores', 'codvendedor', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1113, 28, 3, 2, 'direccion', 'Direccion', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1172, 27, 23, 8, 'dctoc', 'descuento', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(1159, 27, 10, 99, 'codpostal', 'codpostal', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1158, 27, 9, 99, 'cuentabancaria', 'ctabanco', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(1157, 27, 8, 99, 'codentidad', 'Banco', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, 'TABLA', 'entidades', 'codentidad', 'nombreentidad', '', '', '', 0, 2, 0, '', '', 0, 0),
(1156, 27, 7, 99, 'codformapago', 'formapago', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(1154, 27, 5, 99, 'codprovincia', 'provincia', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(1155, 27, 6, 99, 'localidad', 'comuna', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 35, 0, '', '', 0, 0),
(1153, 27, 4, 99, 'direccion', 'Direccion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1152, 27, 3, 3, 'nif', 'RUT', 1, 1, 1, 'A', 0, 1, 1, 1, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1111, 28, 1, 99, 'coddireccion', 'codigo', 0, 0, 0, 'N', 1, 0, 0, 1, 0, 0, '', '', '', '', '', '', '', 0, 2, 0, '', '', 0, 0),
(1151, 27, 2, 2, 'nombre', 'Nombre', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1150, 27, 1, 1, 'codcliente', 'codigo', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1175, 27, 26, 99, 'saldo', 'saldo', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1177, 29, 2, 1, 'referencia', 'CodProducto', 1, 1, 1, 'A', 0, 1, 0, 1, 0, 1, '', '', '', '', '', '', '', 0, 10, 0, '', '', 0, 0),
(1178, 29, 3, 2, 'descripcion', 'Descripcion', 1, 1, 1, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 10, 0, '', '', 0, 0),
(1179, 29, 4, 3, 'codubicacion', 'Bodega', 1, 1, 1, 'A', 0, 1, 1, 1, 0, 0, 'TABLA', 'ubicaciones', 'codubicacion', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(1180, 29, 5, 4, 'cantidad', 'Cantidad', 1, 0, 1, 'N', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1301, 31, 16, 99, 'cuotas', 'Transporte', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1300, 30, 15, 7, 'estado', 'estado', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, 'LISTA', '~POR COBRAR~PAGADO~', '2', '~0~1~', '', '', '', 0, 1, 0, '', '', 0, 0),
(1299, 30, 14, 6, 'codfactura', 'factura', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1297, 30, 12, 99, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1298, 30, 13, 5, 'banco', 'banco', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1296, 30, 11, 99, 'comisiontotal', 'comisiontotal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1295, 30, 10, 99, 'comision', 'comision', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1293, 30, 8, 99, 'nombrebeneficiario', 'nombrebeneficiario', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1294, 30, 9, 4, 'monto', 'monto', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1292, 30, 7, 99, 'codbeneficiario', 'codbeneficiario', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1291, 30, 6, 3, 'numdoc', 'serie', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1289, 30, 4, 99, 'Hora', 'Hora', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1290, 30, 5, 99, 'tipopago', 'tipopago', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1288, 30, 3, 1, 'fecha', 'Fecha Deposito', 1, 1, 1, 'D', 0, 0, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1286, 30, 1, 99, 'id', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1287, 30, 2, 2, 'nombre', 'Cliente', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1302, 31, 15, 99, 'observacion', 'estado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(1303, 31, 13, 99, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1304, 31, 14, 2, 'numfacturaimpresa', 'Factura', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1305, 31, 11, 99, 'codtransportef', 'lastvisitdate', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1306, 31, 12, 99, 'codformapagof', 'activation', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1307, 31, 10, 99, 'borrado', 'registerDate', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1308, 31, 9, 99, 'fechavencimiento', 'gid', 0, 0, 0, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1309, 31, 8, 4, 'totalfactura', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1310, 31, 7, 6, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_facturas', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(1311, 31, 6, 99, 'codvendedor', 'tipousuario', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1312, 31, 5, 99, 'coddir', 'clave', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1313, 31, 4, 3, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(1314, 31, 3, 99, 'iva', 'Username', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1315, 31, 2, 5, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1316, 31, 1, 1, 'codfactura', 'Folio', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1317, 31, 17, 1, 'boleta', 'Boleta', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1318, 32, 1, 1, 'codlocal', 'codlocal', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(1319, 32, 2, 2, 'nombre', 'Nombre', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 60, 0, '', '', 0, 0),
(1320, 32, 3, 3, 'direccion', 'Direccion', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1321, 32, 4, 4, 'fono', 'Fono', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 40, 0, '', '', 0, 0),
(1322, 32, 5, 99, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1323, 33, 1, 1, 'id', 'id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1324, 33, 2, 2, 'local', 'Local', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(1325, 33, 3, 3, 'usuario', 'Usuario', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, 'TABLA', 'jos_users', 'id', 'name', '', '', '', 0, 5, 0, '', '', 0, 0),
(1493, 34, 14, 3, 'grupo_id', 'Perfil', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'grupo_usuarios', 'id', 'grupo', '', '', '', 0, 5, 0, '', '', 0, 0),
(1494, 31, 18, 0, 'local', 'local', 0, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1492, 34, 13, 99, 'params', 'params', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1490, 34, 11, 8, 'lastvisitDate', 'Ultima Visita', 1, 0, 1, 'O', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1491, 34, 12, 99, 'activation', 'activation', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1489, 34, 10, 7, 'registerDate', 'Fecha Registro', 1, 0, 1, 'O', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1488, 34, 9, 99, 'gid', 'gid', 1, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(1485, 34, 6, 6, 'usertype', 'Tipo Usuario', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 25, 0, '', '', 0, 0),
(1487, 34, 8, 99, 'sendEmail', 'sendemail', 1, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1486, 34, 7, 9, 'block', 'Estado', 1, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'LISTA', '~HABILITADO~DESHABILITADO~', '2', '~0~1~', '', '', '', 0, 4, 0, '', '', 0, 0),
(1484, 34, 5, 99, 'password', 'clave', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1482, 34, 3, 4, 'username', 'Username', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 150, 0, '', '', 0, 0),
(1483, 34, 4, 5, 'email', 'email', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1481, 34, 2, 2, 'name', 'Nombre', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 255, 0, '', '', 0, 0),
(1480, 34, 1, 1, 'id', 'id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1495, 25, 17, 0, 'local', 'local', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1496, 24, 17, 0, 'local', 'local', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1497, 35, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1498, 35, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1499, 35, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1500, 35, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1501, 35, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1502, 35, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1503, 35, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(1504, 35, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '', '', '', 0, 5, 0, '', '', 0, 0),
(1505, 35, 5, 4, 'codcliente', 'Proveedor', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'proveedores', 'codproveedor', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1506, 35, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1507, 35, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1508, 35, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1509, 35, 1, 1, 'coddoc', 'Folio', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1510, 35, 14, 2, 'numdocimpreso', 'Factura', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1511, 35, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(1512, 35, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1513, 35, 17, 0, 'local', 'local', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1514, 36, 13, 14, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1515, 36, 12, 13, 'codformapago', 'Habilitado', 0, 0, 0, 'B', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0);
INSERT INTO `man_campos` (`id`, `id_tabla`, `id_campo`, `orden`, `nombre_campo`, `titulo`, `editar`, `busqueda`, `listar`, `tipo`, `indice`, `obligatorio`, `modificable`, `repetido`, `repetido_modificar`, `ordenadopor`, `origen`, `nombre_tabla`, `campo_id`, `campo_descripcion`, `validacion`, `hijo`, `padre`, `puntero`, `largo`, `linkk`, `tipo_link`, `dato_link`, `ancho_link`, `alto_link`) VALUES
(1516, 36, 11, 12, 'codtransporte', 'Alto Icono', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1517, 36, 10, 11, 'codvendedor', 'marca', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1518, 36, 9, 10, 'borrado', 'descripcion', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1519, 36, 8, 5, 'totaldoc', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1520, 36, 7, 7, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_guias', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(1521, 36, 6, 4, 'coddir', 'Direccion', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'direcciones', 'coddireccion', 'direccion', '', '', '', 0, 5, 0, '', '', 0, 0),
(1522, 36, 5, 4, 'codcliente', 'Proveedor', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'proveedores', 'codproveedor', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1523, 36, 4, 9, 'iva', 'fecha entrega op', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1524, 36, 3, 3, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1525, 36, 2, 8, 'codfactura', 'fecha creacion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1526, 36, 1, 1, 'coddoc', 'Folio', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1527, 36, 14, 2, 'numdocimpreso', 'Guia', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1528, 36, 15, 15, 'observacion', 'observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(1529, 36, 16, 16, 'tipodoc', 'tipodoc', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1530, 36, 17, 0, 'local', 'local', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1531, 37, 16, 99, 'cuotas', 'Transporte', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1532, 37, 15, 99, 'observacion', 'estado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 250, 0, '', '', 0, 0),
(1533, 37, 13, 99, 'descuentototal', 'descuentototal', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1534, 37, 14, 2, 'numfacturaimpresa', 'Factura', 0, 1, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1535, 37, 11, 99, 'codtransportef', 'lastvisitdate', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1536, 37, 12, 99, 'codformapagof', 'activation', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1537, 37, 10, 99, 'borrado', 'registerDate', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1538, 37, 9, 99, 'fechavencimiento', 'gid', 0, 0, 0, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1539, 37, 8, 5, 'totalfactura', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1540, 37, 7, 99, 'estado', 'Estado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'estado_facturas', 'id', 'descripcion', '', '', '', 0, 1, 0, '', '', 0, 0),
(1541, 37, 6, 99, 'codvendedor', 'tipousuario', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1542, 37, 5, 4, 'codcliente', 'rut', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, 'TABLA', 'clientes', 'codcliente', 'nif', '', '', '', 0, 5, 0, '', '', 0, 0),
(1543, 37, 4, 3, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1544, 37, 3, 99, 'iva', 'Username', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1545, 37, 2, 1, 'fecha', 'dia', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1546, 37, 1, 99, 'codfactura', 'Folio', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1547, 37, 17, 99, 'boleta', 'Boleta', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1548, 37, 18, 0, 'local', 'local', 0, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1557, 38, 3, 4, 'estado', 'estado', 1, 1, 1, 'B', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1556, 38, 2, 2, 'impresora', 'Impresora', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1555, 38, 1, 1, 'id', 'id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 3, 0, '', '', 0, 0),
(1558, 38, 4, 3, 'puerto', 'puerto', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 40, 0, '', '', 0, 0),
(1559, 30, 16, 0, 'local', 'Local', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1560, 2, 23, 0, 'imagen', 'Foto', 0, 0, 1, 'I', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 10, 0, '', '', 60, 50),
(1561, 39, 1, 1, 'codcliente', 'codigo', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1562, 39, 2, 2, 'nombrec', 'nombre', 1, 1, 1, 'A', 0, 1, 1, 0, 0, 1, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1563, 39, 3, 3, 'rut', 'rut', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1564, 39, 4, 4, 'direccion', 'direccion', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1565, 39, 5, 5, 'ciudad', 'ciudad', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1566, 39, 6, 6, 'comuna', 'comuna', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1567, 39, 7, 7, 'telefono', 'telefono', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1568, 39, 8, 8, 'celular', 'celular', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1569, 39, 9, 9, 'mail', 'mail', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1570, 39, 10, 10, 'web', 'web', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1571, 39, 11, 11, 'pais', 'pais', 1, 0, 0, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1572, 39, 12, 12, 'girocliente', 'girocliente', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1573, 39, 13, 13, 'teamviewer', 'teamviewer', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1574, 39, 14, 14, 'clave_teamv', 'clave_teamv', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1575, 39, 15, 15, 'url_fm', 'url_fm', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1576, 39, 16, 16, 'usuario_dyndns', 'usuario_dyndns', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1577, 39, 17, 17, 'clave_dyndns', 'clave_dyndns', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1578, 39, 18, 18, 'router', 'router', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 100, 0, '', '', 0, 0),
(1696, 40, 16, 0, 'local', 'Local', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'locales', 'codlocal', 'nombre', '2', '', '', 0, 5, 0, '', '', 0, 0),
(1695, 40, 15, 99, 'observacion', 'Observacion', 0, 0, 0, 'M', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(1694, 40, 14, 99, 'numfacturaimpresa', 'Factura', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1693, 40, 13, 99, 'descuentototal', 'descuento', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1692, 40, 12, 99, 'codformapagof', 'FormaPago', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1691, 40, 11, 99, 'codtransportef', 'codtransporte', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1690, 40, 10, 99, 'borrado', 'borrado', 0, 0, 0, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1689, 40, 9, 99, 'fechavencimiento', 'Fecha', 0, 0, 0, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1688, 40, 8, 5, 'totalfactura', 'Total', 0, 0, 1, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1687, 40, 7, 6, 'estado', 'Estado', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'LISTA', '~Ingresado~Facturado~Anulado~Impreso~Carga~', '5', '~1~2~3~4~5~', '', '', '', 0, 1, 0, '', '', 0, 0),
(1686, 40, 6, 4, 'codvendedor', 'Vendedor', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'TABLA', 'jos_users', 'id', 'name', '', '', '', 0, 5, 0, '', '', 0, 0),
(1683, 40, 3, 99, 'iva', 'IVA', 0, 0, 0, 'O', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 4, 0, '', '', 0, 0),
(1684, 40, 4, 3, 'codcliente', 'Cliente', 0, 1, 1, 'A', 0, 0, 0, 0, 0, 0, 'JOIN', 'clientes', 'codcliente', 'nombre', '', '', '', 0, 5, 0, '', '', 0, 0),
(1685, 40, 5, 99, 'coddir', 'Direccion', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1681, 40, 1, 1, 'codpedido', 'Pedido', 0, 1, 1, 'N', 1, 0, 0, 0, 0, 2, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1682, 40, 2, 2, 'fecha', 'Fecha', 0, 1, 1, 'D', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 12, 0, '', '', 0, 0),
(1697, 40, 17, 99, 'impresora', 'Impresora', 0, 0, 0, 'N', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1698, 29, 0, 5, 'codpro', 'Proveedor', 0, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'proveedores', 'codproveedor', 'nombre', '2', '', '', 0, 0, 0, '', '', 0, 0),
(1699, 29, 0, 99, 'nompro', 'Proveedor', 0, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 45, 0, '', '', 0, 0),
(1700, 41, 1, 1, 'id', 'Id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1701, 41, 2, 2, 'tabla', 'Tabla', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1702, 41, 3, 3, 'based', 'Base de Datos', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1709, 42, 3, 3, 'based', 'Base de Datos', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 20, 0, '', '', 0, 0),
(1708, 42, 2, 2, 'tabla', 'Tabla', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1707, 42, 1, 1, 'id', 'Id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1710, 42, 4, 5, 'estado', 'Estado', 1, 1, 1, 'B', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1711, 43, 1, 1, 'id', 'Id', 0, 0, 1, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1712, 43, 2, 3, 'orden', 'Orden', 1, 0, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1713, 43, 3, 2, 'tabla', 'Tabla', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1714, 43, 4, 4, 'campo', 'Campo', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1715, 43, 5, 5, 'tipo', 'Tipo', 1, 0, 0, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1716, 43, 6, 7, 'formato', 'Formato', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 60, 0, '', '', 0, 0),
(1717, 43, 7, 6, 'titulo', 'Titulo', 1, 0, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 50, 0, '', '', 0, 0),
(1718, 42, 8, 3, 'descripcion', 'Descripcion', 1, 0, 1, 'T', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 60, 0, '', '', 0, 0),
(1719, 42, 9, 4, 'formato', 'Formato de Salida', 1, 1, 1, 'T', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 30, 0, '', '', 0, 0),
(1731, 44, 4, 4, 'estado', 'estado', 1, 1, 1, 'B', 0, 0, 1, 0, 0, 0, '', 'T', '', '', '', '', '', 0, 1, 0, '', '', 0, 0),
(1730, 44, 3, 3, 'descripcion', 'nombre', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(1729, 44, 2, 2, 'idioma', 'codigo', 1, 1, 1, 'N', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 5, 0, '', '', 0, 0),
(1728, 44, 1, 1, 'id', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1761, 45, 5, 5, 'texto', 'texto', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(1757, 45, 1, 1, 'id', 'id', 0, 0, 0, 'N', 1, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 11, 0, '', '', 0, 0),
(1760, 45, 4, 4, 'alias', 'alias', 1, 1, 1, 'A', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', 0, 80, 0, '', '', 0, 0),
(1759, 45, 3, 2, 'menu', 'menu', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'jos_menu_types', 'menutype', 'title', '', '', '', 0, 80, 0, '', '', 0, 0),
(1758, 45, 2, 3, 'cod_idioma', 'Idioma', 1, 1, 1, 'A', 0, 0, 1, 0, 0, 0, 'TABLA', 'idioma', 'idioma', 'descripcion', '', '', '', 0, 5, 0, '', '', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `man_procesos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `man_procesos` (
  `id` int(10) NOT NULL auto_increment,
  `id_tabla` int(10) NOT NULL,
  `tipo` int(2) NOT NULL default '0',
  `nombre` varchar(50) NOT NULL,
  `script` varchar(40) NOT NULL,
  `ejecuta_script` varchar(10) NOT NULL,
  `ancho` int(2) NOT NULL default '50',
  `alto` int(2) NOT NULL default '50',
  `habilitado` int(1) NOT NULL default '1',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='man_procesos' AUTO_INCREMENT=2 ;

--
-- Volcar la base de datos para la tabla `man_procesos`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monedas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `monedas` (
  `codmoneda` int(3) NOT NULL auto_increment,
  `codpais` int(3) NOT NULL,
  `pais` varchar(50) NOT NULL,
  `nombremoneda` varchar(50) NOT NULL,
  `cambio` float NOT NULL,
  `fechacambio` date NOT NULL,
  `simbolo` varchar(10) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codmoneda`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=16 ;

--
-- Volcar la base de datos para la tabla `monedas`
--

INSERT INTO `monedas` (`codmoneda`, `codpais`, `pais`, `nombremoneda`, `cambio`, `fechacambio`, `simbolo`, `estado`, `borrado`) VALUES
(3, 280, 'EEUU', 'DOLAR', 1, '2009-06-27', 'US$', '0', '0'),
(7, 1, '', 'PESO CHILENO a', 456, '2009-06-27', '$', '0', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `multiplos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred` (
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Notas de credito' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `ncred`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_linea`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_linea` (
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

--
-- Volcar la base de datos para la tabla `ncred_linea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_lineatmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_lineatmp` (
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

--
-- Volcar la base de datos para la tabla `ncred_lineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_lineatmp_prov`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_lineatmp_prov` (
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

--
-- Volcar la base de datos para la tabla `ncred_lineatmp_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_linea_prov`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_linea_prov` (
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

--
-- Volcar la base de datos para la tabla `ncred_linea_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_prov`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_prov` (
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Notas de credito' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `ncred_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_tmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_tmp` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de notas de credito para controlar acceso simultane' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `ncred_tmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ncred_tmp_prov`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ncred_tmp_prov` (
  `coddoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`coddoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='Temporal de notas de credito para controlar acceso simultane' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `ncred_tmp_prov`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nc_factulinea`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `nc_factulinea` (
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
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `nc_factulinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nc_factulineatmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `nc_factulineatmp` (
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
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de linea de facturas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `nc_factulineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nc_facturas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `nc_facturas` (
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
  `tiponc` int(1) NOT NULL,
  `foliodev` int(11) NOT NULL,
  `observacion` text,
  `local` int(5) NOT NULL,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='facturas de ventas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `nc_facturas`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nc_facturastmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `nc_facturastmp` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='temporal de facturas a clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `nc_facturastmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeroboletas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `numeroboletas` (
  `boleta` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`boleta`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=620 ;

--
-- Volcar la base de datos para la tabla `numeroboletas`
--

INSERT INTO `numeroboletas` (`boleta`, `fecha`) VALUES
(619, '2010-10-17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numerofacturas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `numerofacturas` (
  `factura` int(11) NOT NULL auto_increment,
  `fechaimpresion` date NOT NULL,
  `codfolio` int(11) NOT NULL,
  PRIMARY KEY  (`factura`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=460 ;

--
-- Volcar la base de datos para la tabla `numerofacturas`
--

INSERT INTO `numerofacturas` (`factura`, `fechaimpresion`, `codfolio`) VALUES
(451, '0000-00-00', 0),
(452, '2013-01-08', 10),
(453, '2013-01-08', 9),
(454, '2013-01-08', 13),
(455, '2013-01-15', 1),
(456, '2013-01-15', 2),
(457, '2013-03-02', 3),
(458, '2013-03-02', 4),
(459, '2013-03-02', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeroguias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `numeroguias` (
  `guia` int(11) NOT NULL auto_increment,
  `fechaimpresion` date NOT NULL,
  `codfolio` int(11) NOT NULL,
  PRIMARY KEY  (`guia`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

--
-- Volcar la base de datos para la tabla `numeroguias`
--

INSERT INTO `numeroguias` (`guia`, `fechaimpresion`, `codfolio`) VALUES
(6, '0000-00-00', 0),
(7, '2012-10-21', 3),
(8, '2012-11-03', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeronotac`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `numeronotac` (
  `notac` int(11) NOT NULL auto_increment,
  `fechaimpresion` date NOT NULL,
  `codfolio` int(11) NOT NULL,
  PRIMARY KEY  (`notac`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

--
-- Volcar la base de datos para la tabla `numeronotac`
--

INSERT INTO `numeronotac` (`notac`, `fechaimpresion`, `codfolio`) VALUES
(9, '0000-00-00', 0),
(10, '2012-11-11', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oc_albalineap`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `oc_albalineap` (
  `codoc` int(11) NOT NULL default '0',
  `codproveedor` int(5) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `oc_albalineap`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oc_albalineaptmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `oc_albalineaptmp` (
  `codoc` int(11) NOT NULL default '0',
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) default NULL,
  `codigo` varchar(20) default NULL,
  `cantidad` int(11) NOT NULL default '0',
  `precio` int(11) NOT NULL default '0',
  `importe` int(11) NOT NULL default '0',
  `dcto` tinyint(4) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codoc`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `oc_albalineaptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oc_albaranesp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `oc_albaranesp` (
  `codoc` int(11) NOT NULL auto_increment,
  `codproveedor` int(5) NOT NULL default '0',
  `codguia` varchar(20) default NULL,
  `fecha` date NOT NULL default '0000-00-00',
  `iva` tinyint(4) NOT NULL default '0',
  `estado` varchar(1) default '1',
  `totaloc` int(11) NOT NULL default '0',
  `descuentototal` int(5) default NULL,
  `observacion` text,
  `codmoneda` int(3) default NULL,
  `borrado` int(1) NOT NULL default '0',
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `oc_albaranesp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oc_albaranesptmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `oc_albaranesptmp` (
  `codoc` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL default '0000-00-00',
  `observacion` text,
  PRIMARY KEY  (`codoc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Temporal de albaranes de proveedores para controlar acceso s' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `oc_albaranesptmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `pagos` (
  `id` int(11) NOT NULL auto_increment,
  `codfactura` varchar(20) NOT NULL,
  `codproveedor` int(5) NOT NULL,
  `importe` int(11) NOT NULL,
  `codformapago` int(2) NOT NULL,
  `numdocumento` varchar(30) NOT NULL,
  `fechapago` date default '0000-00-00',
  `observaciones` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Pagos de facturas a proveedores' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `pagos`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paises`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `paises` (
  `codpais` int(3) NOT NULL auto_increment,
  `nombrepais` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codpais`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Paises' AUTO_INCREMENT=281 ;

--
-- Volcar la base de datos para la tabla `paises`
--

INSERT INTO `paises` (`codpais`, `nombrepais`, `borrado`) VALUES
(1, 'CHILE', '0'),
(18, 'ARGENTINA', '0'),
(33, 'BOLIVIA', '0'),
(36, 'BRASIL', '0'),
(47, 'CHINA', '0'),
(50, 'COLOMBIA', '0'),
(55, 'COSTA RICA', '0'),
(57, 'CUBA', '0'),
(59, 'DOMINICA', '0'),
(60, 'ECUADOR', '0'),
(62, 'EL SALVADOR', '0'),
(66, 'ESPANA', '0'),
(80, 'GUATEMALA', '0'),
(85, 'HONDURAS', '0'),
(121, 'MEXICO', '0'),
(135, 'PANAMA', '0'),
(137, 'PARAGUAY', '0'),
(138, 'PERU', '0'),
(141, 'PUERTO RICO', '0'),
(147, 'REPUBLICA DOMINICANA', '0'),
(182, 'URUGUAY', '0'),
(185, 'VENEZUELA', '0'),
(280, 'EEUU', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `parametros` (
  `indice` int(1) NOT NULL default '0',
  `usuario` varchar(10) default NULL,
  `clave` varchar(10) default NULL,
  `servidor` varchar(20) default NULL,
  `basedatos` varchar(20) default NULL,
  `numeracionfactura` decimal(10,0) default NULL,
  `setnumfac` decimal(1,0) default NULL,
  `fondofac` text,
  `imagenfac` varchar(30) default NULL,
  `fondoguia` text,
  `imagenguia` varchar(30) default NULL,
  `filasdetallefactura` int(2) default NULL,
  `ivaimp` decimal(2,0) default NULL,
  `ivacompra` decimal(2,0) default NULL,
  `nombremoneda` varchar(20) default NULL,
  `simbolomoneda` varchar(20) default NULL,
  `codigomoneda` varchar(10) default NULL,
  `nomempresa` tinytext,
  `giro` varchar(50) default NULL,
  `fonos` varchar(30) default NULL,
  `direccion` varchar(30) default NULL,
  `comuna` varchar(30) default NULL,
  `ciudadactual` varchar(30) default NULL,
  `numerofiscal` varchar(20) default NULL,
  `resolucionsii` varchar(50) default NULL,
  `rutempresa` varchar(20) default NULL,
  `giro2` varchar(50) default NULL,
  `preciobod` float default NULL,
  `preciomost` float default NULL,
  `cprecios` text NOT NULL,
  `avalrut` text,
  `editprecio` text NOT NULL,
  `editdescuento` text NOT NULL,
  `nombrerut` varchar(15) NOT NULL,
  `clientemostrador` int(2) NOT NULL,
  `layoutfactura` varchar(40) NOT NULL,
  `numeronotac` decimal(10,0) default NULL,
  `inicionumeronc` decimal(1,0) default NULL,
  `layoutnotac` varchar(40) default NULL,
  `numeroguia` decimal(10,0) NOT NULL,
  `inicionumeroguia` decimal(1,0) NOT NULL,
  `layoutguia` varchar(40) NOT NULL,
  `catxmayor` int(11) default NULL,
  `codformapago` int(11) NOT NULL,
  PRIMARY KEY  (`indice`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `parametros`
--

INSERT INTO `parametros` (`indice`, `usuario`, `clave`, `servidor`, `basedatos`, `numeracionfactura`, `setnumfac`, `fondofac`, `imagenfac`, `fondoguia`, `imagenguia`, `filasdetallefactura`, `ivaimp`, `ivacompra`, `nombremoneda`, `simbolomoneda`, `codigomoneda`, `nomempresa`, `giro`, `fonos`, `direccion`, `comuna`, `ciudadactual`, `numerofiscal`, `resolucionsii`, `rutempresa`, `giro2`, `preciobod`, `preciomost`, `cprecios`, `avalrut`, `editprecio`, `editdescuento`, `nombrerut`, `clientemostrador`, `layoutfactura`, `numeronotac`, `inicionumeronc`, `layoutnotac`, `numeroguia`, `inicionumeroguia`, `layoutguia`, `catxmayor`, `codformapago`) VALUES
(1, 'root', 'mp5252', 'localhost', 'test', 44444, 0, 'NO', '', 'NO', '', 16, 19, 10, 'Pesos Chilenos', '$', '', 'FactureMas Ltda.', 'Desarrollo de Sistemas', '234 567 29', 'Santiago 123', 'Santiago', 'Santiago', '1234567', '', '2-7', '', 5, 10, 'NO', 'SI', 'SI', 'SI', 'RUT', 1, 'default_factura_venta', 0, 0, 'default_nota_credito', 3, 0, 'default_guia_despacho', 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros_fm`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `parametros_fm` (
  `id_parametro` int(11) NOT NULL auto_increment,
  `nombre` varchar(30) default NULL,
  `descripcion` varchar(100) default NULL,
  `valor` varchar(80) default NULL,
  `estado` int(1) NOT NULL default '0',
  `tipo` varchar(30) NOT NULL,
  PRIMARY KEY  (`id_parametro`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='parametros_fm' AUTO_INCREMENT=69 ;

--
-- Volcar la base de datos para la tabla `parametros_fm`
--

INSERT INTO `parametros_fm` (`id_parametro`, `nombre`, `descripcion`, `valor`, `estado`, `tipo`) VALUES
(1, 'emitefactura', 'RESTA inventario x factura ingresada o modificada ', '', 1, 'INVENTARIO'),
(2, 'emiteguia', 'RESTA  inventario x guia ingresada o modificada', '', 1, 'INVENTARIO'),
(3, 'emitepedido', 'RESTA inventario x pedido ingresado en Toma Pedido', '', 0, 'INVENTARIO'),
(6, 'facturaproveedor', 'SUMA inventario x factura proveedor ingresada o modificada', '', 1, 'INVENTARIO'),
(7, 'guiaproveedor', 'SUMA inventario x guia proveedor ingresada o modificada', '', 1, 'INVENTARIO'),
(8, 'ticketenpedido', 'Habilita imprimir ticket en toma de pedido', '', 1, 'TICKET'),
(9, 'numeroticket', 'Indica la cantidad de ticket a imprimir en toma pedido', '1', 1, 'TICKET'),
(19, 'tickettablet', 'Habilita imprimir ticket en toma de pedido por tablet', '2', 1, 'TICKET'),
(11, 'numticketcaja', 'Indica la cantidad de ticket a imprimir en caja', '2', 1, 'TICKET'),
(12, 'numeracionfactura', 'SE UTILIZA PARA LA NUMERACION DE LAS FACTURAS', '32344', 0, 'FACTURA'),
(13, 'FilasDetalleFactura', 'CANTIDAD DE FILAS EN LA FACTURA', '15', 0, 'FACTURA'),
(14, 'ivaimp', 'PORCENTAJE DE IVA', '19', 0, 'EMPRESA'),
(15, 'nomempresa', 'NOMBRE DE LA EMPRESA', 'Sistema de Facturacion WEB', 0, 'EMPRESA'),
(16, 'facturaencaja', 'RESTA inventario x factura ingresada en caja', '', 1, 'INVENTARIO'),
(17, 'boletaencaja', 'RESTA inventario x boleta en caja', '', 1, 'INVENTARIO'),
(18, 'pedidotablet', 'RESTA inventario x pedido ingresado en tablet', '', 0, 'INVENTARIO'),
(20, 'letraboleta', 'Tamano letra de la boleta', '9', 1, 'BOLETA'),
(21, 'imprimeboleta', 'Habilita imprimir boleta en caja', '', 0, 'BOLETA'),
(22, 'letrafactura', 'Tamano letra de la factura', '9', 1, 'FACTURA'),
(23, 'letraguia', 'Tamano letra de la Guia de despacho', '9', 1, 'GUIA'),
(24, 'cbarracolumnas', 'Indica la cantidad de columnas a imprimir con codigos de barra', '3', 1, 'CODIGOBARRA'),
(25, 'cbarracoancho', 'Indica el ancho de la etiqueta', '65', 1, 'CODIGOBARRA'),
(26, 'cbarracoalto', 'Indica el alto de la etiqueta', '52', 1, 'CODIGOBARRA'),
(27, 'cbarrafilas', 'Indica la cantidad de filas de codigos de barra a imprimir', '5', 1, 'CODIGOBARRA'),
(28, 'cbarratamtextoprecio', 'Tamano del texto de los precios', '26', 1, 'CODIGOBARRA'),
(29, 'cbarrafilapreciodetalle', 'Indica la fila del precio detalle', '35', 1, 'CODIGOBARRA'),
(30, 'cbarrafilaprecio', 'indica la fila del precio de compra', '4', 1, 'CODIGOBARRA'),
(31, 'cbarrafiladesc', 'Indica la fila de la descripcion', '7', 1, 'CODIGOBARRA'),
(32, 'cbarrafilacodbarra', 'Indica la fila del codigo de barras', '11', 1, 'CODIGOBARRA'),
(33, 'cbarrafilapreciomayor', 'Indica la fila del precio al por mayor', '26', 1, 'CODIGOBARRA'),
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
(51, 'notacredito', 'SUMA inventario x Nota de credito ingresada', '', 1, 'INVENTARIO'),
(52, 'tamanoletra', 'Cambia tamano de la letra de ticket', '29;33;0;', 1, 'IMPRESORA TERMICA'),
(53, 'spoolticketdispositivos', 'Activa impresion remota de tickets en toma pedidos por dispositivos wifi', 'IMPRESORATERMICA', 1, 'IMPRESION'),
(54, 'spoolticketpedido', 'Activa impresion remota de tickets en toma de pedidos mostrador', 'IMPRESORATERMICA', 1, 'IMPRESION'),
(55, 'activaspool', 'Activa proceso de impresiones remotas', '', 1, 'IMPRESION'),
(56, 'localspool', 'Define el local activo para el spool', '2', 1, 'IMPRESION'),
(57, 'condctop', 'Habilita campo descuento en punto de venta', '', 0, 'PUNTOVENTAS'),
(58, 'loginventas', 'Activa acceso con login en consulta de ventas', '', 1, 'CONSULTAVENTAS'),
(59, 'imprimecodigobarra', 'ACTIVA IMPRESION DE CODIGO DE BARRAS EN LA ETIQUETA DEL PRODUCTO', '', 1, 'CODIGOBARRA'),
(60, 'imprimeconprtwin', 'Si esta activo imprime con prtwin  lpt1 corresponde a la carpeta prt1 ...', '', 1, 'TICKET'),
(61, 'sql_busqueda', 'Habilita ver la sentencia SQL del mantenedor', '', 0, 'MANTENEDOR'),
(65, 'usuariologin', 'Habilita mensaje login', '', 0, 'SISTEMA'),
(62, 'tamanotextodescrip', 'Indica el tama o del texto de descripcion', '12', 1, 'CODIGOBARRA'),
(63, 'tamanotextocodigo', 'Indica el tamano del texto del codigo del producto', '16', 1, 'CODIGOBARRA'),
(64, 'imprimepcompra', 'Habilita imprimir el precio de compra en la etiqueta', '', 0, 'CODIGOBARRA'),
(66, 'versionfm', 'Indica la version del sistema', 'Version 6.3 - MARZO de 2013 - Santiago de Chile', 1, 'SISTEMA'),
(67, 'serie', 'Indica el Numero de activacion del sistema ( NO SE DEBE CAMBIAR )', '18b69049b86fa79c3ad64edaaeeb4cd8', 0, 'SISTEMA'),
(68, 'respaldo', 'Respaldo de datos, ingrese mail para el envío', '', 1, 'SISTEMA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidolinea`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `pedidolinea` (
  `codpedido` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(15) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codpedido`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='lineas de pedido clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `pedidolinea`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `pedidos` (
  `codpedido` int(11) NOT NULL auto_increment,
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
  `local` int(5) NOT NULL,
  `impresora` int(5) NOT NULL default '1',
  PRIMARY KEY  (`codpedido`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Pedidos por Internet' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `pedidos`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidoslineatmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `pedidoslineatmp` (
  `codpedido` int(11) NOT NULL,
  `numlinea` int(4) NOT NULL auto_increment,
  `codfamilia` int(3) NOT NULL,
  `codigo` varchar(15) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `importe` int(11) NOT NULL,
  `dcto` tinyint(4) NOT NULL,
  `bodega` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codpedido`,`numlinea`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Temporal de linea de pedidos clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `pedidoslineatmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidostmp`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `pedidostmp` (
  `codpedido` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `observacion` text,
  PRIMARY KEY  (`codpedido`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='temporal de pedidos clientes' AUTO_INCREMENT=1 ;

--
-- Volcar la base de datos para la tabla `pedidostmp`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `petroleo`
--

--
-- Estructura de tabla para la tabla `proveedores`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `proveedores` (
  `codproveedor` int(5) NOT NULL auto_increment,
  `nombre` varchar(45) NOT NULL,
  `nif` varchar(20) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `codprovincia` varchar(35) NOT NULL,
  `localidad` varchar(35) NOT NULL,
  `codentidad` varchar(40) NOT NULL,
  `cuentabancaria` varchar(25) NOT NULL,
  `codpostal` varchar(5) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `movil` varchar(25) NOT NULL,
  `email` varchar(35) NOT NULL,
  `web` varchar(45) NOT NULL,
  `factorprecio` float default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  `codmoneda` int(2) NOT NULL,
  `swiftentidad` varchar(15) NOT NULL,
  `codintermediario` int(2) NOT NULL,
  `swiftintermediario` varchar(15) NOT NULL,
  `codpais` int(2) NOT NULL,
  `notasp` text,
  `contactop` varchar(40) NOT NULL,
  `giro` varchar(100) NOT NULL,
  PRIMARY KEY  (`codproveedor`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Proveedores' AUTO_INCREMENT=51 ;

--
-- Volcar la base de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`codproveedor`, `nombre`, `nif`, `direccion`, `codprovincia`, `localidad`, `codentidad`, `cuentabancaria`, `codpostal`, `telefono`, `movil`, `email`, `web`, `factorprecio`, `borrado`, `codmoneda`, `swiftentidad`, `codintermediario`, `swiftintermediario`, `codpais`, `notasp`, `contactop`, `giro`) VALUES
(31, 'Proveedor de China', '77.500.200-K', 'MONSEOR EYZAGUIRRE 182', '13101', 'UOA', '1', '', '', '3348', '', 'yzolive@hotmail.com', '', 0, '0', 7, '', 0, '', 1, 'Cliente creado como proveedor ...', '', ''),
(42, 'Proveedor de USA', '3-5', 'miami', '0', 'miami', '0', '', '', '11111', '', 'usa@usa.com', '', 0, '0', 3, '', 7, '', 0, 'Observacin ...', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `provincias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `provincias` (
  `codprovincia` int(2) NOT NULL auto_increment,
  `nombreprovincia` varchar(40) NOT NULL,
  `codpais` int(2) default NULL,
  `borrado` varchar(1) default NULL,
  PRIMARY KEY  (`codprovincia`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Provincias' AUTO_INCREMENT=16481 ;

--
-- Volcar la base de datos para la tabla `provincias`
--

INSERT INTO `provincias` (`codprovincia`, `nombreprovincia`, `codpais`, `borrado`) VALUES
(5406, 'ALGARROBO                               ', 1, '0'),
(14605, 'ALHUE                                   ', 1, '0'),
(8414, 'ALTO BIOBIO', 1, '0'),
(3304, 'ALTO DEL CARMEN                         ', 1, '0'),
(1211, 'ALTO HOSPICIO', 1, '0'),
(10406, 'ANCUD                                   ', 1, '0'),
(4104, 'ANDACOLLO                               ', 1, '0'),
(9101, 'ANGOL                                   ', 1, '0'),
(2201, 'ANTOFAGASTA', 1, '0'),
(8413, 'ANTUCO                                  ', 1, '0'),
(8301, 'ARAUCO                                  ', 1, '0'),
(1101, 'ARICA', 1, '0'),
(11101, 'AYSEN                                   ', 1, '0'),
(16403, 'BUIN                                    ', 1, '0'),
(8113, 'BULNES                                  ', 1, '0'),
(5203, 'CABILDO                                 ', 1, '0'),
(12401, 'CABO DE HORNOS                          ', 1, '0'),
(8410, 'CABRERO                                 ', 1, '0'),
(2301, 'CALAMA', 1, '0'),
(10309, 'CALBUCO                                 ', 1, '0'),
(3202, 'CALDERA                                 ', 1, '0'),
(16402, 'CALERA DE TANGO', 1, '0'),
(5702, 'CALLE LARGA                             ', 1, '0'),
(1106, 'CAMARONES                               ', 1, '0'),
(1208, 'CAMINA                                  ', 1, '0'),
(4304, 'CANELA                                  ', 1, '0'),
(8305, 'CANETE                                  ', 1, '0'),
(9209, 'CARAHUE                                 ', 1, '0'),
(5403, 'CARTAGENA                               ', 1, '0'),
(5305, 'CASABLANCA                              ', 1, '0'),
(10401, 'CASTRO                                  ', 1, '0'),
(5603, 'CATEMU                                  ', 1, '0'),
(7401, 'CAUQUENES                               ', 1, '0'),
(14166, 'CERRILLOS                               ', 1, '0'),
(14156, 'CERRO NAVIA                             ', 1, '0'),
(10501, 'CHAITEN                                 ', 1, '0'),
(3101, 'CHANARAL                                ', 1, '0'),
(7403, 'CHANCO                                  ', 1, '0'),
(6209, 'CHEPICA                                 ', 1, '0'),
(8211, 'CHIGUAYANTE                             ', 1, '0'),
(11201, 'CHILE CHICO                             ', 1, '0'),
(8101, 'CHILLAN', 1, '0'),
(8121, 'CHILLAN VIEJO                           ', 1, '0'),
(6202, 'CHIMBARONGO                             ', 1, '0'),
(9221, 'CHOLCHOL', 1, '0'),
(10402, 'CHONCHI                                 ', 1, '0'),
(11102, 'CISNES                                  ', 1, '0'),
(8107, 'COBQUECURA                              ', 1, '0'),
(10302, 'COCHAMO                                 ', 1, '0'),
(11301, 'COCHRANE                                ', 1, '0'),
(6107, 'CODEGUA                                 ', 1, '0'),
(8120, 'COELEMU                                 ', 1, '0'),
(8103, 'COIHUECO                                ', 1, '0'),
(6116, 'COINCO                                  ', 1, '0'),
(7303, 'COLBUN                                  ', 1, '0'),
(1210, 'COLCHANE                                ', 1, '0'),
(14201, 'COLINA', 1, '0'),
(9105, 'COLLIPULLI                              ', 1, '0'),
(6106, 'COLTAUCO                                ', 1, '0'),
(4205, 'COMBARBALA                              ', 1, '0'),
(5309, 'CON - CON                               ', 1, '0'),
(8201, 'CONCEPCION', 1, '0'),
(14127, 'CONCHALI                                ', 1, '0'),
(7208, 'CONSTITUCION                            ', 1, '0'),
(8306, 'CONTULMO                                ', 1, '0'),
(3201, 'COPIAPO                                 ', 1, '0'),
(4103, 'COQUIMBO', 1, '0'),
(8207, 'CORONEL                                 ', 1, '0'),
(10106, 'CORRAL                                  ', 1, '0'),
(11401, 'COYHAIQUE                               ', 1, '0'),
(9204, 'CUNCO                                   ', 1, '0'),
(9110, 'CURACAUTIN                              ', 1, '0'),
(14603, 'CURACAVI                                ', 1, '0'),
(10410, 'CURACO DE VELEZ                         ', 1, '0'),
(8302, 'CURANILAHUE                             ', 1, '0'),
(9218, 'CURARREHUE                              ', 1, '0'),
(7207, 'CUREPTO                                 ', 1, '0'),
(7101, 'CURICO                                  ', 1, '0'),
(10408, 'DALCAHUE                                ', 1, '0'),
(3102, 'DIEGO DE ALMAGRO                        ', 1, '0'),
(6105, 'DONIHUE                                 ', 1, '0'),
(16165, 'EL BOSQUE', 1, '0'),
(8118, 'EL CARMEN                               ', 1, '0'),
(14503, 'EL MONTE                                ', 1, '0'),
(5405, 'EL QUISCO                               ', 1, '0'),
(5404, 'EL TABO                                 ', 1, '0'),
(7209, 'EMPEDRADO                               ', 1, '0'),
(9106, 'ERCILLA                                 ', 1, '0'),
(14157, 'ESTACION CENTRAL                        ', 1, '0'),
(8204, 'FLORIDA                                 ', 1, '0'),
(9203, 'FREIRE                                  ', 1, '0'),
(3302, 'FREIRINA                                ', 1, '0'),
(10304, 'FRESIA                                  ', 1, '0'),
(10305, 'FRUTILLAR                               ', 1, '0'),
(10503, 'FUTALEUFU                               ', 1, '0'),
(10105, 'FUTRONO                                 ', 1, '0'),
(9207, 'GALVARINO                               ', 1, '0'),
(1302, 'GENERAL LAGOS                           ', 1, '0'),
(9212, 'GORBEA                                  ', 1, '0'),
(6103, 'GRANEROS                                ', 1, '0'),
(11104, 'GUAITECAS                               ', 1, '0'),
(5503, 'HIJUELAS                                ', 1, '0'),
(10502, 'HUALAIHUE                               ', 1, '0'),
(7107, 'HUALANE                                 ', 1, '0'),
(8212, 'HUALPEN', 1, '0'),
(8203, 'HUALQUI                                 ', 1, '0'),
(1206, 'HUARA                                   ', 1, '0'),
(3303, 'HUASCO                                  ', 1, '0'),
(14158, 'HUECHURABA                              ', 1, '0'),
(4301, 'ILLAPEL                                 ', 1, '0'),
(13167, 'INDEPENDENCIA', 1, '0'),
(1201, 'IQUIQUE                                 ', 1, '0'),
(14502, 'ISLA DE MAIPO                           ', 1, '0'),
(5101, 'ISLA DE PASCUA                          ', 1, '0'),
(5308, 'JUAN FERNANDEZ                          ', 1, '0'),
(5504, 'LA CALERA                               ', 1, '0'),
(16110, 'LA CISTERNA                             ', 1, '0'),
(5505, 'LA CRUZ                                 ', 1, '0'),
(6304, 'LA ESTRELLA                             ', 1, '0'),
(15128, 'LA FLORIDA', 1, '0'),
(16131, 'LA GRANJA                               ', 1, '0'),
(4102, 'LA HIGUERA                              ', 1, '0'),
(5201, 'LA LIGUA                                ', 1, '0'),
(16154, 'LA PINTANA                              ', 1, '0'),
(15132, 'LA REINA                                ', 1, '0'),
(4101, 'LA SERENA                               ', 1, '0'),
(10109, 'LA UNION                                ', 1, '0'),
(10112, 'LAGO RANCO                              ', 1, '0'),
(11402, 'LAGO VERDE                              ', 1, '0'),
(12206, 'LAGUNA BLANCA                           ', 1, '0'),
(8403, 'LAJA                                    ', 1, '0'),
(14202, 'LAMPA', 1, '0'),
(10103, 'LANCO                                   ', 1, '0'),
(6109, 'LAS CABRAS', 1, '0'),
(15108, 'LAS CONDES                              ', 1, '0'),
(9205, 'LAUTARO                                 ', 1, '0'),
(8303, 'LEBU                                    ', 1, '0'),
(7105, 'LICANTEN                                ', 1, '0'),
(5506, 'LIMACHE                                 ', 1, '0'),
(7301, 'LINARES                                 ', 1, '0'),
(6303, 'LITUECHE                                ', 1, '0'),
(10306, 'LLANQUIHUE                              ', 1, '0'),
(5606, 'LLAY LLAY                               ', 1, '0'),
(15161, 'LO BARNECHEA                            ', 1, '0'),
(16164, 'LO ESPEJO                               ', 1, '0'),
(14155, 'LO PRADO                                ', 1, '0'),
(6206, 'LOLOL                                   ', 1, '0'),
(9214, 'LONCOCHE                                ', 1, '0'),
(7304, 'LONGAVI                                 ', 1, '0'),
(9111, 'LONQUIMAY                               ', 1, '0'),
(8304, 'LOS ALAMOS                              ', 1, '0'),
(5701, 'LOS ANDES                               ', 1, '0'),
(8401, 'LOS ANGELES                             ', 1, '0'),
(10104, 'LOS LAGOS                               ', 1, '0'),
(10308, 'LOS MUERMOS                             ', 1, '0'),
(9103, 'LOS SAUCES                              ', 1, '0'),
(4303, 'LOS VILOS                               ', 1, '0'),
(8208, 'LOTA                                    ', 1, '0'),
(9108, 'LUMACO                                  ', 1, '0'),
(6102, 'MACHALI', 1, '0'),
(15151, 'MACUL                                   ', 1, '0'),
(10107, 'MAFIL                                   ', 1, '0'),
(14109, 'MAIPU                                   ', 1, '0'),
(6115, 'MALLOA                                  ', 1, '0'),
(6305, 'MARCHIGUE                               ', 1, '0'),
(2103, 'MARIA ELENA                             ', 1, '0'),
(14602, 'MARIA PINTO                             ', 1, '0'),
(10102, 'MARIQUINA                               ', 1, '0'),
(7206, 'MAULE                                   ', 1, '0'),
(10307, 'MAULLIN                                 ', 1, '0'),
(2203, 'MEJILLONES                              ', 1, '0'),
(9217, 'MELIPEUCO                               ', 1, '0'),
(14601, 'MELIPILLA                               ', 1, '0'),
(7108, 'MOLINA                                  ', 1, '0'),
(4203, 'MONTE PATRIA                            ', 1, '0'),
(8407, 'MULCHEN                                 ', 1, '0'),
(8405, 'NACIMIENTO                              ', 1, '0'),
(6203, 'NANCAGUA                                ', 1, '0'),
(12101, 'NATALES                                 ', 1, '0'),
(6302, 'NAVIDAD', 1, '0'),
(8406, 'NEGRETE                                 ', 1, '0'),
(8105, 'NINHUE                                  ', 1, '0'),
(8110, 'NIQUEN                                  ', 1, '0'),
(5502, 'NOGALES                                 ', 1, '0'),
(9208, 'NUEVA IMPERIAL                          ', 1, '0'),
(15105, 'NUNOA                                   ', 1, '0'),
(11302, 'OHIGGINS                                ', 1, '0'),
(6114, 'OLIVAR                                  ', 1, '0'),
(2302, 'OLLAGUE                                 ', 1, '0'),
(5507, 'OLMUE', 1, '0'),
(10201, 'OSORNO                                  ', 1, '0'),
(4201, 'OVALLE                                  ', 1, '0'),
(14505, 'PADRE HURTADO                           ', 1, '0'),
(9220, 'PADRE LAS CASAS', 1, '0'),
(4106, 'PAIHUANO                                ', 1, '0'),
(10110, 'PAILLACO                                ', 1, '0'),
(16404, 'PAINE', 1, '0'),
(10504, 'PALENA                                  ', 1, '0'),
(6207, 'PALMILLA                                ', 1, '0'),
(10108, 'PANGUIPULLI                             ', 1, '0'),
(5602, 'PANQUEHUE                               ', 1, '0'),
(5205, 'PAPUDO                                  ', 1, '0'),
(6306, 'PAREDONES                               ', 1, '0'),
(7305, 'PARRAL                                  ', 1, '0'),
(16162, 'PEDRO AGUIRRE CERDA                     ', 1, '0'),
(7203, 'PELARCO                                 ', 1, '0'),
(7402, 'PELLUHUE                                ', 1, '0'),
(8117, 'PEMUCO                                  ', 1, '0'),
(14504, 'PENAFLOR                                ', 1, '0'),
(15152, 'PENALOLEN                               ', 1, '0'),
(7205, 'PENCAHUE                                ', 1, '0'),
(8202, 'PENCO                                   ', 1, '0'),
(6208, 'PERALILLO                               ', 1, '0'),
(9206, 'PERQUENCO                               ', 1, '0'),
(5202, 'PETORCA                                 ', 1, '0'),
(6108, 'PEUMO                                   ', 1, '0'),
(1203, 'PICA                                    ', 1, '0'),
(6111, 'PICHIDEGUA                              ', 1, '0'),
(6301, 'PICHILEMU', 1, '0'),
(8102, 'PINTO                                   ', 1, '0'),
(16302, 'PIRQUE', 1, '0'),
(9211, 'PITRUFQUEN                              ', 1, '0'),
(6204, 'PLACILLA                                ', 1, '0'),
(8106, 'PORTEZUELO                              ', 1, '0'),
(12301, 'PORVENIR                                ', 1, '0'),
(1204, 'POZO ALMONTE                            ', 1, '0'),
(12302, 'PRIMAVERA                               ', 1, '0'),
(15103, 'PROVIDENCIA', 1, '0'),
(5307, 'PUCHUNCAVI                              ', 1, '0'),
(9216, 'PUCON', 1, '0'),
(14111, 'PUDAHUEL', 1, '0'),
(16301, 'PUENTE ALTO', 1, '0'),
(10301, 'PUERTO MONTT                            ', 1, '0'),
(10203, 'PUERTO OCTAY                            ', 1, '0'),
(10303, 'PUERTO VARAS                            ', 1, '0'),
(6214, 'PUMANQUE                                ', 1, '0'),
(4204, 'PUNITAQUI                               ', 1, '0'),
(12205, 'PUNTA ARENAS                            ', 1, '0'),
(10405, 'PUQUELDON                               ', 1, '0'),
(9102, 'PUREN                                   ', 1, '0'),
(10206, 'PURRANQUE                               ', 1, '0'),
(5604, 'PUTAENDO                                ', 1, '0'),
(1301, 'PUTRE                                   ', 1, '0'),
(10204, 'PUYEHUE                                 ', 1, '0'),
(10403, 'QUEILEN                                 ', 1, '0'),
(10404, 'QUELLON                                 ', 1, '0'),
(10407, 'QUEMCHI                                 ', 1, '0'),
(8408, 'QUILACO                                 ', 1, '0'),
(14114, 'QUILICURA                               ', 1, '0'),
(8404, 'QUILLECO                                ', 1, '0'),
(8115, 'QUILLON                                 ', 1, '0'),
(5501, 'QUILLOTA                                ', 1, '0'),
(5304, 'QUILPUE                                 ', 1, '0'),
(10415, 'QUINCHAO                                ', 1, '0'),
(6117, 'QUINTA DE TILCOCO                       ', 1, '0'),
(14107, 'QUINTA NORMAL                           ', 1, '0'),
(5306, 'QUINTERO                                ', 1, '0'),
(8104, 'QUIRIHUE                                ', 1, '0'),
(6101, 'RANCAGUA                                ', 1, '0'),
(8119, 'RANQUIL                                 ', 1, '0'),
(7104, 'RAUCO                                   ', 1, '0'),
(13159, 'RECOLETA', 1, '0'),
(9104, 'RENAICO                                 ', 1, '0'),
(14113, 'RENCA', 1, '0'),
(6112, 'RENGO                                   ', 1, '0'),
(6113, 'REQUINOA                                ', 1, '0'),
(7306, 'RETIRO                                  ', 1, '0'),
(5704, 'RINCONADA                               ', 1, '0'),
(10111, 'RIO BUENO                               ', 1, '0'),
(7204, 'RIO CLARO                               ', 1, '0'),
(4206, 'RIO HURTADO                             ', 1, '0'),
(11203, 'RIO IBANEZ                              ', 1, '0'),
(10205, 'RIO NEGRO                               ', 1, '0'),
(12202, 'RIO VERDE                               ', 1, '0'),
(7103, 'ROMERAL                                 ', 1, '0'),
(9210, 'SAAVEDRA                                ', 1, '0'),
(7109, 'SAGRADA FAMILIA                         ', 1, '0'),
(4302, 'SALAMANCA                               ', 1, '0'),
(5401, 'SAN ANTONIO                             ', 1, '0'),
(16401, 'SAN BERNARDO                            ', 1, '0'),
(8109, 'SAN CARLOS                              ', 1, '0'),
(7202, 'SAN CLEMENTE                            ', 1, '0'),
(5703, 'SAN ESTEBAN                             ', 1, '0'),
(8111, 'SAN FABIAN                              ', 1, '0'),
(5601, 'SAN FELIPE                              ', 1, '0'),
(6201, 'SAN FERNANDO                            ', 1, '0'),
(12204, 'SAN GREGORIO                            ', 1, '0'),
(8114, 'SAN IGNACIO                             ', 1, '0'),
(7310, 'SAN JAVIER                              ', 1, '0'),
(16163, 'SAN JOAQUIN', 1, '0'),
(16303, 'SAN JOSE MAIPO', 1, '0'),
(10207, 'SAN JUAN DE LA COSTA                    ', 1, '0'),
(16106, 'SAN MIGUEL', 1, '0'),
(8112, 'SAN NICOLAS                             ', 1, '0'),
(10202, 'SAN PABLO                               ', 1, '0'),
(14604, 'SAN PEDRO                               ', 1, '0'),
(2303, 'SAN PEDRO ATACAMA                       ', 1, '0'),
(8210, 'SAN PEDRO DE LA PAZ', 1, '0'),
(7210, 'SAN RAFAEL                              ', 1, '0'),
(16153, 'SAN RAMON                               ', 1, '0'),
(8411, 'SAN ROSENDO                             ', 1, '0'),
(6110, 'SAN VICENTE                             ', 1, '0'),
(8402, 'SANTA BARBARA                           ', 1, '0'),
(6205, 'SANTA CRUZ', 1, '0'),
(8209, 'SANTA JUANA                             ', 1, '0'),
(5605, 'SANTA MARIA                             ', 1, '0'),
(13101, 'SANTIAGO                                ', 1, '0'),
(13134, 'SANTIAGO OESTE                          ', 1, '0'),
(13135, 'SANTIAGO SUR                            ', 1, '0'),
(5402, 'SANTO DOMINGO                           ', 1, '0'),
(2206, 'SIERRA GORDA                            ', 1, '0'),
(6104, 'SN. FCO. DE MOSTAZAL                    ', 1, '0'),
(14501, 'TALAGANTE                               ', 1, '0'),
(7201, 'TALCA                                   ', 1, '0'),
(8206, 'TALCAHUANO                              ', 1, '0'),
(2202, 'TALTAL                                  ', 1, '0'),
(9201, 'TEMUCO                                  ', 1, '0'),
(7102, 'TENO                                    ', 1, '0'),
(9219, 'TEODORO SCHMIDT                         ', 1, '0'),
(3203, 'TIERRA AMARILLA                         ', 1, '0'),
(14203, 'TIL TIL                                 ', 1, '0'),
(12304, 'TIMAUKEL                                ', 1, '0'),
(8307, 'TIRUA                                   ', 1, '0'),
(2101, 'TOCOPILLA                               ', 1, '0'),
(9213, 'TOLTEN                                  ', 1, '0'),
(8205, 'TOME                                    ', 1, '0'),
(12103, 'TORRES DEL PAINE                        ', 1, '0'),
(11303, 'TORTEL                                  ', 1, '0'),
(9107, 'TRAIGUEN                                ', 1, '0'),
(8108, 'TREHUACO                                ', 1, '0'),
(8412, 'TUCAPEL                                 ', 1, '0'),
(10101, 'VALDIVIA                                ', 1, '0'),
(3301, 'VALLENAR                                ', 1, '0'),
(5301, 'VALPARAISO', 1, '0'),
(7106, 'VICHUQUEN                               ', 1, '0'),
(9109, 'VICTORIA                                ', 1, '0'),
(4105, 'VICUNA                                  ', 1, '0'),
(9202, 'VILCUN                                  ', 1, '0'),
(7309, 'VILLA ALEGRE                            ', 1, '0'),
(5303, 'VILLA ALEMANA                           ', 1, '0'),
(9215, 'VILLARRICA                              ', 1, '0'),
(5302, 'VINA DEL MAR                            ', 1, '0'),
(15160, 'VITACURA', 1, '0'),
(7302, 'YERBAS BUENAS                           ', 1, '0'),
(8409, 'YUMBEL                                  ', 1, '0'),
(8116, 'YUNGAY                                  ', 1, '0'),
(5204, 'ZAPALLAR', 1, '0'),
(16405, 'AGUASCALIENTES', 121, '0'),
(16406, 'BAJA CALIFORNIA', 121, '0'),
(16407, 'CHIAPAS', 121, '0'),
(16408, 'CHIHUAHUA', 121, '0'),
(16409, 'COAHUILA', 121, '0'),
(16410, 'D.F., MEXICO', 121, '0'),
(16411, 'DURANGO', 121, '0'),
(16412, 'GUANAJUATO', 121, '0'),
(16413, 'GUERRERO', 121, '0'),
(16414, 'HIDALGO', 121, '0'),
(16415, 'JALISCO', 121, '0'),
(16416, 'MEXICO', 121, '0'),
(16417, 'MICHOACAN', 121, '0'),
(16418, 'MORELOS', 121, '0'),
(16419, 'NUEVO LEON', 121, '0'),
(16420, 'OAXACA', 121, '0'),
(16421, 'PUEBLA', 121, '0'),
(16422, 'QUERETARO', 121, '0'),
(16423, 'QUINTANA ROO', 121, '0'),
(16424, 'SAN LUIS POTOSI', 121, '0'),
(16425, 'SINALOA', 121, '0'),
(16426, 'TABASCO', 121, '0'),
(16427, 'TAMAULIPAS', 121, '0'),
(16428, 'VERACRUZ', 121, '0'),
(16429, 'YUCATAN', 121, '0'),
(16430, 'Albacete', 66, '0'),
(16431, 'Alicante', 66, '0'),
(16432, 'Almeria', 66, '0'),
(16433, 'Avila', 66, '0'),
(16434, 'Badajoz', 66, '0'),
(16435, 'Baleares (Illes)', 66, '0'),
(16436, 'Barcelona', 66, '0'),
(16437, 'Burgos', 66, '0'),
(16438, 'Caceres', 66, '0'),
(16439, 'Cadiz', 66, '0'),
(16440, 'Castellon', 66, '0'),
(16441, 'Ciudad Real', 66, '0'),
(16442, 'Cordoba', 66, '0'),
(16443, 'A Coruna', 66, '0'),
(16444, 'Cuenca', 66, '0'),
(16445, 'Girona', 66, '0'),
(16446, 'Granada', 66, '0'),
(16447, 'Guadalajara', 66, '0'),
(16448, 'Guipuzcoa', 66, '0'),
(16449, 'Huelva', 66, '0'),
(16450, 'Huesca', 66, '0'),
(16451, 'Jaen', 66, '0'),
(16452, 'Leon', 66, '0'),
(16453, 'Lleida', 66, '0'),
(16454, 'La Rioja', 66, '0'),
(16455, 'Lugo', 66, '0'),
(16456, 'Madrid', 66, '0'),
(16457, 'Malaga', 66, '0'),
(16458, 'Murcia', 66, '0'),
(16459, 'Navarra', 66, '0'),
(16460, 'Ourense', 66, '0'),
(16461, 'Asturias', 66, '0'),
(16462, 'Palencia', 66, '0'),
(16463, 'Las Palmas', 66, '0'),
(16464, 'Pontevedra', 66, '0'),
(16465, 'Salamanca', 66, '0'),
(16466, 'Santa Cruz de Tenerife', 66, '0'),
(16467, 'Cantabria', 66, '0'),
(16468, 'Segovia', 66, '0'),
(16469, 'Sevilla', 66, '0'),
(16470, 'Soria', 66, '0'),
(16471, 'Tarragona', 66, '0'),
(16472, 'Teruel', 66, '0'),
(16473, 'Toledo', 66, '0'),
(16474, 'Valencia', 66, '0'),
(16475, 'Valladolid', 66, '0'),
(16476, 'Vizcaya', 66, '0'),
(16477, 'Zamora', 66, '0'),
(16478, 'Zaragoza', 66, '0'),
(16479, 'Ceuta', 66, '0'),
(16480, 'Melilla', 66, '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `spool`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `spool` (
  `id` int(11) NOT NULL auto_increment,
  `local` int(5) NOT NULL,
  `fecha` varchar(30) NOT NULL,
  `tipo_doc` int(5) NOT NULL,
  `id_doc` int(5) NOT NULL,
  `copias` int(5) NOT NULL,
  `estado` int(5) NOT NULL,
  `impresora` varchar(100) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Spool de impresion de documentos' AUTO_INCREMENT=31 ;

--
-- Volcar la base de datos para la tabla `spool`
--

INSERT INTO `spool` (`id`, `local`, `fecha`, `tipo_doc`, `id_doc`, `copias`, `estado`, `impresora`) VALUES
(1, 0, '2012-11-08 14:50:58', 1, 28, 2, 0, 'IMPRESORATERMICA'),
(2, 2, '2012-11-08 14:51:51', 1, 29, 1, 1, 'IMPRESORATERMICA'),
(3, 2, '2012-11-10 15:09:01', 1, 30, 1, 0, 'IMPRESORATERMICA'),
(4, 0, '2012-11-18 14:47:00', 1, 1, 2, 0, 'IMPRESORATERMICA'),
(5, 0, '2012-11-18 15:08:42', 1, 2, 2, 0, 'IMPRESORATERMICA'),
(6, 0, '2012-11-21 16:32:04', 1, 3, 2, 0, 'IMPRESORATERMICA'),
(7, 0, '2012-11-21 16:33:21', 1, 4, 2, 0, 'IMPRESORATERMICA'),
(8, 0, '2012-11-21 16:35:02', 1, 5, 2, 0, 'IMPRESORATERMICA'),
(9, 0, '2012-11-21 16:35:30', 1, 6, 2, 0, 'IMPRESORATERMICA'),
(10, 0, '2012-11-21 16:41:35', 1, 7, 2, 0, 'IMPRESORATERMICA'),
(11, 0, '2012-11-21 21:06:56', 1, 8, 2, 0, 'IMPRESORATERMICA'),
(12, 0, '2012-11-21 21:07:21', 1, 9, 2, 0, 'IMPRESORATERMICA'),
(13, 0, '2012-11-21 21:17:35', 1, 10, 2, 0, 'IMPRESORATERMICA'),
(14, 0, '2012-11-23 10:31:22', 1, 11, 2, 0, 'IMPRESORATERMICA'),
(15, 0, '2012-11-23 11:40:57', 1, 12, 2, 0, 'IMPRESORATERMICA'),
(16, 0, '2012-11-23 13:41:42', 1, 13, 2, 0, 'IMPRESORATERMICA'),
(17, 0, '2012-11-24 21:26:44', 1, 14, 2, 0, 'IMPRESORATERMICA'),
(18, 0, '2012-11-24 21:28:23', 1, 15, 2, 0, 'IMPRESORATERMICA'),
(19, 0, '2012-11-24 21:34:18', 1, 16, 2, 0, 'IMPRESORATERMICA'),
(20, 2, '2012-12-13 09:46:57', 1, 17, 1, 0, 'IMPRESORATERMICA'),
(21, 2, '2012-12-13 09:55:45', 1, 19, 1, 0, 'IMPRESORATERMICA'),
(22, 2, '2012-12-13 09:57:37', 1, 20, 1, 0, 'IMPRESORATERMICA'),
(23, 2, '2012-12-13 10:02:17', 1, 21, 1, 0, 'IMPRESORATERMICA'),
(24, 2, '2012-12-13 10:03:59', 1, 22, 1, 0, 'IMPRESORATERMICA'),
(25, 2, '2012-12-13 10:04:07', 1, 23, 1, 0, 'IMPRESORATERMICA'),
(26, 2, '2012-12-13 10:05:26', 1, 24, 1, 0, 'IMPRESORATERMICA'),
(27, 2, '2012-12-13 10:12:43', 1, 0, 1, 0, 'IMPRESORATERMICA'),
(28, 2, '2012-12-13 10:13:39', 1, 25, 1, 0, 'IMPRESORATERMICA'),
(29, 2, '2012-12-13 10:14:32', 1, 26, 1, 0, 'IMPRESORATERMICA'),
(30, 1, '2012-12-20 09:56:15', 1, 1, 1, 0, 'IMPRESORATERMICA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock1`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `stock1` (
  `factura` int(1) default NULL,
  `fecha` int(1) default NULL,
  `codigo` int(1) NOT NULL default '0',
  `cantidad` int(1) default NULL,
  KEY `codigo` (`codigo`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `stock1`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock_productos`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `stock_productos` (
  `id` int(11) NOT NULL auto_increment,
  `codproducto` int(10) NOT NULL default '0',
  `codubicacion` int(5) NOT NULL default '0',
  `cantidad` int(5) default NULL,
  `referencia` varchar(20) NOT NULL,
  `descripcion` varchar(60) NOT NULL,
  `codpro` int(5) NOT NULL,
  `nompro` varchar(50) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC COMMENT='stock_productos' AUTO_INCREMENT=60 ;

--
-- Volcar la base de datos para la tabla `stock_productos`
--

INSERT INTO `stock_productos` (`id`, `codproducto`, `codubicacion`, `cantidad`, `referencia`, `descripcion`, `codpro`, `nompro`) VALUES
(3, 1, 2, 57, '13001', 'RELOJ DE MUJER', 31, 'Proveedor de China'),
(42, 28, 2, 0, 'tablet', 'Tablet Android 7 Pulgadas', 31, 'Proveedor de China'),
(47, 33, 2, 0, 'Rodamiento', 'Rodamiento acero inoxidable', 31, 'Proveedor de China'),
(48, 34, 2, 0, 'TecladoUSB', 'Teclado para tablet USB', 31, 'Proveedor de China'),
(49, 35, 2, 0, 'camiseta', 'Camiseta superman roja talla m', 31, 'Proveedor de China'),
(50, 36, 2, 0, 'codocobre', 'Codo de cobre de media', 31, 'Proveedor de China'),
(51, 37, 2, 0, 'shampoo', 'Shampoo con acondicionador dove', 31, 'Proveedor de China'),
(52, 38, 2, 0, 'pelucheabeja', 'Peluche de abeja', 31, 'Proveedor de China'),
(53, 39, 2, 0, 'bolsotablet', 'Bolso para tablet 7 pulgadas', 31, 'Proveedor de China'),
(54, 40, 2, 0, 'bolsotransparente', 'Bolso transparente tablet 10 pulgadas', 31, 'Proveedor de China'),
(55, 41, 2, 0, 'epson-tm-t81', 'Impresora termica epson tm-t81', 31, 'Proveedor de China'),
(56, 42, 2, 0, 'bixolong-srp-350', 'Impresora termica Bixolong', 31, 'Proveedor de China'),
(57, 43, 2, 0, 'okidata-320', 'Impresora Matriz de punto', 31, 'Proveedor de China'),
(58, 44, 2, 0, 'lector-codigos', 'Lector de codigo de barras EAN 13', 31, 'Proveedor de China'),
(59, 45, 2, 0, 'galaxy-tab', 'Galaxy Tab 7 pulgadas', 31, 'Proveedor de China');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subfamilias`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `subfamilias` (
  `codsubfamilia` int(5) NOT NULL auto_increment,
  `codfamilia` int(5) default NULL,
  `nombre` varchar(20) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codsubfamilia`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='familia de articulos' AUTO_INCREMENT=35 ;

--
-- Volcar la base de datos para la tabla `subfamilias`
--

INSERT INTO `subfamilias` (`codsubfamilia`, `codfamilia`, `nombre`, `borrado`) VALUES
(34, 34, 'fonos', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tabbackup`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `tabbackup` (
  `id` int(6) NOT NULL auto_increment,
  `denominacion` varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `archivo` varchar(40) character set utf8 collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=27 ;

--
-- Volcar la base de datos para la tabla `tabbackup`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarifas`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `tarifas` (
  `codtarifa` int(3) NOT NULL auto_increment,
  `nombretarifa` varchar(45) default NULL,
  `tarifa` int(2) default NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codtarifa`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COMMENT='tarifas' AUTO_INCREMENT=3 ;

--
-- Volcar la base de datos para la tabla `tarifas`
--

INSERT INTO `tarifas` (`codtarifa`, `nombretarifa`, `tarifa`, `borrado`) VALUES
(1, 'Clientes frecuentes', 10, '1'),
(2, 'clientes asociados', 20, '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `traductor`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `traductor` (
  `id` int(11) NOT NULL auto_increment,
  `cod_idioma` int(5) default NULL,
  `menu` varchar(80) collate utf8_unicode_ci default NULL,
  `alias` varchar(80) collate utf8_unicode_ci default NULL,
  `texto` varchar(80) collate utf8_unicode_ci default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=166 ;

--
-- Volcar la base de datos para la tabla `traductor`
--

INSERT INTO `traductor` (`id`, `cod_idioma`, `menu`, `alias`, `texto`) VALUES
(1, 3, 'facturacion-web', 'bodegas-usuarios', 'Bodegas usuarios'),
(2, 3, 'facturacion-web', 'clientes', 'Customers'),
(3, 3, 'facturacion-web', 'interlocutores-comerciales', 'Interlocutores'),
(4, 3, 'facturacion-web', 'locales', 'Locales'),
(5, 3, 'facturacion-web', 'proveedores', 'Proveedores'),
(6, 3, 'facturacion-web', 'manual-instalacion-appserver', 'Manual de Instalacion AppServer'),
(7, 3, 'facturacion-web', 'productos', 'Productos'),
(8, 3, 'facturacion-web', 'manual-de-usuario', 'Manual de Usuario'),
(9, 3, 'facturacion-web', 'familia-de-articulos', 'Familia de Art?culos'),
(10, 3, 'facturacion-web', 'ventas-a-clientes', 'Ventas Clientes'),
(11, 3, 'facturacion-web', 'ventas-en-el-mostrador', 'Punto de Venta'),
(12, 3, 'facturacion-web', 'facturas', 'Facturas y Boletas'),
(13, 3, 'facturacion-web', 'guias-de-despacho', 'Gu?as de Despacho'),
(14, 3, 'facturacion-web', 'compras-proveedores', 'Compras Proveedores'),
(15, 3, 'facturacion-web', 'tesoreria', 'Tesorer?a'),
(16, 3, 'facturacion-web', 'caja-diaria', 'Caja Diaria'),
(17, 3, 'facturacion-web', 'libro-diario', 'Libro Diario'),
(18, 3, 'facturacion-web', 'mantenciones', 'Mantenciones'),
(19, 3, 'facturacion-web', 'entidades-bancarias', 'Entidades Bancarias'),
(20, 3, 'facturacion-web', 'ubicaciones', 'Bodegas'),
(21, 3, 'facturacion-web', 'embalajes', 'Embalajes'),
(22, 3, 'facturacion-web', 'parametros-del-sistema', 'Par?metros del Sistema'),
(23, 3, 'facturacion-web', 'salir', 'Volver'),
(24, 3, 'facturacion-web', 'transportes', 'Transportes'),
(25, 3, 'facturacion-web', 'optimizar-bd', 'Optimizar BD'),
(26, 3, 'facturacion-web', 'subfamilia-de-articulos', 'SubFamilia de Art?culos'),
(27, 3, 'facturacion-web', 'monedas', 'Monedas'),
(28, 3, 'facturacion-web', 'ventas', 'Ventas'),
(29, 3, 'facturacion-web', 'cheques-por-cobrar', 'Cheques por Cobrar'),
(30, 3, 'facturacion-web', 'nota-de-credito', 'Nota de Credito'),
(31, 3, 'facturacion-web', 'tomar-pedido-a-cliente', 'Tomar Pedido'),
(32, 3, 'facturacion-web', 'carga-articulos', 'Carga Articulos'),
(33, 3, 'facturacion-web', 'inicio-caja-diaria', 'Inicio Caja diaria'),
(34, 3, 'facturacion-web', 'cierre-caja-diaria', 'Cierre Caja diaria'),
(35, 3, 'facturacion-web', 'dibujar-facturahtml', 'Dibujar FacturaHTML'),
(36, 3, 'facturacion-web', 'administracion', 'Administracion'),
(37, 3, 'facturacion-web', 'perfiles', 'Perfiles'),
(38, 3, 'facturacion-web', 'grafico-de-ventas', 'Grafico de Ventas'),
(39, 3, 'facturacion-web', 'dibujar-boleta', 'Dibujar Boleta'),
(40, 3, 'facturacion-web', 'dispositivos', 'Dispositivos'),
(41, 3, 'facturacion-web', 'parametros-fm', 'Par?metros FM'),
(42, 3, 'facturacion-web', 'dibujar-factura', 'Dibujar FacturaPDF'),
(43, 3, 'facturacion-web', 'direcciones-de-clientes', 'Direcciones Clientes'),
(44, 3, 'facturacion-web', 'stock', 'Stock'),
(45, 3, 'facturacion-web', 'usuarios', 'Usuarios'),
(46, 3, 'facturacion-web', 'locales-usuarios', 'Locales Usuarios'),
(47, 3, 'facturacion-web', 'facturas', 'Facturas'),
(48, 3, 'facturacion-web', 'guias-de-despacho', 'Gu?as de Despacho'),
(49, 3, 'facturacion-web', 'facturacion', 'Art?culos'),
(50, 3, 'facturacion-web', 'mpresoras-de-ticket', 'Impresoras de Ticket'),
(51, 3, 'facturacion-web', 'ver-pedidos', 'Ver Pedidos'),
(52, 3, 'facturacion-web', 'extcarga', 'Carga Extrator'),
(53, 3, 'facturacion-web', 'extdatos', 'Extrator de Datos'),
(54, 3, 'facturacion-web', 'tabla-de-idiomas', 'Tabla de idiomas'),
(55, 3, 'facturacion-web', 'traductor', 'Traductor'),
(56, 2, 'facturacion-web', 'bodegas-usuarios', '酒厂用户'),
(57, 2, 'facturacion-web', 'clientes', '客户'),
(58, 2, 'facturacion-web', 'interlocutores-comerciales', '合作伙伴'),
(59, 2, 'facturacion-web', 'locales', '当地'),
(60, 2, 'facturacion-web', 'proveedores', '供应商'),
(62, 2, 'facturacion-web', 'productos', '生产'),
(64, 2, 'facturacion-web', 'familia-de-articulos', '文章的范围'),
(65, 2, 'facturacion-web', 'ventas-a-clientes', '客户销售'),
(66, 2, 'facturacion-web', 'ventas-en-el-mostrador', '销售点'),
(67, 2, 'facturacion-web', 'facturas', '发票和选票'),
(68, 2, 'facturacion-web', 'guias-de-despacho', '货运单'),
(69, 2, 'facturacion-web', 'compras-proveedores', '购物供应商'),
(70, 2, 'facturacion-web', 'tesoreria', '金库'),
(71, 2, 'facturacion-web', 'caja-diaria', '每日现金'),
(72, 2, 'facturacion-web', 'libro-diario', '日志'),
(73, 2, 'facturacion-web', 'mantenciones', '保养'),
(74, 2, 'facturacion-web', 'entidades-bancarias', '银行'),
(75, 2, 'facturacion-web', 'ubicaciones', '酿酒厂'),
(76, 2, 'facturacion-web', 'embalajes', '包装'),
(77, 2, 'facturacion-web', 'parametros-del-sistema', '系统参数'),
(78, 2, 'facturacion-web', 'salir', '返回'),
(79, 2, 'facturacion-web', 'transportes', '运输'),
(80, 2, 'facturacion-web', 'optimizar-bd', '优化BD'),
(81, 2, 'facturacion-web', 'subfamilia-de-articulos', '家庭的子项'),
(82, 2, 'facturacion-web', 'monedas', '硬币'),
(83, 2, 'facturacion-web', 'ventas', '销售'),
(84, 2, 'facturacion-web', 'cheques-por-cobrar', '支票应收款'),
(85, 2, 'facturacion-web', 'nota-de-credito', '贷项通知单'),
(86, 2, 'facturacion-web', 'tomar-pedido-a-cliente', '接受订货'),
(87, 2, 'facturacion-web', 'carga-articulos', '加载项'),
(88, 2, 'facturacion-web', 'inicio-caja-diaria', '首页每日现金'),
(89, 2, 'facturacion-web', 'cierre-caja-diaria', '每日现金关闭'),
(90, 2, 'facturacion-web', 'dibujar-facturahtml', 'HTML发票抽奖'),
(91, 2, 'facturacion-web', 'administracion', '管理'),
(92, 2, 'facturacion-web', 'perfiles', '简介'),
(93, 2, 'facturacion-web', 'grafico-de-ventas', '销售图'),
(94, 2, 'facturacion-web', 'dibujar-boleta', '投票抽奖'),
(95, 2, 'facturacion-web', 'dispositivos', '设备'),
(96, 2, 'facturacion-web', 'parametros-fm', 'FM参数'),
(97, 2, 'facturacion-web', 'dibujar-factura', 'PDF发票抽奖'),
(98, 2, 'facturacion-web', 'direcciones-de-clientes', '客户地址'),
(99, 2, 'facturacion-web', 'stock', '股票'),
(100, 2, 'facturacion-web', 'usuarios', '用户'),
(101, 2, 'facturacion-web', 'locales-usuarios', '本地用户'),
(102, 2, 'facturacion-web', 'facturas', 'Facturas'),
(103, 2, 'facturacion-web', 'guias-de-despacho', '货运单'),
(104, 2, 'facturacion-web', 'facturacion', '用品'),
(105, 2, 'facturacion-web', 'mpresoras-de-ticket', '票据打印机'),
(106, 2, 'facturacion-web', 'ver-pedidos', '查看订单'),
(107, 2, 'facturacion-web', 'extcarga', 'Carga Extrator'),
(108, 2, 'facturacion-web', 'extdatos', 'Extrator de Datos'),
(109, 2, 'facturacion-web', 'tabla-de-idiomas', '语言表'),
(110, 2, 'facturacion-web', 'traductor', '翻译者'),
(111, 1, 'facturacion-web', 'bodegas-usuarios', 'Bodegas usuarios'),
(112, 1, 'facturacion-web', 'clientes', 'Clientes'),
(113, 1, 'facturacion-web', 'interlocutores-comerciales', 'Interlocutores'),
(114, 1, 'facturacion-web', 'locales', 'Locales'),
(115, 1, 'facturacion-web', 'proveedores', 'Proveedores'),
(116, 1, 'facturacion-web', 'manual-instalacion-appserver', 'Manual de Instalacion AppServer'),
(117, 1, 'facturacion-web', 'productos', 'Productos'),
(118, 1, 'facturacion-web', 'manual-de-usuario', 'Manual de Usuario'),
(119, 1, 'facturacion-web', 'familia-de-articulos', 'Familia de Artículos'),
(120, 1, 'facturacion-web', 'ventas-a-clientes', 'Ventas Clientes'),
(121, 1, 'facturacion-web', 'ventas-en-el-mostrador', 'Punto de Venta'),
(122, 1, 'facturacion-web', 'facturas', 'Facturas y Boletas'),
(123, 1, 'facturacion-web', 'guias-de-despacho', 'Guías de Despacho'),
(124, 1, 'facturacion-web', 'compras-proveedores', 'Compras Proveedores'),
(125, 1, 'facturacion-web', 'tesoreria', 'Tesorería'),
(126, 1, 'facturacion-web', 'caja-diaria', 'Caja Diaria'),
(127, 1, 'facturacion-web', 'libro-diario', 'Libro Diario'),
(128, 1, 'facturacion-web', 'mantenciones', 'Mantenciones'),
(129, 1, 'facturacion-web', 'entidades-bancarias', 'Entidades Bancarias'),
(130, 1, 'facturacion-web', 'ubicaciones', 'Bodegas'),
(131, 1, 'facturacion-web', 'embalajes', 'Embalajes'),
(132, 1, 'facturacion-web', 'parametros-del-sistema', 'Parámetros del Sistema'),
(133, 1, 'facturacion-web', 'salir', 'Volver'),
(134, 1, 'facturacion-web', 'transportes', 'Transportes'),
(135, 1, 'facturacion-web', 'optimizar-bd', 'Optimizar BD'),
(136, 1, 'facturacion-web', 'subfamilia-de-articulos', 'SubFamilia de Artículos'),
(137, 1, 'facturacion-web', 'monedas', 'Monedas'),
(138, 1, 'facturacion-web', 'ventas', 'Ventas'),
(139, 1, 'facturacion-web', 'cheques-por-cobrar', 'Cheques por Cobrar'),
(140, 1, 'facturacion-web', 'nota-de-credito', 'Nota de Credito'),
(141, 1, 'facturacion-web', 'tomar-pedido-a-cliente', 'Tomar Pedido'),
(142, 1, 'facturacion-web', 'carga-articulos', 'Carga Articulos'),
(143, 1, 'facturacion-web', 'inicio-caja-diaria', 'Inicio Caja diaria'),
(144, 1, 'facturacion-web', 'cierre-caja-diaria', 'Cierre Caja diaria'),
(145, 1, 'facturacion-web', 'dibujar-facturahtml', 'Dibujar FacturaHTML'),
(146, 1, 'facturacion-web', 'administracion', 'Administracion'),
(147, 1, 'facturacion-web', 'perfiles', 'Perfiles'),
(148, 1, 'facturacion-web', 'grafico-de-ventas', 'Grafico de Ventas'),
(149, 1, 'facturacion-web', 'dibujar-boleta', 'Dibujar Boleta'),
(150, 1, 'facturacion-web', 'dispositivos', 'Dispositivos'),
(151, 1, 'facturacion-web', 'parametros-fm', 'Parámetros FM'),
(152, 1, 'facturacion-web', 'dibujar-factura', 'Dibujar FacturaPDF'),
(153, 1, 'facturacion-web', 'direcciones-de-clientes', 'Direcciones Clientes'),
(154, 1, 'facturacion-web', 'stock', 'Stock'),
(155, 1, 'facturacion-web', 'usuarios', 'Usuarios'),
(156, 1, 'facturacion-web', 'locales-usuarios', 'Locales Usuarios'),
(157, 1, 'facturacion-web', 'facturas', 'Facturas'),
(158, 1, 'facturacion-web', 'guias-de-despacho', 'Guías de Despacho'),
(159, 1, 'facturacion-web', 'facturacion', 'Artículos'),
(160, 1, 'facturacion-web', 'mpresoras-de-ticket', 'Impresoras de Ticket'),
(161, 1, 'facturacion-web', 'ver-pedidos', 'Ver Pedidos'),
(162, 1, 'facturacion-web', 'extcarga', 'Carga Extrator'),
(163, 1, 'facturacion-web', 'extdatos', 'Extrator de Datos'),
(164, 1, 'facturacion-web', 'tabla-de-idiomas', 'Tabla de idiomas'),
(165, 1, 'facturacion-web', 'traductor', 'Traductor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transporte`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `transporte` (
  `codtransporte` int(3) NOT NULL auto_increment,
  `nombre` varchar(50) NOT NULL,
  `fono` varchar(25) NOT NULL,
  `emailt` varchar(35) NOT NULL,
  `direccion1` varchar(50) NOT NULL,
  `direccion2` varchar(50) NOT NULL,
  `contactot` varchar(40) NOT NULL,
  `celulart` varchar(25) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codtransporte`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=13 ;

--
-- Volcar la base de datos para la tabla `transporte`
--

INSERT INTO `transporte` (`codtransporte`, `nombre`, `fono`, `emailt`, `direccion1`, `direccion2`, `contactot`, `celulart`, `borrado`) VALUES
(6, 'FEDEX', '581 2343', 'ignacia@cano.com', 'Apoquindo 7001', '', 'Ignacia Cano', '09-6786543', '0'),
(8, 'CERTIFICADO', '90768930', 'esteban@gmail.com', 'alameda 240', 'alameda 240', 'Esteban Cruz', '09-8976543', '0'),
(10, 'DHL', '5812343', 'alejandra@cano.com', 'Providencia 123', '', 'Alejandra Cano', '09-8978987', '0'),
(12, 'TURBUS', '8976543', 'patricia@segovia.com', 'Fontova 8000', '', 'Patricia Segovia', '09-5675432', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicaciones`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `ubicaciones` (
  `codubicacion` int(3) NOT NULL auto_increment,
  `nombre` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codubicacion`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=14 ;

--
-- Volcar la base de datos para la tabla `ubicaciones`
--

INSERT INTO `ubicaciones` (`codubicacion`, `nombre`, `borrado`) VALUES
(2, 'CENTRAL', '0'),
(1, 'DEFECTUOSOS', '0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `uf`
--

--
-- Estructura de tabla para la tabla `users`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vendedores`
--
DROP TABLE IF EXISTS 
CREATE TABLE IF NOT EXISTS `vendedores` (
  `codvendedor` int(5) NOT NULL auto_increment,
  `nombre` varchar(45) NOT NULL,
  `nif` varchar(20) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `codprovincia` int(2) NOT NULL default '0',
  `localidad` varchar(35) NOT NULL,
  `codpostal` varchar(5) NOT NULL,
  `telefono` varchar(14) NOT NULL,
  `movil` varchar(14) NOT NULL,
  `email` varchar(35) NOT NULL,
  `comision` float(3,2) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codvendedor`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Clientes' AUTO_INCREMENT=25 ;

--
-- Volcar la base de datos para la tabla `vendedores`
--

INSERT INTO `vendedores` (`codvendedor`, `nombre`, `nif`, `direccion`, `codprovincia`, `localidad`, `codpostal`, `telefono`, `movil`, `email`, `comision`, `borrado`) VALUES
(14, 'Oscar vazquez', '1-9', 'agustinas 1568', 13101, 'Santiago', '12345', '7359744', '092347643', 'oscarv@gmail.com', 0.05, '0'),
(23, 'yan zhao', '14.713.110-0', 'los loenoes 840', 0, '', '', '', '', '', 1.00, '1'),
(24, 'marcelo', '21.631.283-K', 'los loenoes 840', 0, '', '', '', '', '', 1.00, '0');
