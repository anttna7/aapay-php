-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2019-03-16 14:14:45
-- 服务器版本： 5.6.37-log
-- PHP Version: 7.1.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_iswoole_com`
--

-- --------------------------------------------------------

--
-- 表的结构 `ln_account_callback_ip_record`
--

CREATE TABLE IF NOT EXISTS `ln_account_callback_ip_record` (
  `id` smallint(6) unsigned NOT NULL,
  `account_id` int(11) DEFAULT '0' COMMENT '通道id',
  `callback_ip` varchar(50) DEFAULT NULL COMMENT '回调IP',
  `operation_ip` varchar(50) DEFAULT NULL COMMENT '操作的IP',
  `operation_type` varchar(10) NOT NULL COMMENT '操作类型 pc mobile',
  `create_time` int(11) DEFAULT '0',
  `update_time` int(11) DEFAULT '0',
  `delete_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ln_account_callback_ip_record`
--
ALTER TABLE `ln_account_callback_ip_record`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_account_callback_ip_record`
--
ALTER TABLE `ln_account_callback_ip_record`
  MODIFY `id` smallint(6) unsigned NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;





ALTER TABLE `ln_merchants_accounts` ADD `confirm_ip_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '确认回调ip绑定状态 0 没绑定 1 绑定' AFTER `ip`;


ALTER TABLE `ln_pay_orders` ADD `callback_source` VARCHAR(50) NOT NULL DEFAULT 'mobile' COMMENT '回调来源' AFTER `callback_ip`;

ALTER TABLE `ln_pay_nomatch_orders` ADD `callback_source` VARCHAR(50) NOT NULL DEFAULT 'mobile' COMMENT '回调来源' AFTER `no`;

-- 2019年3月16日18:28:29
ALTER TABLE `ln_user_banks` ADD `branch` varchar(50) NOT NULL DEFAULT '' COMMENT '银行卡开户支行' AFTER `account_name`;

ALTER TABLE `ln_merchants_accounts` ADD `last_off_desc` VARCHAR(100) NULL DEFAULT NULL COMMENT '最后一次关闭通道的内容' AFTER `confirm_ip_status`;





