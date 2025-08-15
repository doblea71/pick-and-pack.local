<?php

CREATE TABLE IF NOT EXISTS `facturas` (
  `codfactura` int(11) NOT NULL auto_increment,
  `fecha` date NOT NULL,
  `iva` tinyint(4) NOT NULL,
  `codcliente` int(5) NOT NULL,
  `coddir` int(5) NOT NULL,
  `codvendedor` int(5) NOT NULL,
  `estado` varchar(1) NOT NULL default '0',
  `totalfactura` float NOT NULL,
  `fechavencimiento` date NOT NULL default '0000-00-00',
  `borrado` varchar(1) NOT NULL default '0',
  `codtransportef` int(5) default NULL,
  `codformapagof` int(5) default NULL,
  `descuentototal` int(5) default NULL,
  `numfacturaimpresa` int(11) NOT NULL default '0',
  `observacion` text,
  `tipofactura` varchar(1) NOT NULL default 'A',
  `cuotas` int(1) NOT NULL default '1',
  `boleta` int(11) NOT NULL default '0',
  PRIMARY KEY  (`codfactura`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='facturas de ventas a clientes' AUTO_INCREMENT=96 ;



?>	