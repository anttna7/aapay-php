ALTER TABLE `ln_pay_orders` ADD `err_msg` VARCHAR(50) NOT NULL DEFAULT ' ' COMMENT '订单失败信息详情' AFTER `callback_source`;

ALTER TABLE `ln_pay_orders` ADD `create_source` VARCHAR(20) NULL DEFAULT NULL COMMENT '创建订单的来源ip' AFTER `err_msg`;


ALTER TABLE `ln_merchants_accounts` ADD `diandian_token` VARCHAR(100) NULL DEFAULT NULL COMMENT '点点虫token' AFTER `last_off_desc`;

-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2019-03-20 14:46:21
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
-- 表的结构 `ln_channels`
--
DROP TABLE IF EXISTS `ln_channels`;
CREATE TABLE IF NOT EXISTS `ln_channels` (
  `id` int(11) unsigned NOT NULL,
  `name` varchar(50) DEFAULT '',
  `code_name` varchar(30) NOT NULL DEFAULT '' COMMENT '代号名字',
  `rate` decimal(4,3) DEFAULT '0.000',
  `number` varchar(20) DEFAULT '',
  `switch` enum('1','2') DEFAULT '1',
  `logo` varchar(255) NOT NULL DEFAULT '' COMMENT 'logo',
  `create_time` int(11) DEFAULT '0',
  `update_time` int(11) DEFAULT '0',
  `delete_time` int(11) DEFAULT NULL,
  `min_amount` decimal(10,3) DEFAULT '0.010',
  `max_amount` decimal(10,3) DEFAULT '1.000',
  `type` varchar(15) DEFAULT '0' COMMENT 'wechat(微信)、alipay(支付宝)、2(非免签通道)'
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `ln_channels`
--

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`) VALUES
(1, '支付宝', 'alipay', '0.100', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '50000.000', 'alipay'),
(2, '微信', 'wechat', '0.200', '', '1', '/static/admin/images/wx.png', 0, 0, NULL, '0.010', '15000.000', 'wechat'),
(3, '支付宝红包', 'alipay_red', '0.300', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '10000.000', 'alipay'),
(4, '支付宝转银行卡', 'bank', '0.200', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '10000.000', 'alipay'),
(5, '支付宝收款', 'alipay_rec', '0.200', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '10000.000', 'alipay'),
(6, '支付宝个人转账', 'alipay_tra', '0.200', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '10000.000', 'alipay'),
(7, '钉钉红包', 'DingDing', '0.200', '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, '0.010', '9999.000', 'alipay');
INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`) VALUES (8, '点点虫', 'DianDianChong', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '9999.000', 'alipay');


--
-- Indexes for dumped tables
--

--
-- Indexes for table `ln_channels`
--
ALTER TABLE `ln_channels`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_channels`
--
ALTER TABLE `ln_channels`
  MODIFY `id` int(11) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


--
--  `ln_merchants_channels`
--
DROP TABLE IF EXISTS `ln_merchants_channels`;
CREATE TABLE `ln_merchants_channels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `channel_id` int(11) DEFAULT NULL,
  `merchant_id` int(11) DEFAULT NULL,
  `switch` tinyint(3) DEFAULT '1' COMMENT '1开启 0关闭',
  `delete_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;




