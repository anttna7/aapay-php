-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2019-05-14 19:06:56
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
-- 表的结构 `ln_nail_pay_url`
--

CREATE TABLE IF NOT EXISTS `ln_nail_pay_url` (
  `id` smallint(6) unsigned NOT NULL,
  `oid` int(11) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `account_id` int(11) DEFAULT '0' COMMENT '主通道id',
  `account_fid` int(11) NOT NULL DEFAULT '0' COMMENT '副通道ID',
  `uid` varchar(50) NOT NULL DEFAULT '0' COMMENT '副通道的UID',
  `bizId` varchar(50) NOT NULL DEFAULT '0' COMMENT '钉钉订单号 主、副绑定',
  `money` varchar(50) NOT NULL DEFAULT '0' COMMENT '金额',
  `status` tinyint(2) DEFAULT '0' COMMENT '0 未使用 1 已使用',
  `pay_url` text COMMENT '支付链接',
  `create_time` int(11) DEFAULT '0',
  `update_time` int(11) DEFAULT '0',
  `delete_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ln_nail_pay_url`
--
ALTER TABLE `ln_nail_pay_url`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_nail_pay_url`
--
ALTER TABLE `ln_nail_pay_url`
  MODIFY `id` smallint(6) unsigned NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;






ALTER TABLE `ln_merchants_accounts_data` ADD `dingdingqun_cid` VARCHAR(50) NOT NULL DEFAULT '0' COMMENT '钉钉群ID';

ALTER TABLE `ln_pay_order_assists` ADD `dingding_uid` VARCHAR(50) NOT NULL DEFAULT '0' COMMENT '钉钉用户ID';

ALTER TABLE `ln_pay_order_assists` ADD `bizId` VARCHAR(50) NOT NULL DEFAULT '0' COMMENT '钉钉订单号 主、副绑定';

ALTER TABLE `ln_merchants_accounts_data` ADD `dingding_number` INT(11) NOT NULL DEFAULT '0' COMMENT '钉钉生成次数限制30', ADD `now_data` INT NOT NULL DEFAULT '0' COMMENT '当天时间';



