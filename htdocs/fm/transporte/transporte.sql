-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tiempo de generación: 20-03-2009 a las 13:12:35
-- Versión del servidor: 5.0.51
-- Versión de PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Base de datos: `test`
-- 

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `transporte`
-- 

DROP TABLE IF EXISTS `transporte`;
CREATE TABLE `transporte` (
  `codtransporte` int(3) NOT NULL auto_increment,
  `nombre` varchar(50) NOT NULL,
  `borrado` varchar(1) NOT NULL default '0',
  PRIMARY KEY  (`codtransporte`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COMMENT='Ubicaciones' AUTO_INCREMENT=6 ;

-- 
-- Volcar la base de datos para la tabla `transporte`
-- 

INSERT INTO `transporte` VALUES (1, 'express ltda', '1');
INSERT INTO `transporte` VALUES (2, 'expressO SA', '0');
INSERT INTO `transporte` VALUES (3, 'pullman', '1');
INSERT INTO `transporte` VALUES (4, 'sarcomucosis', '1');
INSERT INTO `transporte` VALUES (5, 'Tur Bus', '0');
