
<?php
    function CreaTablasFm( $mysqli, $rut_emi, $loc_actual ) {

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS caja_$rut_emi (
            id int(8) NOT NULL AUTO_INCREMENT,
            fecha datetime DEFAULT NULL,
            codloc int(5) NOT NULL,
            codforp int(2) NOT NULL,
            totciva int(11) NOT NULL DEFAULT 0,
            tipodoc varchar(3) NOT NULL,
            numdoc int(5) NOT NULL DEFAULT 0,
            rutdoc varchar(20) NOT NULL,
            rznsoc varchar(50) NOT NULL,
            coduser varchar(50) NOT NULL DEFAULT '0',
            ambiente int(5) NOT NULL DEFAULT 0,
            PRIMARY KEY (id)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci COMMENT='Movimientos diarios'
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS carga_articulos_$rut_emi (
            id  int(11) NOT NULL auto_increment,
            codprod  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            descrip  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            familia  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            prov1  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            stock  int(5) NOT NULL,
            stockmin  int(5) NOT NULL,
            precio_bodega  int(5) NOT NULL,
            precio_tienda  int(5) NOT NULL,
            precio3  int(5) NOT NULL,
            subfamilia1  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            subfamilia2  varchar(50) character set utf8 collate utf8_unicode_ci NOT NULL,
            preciocompra  int(5) NOT NULL default '0',
            fechacompra  date NOT NULL,
            embalaje  varchar(30) character set utf8 collate utf8_unicode_ci NOT NULL,
            unidadescaja  int(8) NOT NULL default '1',
            imagen  varchar(20) character set utf8 collate utf8_unicode_ci NOT NULL,
            folio  int(5) NOT NULL,
            rutproveedor1  varchar(20) character set utf8 collate utf8_unicode_ci NOT NULL,
            bodega  varchar(80) character set utf8 collate utf8_unicode_ci NOT NULL,
            codigobarras  varchar(20) character set utf8 collate utf8_unicode_ci NOT NULL,
            excento  int(1) NOT NULL default '0',
            PRIMARY KEY  (id)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Carga de Articulos' AUTO_INCREMENT=1;
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS stock_productos_$rut_emi (
            id  int(11) NOT NULL auto_increment,
            codproducto  int(10) NOT NULL default '0',
            codubicacion  int(5) NOT NULL default '0',
            cantidad  float(10,3) NOT NULL default '0.000',
            referencia  varchar(20) NOT NULL,
            descripcion  varchar(60) NOT NULL,
            codpro  int(5) NOT NULL,
            nompro  varchar(50) NOT NULL,
            PRIMARY KEY  (id),
            KEY  codproducto  (codproducto),
            KEY  codubicacion  (codubicacion)
            ) ENGINE=MyISAM  DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC COMMENT='stock_productos' AUTO_INCREMENT=1
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS clientes_$rut_emi (
            codcliente  int(5) NOT NULL AUTO_INCREMENT,
            nombre  varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            nif  varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            direccion  varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            codprovincia  int(2) NOT NULL DEFAULT 0,
            localidad  varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            codformapago  int(2) NOT NULL DEFAULT 0,
            codentidad  int(2) NOT NULL DEFAULT 0,
            cuentabancaria  varchar(25) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            codpostal  varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            telefono  varchar(25) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            movil  varchar(25) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            email  varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            web  varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            codvendedor  int(5) NOT NULL,
            codtransporte  int(5) NOT NULL,
            codcategoria  int(3) NOT NULL,
            contacto  varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            borrado  varchar(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '0',
            codpais  int(2) NOT NULL,
            girocliente  varchar(80) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            notas  text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
            dctoc  int(2) NOT NULL DEFAULT 0,
            codtarifa  int(2) NOT NULL DEFAULT 0,
            userj  int(2) NOT NULL,
            saldo  int(11) NOT NULL,
            rut_emi  varchar(20) DEFAULT NULL,
            loc_emi  int(11) DEFAULT NULL,
            PRIMARY KEY ( codcliente )
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Clientes'
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS pedidos_$rut_emi (
            codpedido int(11) NOT NULL AUTO_INCREMENT,
            rut_emi varchar(20) NOT NULL,
            loc_emi int(5) NOT NULL,
            fecha date,
            iva tinyint(4) NOT NULL,
            codcliente int(5) NOT NULL,
            coddir int(5) NOT NULL,
            codvendedor int(5) NOT NULL,
            estado varchar(1) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '0',
            totalfactura int(11) NOT NULL,
            fechavencimiento date,
            borrado varchar(1) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '0',
            codtransportef int(5) DEFAULT NULL,
            codformapagof int(5) DEFAULT NULL,
            descuentototal int(5) DEFAULT NULL,
            numfacturaimpresa int(11) DEFAULT NULL,
            observacion text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            local int(5) NOT NULL,
            impresora int(5) NOT NULL DEFAULT 1,
            PRIMARY KEY (codpedido)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Pedidos'
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS pedidolinea_$rut_emi (
            codpedido int(11) NOT NULL,
            numlinea int(4) NOT NULL AUTO_INCREMENT,
            codfamilia int(3) NOT NULL,
            codigo varchar(15) NOT NULL,
            cantidad decimal(20,3) DEFAULT NULL,
            precio decimal(20,3) DEFAULT NULL,
            importe decimal(20,3) DEFAULT NULL,
            dcto tinyint(4) NOT NULL,
            bodega int(11) NOT NULL DEFAULT 0,
            glosa varchar(150) NOT NULL,
            pre_iva decimal(20,3) DEFAULT NULL,
            importe_iva int(11) NOT NULL DEFAULT 0,
            cod_impto int(5) NOT NULL DEFAULT 0,
            por_impto decimal(20,3) DEFAULT 0.000,
            ret_impto int(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (codpedido, numlinea)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci COMMENT='lineas de pedido';
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS facturas_$rut_emi (
            codfactura  int(11) NOT NULL AUTO_INCREMENT,
            rut_emi  varchar(20) NOT NULL,
            loc_emi  int(5) NOT NULL,
            fecha  date,
            iva  tinyint(4) NOT NULL,
            codcliente  int(5) NOT NULL,
            coddir  int(5) NOT NULL,
            codvendedor  int(5) NOT NULL,
            estado  varchar(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '0',
            totalfactura  int(11) NOT NULL,
            fechavencimiento  date,
            borrado  varchar(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '0',
            codtransportef  int(5) DEFAULT NULL,
            codformapagof  int(5) DEFAULT NULL,
            descuentototal  double(16,6) DEFAULT NULL,
            numfacturaimpresa  int(11) NOT NULL DEFAULT 0,
            observacion  text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
            cuotas  int(1) DEFAULT 1,
            boleta  int(11) NOT NULL DEFAULT 0,
            local  int(5) NOT NULL,
            codfactmp  int(11) NOT NULL DEFAULT 0,
            tipodte  varchar(2) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            trackid  varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            guia  int(11) NOT NULL DEFAULT 0,
            contactof  varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            comentario  text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            PRIMARY KEY (codfactura)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci COMMENT='Facturas y Boletas de ventas'
        ";        
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente= "CREATE TABLE IF NOT EXISTS factulinea_$rut_emi (
            codfactura  int(11) NOT NULL,
            numlinea  int(4) NOT NULL AUTO_INCREMENT,
            codfamilia  int(3) NOT NULL,
            codigo  varchar(20) NOT NULL,
            cantidad  decimal(20,3) DEFAULT NULL,
            precio  decimal(20,3) DEFAULT NULL,
            importe  decimal(20,3) DEFAULT NULL,
            dcto  tinyint(4) NOT NULL,
            bodega  int(11) NOT NULL DEFAULT 0,
            glosa  varchar(500) NOT NULL,
            pre_iva  decimal(20,3) DEFAULT NULL,
            importe_iva  int(11) NOT NULL DEFAULT 0,
            cod_impto  int(5) NOT NULL DEFAULT 0,
            por_impto  decimal(20,3) DEFAULT 0.000,
            ret_impto  int(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (codfactura, numlinea)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci COMMENT='Detalle de Facturas y Boletas';
        ";        
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS  direcciones_$rut_emi (
            coddireccion  int(2) NOT NULL AUTO_INCREMENT,
            codcliente  int(2) NOT NULL,
            direccion  varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            dircodpais  int(2) NOT NULL,
            dircodprovincia  varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            dirlocalidad  varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            dircodpostal  varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '0',
            dirtelefono  varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            dirmovil  varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            diremail  varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            borrado  varchar(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '0',
            codvendedorc  int(2) NOT NULL,
            coddircliente  varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            rut  varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
            rut_emi  varchar(20) DEFAULT NULL,
            loc_emi  int(11) DEFAULT NULL,
            PRIMARY KEY ( coddireccion )
        ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Direcciones'
        ";    
        $mysqli->query($queryCreaCliente);

        if ( $loc_actual>1 ) {
            $queryCreaCliente = "CREATE TABLE IF NOT EXISTS articulos_".$rut_emi."_".$loc_actual." (";
        } else {
            $queryCreaCliente = "CREATE TABLE IF NOT EXISTS articulos_$rut_emi (";
        }
        $queryCreaCliente.= "
            codarticulo  int(10) NOT NULL AUTO_INCREMENT,
            codfamilia  int(5) NOT NULL,
            codsubfamilia  int(5) NOT NULL,
            referencia  varchar(20) NOT NULL,
            descripcion  text NOT NULL,
            impuesto  float(10,2) NOT NULL DEFAULT 0.00,
            codproveedor1  int(5) NOT NULL DEFAULT 1,
            codproveedor2  int(5) NOT NULL,
            descripcion_corta  varchar(30) NOT NULL,
            codubicacion  int(3) NOT NULL,
            stock  int(10) NOT NULL,
            stock_minimo  int(8) NOT NULL,
            aviso_minimo  varchar(1) NOT NULL DEFAULT '0',
            datos_producto  varchar(200) NOT NULL,
            fecha_alta  date,
            codembalaje  int(3) NOT NULL,
            unidades_caja  int(8) NOT NULL,
            precio_ticket  varchar(1) NOT NULL DEFAULT '0',
            modificar_ticket  varchar(1) NOT NULL DEFAULT '0',
            observaciones  text NOT NULL,
            precio_compra  float(10,2) DEFAULT NULL,
            precio_almacen  float(10,2) DEFAULT NULL,
            precio_tienda  float(10,2) DEFAULT NULL,
            precio_pvp  float(10,2) DEFAULT NULL,
            precio_iva  float(10,2) DEFAULT NULL,
            codigobarras  varchar(15) NOT NULL,
            imagen  varchar(200) NOT NULL,
            borrado  varchar(1) NOT NULL DEFAULT '0',
            codmonedaa  int(5) DEFAULT NULL,
            xllegar  int(10) NOT NULL,
            fechallegada  date,
            fechacompra  date,
            precio_cataiva  float(10,2) DEFAULT NULL,
            precio_catalogo  float(10,2) DEFAULT NULL,
            subfamilia3  int(5) NOT NULL,
            calculo  float(5,3) NOT NULL DEFAULT 0.000,
            margen_detalle  smallint(3) NOT NULL DEFAULT 0,
            margen_mayor  smallint(3) NOT NULL DEFAULT 0,
            margen_embalaje  smallint(6) NOT NULL DEFAULT 0,
            excento  int(1) NOT NULL DEFAULT 0,
            PRIMARY KEY ( codarticulo ),
            FULLTEXT KEY  referencia  ( referencia )
        ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci COMMENT='Articulos'
        ";    
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS proveedores_$rut_emi (
            codproveedor  int(5) NOT NULL auto_increment,
            nombre  varchar(45) NOT NULL,
            nif  varchar(20) NOT NULL,
            direccion  varchar(50) NOT NULL,
            codprovincia  varchar(35) NOT NULL,
            localidad  varchar(35) NOT NULL,
            codentidad  varchar(40) NOT NULL,
            cuentabancaria  varchar(25) NOT NULL,
            codpostal  varchar(5) NOT NULL,
            telefono  varchar(25) NOT NULL,
            movil  varchar(25) NOT NULL,
            email  varchar(35) NOT NULL,
            web  varchar(45) NOT NULL,
            factorprecio  float DEFAULT NULL,
            borrado  varchar(1) NOT NULL DEFAULT '0',
            codmoneda  int(2) NOT NULL,
            swiftentidad  varchar(15) NOT NULL,
            codintermediario  int(2) NOT NULL,
            swiftintermediario  varchar(15) NOT NULL,
            codpais  int(2) NOT NULL,
            notasp  text DEFAULT NULL,
            contactop  varchar(40) NOT NULL,
            giro  varchar(100) NOT NULL,
            PRIMARY KEY  ( codproveedor )
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci COMMENT='Proveedores' AUTO_INCREMENT=1 
        ";
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS ncred_$rut_emi (
            coddoc  int(11) NOT NULL auto_increment,
            codfactura  int(11) default NULL,
            rut_emi  varchar(20) NOT NULL,
            loc_emi  int(5) NOT NULL,
            fecha  date,
            iva  tinyint(4) NOT NULL default '0',
            codcliente  int(5) default '0',
            coddir  int(5) NOT NULL,
            estado  varchar(1) default '1',
            totaldoc  int(11) NOT NULL,
            borrado  varchar(1) NOT NULL default '0',
            codvendedor  int(5) NOT NULL,
            codtransporte  int(5) default NULL,
            codformapago  int(5) default NULL,
            descuentototal  double(16,6) default NULL,
            numdocimpreso  int(11) default NULL,
            observacion  text,
            tipodoc  varchar(1) NOT NULL default 'A',
            fechavencimiento  date,
            cuotas  int(1) NOT NULL default '1',
            boleta  int(11) NOT NULL default '0',
            local  int(5) NOT NULL,
            tipodte  varchar(2) character set utf8 collate utf8_unicode_ci NOT NULL,
            trackid  varchar(20) character set utf8 collate utf8_unicode_ci NOT NULL,
            codref  int(1) NOT NULL default '0',
            dice  varchar(100) NOT NULL,
            debedecir  varchar(100) NOT NULL,
            PRIMARY KEY  ( coddoc )
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Notas de credito' AUTO_INCREMENT=1
        ";
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS ncred_linea_$rut_emi (
            coddoc  int(11) NOT NULL default '0',
            numlinea  int(4) NOT NULL auto_increment,
            codfamilia  int(3) default NULL,
            codigo  varchar(20) default NULL,
            cantidad  decimal(20,3) default NULL,
            precio  decimal(20,3) default NULL,
            importe  decimal(20,3) default NULL,
            dcto  tinyint(4) NOT NULL default '0',
            bodega  int(11) NOT NULL default '0',
            glosa  varchar(150) character set utf8 collate utf8_unicode_ci NOT NULL,
            cod_impto  int(5) NOT NULL default '0',
            por_impto  decimal(20,3) default '0.000',
            ret_impto  int(1) NOT NULL default '0',
            PRIMARY KEY  ( coddoc, numlinea )
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 
        ";
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS guias_$rut_emi (
            coddoc  int(11) NOT NULL auto_increment,
            codfactura  int(11) NOT NULL default '0',
            rut_emi  varchar(20) NOT NULL,
            loc_emi  int(5) NOT NULL,
            fecha  date,
            iva  tinyint(4) NOT NULL default '0',
            codcliente  int(5) default '0',
            coddir  int(5) NOT NULL,
            estado  varchar(1) default '1',
            totaldoc  int(11) NOT NULL,
            borrado  varchar(1) NOT NULL default '0',
            codvendedor  int(5) NOT NULL,
            codtransporte  int(5) default NULL,
            codformapago  int(5) default NULL,
            descuentototal  double(16,6) default NULL,
            numdocimpreso  int(11) NOT NULL default '0',
            observacion  text,
            tipodoc  varchar(1) NOT NULL default 'A',
            fechavencimiento  date,
            cuotas  int(1) NOT NULL default '1',
            boleta  int(11) NOT NULL default '0',
            local  int(5) NOT NULL,
            parafacturar  varchar(1) NOT NULL,
            tipodte  varchar(2) character set utf8 collate utf8_unicode_ci NOT NULL,
            trackid  varchar(20) character set utf8 collate utf8_unicode_ci NOT NULL,
            codtraslado  int(1) NOT NULL default '0',
            tipodespacho  int(1) NOT NULL,
            anulado  int(2) NOT NULL default '0',
            PRIMARY KEY  (coddoc)
            ) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='guias de despacho a clientes' AUTO_INCREMENT=1
        ";
        $mysqli->query($queryCreaCliente);

        $queryCreaCliente = "CREATE TABLE IF NOT EXISTS guias_linea_$rut_emi (
            coddoc  int(11) NOT NULL default '0',
            numlinea  int(4) NOT NULL auto_increment,
            codfamilia  int(3) default NULL,
            codigo  varchar(20) default NULL,
            cantidad  decimal(20,3) default NULL,
            precio  decimal(20,3) default NULL,
            importe  decimal(20,3) default NULL,
            dcto  tinyint(4) NOT NULL default '0',
            bodega  int(11) NOT NULL default '0',
            glosa  varchar(150) character set utf8 collate utf8_unicode_ci NOT NULL,
            cod_impto  int(5) NOT NULL default '0',
            por_impto  decimal(20,3) default '0.000',
            ret_impto  int(1) NOT NULL default '0',
            PRIMARY KEY  (coddoc, numlinea)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1
        ";
        $mysqli->query($queryCreaCliente);
    }    

?>

