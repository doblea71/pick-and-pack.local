-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tiempo de generación: 31-08-2010 a las 10:40:05
-- Versión del servidor: 5.0.51
-- Versión de PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Base de datos: `joomla`
-- 

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `vf_detalle`
-- 

CREATE TABLE `vf_detalle` (
  `CICLO` int(11) NOT NULL default '0',
  `ANO` int(11) NOT NULL default '0',
  `PERIODO` int(11) NOT NULL default '0',
  `FECHAPROCESO` date NOT NULL default '0000-00-00',
  `VERSION` int(11) NOT NULL default '0',
  `RUT` varchar(20) default NULL,
  `V1` int(11) default NULL,
  `V2` int(11) default NULL,
  `V3` int(11) default NULL,
  `V4` int(11) default NULL,
  `V5` int(11) default NULL,
  `V6` int(11) default NULL,
  `V7` int(11) default NULL,
  `V8` int(11) default NULL,
  `V9` int(11) default NULL,
  `V10` int(11) default NULL,
  `V11` int(11) default NULL,
  `V12` int(11) default NULL,
  `V13` int(11) default NULL,
  `V14` int(11) default NULL,
  `V15` int(11) default NULL,
  `V16` int(11) default NULL,
  `V17` int(11) default NULL,
  `V18` int(11) default NULL,
  `V19` int(11) default NULL,
  `V20` int(11) default NULL,
  `V21` int(11) default NULL,
  `V22` int(11) default NULL,
  `V23` int(11) default NULL,
  `V24` int(11) default NULL,
  `V25` int(11) default NULL,
  PRIMARY KEY  (`CICLO`,`ANO`,`PERIODO`,`FECHAPROCESO`,`VERSION`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `vf_detalle`
-- 

