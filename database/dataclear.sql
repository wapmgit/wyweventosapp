-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         5.7.33 - MySQL Community Server (GPL)
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para eventosdb
DROP DATABASE IF EXISTS `eventosdb`;
CREATE DATABASE IF NOT EXISTS `eventosdb` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_bin */;
USE `eventosdb`;

-- Volcando estructura para tabla eventosdb.asignaciones
DROP TABLE IF EXISTS `asignaciones`;
CREATE TABLE IF NOT EXISTS `asignaciones` (
  `idasignacion` int(5) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) DEFAULT NULL,
  `nombrecorto` varchar(3) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idasignacion`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.asignaciones: ~10 rows (aproximadamente)
DELETE FROM `asignaciones`;
INSERT INTO `asignaciones` (`idasignacion`, `nombre`, `nombrecorto`, `monto`) VALUES
	(1, 'HORAS EXTRAS', 'HEX', 1.000),
	(2, 'BONO NOCTUNO', 'BNO', 2.000),
	(3, 'PRIMA POR CALETEO', 'CAL', 10.000),
	(4, 'FLETE', 'FLE', 100.000),
	(5, 'RECARGO DIAS FERIADOS', 'RDF', 5.000),
	(6, 'ENFERMADAD REMUNERADA', 'ENR', 5.200),
	(7, 'VACACIONES', 'VAC', 30.000),
	(8, 'DIA ASIGNADO', 'DIA', 5.000),
	(9, 'LLENADO BOLSAS VIVERO', NULL, 0.500),
	(10, 'BONIFICACION AL MES', NULL, 80.000);

-- Volcando estructura para tabla eventosdb.cargos
DROP TABLE IF EXISTS `cargos`;
CREATE TABLE IF NOT EXISTS `cargos` (
  `idcargo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) DEFAULT NULL,
  `salario` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idcargo`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.cargos: ~8 rows (aproximadamente)
DELETE FROM `cargos`;
INSERT INTO `cargos` (`idcargo`, `nombre`, `salario`) VALUES
	(1, 'PRESIDENTE', 280.000),
	(2, 'DIRECTOR GERENTE 2', 280.000),
	(3, 'ASISTENTE ADMINISTRA', 280.000),
	(4, 'OPERADOR MAQUINA', 140.000),
	(5, 'OBRERO CAMPO', 160.000),
	(6, 'CHOFER', 320.000),
	(7, 'VICE-PRESIDENTE', 280.000),
	(8, 'ASISTENTE CONTABLE', 280.000),
	(9, 'ALMACENISTA', 160.000),
	(10, 'OBRERA (SERVICIO LIM', 120.000),
	(11, 'CAPATAZ', 252.000),
	(12, 'GERENTE DIRECTOR', 280.000),
	(13, 'VIGILANCIA', 0.000),
	(14, 'VIVERISTA', 160.000),
	(15, 'CONTRATO', 250.000),
	(16, 'OFICIO HERRARIA', 280.000),
	(17, 'OFICIO ALBANARIA', 240.000),
	(18, 'EMPLEADO', 160.000),
	(19, 'VIGILANCIA', 288.000),
	(20, 'LLENADO BOLSAS VIVER', 0.500),
	(21, 'VENTAS', 200.000),
	(22, 'ELECTRICISTA', 280.000);

-- Volcando estructura para tabla eventosdb.deducciones
DROP TABLE IF EXISTS `deducciones`;
CREATE TABLE IF NOT EXISTS `deducciones` (
  `iddeduccion` int(5) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) DEFAULT NULL,
  `nombrecorto` varchar(3) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`iddeduccion`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.deducciones: ~8 rows (aproximadamente)
DELETE FROM `deducciones`;
INSERT INTO `deducciones` (`iddeduccion`, `nombre`, `nombrecorto`, `monto`) VALUES
	(1, 'LEY DE VIVIENDA Y HABITAT (1%)', 'LDV', 12.000),
	(2, 'CAJA AHORRO', 'CAH', 1.000),
	(3, 'FONDO DE AHORRO OBLIGATORIO FA', 'FDA', 30.000),
	(4, 'CAFETIN', 'CAF', 1.000),
	(5, 'RETENCION DE IMPUESTOS SOBRE L', 'RTI', 16.000),
	(6, 'PRESTAMO CAJA DE AHORRO', 'PRC', 500.000),
	(7, 'ADELANTO SEMANA', 'ADS', 100.000),
	(8, 'VIVERES', NULL, 100.000);

-- Volcando estructura para tabla eventosdb.deposito
DROP TABLE IF EXISTS `deposito`;
CREATE TABLE IF NOT EXISTS `deposito` (
  `idregistro` int(5) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `idempresa` int(5) DEFAULT NULL,
  `kgpulpa` float(9,3) DEFAULT '0.000',
  `kgcilindro` float(9,3) DEFAULT '0.000',
  `kgsecado` float(9,3) DEFAULT '0.000',
  `kgtrilla` float(9,3) DEFAULT '0.000',
  `kgazul` float(9,3) DEFAULT '0.000',
  `humedad` float(5,2) DEFAULT '0.00',
  PRIMARY KEY (`idregistro`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.deposito: ~0 rows (aproximadamente)
DELETE FROM `deposito`;

-- Volcando estructura para tabla eventosdb.empleados
DROP TABLE IF EXISTS `empleados`;
CREATE TABLE IF NOT EXISTS `empleados` (
  `idempleado` int(5) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) DEFAULT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `fnacimiento` date DEFAULT NULL,
  `direccion` varchar(50) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `idcargo` int(5) DEFAULT NULL,
  `fechaingreso` date DEFAULT NULL,
  `foto` varchar(50) DEFAULT NULL,
  `fechaliquidacion` date DEFAULT NULL,
  PRIMARY KEY (`idempleado`)
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.empleados: ~97 rows (aproximadamente)
DELETE FROM `empleados`;
INSERT INTO `empleados` (`idempleado`, `nombre`, `apellido`, `cedula`, `fnacimiento`, `direccion`, `telefono`, `sexo`, `idcargo`, `fechaingreso`, `foto`, `fechaliquidacion`) VALUES
	(1, NULL, NULL, '1661045674', '1978-04-01', 'SANTA CRUZ de mora', '0424-7163726', 'Masculino', NULL, '2022-01-01', '20211201_223256.jpg', NULL),
	(2, 'LUIS', 'ANDRADE', '87687687', '1976-05-09', 'la rossi', '0456-8768767', 'Masculino', 1, '2022-04-26', 'sinfoto.jpg', NULL),
	(3, 'JUAN CARLOS', 'MORA MENDEZ', '1234567', '1984-01-01', 'el tabacal', '0414-45651237', 'Masculino', 3, '2021-01-01', 'sinfoto.jpg', NULL),
	(4, 'ROXANA', 'SUAREZ', '654682132', '1983-04-05', 'el mamon', '32113213232', 'Masculino', 7, NULL, 'sinfoto.jpg', NULL),
	(5, 'KELLY  YOHANA', 'ANDRADE HERNANDEZ', '25720023', '1994-05-16', 'Sector Puerto Rico', '0412-3859030', 'Femenino', 2, '2022-02-01', 'sinfoto.jpg', NULL),
	(6, 'JESUS ALBERTO', 'FERREIRA', '12487264', '2006-02-03', 'SAN FELIPE', NULL, 'Masculino', 9, '2022-01-01', 'Fenix_01.jpg', NULL),
	(7, 'MARCOS ANTONIO', 'MOLINA VERA', '1425368', '1986-06-23', 'san rafael', '0275-8956412', 'Masculino', 5, '2022-01-01', 'sinfoto.jpg', NULL),
	(8, 'WUILMER', 'NAVA', '1264583', '1995-01-01', 'tabacal', '0414-8956234', 'Masculino', 5, '2022-01-01', 'sinfoto.jpg', NULL),
	(9, 'LUISA', 'QUINTERO', '31329031', '1999-09-14', 'SANTA CRUZ DE MORA', '0414-1765573', 'Masculino', 10, '2022-01-01', 'sinfoto.jpg', NULL),
	(10, 'FRANCISCO ANTONIO', 'ESCALANTE PEREIRA', '27581102', '1975-09-25', 'SECTOR CALLE AYACUCHO SANTA CRUZ DE MORA', '0412-0389837', 'Masculino', 9, '2022-01-01', 'sinfoto.jpg', NULL),
	(11, 'GERSON ALBERTO', 'PINO MARQUEZ', '14131871', '1975-09-25', 'SECTOR EL MAMON SANTA CRUZ DE MORA', '0424-7637592', 'Masculino', 6, '2022-01-01', 'sinfoto.jpg', NULL),
	(12, 'CRISTIAN ALEJANDRO', 'CAÑAS PERNIA', '28572735', '1994-06-23', 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '0412-0751282', 'Masculino', 5, '2022-01-01', 'sinfoto.jpg', NULL),
	(13, 'WILLIAM', 'PERALTA', '19365287', '1993-05-11', 'Romero', '0414-7895644', 'Masculino', 5, '2022-05-09', '20220508_144723.jpg', NULL),
	(14, 'MARIA ALEJANDRA', 'ANDRADE MARQUEZ', '18208931', '1984-03-12', 'santa cruz de mora', '0424-7060265', 'Masculino', 8, '2018-06-18', '20210902_183001.jpg', '2022-10-28'),
	(15, 'LUIS ENRRIQUE', 'HUIZA MORA', '19046907', '1988-03-20', 'SECTOR QUEBRADA BARRO', '0412-0848257', 'Masculino', 6, '2020-07-01', 'sinfoto.jpg', NULL),
	(16, 'MARCO ANTONIO', 'GOMEZ RUJANO', '16019537', '1983-01-12', 'SECTOR LA PARADA', NULL, 'Masculino', 14, '2018-01-15', 'sinfoto.jpg', NULL),
	(17, 'ERNESTO ANTONO', 'RUJANO PAEZ', '19486445', '1990-06-28', 'SECTOR LA PARADA', '0414-9743960', 'Masculino', 14, '2018-01-10', 'sinfoto.jpg', NULL),
	(18, 'MANUEL JOSE', 'HERNANDEZ', '16019096', '1982-05-30', 'SECTOR CARMANIA', NULL, 'Masculino', 5, '2018-01-10', 'sinfoto.jpg', NULL),
	(19, 'ROXANA ANDREINA', 'PEREZ ARANDA', '21330757', '1993-06-18', 'SECTOR EL MAMON', '04147156847', 'Femenino', 3, '2020-06-15', 'sinfoto.jpg', NULL),
	(20, 'YUNIOR HUMBERTO', 'ANDRADE HERNANDEZ', '28692724', '2002-04-13', 'SECTOR LA ROSSI SANTA CRUZ DE MORA', NULL, 'Masculino', 2, '2021-06-01', 'sinfoto.jpg', NULL),
	(21, 'NORMA YUDIT', 'ARELLANO', '16020651', NULL, 'SECTOR LOS PEPOS SANTA CRUZ DE MORA', NULL, 'Femenino', 10, '2018-01-12', 'sinfoto.jpg', NULL),
	(22, 'JOSE GILBERTO', 'PERNIA CAÑAS', '17771337', '2012-01-12', 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04247663971', 'Masculino', 5, '2020-02-01', 'sinfoto.jpg', NULL),
	(23, 'JOSE GILBERTO', 'PERNIA', '8086810', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04247663971', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(24, 'PEDRO ANTONIO', 'ANDRADE', '20218941', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-5478916', 'Masculino', 5, '2021-11-15', 'sinfoto.jpg', NULL),
	(25, 'PEDRO PABLO', 'SALON', '20226402', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-5478916', 'Masculino', 5, '2021-12-15', 'sinfoto.jpg', NULL),
	(26, 'JESUS ALADINO', 'MORA', '20394027', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-5478916', 'Masculino', 5, '2021-12-15', 'sinfoto.jpg', NULL),
	(27, 'CARLOS JOSE', 'ANDRADE MORA', '26285753', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-5478916', 'Masculino', 5, '2021-12-15', 'sinfoto.jpg', NULL),
	(28, 'JESUS ALADINO', 'ANDRADE', '10900478', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-5478916', 'Masculino', 5, '2021-12-15', 'sinfoto.jpg', NULL),
	(29, 'MILENA DEL CARMEN', 'ANDRADE', '17323171', NULL, 'ALDEA CUCHILLA DE HUACAS', '0412-6844002', 'Masculino', 5, '2021-12-15', 'sinfoto.jpg', NULL),
	(30, 'JOSE OMAR', 'GUTIERREZ CALDERON', '8713346', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '0414-7010504', 'Masculino', 5, '2021-11-11', 'sinfoto.jpg', NULL),
	(31, 'AGUSTIN', 'ROJAS QUINTERO', '9202690', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04122581448', 'Masculino', 5, '2021-11-11', 'sinfoto.jpg', NULL),
	(32, 'HERY DAVID', 'ARAQUE DIAZ', '26043658', NULL, 'SECTOR LAS TORRES', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(33, 'MAURO LEONEL', 'GUTIERREZ GUTIERREZ', '15075288', NULL, 'SECTOR LOMA DE NAZARET SANTA CRUZ DE MORA', '0414-7014129', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(34, 'SAMUEL', 'RAMIREZ ZAMBRANO', '10900476', NULL, 'SECTOR EL MIRADOR SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(35, 'LUIS EDUARDO', 'PARRA GUTIERREZ', '20394399', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04247634453', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(36, 'MAURO', 'GUTIERREZ CALDERON', '8079461', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 10, '2021-11-12', 'sinfoto.jpg', NULL),
	(37, 'JOSE GREGORIO', 'CAÑAS UZCATEGUI', '25537981', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(38, 'RAIMUNDO', 'GUILLEN GONZALEZ', '8079036', NULL, 'SECTOR LAS PARCELAS PARTE ALTA SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(39, 'JUAN ALEJANDRO', 'MENDOZA GRIMALDOS', '13525829', NULL, 'ALDEA EL PORTON', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(40, 'LEONARDO JOSE', 'GUZMAN GUILLEN', '25004150', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(41, 'JULIO CESAR', 'VIVAS PEREZ', '17770951', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04268779643', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(42, 'ANDRES GILBERTO', 'ARAQUE DIAZ', '8705675', NULL, 'LAS MESAS DE SAN JOSE EL PORTON', '04126805732', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(43, 'FREDY ALEJANDRO', 'MEDINA SANTAMARIA', '23226194', NULL, 'ALDEA EL CASTILLO', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(44, 'JOSE LUIS', 'MORA ANDRADE', '17323170', NULL, 'SECTOR CALLE AYACUCHO SANTA CRUZ DE MORA', '0416-6746428', 'Masculino', 11, '2021-11-12', 'sinfoto.jpg', NULL),
	(45, 'LUIS ALEJANDRO', 'ANDRADE HERNANDEZ', '25720022', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 11, '2021-11-12', 'sinfoto.jpg', NULL),
	(46, 'DERLY JAVIER', 'GUTIERREZ GUTIERREZ', '16605010', NULL, 'SECTOR LOMA DE NAZARET SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(47, 'LUZ MARINA', 'RODRIGUEZ GUERRERO', '17770795', NULL, 'ALDEA EL CASTILLO', '0426-4634177', 'Femenino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(48, 'JOSE FELIX', 'ARAQUE VELA', '25720040', NULL, 'ALDEA EL PORTON', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(49, 'RAFAEL ENRRIQUE', 'MANRIQUE MENDEZ', '13790220', NULL, 'SECTOR QUEBRADA DEL BARRO', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(50, 'ADRIAN', 'MARQUEZ', '32561334', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(51, 'SEBASTIAN ALEXANDER', 'QUINTERO', '32716189', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '04162176909', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(52, 'MANUEL DAVID', 'MANCILLA GARCIA', '31611627', NULL, 'SECTOR LAS TORRES SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(53, 'CRISTIAN', 'PERNIA', '12458971', NULL, 'SECTOR EL PORTON', NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(54, 'YORMAN ENRIQUE', 'ARAQUE GOMEZ', '17770977', NULL, 'SECTOR LOS ANACAOS SANTA CRUZ DE MORA', '04128326755', 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(55, 'ENDERSON humberto', 'VELA ZAPATA', '32647808', NULL, 'SECTOR LAS TORRES SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(56, 'ELY SAUL', 'VELA DIAZ', '15235321', NULL, 'SECTOR LAS TORRES SANTA CRUZ DE MORA', '04128326755', 'Masculino', 5, '2021-12-11', 'sinfoto.jpg', NULL),
	(57, 'JOSE CALIXTO C', 'CAÑAS CALDERON', '12219605', NULL, 'SECTOR SANTA ROSA SANTA CRUZ DE MORA', NULL, 'Masculino', 5, '2021-11-12', 'sinfoto.jpg', NULL),
	(58, 'JOSE CALIXTO', 'CAÑAS UZCATEGUI', '25537977', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', '0412-0794085', 'Masculino', 5, '2021-12-11', 'sinfoto.jpg', NULL),
	(59, 'LUIS FERNANDO', 'VELA', '32659127', NULL, 'SECTOR LAS TORRES SANTA CRUZ DE MORA', '04125844145', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(60, 'BELKIS MARBELIS', 'HERNANDEZ MARQUEZ', '14131543', NULL, 'Sector Puerto Rico', NULL, 'Femenino', 7, '2000-01-02', 'sinfoto.jpg', NULL),
	(61, 'OSWALDO', 'SALAS', '17769773', NULL, 'SECTOR CARMANIA', NULL, 'Masculino', 18, '2021-01-01', 'sinfoto.jpg', NULL),
	(62, 'OMAR', 'GUTIERREZ', '10904338', NULL, 'SECTOR LAS PARCELAS SANTA CRUZ DE MORA', NULL, 'Masculino', 13, '2022-08-12', 'sinfoto.jpg', NULL),
	(63, 'LUIS HUMBERTO', 'ANDRADE', '12487534', '1974-07-14', 'sector puerto rico', '0424-7774175', 'Masculino', 1, '2000-01-01', 'sinfoto.jpg', NULL),
	(64, 'YEFRY', 'PERALTA', '12564234', '2023-01-01', 'SECTOR EL MAMON', NULL, 'Masculino', 5, '2023-01-01', 'sinfoto.jpg', NULL),
	(65, 'YOSELIN', 'RIVERA', '31712455', '2023-01-01', 'El Castillo Santa Cruz de Mora', NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(66, 'JOSE  AMERICO', 'CAÑAS PERNIA', '10241919', NULL, 'SECTOR LOS ANACAOS', '04162143298', 'Masculino', 5, '2023-01-01', 'sinfoto.jpg', NULL),
	(67, 'JOSE GREGORIO', 'CAÑAS MARQUEZ', '30776855', NULL, 'SECTOR LOS ANACAOS', '0416-2143298', 'Masculino', 5, '2023-01-01', 'sinfoto.jpg', NULL),
	(68, 'JAVIER', 'MONTILLA', '31021514', NULL, 'SECTOR LAS PARCELAS', '04147376297', 'Masculino', 5, '2023-01-01', 'sinfoto.jpg', NULL),
	(69, 'RAMON', 'GARCIA', '4643133', NULL, NULL, NULL, 'Masculino', 14, '2023-01-01', 'sinfoto.jpg', NULL),
	(70, 'IVAN', 'PERNIA', '24643323', NULL, NULL, NULL, 'Masculino', 14, '2023-01-01', 'sinfoto.jpg', NULL),
	(71, 'JOSE ERNESTO', 'RUJANO HERNANDEZ', '8086994', NULL, 'SECTOR QUEBRADA DEL BARRO', NULL, 'Masculino', 14, '2023-01-01', 'sinfoto.jpg', NULL),
	(72, 'DEMETRIO', 'RAMIREZ', '12485369', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(73, 'ROBERT', 'MENDEZ', '23456789', NULL, 'CUCHILLA DE HUACAS', NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(74, 'EDIR YOEL', 'MONTILLA NAVA', '18620401', '1997-08-15', 'LAGUNILLAS', '0424-7613086', 'Masculino', 22, '2024-01-01', 'sinfoto.jpg', '2024-01-12'),
	(75, 'CARLOS', 'CARRERO', '2557202', NULL, 'CUCHILLA DE HUACAS', '0000000', 'Masculino', 15, NULL, 'sinfoto.jpg', NULL),
	(76, 'ALIRIO', 'CAÑAS', '25720000', '2555-12-05', 'SANTA CRUZ DE MORA', '25720000', 'Masculino', 15, '2024-01-01', 'sinfoto.jpg', NULL),
	(77, 'JESUS', 'VILMA', '1248755', '1998-05-01', 'Santa Cruz De Mora', '1248755', 'Masculino', 15, '2024-01-01', 'sinfoto.jpg', NULL),
	(78, 'YULIMAR', 'PEREIRA MARQUEZ', '20832470', '1997-01-22', 'EL VIJAGUAL', NULL, 'Femenino', 15, '2024-01-01', 'sinfoto.jpg', NULL),
	(79, 'FELIX RAMON', 'ARAQUE VELA', '10896311', NULL, 'SECTOR LA PIEDROTA', '04120702594', 'Masculino', 5, '2023-11-11', 'sinfoto.jpg', NULL),
	(80, 'JORGUE MONTILLLA', 'MONTILLA', '28729524', NULL, 'SECTOR LAS PARCELAS', '04247017034', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(81, 'ISAIS', 'MENDEZ', '12365987', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(82, 'LUID DANIEL', 'PEREZ', '1234597', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(83, 'YOEL', 'MALDONADO QUEVARA', '26761401', NULL, 'SECTOR SANTA ROSA', '0416798361', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(84, 'JORGUE LUIS', 'RUJANO', '20217819', NULL, 'SECTOR LAS PARCELAS', '0412-1232780', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(85, 'CARLOS ALBERTO', 'NAVA CONTRERAS', '16020606', NULL, 'sector los limos', '04247591309', 'Masculino', 18, NULL, 'sinfoto.jpg', NULL),
	(86, 'CARLOS VIGILANTE', 'VIGILANTE', '15848961', NULL, NULL, NULL, 'Masculino', 19, NULL, 'sinfoto.jpg', NULL),
	(87, 'NORIS', 'VIVAS FERNANDEZ', '10897008', '1971-07-24', 'SECTOR SANTA ROSA SANTA CRUZ DE MORA', NULL, 'Femenino', 21, '2024-03-04', 'sinfoto.jpg', NULL),
	(88, 'MARIO', 'CAÑAS', '182028931', NULL, 'parcelas', NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(89, 'GREGORI YOSUET', 'ECHEVERRIA RODRIGUEZ', '30618423', NULL, 'ALDEA CUCHILLA DE HUACAS', '0424-7496167', 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(90, 'LUIS', 'RAMIREZ', '12536896', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(91, 'YONI EDUARDO', 'MARQUEZ', '30158123', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(92, 'OTROS', 'EMPLEADO', '144131333', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(93, 'DOUGLAS', 'GUTIERREZ', '18203562', NULL, NULL, NULL, 'Masculino', 5, '2024-07-15', 'sinfoto.jpg', NULL),
	(94, 'JESUS ADAN', 'RAMIREZ', '15369382', NULL, NULL, NULL, 'Masculino', 5, '2024-06-03', 'sinfoto.jpg', NULL),
	(95, 'OMAR', 'PERNIA', '12458793', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(96, 'RODRIGO', 'GUTIERREZ', '8888167', NULL, NULL, NULL, 'Masculino', 5, NULL, 'sinfoto.jpg', NULL),
	(97, 'GABRIEL', 'ANDRADE', '30255639', NULL, NULL, NULL, 'Masculino', 22, NULL, 'sinfoto.jpg', NULL);

-- Volcando estructura para tabla eventosdb.empresas
DROP TABLE IF EXISTS `empresas`;
CREATE TABLE IF NOT EXISTS `empresas` (
  `idempresa` int(5) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `rif` varchar(20) DEFAULT NULL,
  `email` varchar(20) DEFAULT NULL,
  `direccion` varchar(50) DEFAULT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `representante` varchar(50) DEFAULT NULL,
  `estatus` int(2) DEFAULT '0',
  `logo` varchar(30) DEFAULT NULL,
  `ulteventosdb` date DEFAULT '0000-00-00',
  `cont` int(5) DEFAULT '0',
  PRIMARY KEY (`idempresa`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.empresas: ~8 rows (aproximadamente)
DELETE FROM `empresas`;
INSERT INTO `empresas` (`idempresa`, `nombre`, `rif`, `email`, `direccion`, `telefono`, `representante`, `estatus`, `logo`, `ulteventosdb`, `cont`) VALUES
	(1, 'APROCANDES', 'J-411324957', 'aprocandes@gmail.com', 'QUEBRADA DEL BARRO', '04123859030', 'luis Humberto Andrade', 1, 'LOGO APROCANDES.png', '2025-03-08', 49),
	(2, 'FINCA LA PALMERA', 'V-17323170', 'joseluismora@gmail.c', 'ALDEA CUCHILLA DE HUACAS', '0424-7774175', 'Luis Humberto Andrade', 0, 'sinfoto.jpg', '2024-12-01', 47),
	(3, 'AGROINDUSTRIA FAMA DE LOS ANDES', 'J-40894281-0', NULL, 'El Castillo Santa Cruz de Mora', '0424-7774175', 'Luis Humberto Andrade', 0, 'sinfoto.jpg', '2024-09-01', 32),
	(4, 'FINCA BELLA VISTA', 'V408942810', NULL, 'El Castillo, Santa Cruz de Mora', NULL, 'Luis Alejandro Andrade', 0, 'IMG-20191121-WA0051.jpg', '2024-10-26', 39),
	(5, 'VIVERO DE CAFE', 'V12487534', 'vivero@gmail.com', 'La victoria Santa Cruz de Mora', '0424-7774175', 'Luis Humberto Andrade', 0, 'IMG-20140410-00006.jpg', '2024-11-30', 42),
	(6, 'COMPLEJO TURISTICO RECREACIONAL EL BOSQUE', 'J-303283861', 'BOSQUE@GMAIL.COM', 'SECTOR LOS LIMOS MERIDA', '0275-30602653', 'LUIS ANDRADE', 0, 'sinfoto.jpg', '2024-11-30', 44),
	(7, 'TORREFACTORA', 'J-408942810', 'aprocandes@gmail.com', 'Santa Cruz De Mora', '04247591309', 'Luis Humberto Andrade', 0, 'sinfoto.jpg', '2024-12-07', 44),
	(8, 'VIGILANCIA-GALPONES', 'J412634592', NULL, 'SANTA CRUZ DE MORA', NULL, 'LUIS ANDRADE', 0, 'sinfoto.jpg', '2024-06-29', 10);

-- Volcando estructura para tabla eventosdb.eventos
DROP TABLE IF EXISTS `eventos`;
CREATE TABLE IF NOT EXISTS `eventos` (
  `idevento` int(5) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `inicio` date DEFAULT NULL,
  `estatus` int(2) DEFAULT '0',
  `patro1` varchar(50) COLLATE utf8_bin DEFAULT 'ninguno.jpg',
  `patro2` varchar(50) COLLATE utf8_bin DEFAULT 'ninguno.jpg',
  `patro3` varchar(50) COLLATE utf8_bin DEFAULT 'ninguno.jpg',
  `patro4` varchar(20) COLLATE utf8_bin DEFAULT 'ninguno.jpg',
  PRIMARY KEY (`idevento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- Volcando datos para la tabla eventosdb.eventos: ~0 rows (aproximadamente)
DELETE FROM `eventos`;

-- Volcando estructura para tabla eventosdb.eventosdbs
DROP TABLE IF EXISTS `eventosdbs`;
CREATE TABLE IF NOT EXISTS `eventosdbs` (
  `ideventosdb` int(5) NOT NULL AUTO_INCREMENT,
  `idempresa` int(5) DEFAULT NULL,
  `documento` varchar(10) DEFAULT '0',
  `cosecha` int(2) DEFAULT '0',
  `tkg` float(9,3) DEFAULT '0.000',
  `estatus` int(2) DEFAULT '0',
  `monto` float(9,3) DEFAULT NULL,
  `desde` date DEFAULT NULL,
  `hasta` date DEFAULT NULL,
  `semana` int(3) DEFAULT NULL,
  `obs` varchar(20) DEFAULT NULL,
  `year` int(5) DEFAULT NULL,
  `creado` datetime DEFAULT NULL,
  `tasa` float(9,3) DEFAULT NULL,
  `salariobs` float(9,3) DEFAULT '0.000',
  `preciokg` float(7,2) DEFAULT '0.00',
  `user` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`ideventosdb`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.eventosdbs: ~0 rows (aproximadamente)
DELETE FROM `eventosdbs`;

-- Volcando estructura para tabla eventosdb.eventosdb_asig
DROP TABLE IF EXISTS `eventosdb_asig`;
CREATE TABLE IF NOT EXISTS `eventosdb_asig` (
  `idregistro` int(11) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `idempleado` int(5) DEFAULT NULL,
  `idasignacion` int(5) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idregistro`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.eventosdb_asig: ~0 rows (aproximadamente)
DELETE FROM `eventosdb_asig`;

-- Volcando estructura para tabla eventosdb.eventosdb_dedu
DROP TABLE IF EXISTS `eventosdb_dedu`;
CREATE TABLE IF NOT EXISTS `eventosdb_dedu` (
  `idregistro` int(11) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `idempleado` int(5) DEFAULT NULL,
  `iddeduccion` int(5) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idregistro`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.eventosdb_dedu: ~0 rows (aproximadamente)
DELETE FROM `eventosdb_dedu`;

-- Volcando estructura para tabla eventosdb.eventosdb_pago
DROP TABLE IF EXISTS `eventosdb_pago`;
CREATE TABLE IF NOT EXISTS `eventosdb_pago` (
  `idregistro` int(11) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `idempleado` int(5) DEFAULT NULL,
  `idpago` int(5) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  `total` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idregistro`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.eventosdb_pago: ~0 rows (aproximadamente)
DELETE FROM `eventosdb_pago`;

-- Volcando estructura para tabla eventosdb.evento_participante
DROP TABLE IF EXISTS `evento_participante`;
CREATE TABLE IF NOT EXISTS `evento_participante` (
  `idep` int(11) NOT NULL AUTO_INCREMENT,
  `idevento` int(5) DEFAULT NULL,
  `idparticipante` int(11) DEFAULT '0',
  `presente` int(2) DEFAULT '0',
  PRIMARY KEY (`idep`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- Volcando datos para la tabla eventosdb.evento_participante: ~0 rows (aproximadamente)
DELETE FROM `evento_participante`;

-- Volcando estructura para tabla eventosdb.ingreso_deposito
DROP TABLE IF EXISTS `ingreso_deposito`;
CREATE TABLE IF NOT EXISTS `ingreso_deposito` (
  `idingreso` int(5) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `kg` float(9,3) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`idingreso`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.ingreso_deposito: ~0 rows (aproximadamente)
DELETE FROM `ingreso_deposito`;

-- Volcando estructura para tabla eventosdb.liquidacion
DROP TABLE IF EXISTS `liquidacion`;
CREATE TABLE IF NOT EXISTS `liquidacion` (
  `idliquidacion` int(11) NOT NULL AUTO_INCREMENT,
  `idempleado` int(5) DEFAULT NULL,
  `dias` int(11) DEFAULT NULL,
  `meses` float(7,2) DEFAULT NULL,
  `desde` date DEFAULT NULL,
  `hasta` date DEFAULT NULL,
  `tasig` float(9,3) DEFAULT NULL,
  `tdedu` float(9,3) DEFAULT NULL,
  `montoacum` float(9,3) DEFAULT NULL,
  `montoliquidacion` float(9,3) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`idliquidacion`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.liquidacion: ~0 rows (aproximadamente)
DELETE FROM `liquidacion`;

-- Volcando estructura para tabla eventosdb.mediospago
DROP TABLE IF EXISTS `mediospago`;
CREATE TABLE IF NOT EXISTS `mediospago` (
  `idmediopago` int(3) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  PRIMARY KEY (`idmediopago`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.mediospago: ~4 rows (aproximadamente)
DELETE FROM `mediospago`;
INSERT INTO `mediospago` (`idmediopago`, `nombre`, `tipo`) VALUES
	(1, 'Dolares Efectivo', 1),
	(2, 'Dolares Transf.', 1),
	(3, 'Bolivares Efectivo', 2),
	(4, 'Bolivares Transf.', 2);

-- Volcando estructura para tabla eventosdb.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla eventosdb.migrations: ~2 rows (aproximadamente)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1);

-- Volcando estructura para tabla eventosdb.mov_cosecha
DROP TABLE IF EXISTS `mov_cosecha`;
CREATE TABLE IF NOT EXISTS `mov_cosecha` (
  `idmov` int(5) NOT NULL AUTO_INCREMENT,
  `idregistro` int(5) DEFAULT NULL,
  `tipo` int(3) DEFAULT NULL,
  `kg` float(9,3) DEFAULT NULL,
  `monto` float(9,3) DEFAULT '0.000',
  `descripcion` varchar(20) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`idmov`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.mov_cosecha: ~3 rows (aproximadamente)
DELETE FROM `mov_cosecha`;
INSERT INTO `mov_cosecha` (`idmov`, `idregistro`, `tipo`, `kg`, `monto`, `descripcion`, `fecha`) VALUES
	(1, 305, 1, 150.000, 0.000, NULL, '2025-09-24'),
	(2, 305, 2, 100.000, 0.000, NULL, '2025-09-24'),
	(3, 305, 3, 80.000, 0.000, NULL, '2025-09-24');

-- Volcando estructura para tabla eventosdb.participantes
DROP TABLE IF EXISTS `participantes`;
CREATE TABLE IF NOT EXISTS `participantes` (
  `idparticipante` int(5) NOT NULL AUTO_INCREMENT,
  `nombres` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `cedula` varchar(20) COLLATE utf8_bin DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8_bin DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `sexo` varchar(20) COLLATE utf8_bin DEFAULT NULL,
  `f_nacimiento` date DEFAULT NULL,
  `idestado` int(3) DEFAULT '0',
  `idmunicipio` int(3) DEFAULT '0',
  `idparroquia` int(3) DEFAULT '0',
  PRIMARY KEY (`idparticipante`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- Volcando datos para la tabla eventosdb.participantes: ~0 rows (aproximadamente)
DELETE FROM `participantes`;

-- Volcando estructura para tabla eventosdb.password_resets
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla eventosdb.password_resets: ~0 rows (aproximadamente)
DELETE FROM `password_resets`;

-- Volcando estructura para tabla eventosdb.planillas
DROP TABLE IF EXISTS `planillas`;
CREATE TABLE IF NOT EXISTS `planillas` (
  `idplanilla` int(5) NOT NULL AUTO_INCREMENT,
  `ideventosdb` int(5) DEFAULT NULL,
  `idempleado` int(5) DEFAULT NULL,
  `dias` int(3) DEFAULT NULL,
  `montodia` float(9,3) DEFAULT NULL,
  `kg` float(7,2) NOT NULL DEFAULT '0.00',
  `subtotal` float(9,3) DEFAULT NULL,
  `asignacion` float(9,3) DEFAULT NULL,
  `deduccion` float(9,3) DEFAULT NULL,
  `totalempleado` float(9,3) NOT NULL,
  `guarana` int(5) DEFAULT NULL,
  `cambur` int(5) DEFAULT NULL,
  `fumi` int(5) DEFAULT NULL,
  `manteni` int(5) DEFAULT NULL,
  PRIMARY KEY (`idplanilla`,`totalempleado`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.planillas: ~0 rows (aproximadamente)
DELETE FROM `planillas`;

-- Volcando estructura para tabla eventosdb.porcentaje
DROP TABLE IF EXISTS `porcentaje`;
CREATE TABLE IF NOT EXISTS `porcentaje` (
  `idp` int(5) NOT NULL AUTO_INCREMENT,
  `idregistro` int(5) DEFAULT NULL,
  `idsocio` int(5) DEFAULT NULL,
  `porcentaje` float(9,3) DEFAULT NULL,
  `kg` float(9,3) DEFAULT NULL,
  `kgsocio` float(9,3) DEFAULT NULL,
  `pendiente` float(9,3) DEFAULT '0.000',
  PRIMARY KEY (`idp`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.porcentaje: ~4 rows (aproximadamente)
DELETE FROM `porcentaje`;
INSERT INTO `porcentaje` (`idp`, `idregistro`, `idsocio`, `porcentaje`, `kg`, `kgsocio`, `pendiente`) VALUES
	(1, 305, 1, 50.000, 80.000, 40.000, 40.000),
	(2, 305, 2, 50.000, 80.000, 40.000, 40.000),
	(3, 305, 3, 0.000, 80.000, 0.000, 0.000),
	(4, 305, 4, 0.000, 80.000, 0.000, 0.000);

-- Volcando estructura para tabla eventosdb.prestamos
DROP TABLE IF EXISTS `prestamos`;
CREATE TABLE IF NOT EXISTS `prestamos` (
  `idprestamo` int(5) NOT NULL AUTO_INCREMENT,
  `idempleado` int(5) DEFAULT NULL,
  `dias` int(3) DEFAULT NULL,
  `monto` float(9,3) DEFAULT NULL,
  `creado` datetime DEFAULT NULL,
  `referencia` varchar(20) DEFAULT NULL,
  `montop` float(9,3) DEFAULT NULL,
  PRIMARY KEY (`idprestamo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.prestamos: ~2 rows (aproximadamente)
DELETE FROM `prestamos`;
INSERT INTO `prestamos` (`idprestamo`, `idempleado`, `dias`, `monto`, `creado`, `referencia`, `montop`) VALUES
	(1, 12, 30, -475.660, '2024-04-01 09:37:28', 'prestamo', 10.000),
	(2, 84, 260, 90.000, '2024-04-05 08:59:13', 'prestamo', 150.000);

-- Volcando estructura para tabla eventosdb.socios
DROP TABLE IF EXISTS `socios`;
CREATE TABLE IF NOT EXISTS `socios` (
  `idsocio` int(3) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`idsocio`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla eventosdb.socios: ~4 rows (aproximadamente)
DELETE FROM `socios`;
INSERT INTO `socios` (`idsocio`, `nombre`, `cedula`) VALUES
	(1, 'Humberto Andrade', 'V12487534'),
	(2, 'Alejandro Garcia', 'V9479611'),
	(3, 'Jose Luis Mora Andrade', 'V17323170'),
	(4, 'Luis Alejandro Andrade', 'V25720022');

-- Volcando estructura para tabla eventosdb.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla eventosdb.users: ~0 rows (aproximadamente)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Rujano', 'administracion@gmail.com', '$2y$10$SfTRcRZTSyG1kXprvXo4bOEYIBcm.HHpRUXOaE7vYXhqy/m0Bsfrq', 'pvBC8qnv6q6r6AMfOgV9k0zAWxoC7EgjHKlvZia1BnbmnE1KQNTgLoPX77co', '2022-05-07 02:44:47', '2022-05-07 02:44:47'),
	(2, 'Puerta', 'gerencia@gmail.com', '$2y$10$SfTRcRZTSyG1kXprvXo4bOEYIBcm.HHpRUXOaE7vYXhqy/m0Bsfrq', 'sC7vboBbzTtwqRgaSjkfWOWEZIIGbi37o1RQY9sRfoYFZzKDiuyQQVQGho1C', '2022-05-07 04:26:22', '2022-05-07 04:26:22');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
