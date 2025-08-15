
CREATE TABLE `cingresostmp` (
  `codfactura`   int AUTO_INCREMENT NOT NULL,
  `fecha`        date NOT NULL,
  `observacion`  text,
  /* Keys */
  PRIMARY KEY (`codfactura`)
) ENGINE = MyISAM
  COMMENT = 'temporal de comprobantes de ingreso';
  
  CREATE TABLE `cingresoslineatmp` (
  `codcingreso`   int NOT NULL,
  `numlinea`      int(4) AUTO_INCREMENT NOT NULL,
  `codmediopago`  int NOT NULL,
  `codbanco`      int NOT NULL,
  `monto`         float NOT NULL,
  `serie`         varchar(20) NOT NULL,
  `fecha`         date NOT NULL,
  `debehaber`     char,
  `factura`       int,
  /* Keys */
  PRIMARY KEY (`codcingreso`, `numlinea`)
) ENGINE = MyISAM
  COMMENT = 'Temporal de linea de comprobantes de ingreso';
  
  CREATE TABLE `cingresoslinea` (
  `codcingreso`   int NOT NULL,
  `numlinea`      int(4) AUTO_INCREMENT NOT NULL,
  `codmediopago`  int NOT NULL,
  `codbanco`      int NOT NULL,
  `monto`         float NOT NULL,
  `serie`         varchar(20) NOT NULL,
  `fecha`         date NOT NULL,
  `debehaber`     char,
  `factura`       int,
  /* Keys */
  PRIMARY KEY (`codcingreso`, `numlinea`)
) ENGINE = MyISAM
  COMMENT = 'lineas de comprobante de ingreso';
  
  
CREATE TABLE `cingresos` (
  `codfactura`         int AUTO_INCREMENT NOT NULL,
  `fecha`              date NOT NULL,
  `iva`                tinyint NOT NULL,
  `codcliente`         int(5) NOT NULL,
  `coddir`             int(5) NOT NULL,
  `codvendedor`        int(5) NOT NULL,
  `estado`             varchar(1) NOT NULL DEFAULT '0',
  `totalfactura`       float NOT NULL,
  `fechavencimiento`   date NOT NULL DEFAULT '0000-00-00',
  `borrado`            varchar(1) NOT NULL DEFAULT '0',
  `codtransportef`     int(5),
  `codformapagof`      int(5),
  `descuentototal`     int(5),
  `numfacturaimpresa`  int,
  `observacion`        text,
  /* Keys */
  PRIMARY KEY (`codfactura`)
) ENGINE = MyISAM
  COMMENT = 'Comprobantes de ingreso';
