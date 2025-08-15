-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tiempo de generación: 31-08-2010 a las 10:40:31
-- Versión del servidor: 5.0.51
-- Versión de PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Base de datos: `joomla`
-- 

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `vf_procesos`
-- 

CREATE TABLE `vf_procesos` (
  `CODPROCESO` varchar(30) NOT NULL default '',
  `COLV` varchar(4) default NULL,
  `DESCRIPCION` varchar(50) default NULL,
  `ESTADO` varchar(1) default NULL,
  `DTS` varchar(60) default NULL,
  PRIMARY KEY  (`CODPROCESO`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `vf_procesos`
-- 

INSERT INTO `vf_procesos` VALUES ('1', 'V1', 'Fecha Alta', '1', 'exec dbo.sp_start_job N''v1'';');
INSERT INTO `vf_procesos` VALUES ('2', 'V2', 'Fecha Baja', '1', 'exec dbo.sp_start_job N''v2'';');
INSERT INTO `vf_procesos` VALUES ('3', 'V3', 'Importe', '1', 'exec dbo.sp_start_job N''v3'';');
INSERT INTO `vf_procesos` VALUES ('4', 'V4', 'Rut', '1', 'exec dbo.sp_start_job N''v4'';');
INSERT INTO `vf_procesos` VALUES ('5', 'V5', 'ASB Tv', '1', 'exec dbo.sp_start_job N''v5'';');
INSERT INTO `vf_procesos` VALUES ('6', 'V6', 'ASB Int', '1', 'exec dbo.sp_start_job N''v6'';');
INSERT INTO `vf_procesos` VALUES ('7', 'V7', 'ASB Telef', '1', 'exec dbo.sp_start_job N''v7'';');
INSERT INTO `vf_procesos` VALUES ('8', 'V8', 'Traslape de fecha', '1', 'exec dbo.sp_start_job N''v8'';');
INSERT INTO `vf_procesos` VALUES ('9', 'V9', 'Facturacion Negativa', '1', 'exec dbo.sp_start_job N''v9'';');
INSERT INTO `vf_procesos` VALUES ('10', 'V10', 'Inconsistencia de play', '1', 'exec dbo.sp_start_job N''v10'';');
INSERT INTO `vf_procesos` VALUES ('11', 'V11', 'Cargos Duplicados', '1', 'exec dbo.sp_start_job N''v11'';');
INSERT INTO `vf_procesos` VALUES ('12', 'V12', 'Decos Duplicados', '1', 'exec dbo.sp_start_job N''v12'';');
INSERT INTO `vf_procesos` VALUES ('13', 'V13', 'Error Susp Adicionales', '1', 'exec dbo.sp_start_job N''v13'';');
INSERT INTO `vf_procesos` VALUES ('14', 'V14', 'Error Susp base o play', '1', 'exec dbo.sp_start_job N''v14'';');
INSERT INTO `vf_procesos` VALUES ('15', 'V15', 'Cuadratura Instalaciones', '1', 'exec dbo.sp_start_job N''v15'';');
INSERT INTO `vf_procesos` VALUES ('16', 'V16', 'Fecha llamada v/s fecha alta', '1', 'exec dbo.sp_start_job N''v16'';');
INSERT INTO `vf_procesos` VALUES ('17', 'V17', 'Control Plan minutos', '1', 'exec dbo.sp_start_job N''v17'';');
INSERT INTO `vf_procesos` VALUES ('18', 'V18', 'Mas de 1 Mes de cobro', '1', 'exec dbo.sp_start_job N''v18'';');
INSERT INTO `vf_procesos` VALUES ('19', 'V19', 'Anteriores al proceso', '1', 'exec dbo.sp_start_job N''v19'';');
INSERT INTO `vf_procesos` VALUES ('20', 'V20', 'Paquetes de minutos', '1', 'exec dbo.sp_start_job N''v20'';');
INSERT INTO `vf_procesos` VALUES ('21', 'V21', 'Montos Abultados', '1', 'exec dbo.sp_start_job N''v21'';');
INSERT INTO `vf_procesos` VALUES ('22', 'V22', 'Docs con saldo', '1', 'exec dbo.sp_start_job N''v22'';');
INSERT INTO `vf_procesos` VALUES ('99', 'PP', 'Proceso de Carga y Validacion', '1', 'exec dbo.sp_start_job N''CYV'';');
