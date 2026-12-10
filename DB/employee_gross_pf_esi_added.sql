-- Adminer 4.8.1 MySQL 8.4.3 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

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
  `gross_pf_esi` mediumtext CHARACTER SET latin1 COLLATE latin1_swedish_ci, -- add this
  `basic` mediumtext,
  `hra` mediumtext,
  `conveyance` mediumtext,
  `allowance` mediumtext,
  `status` tinyint NOT NULL DEFAULT '0',
  `pf_status` tinyint NOT NULL DEFAULT '0' COMMENT '0 - No Pf  1 - Pf',
  `aadhar` mediumtext,
  `branch_name` mediumtext,
  `kyc_files` mediumtext CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `created_by` int NOT NULL,
  `date_log` datetime NOT NULL,
  `address` mediumtext,
  PRIMARY KEY (`emp_id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `salary_settings`; -- add this
CREATE TABLE `salary_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `basic_percent` mediumtext,
  `employee_pf_percent` mediumtext,
  `employee_esi_percent` mediumtext,
  `employer_pf_percent` mediumtext,
  `employer_esi_percent` mediumtext,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


-- 2026-12-10 07:57:39