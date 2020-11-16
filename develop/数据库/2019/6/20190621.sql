-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2019-06-21 17:01:37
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
-- 表的结构 `ln_qrcode_url`
--

CREATE TABLE IF NOT EXISTS `ln_qrcode_url` (
  `id` smallint(6) unsigned NOT NULL,
  `account_id` int(11) NOT NULL DEFAULT '0' COMMENT '通道ID',
  `qrcode_order_no` varchar(50) NOT NULL DEFAULT '0' COMMENT '码实际的订单号',
  `order_no` varchar(50) NOT NULL DEFAULT '0' COMMENT '正常订单号',
  `money` varchar(50) NOT NULL DEFAULT '0' COMMENT '金额',
  `status` tinyint(2) DEFAULT '0' COMMENT '0 未使用 1 已使用',
  `is_use` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 正常 1 正在使用',
  `pay_url` varchar(100) DEFAULT NULL COMMENT '支付链接',
  `create_time` int(11) DEFAULT '0',
  `update_time` int(11) DEFAULT '0',
  `delete_time` int(11) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8;


--
-- Indexes for table `ln_qrcode_url`
--
ALTER TABLE `ln_qrcode_url`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_qrcode_url`
--
ALTER TABLE `ln_qrcode_url`
  MODIFY `id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=100;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


ALTER TABLE `ln_pay_orders` CHANGE `out_trade_no` `out_trade_no` VARCHAR(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '外部提交的订单号';

INSERT INTO `ln_channels` VALUES ('33', '三方固码支付宝短信', 'bankCodeAlipay', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', null, '0.01', '50000.00', 'alipay', '2', '1');
INSERT INTO `ln_channels` VALUES ('34', '三方固码微信短信', 'bankCodeWechat', '0.200', '', '1', '/static/admin/images/wx.png', '0', '0', null, '0.01', '50000.00', 'wechat', '2', '1');