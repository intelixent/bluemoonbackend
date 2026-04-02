-- Adminer 4.8.1 MySQL 8.4.3 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `advance_master`;
CREATE TABLE `advance_master` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `amount` float NOT NULL,
  `remarks` mediumtext,
  `adv_date` date NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `declined_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `date` date NOT NULL,
  `in_time` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `out_time` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lat` float DEFAULT NULL,
  `lon` float DEFAULT NULL,
  `out_lat` float DEFAULT NULL,
  `out_lon` float DEFAULT NULL,
  `in_address` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `out_address` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `permission` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `city_master`;
CREATE TABLE `city_master` (
  `city_code` int NOT NULL AUTO_INCREMENT,
  `city_name` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`city_code`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `city_master` (`city_code`, `city_name`, `status`) VALUES
(1,	'.',	2),
(2,	'ADIRAMPATTINAM',	0),
(3,	'AKKUR',	0),
(6,	'ALANGULAM(TIRUNELVELI)',	0),
(8,	'AMBASAMUDRAM',	0),
(10,	'AMMAPET',	0),
(11,	'ANDIMADAM',	0),
(12,	'ANJUGIRAMAM',	0),
(14,	'ANNAVASAL',	0),
(15,	'ANNUR',	0),
(16,	'ARALVAIMOZHI',	0),
(17,	'ARANI',	0),
(18,	'ARANTHANGI',	0),
(20,	'ARAVAKURICHI',	0),
(22,	'ARIYALUR',	0),
(23,	'ARUMUGANERI',	0),
(24,	'ARUPPUKOTTAI',	0),
(25,	'HARUR',	0),
(27,	'ATTUR (SALEM)',	0),
(28,	'AUNDIMADAM',	0),
(29,	'AUNDIPATTI',	0),
(30,	'AUTHOR (TUTICORIN)',	0),
(31,	'AVALURPETTAI',	0),
(32,	'AVINASHI',	0),
(33,	'AYYALUR',	0),
(34,	'AYYAMPALAYAM',	0),
(35,	'AYYAMPATTAI',	0),
(36,	'AYYANKOTTAI',	0),
(37,	'BANGALORE',	0),
(38,	'BATLAGUNDU',	0),
(39,	'BHAVANI',	0),
(40,	'BHUVANAGIRI',	0),
(41,	'BODINAYAKANUR',	0),
(42,	'BOMMIDI',	0),
(44,	'CHEKKANOORANI',	0),
(46,	'CHENGAM',	0),
(47,	'CHENNAI',	0),
(48,	'CHETHYATHOPPU',	0),
(49,	'CHETPET',	0),
(51,	'CHIDAMBARAM',	0),
(52,	'CHINNA DHARAPURAM',	0),
(53,	'CHINNALAPATTI',	0),
(54,	'CHINNAMANUR',	0),
(55,	'CHINNASALEM',	0),
(56,	'SHOLAVANDAN',	0),
(58,	'COIMBATORE',	0),
(59,	'COLACHEL',	0),
(60,	'CUDDALORE',	0),
(61,	'CUMBAM',	0),
(64,	'DEVAKOTTAI',	0),
(65,	'DEVARAM',	0),
(66,	'DEVIKAPURAM',	0),
(67,	'DHARAPURAM',	0),
(68,	'DHARMAPURI',	0),
(69,	'DINDIGUL',	0),
(71,	'DURAIYUR',	0),
(72,	'EARAL',	0),
(73,	'EDAPADI',	0),
(74,	'ELAVANASUNKOTTAI',	0),
(75,	'ELUMALAI',	0),
(77,	'ERIODU',	0),
(78,	'ERODE',	0),
(79,	'ERUVADI(TIRUNELVELI)',	0),
(81,	'ETTAYAPURAM',	0),
(82,	'GINGEE',	0),
(84,	'GOPI',	0),
(85,	'GUDALUR',	0),
(88,	'HOSUR',	0),
(90,	'IDAIKKAL',	0),
(91,	'ILAYANGUDI',	0),
(92,	'ILUPPUR',	0),
(93,	'ITTA MOZHI',	0),
(94,	'JADERPALAYAM',	0),
(95,	'JAGATHAPATNAM',	0),
(96,	'JALAKANDAPURAM',	0),
(97,	'JAYANKONDAM',	0),
(100,	'KABISTHALAM',	0),
(101,	'KADAIYANALLUR',	0),
(102,	'KADAYAM',	0),
(103,	'KALAIYARKOVIL',	0),
(104,	'KALIAKKAVILAI',	0),
(105,	'KALLAKURICHI',	0),
(107,	'KALLIDAIKURICHI',	0),
(108,	'KALLIKUDI',	0),
(109,	'KALLIMANTHAYAM',	0),
(110,	'KALUGUMALAI',	0),
(112,	'KANKEYAM',	0),
(113,	'KANNIVADI',	0),
(114,	'KANTHARVAKOTTAI',	0),
(115,	'KARAIKAL',	0),
(116,	'KARAIKUDI',	0),
(117,	'KARAMADAI',	0),
(119,	'KAREEYAPATTI',	0),
(121,	'KARIVALAMVANTHANALLUR',	0),
(122,	'KARUMATHAMPATTI',	0),
(124,	'KARUMATHUR',	0),
(125,	'KARUR',	0),
(126,	'KARUVAPALAMKURICHI',	0),
(127,	'KATTUMANNAR KOVIL',	0),
(128,	'KAVAL KINARU',	0),
(129,	'KAVARIPATNAM',	0),
(131,	'KAVUNDAMPADI',	0),
(132,	'KAYALPATTINAM',	0),
(133,	'KAYATHAR',	0),
(135,	'KILVELULR',	0),
(136,	'KINATHUKADAVU',	0),
(137,	'KODAIKANAL',	0),
(138,	'KODAIROAD',	0),
(139,	'KODUMUDI',	0),
(140,	'KODUVAI',	0),
(142,	'KOLLIDAM',	0),
(143,	'KOMBAI',	0),
(145,	'KOODANKULAM',	0),
(146,	'KOOMAPATTI',	0),
(147,	'KOTTAIPATTINAM',	0),
(149,	'KOTTAMPATTY',	0),
(150,	'KOTTANATHAMPATTY',	0),
(152,	'KOVILOOR',	0),
(153,	'KOVILPATTI',	0),
(154,	'KOVILPATTI(TRICHY)',	0),
(157,	'KRISHNAGIRI',	0),
(158,	'KRISHNANKOVIL',	0),
(159,	'KUDAVASAL',	0),
(160,	'KUDIMANGALAM',	0),
(161,	'KUGLIYAMPARAI',	0),
(162,	'KULASEKARAM',	0),
(163,	'KULITHALAI',	0),
(164,	'KUMBAKONAM',	0),
(165,	'KUNDADAM',	0),
(166,	'KUNNATHUR',	0),
(167,	'KURUKUSALAI',	0),
(168,	'KURUMBUR',	0),
(169,	'KUTHALAM',	0),
(171,	'LALGUDI',	0),
(172,	'LEBAIKUDI KADU',	0),
(174,	'M.REDDIAPATTY',	0),
(175,	'MADATHUKULAM',	0),
(176,	'MADUKARAI',	0),
(177,	'MADUKKUR',	0),
(178,	'MADURAI',	0),
(181,	'MANAMADURAI',	0),
(182,	'MANAMELKUDI',	0),
(183,	'MANAPARAI',	0),
(185,	'MANNARGUDI',	0),
(187,	'MARANDAHALLI',	0),
(188,	'MARKAMPATTY',	0),
(189,	'MARTHANDAM',	0),
(190,	'MAYILADUTHURAI',	0),
(191,	'MECHERY',	0),
(192,	'MEENSURUTI',	0),
(195,	'MELUR',	0),
(196,	'METTUPALAYAM',	0),
(197,	'METTUR DAM',	0),
(198,	'MEYGANAPURAM',	0),
(199,	'MOHANUR',	0),
(200,	'MONDAY MARKET',	0),
(201,	'MULANUR',	0),
(202,	'MUSHIRI',	0),
(204,	'MUTHUR',	0),
(205,	'MUTHUPET',	0),
(207,	'NACHIARKOVIL',	0),
(208,	'NAGALAPURAM',	0),
(209,	'NAGAPATNAM',	0),
(210,	'NAGARI',	0),
(211,	'NAGERCOIL',	0),
(212,	'NAMAKKAL',	0),
(213,	'NAMBIYUR',	0),
(214,	'NANNILAM',	0),
(215,	'NATTHAM',	0),
(216,	'NAZARETH',	0),
(218,	'NEEDAMANGALAM',	0),
(219,	'NEYVELI',	0),
(220,	'NILA KOTTAI',	0),
(221,	'OMALUR',	0),
(222,	'OORMECHIKULAM',	0),
(224,	'ORATTHANADU',	0),
(225,	'OTTAIPITARAM',	0),
(226,	'OTTANCHATRAM',	0),
(227,	'OTTHAKKADAI',	0),
(228,	'P.PULIAMPATTI',	0),
(229,	'P.VELLORE',	0),
(230,	'PAADALUR',	0),
(231,	'PALACODE',	0),
(232,	'PALAKKAD',	0),
(233,	'PALANI',	0),
(234,	'PALLAPATTI',	0),
(235,	'PALAYAM',	0),
(236,	'PALAYAMKOTTAI',	0),
(237,	'PALLADAM',	0),
(238,	'PALLAMEDU',	0),
(239,	'PANAKUDI',	0),
(240,	'PANRUTI',	0),
(241,	'PAPANASAM',	0),
(242,	'PAPARAPATTI',	0),
(244,	'PATTIVEERANPATTI',	0),
(245,	'PATTUKOTTAI',	0),
(246,	'PAVOORCHATRAM',	0),
(247,	'PENNADAM',	0),
(248,	'PENNAGARAM',	0),
(249,	'PERAMBALUR',	0),
(250,	'PERAVOORANI',	0),
(253,	'PERIYAKULAM',	0),
(254,	'PERIYUR',	0),
(256,	'PERUNDURAI',	0),
(257,	'PETHAPPAMPATTI',	0),
(260,	'POCHAMPALLI',	0),
(261,	'POLLACHI',	0),
(262,	'POLUR',	0),
(263,	'PONDICHERRY',	0),
(264,	'PONNAMARAVATHI',	0),
(265,	'POOMPUKAR',	0),
(266,	'POPIREDIYAPATTY',	0),
(267,	'PORAIYAR',	0),
(269,	'PUDDHARICHAL',	0),
(270,	'PUDUKOTTAI',	0),
(271,	'PUDUVAYAL',	0),
(272,	'PULIYANKUDI',	0),
(273,	'PULIYUR',	0),
(274,	'R.R.NAGAR',	0),
(275,	'RAJAPALAYAM',	0),
(277,	'RASIPURAM',	0),
(278,	'RATHAPURAM',	0),
(279,	'RAYAKIRI',	0),
(281,	'SALEM',	0),
(282,	'SAMIYANALLUR',	0),
(283,	'SANGAGIRI',	0),
(284,	'SANKAR NAGAR',	0),
(285,	'SANKARANKOVIL',	0),
(286,	'SANKARAPURAM',	0),
(288,	'SATHIYAMANGALAM',	0),
(289,	'SATTANKULAM',	0),
(290,	'SATTUR',	0),
(291,	'SEMPATTY',	0),
(294,	'SENJARI MALAI',	0),
(295,	'SENTHAMANGALAM',	0),
(296,	'SENTHURAI',	0),
(298,	'SHENGOTTAI',	0),
(300,	'SILLUKKUVARPATTI',	0),
(302,	'SINGAMPUNARI',	0),
(304,	'SIRKALI',	0),
(305,	'SITHAYANKOTTAI',	0),
(306,	'SIVAGANGAI',	0),
(307,	'SIVAGIRI',	0),
(308,	'SIVAGIRI (E.DT)',	0),
(309,	'SIVAKASI',	0),
(310,	'SOMANUR',	0),
(313,	'SRIVAIKUNDAM',	0),
(314,	'SRIVILLIPUTTUR',	0),
(316,	'SURANDAI',	0),
(318,	'T.ANDIPATTI',	0),
(320,	'T.KALLUPATTI',	0),
(322,	'T.VADIPATTI',	0),
(323,	'TENKASI',	0),
(324,	'THALAVAIPURAM',	0),
(325,	'THANJAVUR',	0),
(326,	'THARAMANGALAM',	0),
(327,	'THENI',	0),
(328,	'THIRUCHANTHUR',	0),
(329,	'THIRUCHENGODU',	0),
(331,	'THIRUKOVILUR',	0),
(332,	'THIRUMANGALAM',	0),
(333,	'THIRUMANUR',	0),
(335,	'THIRUNAGESWARAM',	0),
(338,	'THIRUPARANKUNDRAM',	0),
(339,	'THIRUPPATHUR',	0),
(341,	'THIRUPUVANAM',	0),
(342,	'THIRUTHANGAL',	0),
(343,	'THIRUTHURAIPOONDI',	0),
(344,	'THIRUVANNAI NALLUR',	0),
(345,	'THIRUVANNAMALAI',	0),
(346,	'THIRUVARRUR',	0),
(348,	'THIRUVERUMBUR',	0),
(349,	'THITTAGUDI',	0),
(350,	'THIYAGADURUGAM',	0),
(351,	'THOGAIMALAI',	0),
(352,	'THOLUTHUR',	0),
(353,	'THOTTIYAM',	0),
(356,	'THUVARANKURUCHI',	0),
(357,	'TINDIVANAM',	0),
(358,	'TIRUCHENDUR',	0),
(359,	'TIRUNELVELI',	0),
(360,	'TIRUPPUR',	0),
(362,	'TRICHY',	0),
(363,	'TUTICORIN',	0),
(364,	'TYSIANVILLAI',	0),
(365,	'UCHIPULI',	0),
(366,	'UDANGUDI',	0),
(367,	'UDUMALAIPETTAI',	0),
(368,	'ULUNDUR PET',	0),
(370,	'USILAMPATTI',	0),
(371,	'UTHAMAPALAYAM',	0),
(372,	'UTHANGARAI',	0),
(374,	'UTHUKULI',	0),
(375,	'V.K.PURAM',	0),
(376,	'V.KAIKATI',	0),
(377,	'VADALUR',	0),
(378,	'VADIPATTI',	0),
(380,	'VAIYAMPATTY(DINDUGAL)',	0),
(382,	'VALAPADI',	0),
(383,	'VALAVANUR',	0),
(386,	'VALLIYUR',	0),
(387,	'VALPARAI',	0),
(388,	'VANDAVASI',	0),
(390,	'VASUDEVANALLUR',	0),
(391,	'WATRAP',	0),
(392,	'VEDASANDUR',	0),
(393,	'VEDHARANYAM',	0),
(394,	'VELAYUTHAMPALAYAM',	0),
(395,	'VELLAKOIL',	0),
(397,	'VELLIYANI',	0),
(398,	'VELLORE',	0),
(399,	'VIKKRAMANGALAM',	0),
(400,	'VIKRAVANDI',	0),
(402,	'VILATHIKULAM',	0),
(403,	'VILLUPURAM',	0),
(404,	'VIRAGANOOR',	0),
(405,	'VIRALI MALAI',	0),
(406,	'VIRUDHUNAGAR',	0),
(407,	'VIRUTHACHALAM',	0),
(408,	'THONDI',	0),
(409,	'PARAMAKUDI',	0),
(410,	'N.PUDUR',	0),
(411,	'VELLANKANNI',	0),
(412,	'PAMBAN',	0),
(413,	'MUTHUKULATHUR',	0),
(414,	'SAYALKUDI',	0),
(416,	'MANDAPAM',	0),
(418,	'KEELAKARAI',	0),
(419,	'RAMANATHAPURAM',	0),
(420,	'R.S.MANAGALAM',	0),
(421,	'RAMESHWARAM',	0),
(422,	'KAMUTHI',	0),
(423,	'ALANGUDI',	0),
(424,	'AAVUDARKOVIL',	0),
(426,	'NELLIKUPPAM',	0),
(427,	'VELLIMEDU PETTAI',	0),
(429,	'THIRUPPATHUR 2',	0),
(430,	'VALIKANDAPURAM',	0),
(432,	'CHINNAMUTTAM',	0),
(433,	'THIRUMAYAM',	0),
(435,	'NALLAMPALLI',	0),
(439,	'MORAPPUR',	0),
(443,	'PANTHALGUDI',	0),
(444,	'VEERASIGAMANI',	0),
(445,	'JALLIPATTI',	0),
(446,	'MEEMESAL',	0),
(447,	'KARAMBAKUDI',	0),
(448,	'MOONAMPALLI',	0),
(449,	'NOYYAL',	0),
(450,	'MALAIKOVILOOR',	0),
(452,	'SOLIYAKKUDI',	0),
(453,	'THENNILAI',	0),
(456,	'C.K MANGALAM',	0),
(457,	'ADUTHURAI',	0),
(460,	'VEPPUR',	0),
(461,	'MALLI VILLAGE',	0),
(462,	'VARICHIYUR',	0),
(463,	'KALLAKUDI',	0),
(464,	'KEELAPALUVUR',	0),
(468,	'KAREEMANGALAM',	0),
(469,	'THOPPUR',	0),
(470,	'LAKSHUMANGUDI',	0),
(471,	'KOLLUMANGUDI',	0),
(472,	'THIRUCADAIYUR',	0),
(473,	'THIRUVENKADU',	0),
(476,	'KUMARAPALAYM',	0),
(478,	'PUTTUR',	0),
(479,	'MUMBAI',	0),
(482,	'KEERANUR',	0),
(483,	'KALASAPAKKAM',	0),
(486,	'VAITHEESWARANKOIL',	0),
(487,	'KANIYAKUMARI',	0),
(488,	'DEVYUR',	0),
(489,	'NARASINGAPURAM',	0),
(491,	'THIRUMARUGAL',	0),
(492,	'KOTTUR',	0),
(493,	'VARSANADU',	0),
(495,	'DHANDUKARANAHALLI',	0),
(496,	'KURINJIPADI',	0),
(497,	'NEYYOOR',	0),
(499,	'THALAIVASAL',	0),
(500,	'ARACHALOOR',	0),
(501,	'PUTHUCHATRAM',	0),
(502,	'ELAMPILLAI',	0),
(503,	'ARASAMPATTY',	0),
(504,	'TIRUPPATHI',	0),
(505,	'ONGOLE',	0),
(506,	'NADIPUDI',	0),
(508,	'DAVANGERE',	0),
(509,	'BHUBANESWAR',	0),
(510,	'VETTAVALAM',	0),
(511,	'PUTHANATHAM',	0),
(512,	'NAIDUMANGALAM',	0),
(513,	'V.KALLIPALAYM',	0),
(514,	'MANGALORE',	0),
(515,	'CHENNIMALAI',	0),
(516,	'GULBARGA',	0),
(517,	'BELGAUM',	0),
(518,	'DENKANIKOTTAI',	0),
(519,	'NAGPUR',	0),
(520,	'GOA',	0),
(521,	'NAGOR',	0),
(522,	'MANALURPETTAI',	0),
(523,	'NAMBUTHALAI',	0),
(524,	'KURUNCHIPADI',	0),
(525,	'THUCKALAY',	0),
(526,	'T.R.PATTINAM',	0),
(527,	'CHERANMAHADEVI',	0),
(528,	'LALPETTAI',	0),
(529,	'MELMICHAMPATTI',	0),
(530,	'SEMPANARKOVIL',	0),
(531,	'ALANGULAM(RAJAPALAYM)',	0),
(532,	'SWAMY MALAI',	0),
(533,	'THIRUPPANADHAL',	0),
(534,	'PANDHANALLUR',	0),
(535,	'CHOALPURAM.',	0),
(537,	'BARGUR',	0),
(538,	'UDHIYUR',	0),
(539,	'PERIYAMPATTI',	0),
(540,	'THALLY',	0),
(541,	'UPPILIYAPURAM',	0),
(542,	'ERVADI(RAMNAD)',	0),
(543,	'KARUNKAL',	0),
(544,	'ALANGANALLUR',	0),
(545,	'KALLAKADU',	0),
(546,	'KANIYANUR',	0),
(547,	'VAIYAMPATTI(TIRCHY)',	0),
(548,	'MANACHANALLUR',	0),
(549,	'THELLUR',	0),
(550,	'MOONGILTHURAIPATTU',	0),
(551,	'VELLISANTHAI',	0),
(552,	'KEELAPENNATHUR',	0),
(553,	'SEYATHUNGANALLUR',	0),
(554,	'MEELAKABISTHALAM',	0),
(555,	'RAYAKOTTAI',	0),
(556,	'PAVITHRAM',	0),
(557,	'PUTHIYAMPUTHOOR',	0),
(559,	'KANDAMANGALAM',	0),
(560,	'SALAIPUDUR',	0),
(561,	'KA.PARAMATHY',	0),
(562,	'PULLAMPADI',	0),
(563,	'KAMBAINALLUR',	0),
(564,	'MALLUR',	0),
(565,	'NATHAKAADAIYUR',	0),
(566,	'SULUR',	0),
(567,	'METTUKADAI',	0),
(568,	'VA-VI-PALAYAM',	0),
(569,	'VADAMADURAI',	0),
(570,	'AVALPOONDURAI',	0),
(571,	'ARIYUR',	0),
(572,	'SENJARIPUTTUR',	0),
(573,	'SULTHANPETTAI',	0),
(575,	'SUNDARAPANDYAPATTINAM',	0),
(576,	'MATHUR',	0),
(577,	'KATTUMAVADI',	0),
(578,	'NANGUNERI',	0),
(579,	'ELAYIRAMPANNAI',	0),
(580,	'UDAYARPALAYAM',	0),
(581,	'THIRUVAIYARU',	0),
(582,	'THIRUPPACHATHI',	0),
(583,	'THIRUPPACHATTI',	0),
(584,	'THIRUCHITRAMBALAM',	0),
(585,	'SANKILIYANDAPURAM',	0),
(586,	'VELLUR',	0),
(587,	'KADATHUR',	0),
(588,	'KUZHITHURAI',	0),
(589,	'MANAVALAKURICHI',	0),
(590,	'KULATHUR',	0),
(591,	'NANGAVALLI',	0),
(592,	'VISHAKAPATINAM',	0),
(593,	'CHITHALANDUR',	0),
(595,	'MAMANGALAM',	0),
(596,	'KONDALAMPATTI',	0),
(597,	'KARUPAYURANI',	0),
(598,	'PUTHAN THURAI',	0),
(599,	'KARUNGALAGUDI',	0),
(600,	'MAYANUR',	0),
(601,	'CHATRAGUDI',	0),
(602,	'AMBILIKKAI',	0),
(603,	'SITHODU',	0),
(605,	'TIRUCHULI',	0),
(606,	'THARANGAMPADI',	0),
(607,	'PALAYARU',	0),
(608,	'GWALIOR',	0),
(609,	'ANTHIYUR',	0),
(611,	'VELLAPALLAM',	0),
(612,	'NAMAGIRIPET',	0),
(613,	'SEITHUR',	0),
(614,	'THAMBIKOTTAI',	0),
(615,	'KEERANUR(D)',	0),
(616,	'VIJAYAMANGALAM',	0),
(617,	'MURAMBU',	0),
(618,	'THANTHONDRIMALAI',	0),
(620,	'SULAGIRI',	0),
(621,	'GUJILIYAMPARAI',	0),
(622,	'AMMAPALAYAM',	0),
(623,	'NAKKASALEM',	0),
(624,	'MACHUVADI',	0),
(625,	'ABIRAMAM',	0),
(626,	'DOMBIVILI (E)',	0),
(627,	'PARAPPADI',	0),
(628,	'KETTANUR',	0),
(629,	'GOVINDHAPURAM',	0),
(630,	'JAGADEVI',	0),
(631,	'MELATUR',	0),
(633,	'KOVILPATHU',	0),
(634,	'THATHANTHIRUVASAL',	0),
(635,	'SEMPODAI',	0),
(636,	'VAIYAPPAMALAI',	0),
(637,	'PALAYAMPATTI(ARUPPUKOTTAI)',	0),
(638,	'THEKKALUR',	0),
(639,	'CHATRAPATTI',	0),
(640,	'PUTHUKOTTAI',	0),
(641,	'PEIKULAM',	0),
(642,	'THITTACHERY',	0),
(654,	'KALKURICHI',	0),
(655,	'THANNEERPANTHAL(PALLADAM)',	0),
(656,	'MAHARAJAPURAM',	0),
(657,	'THAMMAMPATTI',	0),
(658,	'KATTUKOTAI',	0),
(659,	'BAIRANATHAM',	0),
(660,	'SALIYAMANGALAM',	0),
(661,	'REDDIYARCHATRAM',	0),
(662,	'BARNALA',	0),
(663,	'SANARPATTI',	0),
(664,	'B.PALLIPATTI (POST)',	0),
(665,	'PUDHUPETTAI',	0),
(666,	'KAIKATTY',	0),
(667,	'THIVETTYPATTY',	0),
(668,	'VELAKAVUNDAMPATTY',	0),
(669,	'ERUMAPATTY',	0),
(670,	'MAMANGAM',	0),
(671,	'THATHAIYANGARPET',	0),
(672,	'THAKKALAI',	0),
(673,	'SELLAPPAMPATTY',	0),
(674,	'VAEPPANTHATTAI',	0),
(675,	'CHATTRAM',	0),
(676,	'SIRUMUGAI',	0),
(677,	'ANDAGALUR',	0),
(678,	'SENDURAI(ARIYALUR)',	0),
(679,	'PONGALUR',	0),
(680,	'PALLIPALAYAM',	0),
(681,	'SHRIRAMPUR',	0),
(682,	'SHAHDRA',	0),
(683,	'HASSAN',	0),
(684,	'ERNAKULAM',	0),
(685,	'M.KOLLAPATTI',	0),
(686,	'K.R.THOPPUR',	0),
(687,	'THRISSUR',	0),
(688,	'GUDALUR(NILGIRI)',	0),
(689,	'ICHADI',	0),
(690,	'B.KOMARAPALAYAM',	0),
(692,	'MALLIPATTINAM',	0),
(693,	'THALAVAPALAYAM',	0),
(694,	'ANDANKOIL',	0),
(695,	'SOOLAI',	0),
(696,	'ALUKULI',	0),
(697,	'KALLIPATTI',	0),
(698,	'VISWANATHAPURAM',	0),
(699,	'KALADI',	0),
(700,	'VARATANAPALLI',	0),
(701,	'KUPPAM',	0),
(702,	'MUTHURAMALINGAPURAM',	0),
(707,	'A.KALAYAMPUTHUR',	0),
(708,	'COIMBATORE 2',	0),
(709,	'MADURAI 2',	0),
(710,	'KURUMANTHUR',	0),
(711,	'ADAIKKAKUZHI',	0),
(712,	'KOLUMAM',	0),
(713,	'VALLAM',	0),
(714,	'SITHAREVU',	0),
(715,	'KANNANUR',	0),
(716,	'MUTHUKAPATTI',	0),
(717,	'VEERAGANUR',	0),
(718,	'AYOTHIPATTINAM',	0),
(719,	'B.MUTLUR',	0),
(720,	'VADASERY',	0),
(721,	'WALUJ',	0),
(723,	'SOLAPUR',	0),
(724,	'PERUMANALLUR',	0),
(725,	'VALLAM 2',	0),
(726,	'PULIVALAM',	0),
(728,	'KALLURANI',	0),
(729,	'VEMBAR',	0),
(730,	'NEMILY VILLAGE',	0),
(731,	'K.DHARMATHUPATTI',	0),
(732,	'VILAMPATTI',	0),
(733,	'UVARI',	0),
(734,	'CHENNAI',	0),
(735,	'KANCHIPURAM',	0),
(736,	'CHENGALPATTU',	0),
(737,	'THIRUVALLUR',	0),
(738,	'DHARMAPURI',	0),
(739,	'KRISHNAGIRI',	0),
(740,	'VELUR',	0),
(741,	'THIRUPPATHUR',	0),
(742,	'PONDICHERRY',	0),
(743,	'CUDDALORE',	0),
(744,	'CHIDHAMBARAM',	0),
(745,	'PANRUTI',	0),
(746,	'THIRUVANNAMALAI',	0),
(747,	'TINDIVANAM',	0);

DROP TABLE IF EXISTS `company_master`;
CREATE TABLE `company_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `location` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `company_master` (`id`, `name`, `location`, `created_by`, `created_at`, `status`) VALUES
(1,	'HHHCARCARE',	'Madurai',	1,	'2024-11-29 17:35:41',	0),
(2,	'BLUEMOON',	'Madurai',	1,	'2024-11-29 17:35:41',	0);

DROP TABLE IF EXISTS `consumption_status`;
CREATE TABLE `consumption_status` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `site_id` int NOT NULL,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_employee_master`;
CREATE TABLE `counter_employee_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `site_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_invoice_category`;
CREATE TABLE `counter_invoice_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `counter_invoice_category` (`id`, `name`, `created_by`, `created_at`, `status`) VALUES
(1,	'VAS',	1,	'2025-01-07 17:22:29',	0),
(2,	'Additives',	1,	'2025-01-07 17:22:29',	0),
(3,	'Body shop',	1,	'2025-01-07 17:22:29',	0);

DROP TABLE IF EXISTS `counter_invoice_department`;
CREATE TABLE `counter_invoice_department` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `counter_invoice_department` (`id`, `name`, `created_by`, `created_at`, `status`) VALUES
(1,	'SA',	1,	'2025-01-07 16:23:43',	0),
(2,	'SM',	1,	'2025-01-07 16:23:52',	0),
(3,	'CRM',	1,	'2025-01-07 16:23:52',	0),
(4,	'GM',	1,	'2025-01-07 16:23:52',	0),
(5,	'Accounts',	1,	'2025-01-07 16:23:52',	0),
(6,	'Body Shop',	1,	'2025-01-07 16:25:11',	0),
(7,	'VAS',	1,	'2025-02-24 15:06:09',	1),
(8,	'Additives',	1,	'2025-02-24 15:06:22',	1);

DROP TABLE IF EXISTS `counter_invoice_mapping`;
CREATE TABLE `counter_invoice_mapping` (
  `id` int NOT NULL AUTO_INCREMENT,
  `site_id` bigint DEFAULT NULL,
  `month` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `year` year DEFAULT NULL,
  `department` mediumtext,
  `treatment_id` mediumtext,
  `treatment_category_id` mediumtext,
  `value` mediumtext,
  `type` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales`;
CREATE TABLE `counter_sales` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `site_id` int NOT NULL,
  `treatment_id` int NOT NULL,
  `treatment_desc` mediumtext,
  `treatment_date` mediumtext,
  `vehicle_model` mediumtext,
  `reg_no` mediumtext,
  `ro_no` mediumtext,
  `advisor_name` mediumtext,
  `amount` mediumtext,
  `sales_month` int NOT NULL,
  `sales_year` int NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_sold`;
CREATE TABLE `counter_sales_sold` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `site_id` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_sold_details`;
CREATE TABLE `counter_sales_sold_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sold_id` mediumtext,
  `treatment_id` mediumtext,
  `treatment_category_id` mediumtext,
  `nos` mediumtext,
  `amount` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_treatment`;
CREATE TABLE `counter_sales_treatment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `treatment_category_id` mediumtext,
  `name` mediumtext,
  `created_by` mediumtext,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_treatment_category`;
CREATE TABLE `counter_sales_treatment_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `created_by` mediumtext,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_treatment_mapping`;
CREATE TABLE `counter_sales_treatment_mapping` (
  `id` int NOT NULL AUTO_INCREMENT,
  `site_id` int DEFAULT NULL,
  `created_by` mediumtext,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_sales_treatment_mapping_details`;
CREATE TABLE `counter_sales_treatment_mapping_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `mapping_id` mediumtext,
  `treatment_id` mediumtext,
  `amount` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `counter_stock`;
CREATE TABLE `counter_stock` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `site_id` int NOT NULL,
  `pro_id` int NOT NULL,
  `quantity` float NOT NULL,
  `type` mediumtext NOT NULL,
  `notes` mediumtext,
  `created_month` int DEFAULT NULL,
  `created_year` int DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `customer_log`;
CREATE TABLE `customer_log` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `cus_id` int NOT NULL,
  `reason_status` int NOT NULL,
  `pay_type` tinytext,
  `chq_no` mediumtext NOT NULL,
  `c_n_date` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `rec_no` mediumtext,
  `inv_no` mediumtext NOT NULL,
  `reason` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `order_details` mediumtext,
  `created_by` int NOT NULL,
  `location_id` int DEFAULT NULL,
  `sales_lat` mediumtext,
  `sales_lon` mediumtext,
  `address` mediumtext,
  `status` tinyint NOT NULL,
  `entry_status` tinyint NOT NULL DEFAULT '1',
  `pdc_status` tinyint NOT NULL DEFAULT '1',
  `pdc_date_log` date DEFAULT NULL,
  `task_id` int NOT NULL DEFAULT '0',
  `confirm_status` mediumtext,
  `date_log` datetime NOT NULL,
  PRIMARY KEY (`sno`),
  KEY `cus_id` (`cus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `customer_master`;
CREATE TABLE `customer_master` (
  `cus_id` int NOT NULL AUTO_INCREMENT,
  `company_name` mediumtext NOT NULL,
  `contact_person` mediumtext NOT NULL,
  `mobile_no` mediumtext NOT NULL,
  `mail_id` mediumtext,
  `address` mediumtext,
  `city` mediumtext,
  `district` mediumtext,
  `state` mediumtext NOT NULL,
  `zone` mediumtext,
  `cus_type` mediumtext NOT NULL,
  `industry_type` mediumtext NOT NULL,
  `contact_value` mediumtext NOT NULL,
  `created_by` int NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`cus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `department`;
CREATE TABLE `department` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `dep_name` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `department` (`sno`, `dep_name`, `status`) VALUES
(1,	'VAS',	0),
(2,	'WATER WASH ',	0),
(3,	'EMP',	0),
(4,	'LAB SERVICES',	0),
(5,	'Marketing',	0),
(6,	'BIS',	0);

DROP TABLE IF EXISTS `designation`;
CREATE TABLE `designation` (
  `des_id` int NOT NULL AUTO_INCREMENT,
  `des_name` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`des_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `designation` (`des_id`, `des_name`, `status`) VALUES
(1,	'AREA MANAGER',	0),
(2,	'OFFICE STAFF',	0),
(3,	'APPLICATORE ',	0),
(4,	'ADMIN',	0),
(5,	'MARKETING EXECUTIVE',	0),
(6,	'BUSSINESS DEVELOPMENT MANAGER',	0),
(7,	'SUPERVISOR',	0),
(8,	'Sr Executive BD',	0);

DROP TABLE IF EXISTS `district_master`;
CREATE TABLE `district_master` (
  `dist_code` int NOT NULL AUTO_INCREMENT,
  `state_code` mediumtext,
  `dist_name` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`dist_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `district_master` (`dist_code`, `state_code`, `dist_name`, `status`) VALUES
(2,	'8',	'ARIYALUR',	0),
(3,	'4',	'BENGALURU',	0),
(4,	'8',	'CHENNAI',	0),
(5,	'8',	'COIMBATORE',	0),
(6,	'8',	'CUDDALORE',	0),
(8,	'8',	'DHARMAPURI',	0),
(9,	'8',	'DINDIGUL 1',	0),
(10,	'8',	'ERODE',	0),
(13,	'8',	'KANYAKUMARI',	0),
(14,	'8',	'KARUR',	0),
(15,	'8',	'KRISHNAGIRI',	0),
(16,	'8',	'MADURAI 1',	0),
(17,	'8',	'NAGAPATNAM',	0),
(18,	'8',	'NAMMAKAL',	0),
(19,	'5',	'PALAKKAD',	0),
(20,	'8',	'PERAMBALUR',	0),
(21,	'18',	'PONDICHERRY',	0),
(22,	'8',	'PUDUKOTTAI',	0),
(23,	'8',	'RAMNAD',	0),
(24,	'8',	'SALEM',	0),
(25,	'8',	'SIVAGANGAI',	0),
(26,	'8',	'THANJAVUR',	0),
(27,	'8',	'THENI',	0),
(28,	'8',	'TIRUNELVELI',	0),
(30,	'8',	'THIRUVANNAMALAI',	0),
(31,	'8',	'THIRUVARUR',	0),
(32,	'8',	'TRICHY',	0),
(33,	'8',	'TUTICORIN',	0),
(34,	'8',	'VELLORE',	0),
(35,	'8',	'VILLUPURAM',	0),
(36,	'8',	'VIRUDUNAGAR',	0),
(37,	'8',	'DINDIGUL 2',	0),
(39,	'8',	'MADURAI 2',	0),
(40,	'8',	'MADURAI 3',	0),
(41,	'8',	'MADURAI 4',	0),
(42,	'8',	'MADURAI 5',	0),
(47,	'6',	'MUMBAI',	0),
(50,	'2',	'CHITHOOR',	0),
(51,	'2',	'PRAKASAM',	0),
(52,	'2',	'E.G.DISTRICT',	0),
(53,	'4',	'DAVANGERE',	0),
(54,	'12',	'BHUBANESWAR',	0),
(55,	'4',	'BELGAUM',	0),
(56,	'6',	'NAGPUR',	0),
(57,	'13',	'GOA',	0),
(58,	'6',	'MAHARASTRA',	0),
(59,	'18',	'PONDICHERRY 2',	0),
(62,	'2',	'VISHAKAPATINAM',	0),
(64,	'15',	'LUDHINA',	0),
(65,	'11',	'GWALIOR',	0),
(67,	'6',	'THANE',	0),
(74,	'8',	'TIRUPPUR',	0),
(75,	'15',	'BARNALA',	0),
(76,	'6',	'AHMEDNAGAR',	0),
(77,	'3',	'SHAHDRA',	0),
(78,	'4',	'HASSAN',	0),
(79,	'5',	'ERNAKULAM',	0),
(80,	'5',	'THRISSUR',	0),
(81,	'8',	'NILIGIRI',	0),
(82,	'2',	'SITHUR',	0),
(83,	'8',	'COIMBATORE 2',	0),
(84,	'8',	'NAMAKKAL 2',	0),
(85,	'8',	'MADURAI 6',	0),
(86,	'6',	'AURANGABAD',	0);

DROP TABLE IF EXISTS `employee_master`;
CREATE TABLE `employee_master` (
  `emp_id` int NOT NULL AUTO_INCREMENT,
  `branch_id` int NOT NULL,
  `name` mediumtext NOT NULL,
  `designation` mediumtext,
  `department` mediumtext,
  `site_id` mediumtext,
  `zone_id` mediumtext,
  `email` mediumtext,
  `mobile` mediumtext,
  `emp_code` mediumtext,
  `doj` mediumtext,
  `uan` mediumtext,
  `esic` mediumtext,
  `acc_no` mediumtext,
  `bank_name` mediumtext,
  `ifsc_code` mediumtext,
  `gross` mediumtext,
  `basic` mediumtext,
  `hra` mediumtext,
  `conveyance` mediumtext,
  `allowance` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  `pf_status` tinyint NOT NULL DEFAULT '0' COMMENT '0 - No Pf  1 - Pf',
  `aadhar` mediumtext,
  `branch_name` mediumtext,
  `created_by` int NOT NULL,
  `date_log` datetime NOT NULL,
  `address` mediumtext,
  PRIMARY KEY (`emp_id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `employee_master` (`emp_id`, `branch_id`, `name`, `designation`, `department`, `site_id`, `zone_id`, `email`, `mobile`, `emp_code`, `doj`, `uan`, `esic`, `acc_no`, `bank_name`, `ifsc_code`, `gross`, `basic`, `hra`, `conveyance`, `allowance`, `status`, `pf_status`, `aadhar`, `branch_name`, `created_by`, `date_log`, `address`) VALUES
(1,	1,	'Admin',	'4',	NULL,	NULL,	NULL,	'test@gmail.com',	'9092243040',	'',	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	2,	0,	NULL,	NULL,	1,	'2023-07-05 16:23:59',	NULL);

DROP TABLE IF EXISTS `employee_salary_details`;
CREATE TABLE `employee_salary_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `generation_id` int NOT NULL,
  `emp_id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `emp_code` varchar(50) DEFAULT NULL,
  `gross_salary` decimal(10,2) DEFAULT NULL,
  `per_day_salary` decimal(10,2) DEFAULT NULL,
  `total_days` int DEFAULT NULL,
  `total_working_days` int DEFAULT NULL,
  `lop` int DEFAULT NULL,
  `extra_working` int DEFAULT NULL,
  `ea_gross_amount` decimal(10,2) DEFAULT NULL,
  `basic` decimal(10,2) DEFAULT NULL,
  `employee_pf` decimal(10,2) DEFAULT NULL,
  `employer_pf` decimal(10,2) DEFAULT NULL,
  `employee_esi` decimal(10,2) DEFAULT NULL,
  `employer_esi` decimal(10,2) DEFAULT NULL,
  `pf_total` decimal(10,2) DEFAULT NULL,
  `esi_total` decimal(10,2) DEFAULT NULL,
  `ctc_amount` decimal(10,2) DEFAULT NULL,
  `extra_amount` decimal(10,2) DEFAULT NULL,
  `advance` decimal(10,2) DEFAULT NULL,
  `ot_amount` decimal(10,2) DEFAULT NULL,
  `ot_hours` decimal(8,2) DEFAULT NULL,
  `orb` decimal(10,2) DEFAULT NULL,
  `increment` decimal(10,2) DEFAULT NULL,
  `final_salary` decimal(10,2) DEFAULT NULL,
  `company_expenditure` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `salary_month` int DEFAULT NULL,
  `salary_year` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_generation_emp` (`generation_id`,`emp_id`),
  KEY `idx_emp_id` (`emp_id`),
  CONSTRAINT `employee_salary_details_ibfk_1` FOREIGN KEY (`generation_id`) REFERENCES `generate_salary_master` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `expense_master`;
CREATE TABLE `expense_master` (
  `exp_id` int NOT NULL AUTO_INCREMENT,
  `site_id` int DEFAULT NULL,
  `emp_id` mediumtext NOT NULL,
  `date` date DEFAULT NULL,
  `expense_type` mediumtext,
  `amount` mediumtext,
  `attachment` mediumtext,
  `descrp` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `paid_status` int DEFAULT '0',
  `paid_date` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`exp_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `expense_type`;
CREATE TABLE `expense_type` (
  `type_id` int NOT NULL AUTO_INCREMENT,
  `type_name` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`type_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `generate_salary_master`;
CREATE TABLE `generate_salary_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `month` mediumtext NOT NULL,
  `year` mediumtext NOT NULL,
  `file_name` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `file_path` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  `record_count` int DEFAULT '0',
  `total_salary` decimal(12,2) DEFAULT '0.00',
  `total_expenditure` decimal(12,2) DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `holiday_settings`;
CREATE TABLE `holiday_settings` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `desc` mediumtext NOT NULL,
  `short` mediumtext NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `incentive_master`;
CREATE TABLE `incentive_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emp_id` int DEFAULT NULL,
  `site_id` int DEFAULT NULL,
  `target_amount` mediumtext,
  `target_month` mediumtext,
  `target_year` year DEFAULT NULL,
  `attained_target_percentage` mediumtext,
  `incentive_value_percentage` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `increment_master`;
CREATE TABLE `increment_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emp_id` mediumtext NOT NULL,
  `start_month` mediumtext NOT NULL,
  `start_year` mediumtext NOT NULL,
  `end_month` mediumtext NOT NULL,
  `end_year` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `remarks` mediumtext NOT NULL,
  `date_log` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `increment_year`;
CREATE TABLE `increment_year` (
  `id` int NOT NULL AUTO_INCREMENT,
  `year` mediumtext,
  `date_log` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `increment_year` (`id`, `year`, `date_log`, `status`) VALUES
(1,	'2023',	'2025-09-15 18:08:27',	0),
(2,	'2024',	'2025-09-15 18:08:27',	0),
(3,	'2025',	'2025-09-15 18:08:27',	0),
(4,	'2026',	'2025-09-15 18:08:27',	0);

DROP TABLE IF EXISTS `lead_log`;
CREATE TABLE `lead_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lead_id` int DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `lead_status` int DEFAULT NULL,
  `notes` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `lead_master`;
CREATE TABLE `lead_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lead_no` mediumtext,
  `company_id` int DEFAULT NULL,
  `name` mediumtext,
  `mobile_number` mediumtext,
  `email` mediumtext,
  `address` mediumtext,
  `contact_person` mediumtext,
  `designation` mediumtext,
  `city_id` int DEFAULT NULL,
  `district_id` int DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `intro_by` int DEFAULT NULL,
  `assigned_to` int DEFAULT NULL,
  `source_id` int DEFAULT NULL,
  `attachment` mediumtext,
  `notes` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `lead_status_master`;
CREATE TABLE `lead_status_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `lead_status_master` (`id`, `name`, `created_by`, `created_at`, `status`) VALUES
(1,	'HOT',	1,	'2024-11-30 11:35:33',	0),
(2,	'CONVERTED',	1,	'2024-11-30 11:35:33',	0),
(3,	'NOT CONTACTABLE',	1,	'2024-11-30 11:35:33',	0),
(4,	'NOT INTERESTED',	1,	'2024-11-30 11:35:33',	0),
(5,	'REJECTED',	1,	'2024-11-30 11:35:33',	0),
(6,	'FOLLOW UP',	1,	'2024-11-30 11:35:33',	0),
(7,	'INTERESTED',	1,	'2024-11-30 11:35:33',	0),
(8,	'DETAILS GIVEN',	1,	'2024-11-30 11:35:33',	0);

DROP TABLE IF EXISTS `login_master`;
CREATE TABLE `login_master` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `emp_id` int DEFAULT NULL,
  `user_name` mediumtext NOT NULL,
  `password` mediumtext NOT NULL,
  `org_pwd` mediumtext,
  `role` mediumtext NOT NULL,
  `is_sysadmin` tinyint NOT NULL DEFAULT '0',
  `firebase_id` mediumtext,
  `login_status` tinyint DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`user_id`),
  KEY `emp_id` (`emp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `login_master` (`user_id`, `emp_id`, `user_name`, `password`, `org_pwd`, `role`, `is_sysadmin`, `firebase_id`, `login_status`, `status`) VALUES
(1,	NULL,	'super admin',	'202cb962ac59075b964b07152d234b70',	NULL,	'super',	1,	NULL,	0,	0),
(2,	1,	'HHHCARCARE',	'7a4cd7edca438c818fe98c88dd764e22',	'HHHCARCARE',	'admin',	0,	'',	0,	2);

DROP TABLE IF EXISTS `main_status`;
CREATE TABLE `main_status` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `main_status` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `main_status` (`sno`, `main_status`, `status`) VALUES
(1,	'Business Plan',	0),
(2,	'Service Plan',	0),
(3,	'Billing Plan',	0),
(4,	'Revenue Plan',	0);

DROP TABLE IF EXISTS `notification_log`;
CREATE TABLE `notification_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `type` mediumtext,
  `message` mediumtext,
  `read_status` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `notification_master`;
CREATE TABLE `notification_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` mediumtext,
  `content` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `oauth_access_tokens`;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_clients`;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_personal_access_clients`;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_refresh_tokens`;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `office_expense`;
CREATE TABLE `office_expense` (
  `id` int NOT NULL AUTO_INCREMENT,
  `expense_name` mediumtext NOT NULL,
  `expense_cat` mediumtext NOT NULL,
  `date` date NOT NULL,
  `expense_description` mediumtext NOT NULL,
  `expense_amount` mediumtext NOT NULL,
  `attachment` mediumtext,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `office_expense_type`;
CREATE TABLE `office_expense_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `orb_master`;
CREATE TABLE `orb_master` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `amount` float NOT NULL,
  `remarks` mediumtext,
  `orb_date` date NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `permission_master`;
CREATE TABLE `permission_master` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `emp_id` mediumtext NOT NULL,
  `permission_date` mediumtext NOT NULL,
  `permission_time` mediumtext NOT NULL,
  `permission_date_log` datetime NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `prefix_setting`;
CREATE TABLE `prefix_setting` (
  `prefix_id` int NOT NULL AUTO_INCREMENT,
  `type` mediumtext NOT NULL,
  `format` mediumtext NOT NULL,
  `number` int NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `business_id` int NOT NULL,
  PRIMARY KEY (`prefix_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `prefix_setting` (`prefix_id`, `type`, `format`, `number`, `date_log`, `status`, `business_id`) VALUES
(1,	'Employee Code',	'BM',	1,	'2018-12-26 00:00:00',	0,	1),
(2,	'Request Code',	'BMREQ',	1,	'2018-12-26 00:00:00',	0,	1),
(3,	'Lead',	'LEAD',	1,	'2018-12-26 00:00:00',	0,	1);

DROP TABLE IF EXISTS `pro_request`;
CREATE TABLE `pro_request` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `request_no` mediumtext NOT NULL,
  `site_id` mediumtext,
  `product_list` mediumtext NOT NULL,
  `transfer_list` mediumtext,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `request_status` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `product_master`;
CREATE TABLE `product_master` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `pro_name` mediumtext,
  `uom` mediumtext NOT NULL,
  `price` mediumtext NOT NULL,
  `tax` mediumtext,
  `opening_stock` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `ps_business_setting_master`;
CREATE TABLE `ps_business_setting_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `given_name` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `value` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `ps_business_setting_master` (`id`, `name`, `given_name`, `value`, `created_by`, `created_at`, `status`) VALUES
(1,	'company_state',	'company_state',	'33',	1,	'2025-10-31 14:22:19',	0);

DROP TABLE IF EXISTS `ps_customer_master`;
CREATE TABLE `ps_customer_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `mobile_no` mediumtext,
  `email` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `address` mediumtext,
  `state` mediumtext NOT NULL,
  `gst_no` mediumtext,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_prefix_setting`;
CREATE TABLE `ps_prefix_setting` (
  `prefix_id` int NOT NULL AUTO_INCREMENT,
  `type` mediumtext NOT NULL,
  `format` mediumtext NOT NULL,
  `number` int NOT NULL,
  `date_log` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `business_id` int NOT NULL,
  PRIMARY KEY (`prefix_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `ps_prefix_setting` (`prefix_id`, `type`, `format`, `number`, `date_log`, `status`, `business_id`) VALUES
(1,	'Purchase',	'PUR',	1,	'2018-12-26 00:00:00',	0,	1),
(2,	'Sale',	'SAL',	1,	'2018-12-26 00:00:00',	0,	1),
(3,	'Batch',	'BAT',	1,	'2025-10-31 14:22:52',	0,	1);

DROP TABLE IF EXISTS `ps_product_master`;
CREATE TABLE `ps_product_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `hsn_code` mediumtext,
  `uom` mediumtext,
  `amount` float NOT NULL,
  `tax_percentage` float NOT NULL,
  `description` mediumtext,
  `opening_stock` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `current_stock` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_product_stock_log_master`;
CREATE TABLE `ps_product_stock_log_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` mediumtext NOT NULL,
  `transaction_type` mediumtext NOT NULL,
  `transaction_id` mediumtext NOT NULL,
  `transaction_date` date NOT NULL,
  `quantity` float NOT NULL,
  `stock_before` float NOT NULL,
  `stock_after` float NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_purchase_detail_master`;
CREATE TABLE `ps_purchase_detail_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `purchase_id` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `quantity` float NOT NULL,
  `amount` float NOT NULL,
  `line_total` float NOT NULL,
  `tax_percentage` float NOT NULL,
  `tax_amount` float NOT NULL,
  `total_amount` float NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_purchase_master`;
CREATE TABLE `ps_purchase_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `purchase_no` mediumtext NOT NULL,
  `batch_no` varchar(100) DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `invoice_no` mediumtext,
  `vendor_id` mediumtext NOT NULL,
  `shipping_charge` float NOT NULL,
  `discount` float DEFAULT NULL,
  `taxable_amount` float NOT NULL,
  `tax_type` mediumtext NOT NULL,
  `tax_amount` float NOT NULL,
  `total_amount` float NOT NULL,
  `round_off` float NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_sale_detail_master`;
CREATE TABLE `ps_sale_detail_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_id` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `batch_id` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `quantity` float NOT NULL,
  `amount` float NOT NULL,
  `line_total` float NOT NULL,
  `employee_incentive_amount` float NOT NULL,
  `tax_percentage` float NOT NULL,
  `tax_amount` float NOT NULL,
  `total_amount` float NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_sale_master`;
CREATE TABLE `ps_sale_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_no` mediumtext NOT NULL,
  `sale_date` date NOT NULL,
  `invoice_no` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `customer_id` mediumtext NOT NULL,
  `shipping_charge` float NOT NULL,
  `discount` float NOT NULL,
  `taxable_amount` float NOT NULL,
  `tax_type` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tax_amount` float NOT NULL,
  `total_amount` float NOT NULL,
  `round_off` float NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `ps_state_master`;
CREATE TABLE `ps_state_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `name` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `ps_state_master` (`id`, `code`, `name`, `status`) VALUES
(1,	'01',	'Jammu & Kashmir',	0),
(2,	'02',	'Himachal Pradesh',	0),
(3,	'03',	'Punjab',	0),
(4,	'04',	'Chandigarh',	0),
(5,	'05',	'Uttarakhand',	0),
(6,	'06',	'Haryana',	0),
(7,	'07',	'Delhi',	0),
(8,	'08',	'Rajasthan',	0),
(9,	'09',	'Uttar Pradesh',	0),
(10,	'10',	'Bihar',	0),
(11,	'11',	'Sikkim',	0),
(12,	'12',	'Arunachal Pradesh',	0),
(13,	'13',	'Nagaland',	0),
(14,	'14',	'Manipur',	0),
(15,	'15',	'Mizoram',	0),
(16,	'16',	'Tripura',	0),
(17,	'17',	'Meghalaya',	0),
(18,	'18',	'Assam',	0),
(19,	'19',	'West Bengal',	0),
(20,	'20',	'Jharkhand',	0),
(21,	'21',	'Odisha',	0),
(22,	'22',	'Chhattisgarh',	0),
(23,	'23',	'Madhya Pradesh',	0),
(24,	'24',	'Gujarat',	0),
(25,	'25',	'Daman & Diu',	0),
(26,	'26',	'Dadra & Nagar Haveli',	0),
(27,	'27',	'Maharashtra',	0),
(28,	'28',	'Andhra Pradesh (Old)',	0),
(29,	'29',	'Karnataka',	0),
(30,	'30',	'Goa',	0),
(31,	'31',	'Lakshadweep',	0),
(32,	'32',	'Kerala',	0),
(33,	'33',	'Tamil Nadu',	0),
(34,	'34',	'Puducherry',	0),
(35,	'35',	'Andaman & Nicobar Islands',	0),
(36,	'36',	'Telangana',	0),
(37,	'37',	'Andhra Pradesh (New)',	0),
(38,	'38',	'Ladakh',	0);

DROP TABLE IF EXISTS `ps_vendor_master`;
CREATE TABLE `ps_vendor_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `mobile_no` mediumtext,
  `email` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `address` mediumtext,
  `state` mediumtext NOT NULL,
  `gst_no` mediumtext,
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `report_master`;
CREATE TABLE `report_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `month` int DEFAULT NULL,
  `year` int DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1' COMMENT '1=Processing, 2=Completed, 3=Failed',
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `salary_slips`;
CREATE TABLE `salary_slips` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `emp_esi` int NOT NULL,
  `emp_pf` int NOT NULL,
  `empy_esi` int NOT NULL,
  `empy_pf` int NOT NULL,
  `created_at` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `site_consumption`;
CREATE TABLE `site_consumption` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `site_id` int NOT NULL,
  `consumption_list` mediumtext,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `site_master`;
CREATE TABLE `site_master` (
  `site_id` int NOT NULL AUTO_INCREMENT,
  `site_name` mediumtext NOT NULL,
  `site_location` mediumtext NOT NULL,
  `site_code` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`site_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `site_transfer`;
CREATE TABLE `site_transfer` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `from_site_id` int NOT NULL,
  `to_site_id` int NOT NULL,
  `transfer_list` mediumtext,
  `transfer_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `source_master`;
CREATE TABLE `source_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `source_master` (`id`, `name`, `created_by`, `created_at`, `status`) VALUES
(1,	'Facebook',	1,	'2024-11-30 11:25:24',	0),
(2,	'Instagram',	1,	'2024-11-30 11:25:24',	0),
(3,	'Poster',	1,	'2024-11-30 11:25:24',	0);

DROP TABLE IF EXISTS `state_master`;
CREATE TABLE `state_master` (
  `state_code` int NOT NULL AUTO_INCREMENT,
  `state_name` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`state_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `state_master` (`state_code`, `state_name`, `status`) VALUES
(2,	'ANDHRA PRADESH',	0),
(3,	'NEW DELHI',	0),
(4,	'KARNATAKA',	0),
(5,	'KERALA',	0),
(6,	'MAHARASTRA',	0),
(8,	'TAMILNADU',	0),
(11,	'MATHYAPRADESH',	0),
(12,	'ORISSA',	0),
(13,	'GOA',	0),
(15,	'PUNJAB',	0),
(18,	'UNION TERRITORY OF INDIA',	0);

DROP TABLE IF EXISTS `status_master`;
CREATE TABLE `status_master` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `main_category` int NOT NULL,
  `name_status` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `status_master` (`sno`, `main_category`, `name_status`, `status`) VALUES
(1,	1,	'Client Visit For Marketing',	0),
(2,	1,	'Client Visit For Ordering',	0),
(3,	1,	'PO Confirmation',	0),
(4,	1,	'Service Confirmed',	0),
(5,	0,	'Sample Collection',	0),
(6,	1,	'Survey',	0),
(7,	1,	'Analysis Under Lab',	0),
(8,	1,	'Report Submission',	0),
(9,	1,	'Payment Collection',	0);

DROP TABLE IF EXISTS `stock_in`;
CREATE TABLE `stock_in` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `pro_id` int NOT NULL,
  `quantity` float NOT NULL,
  `type` mediumtext,
  `notes` mediumtext,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `treatments`;
CREATE TABLE `treatments` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `category` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `treatments_category`;
CREATE TABLE `treatments_category` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  `created_at` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `warehouse_transfer`;
CREATE TABLE `warehouse_transfer` (
  `sno` int NOT NULL AUTO_INCREMENT,
  `from_site_id` int NOT NULL,
  `to_site_id` int NOT NULL,
  `transfer_list` mediumtext,
  `transfer_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `year`;
CREATE TABLE `year` (
  `id` int NOT NULL AUTO_INCREMENT,
  `year` mediumtext,
  `date_log` datetime DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `year` (`id`, `year`, `date_log`, `status`) VALUES
(1,	'2023',	'2025-09-15 18:08:27',	0),
(2,	'2024',	'2025-09-15 18:08:27',	0),
(3,	'2025',	'2025-09-15 18:08:27',	0),
(4,	'2026',	'2025-09-15 18:08:27',	0);

DROP TABLE IF EXISTS `zone_master`;
CREATE TABLE `zone_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `zone_name` mediumtext NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


-- 2026-04-02 13:16:55
