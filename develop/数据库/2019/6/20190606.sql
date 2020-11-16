-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2019-06-06 16:03:44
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
-- 表的结构 `ln_url_records`
--

CREATE TABLE IF NOT EXISTS `ln_url_records` (
  `id` bigint(20) unsigned NOT NULL,
  `url` varchar(50) NOT NULL DEFAULT '0' COMMENT 'url',
  `order_no` varchar(50) NOT NULL DEFAULT '' COMMENT '订单号',
  `step` int(11) NOT NULL DEFAULT '1' COMMENT '步骤 1进入白域名 2.跳转域名 3.进入支付页面',
  `now_date` varchar(20) NOT NULL DEFAULT '0' COMMENT '时间',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1 失败 2 成功',
  `menber` int(11) NOT NULL DEFAULT '0' COMMENT '上限次数',
  `white_url` varchar(50) NOT NULL DEFAULT '0' COMMENT '白域名',
  `create_time` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间'
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COMMENT='平台操作日志';

--
-- 转存表中的数据 `ln_url_records`
--


-- Indexes for dumped tables
--

--
-- Indexes for table `ln_url_records`
--
ALTER TABLE `ln_url_records`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_url_records`
--
ALTER TABLE `ln_url_records`
  MODIFY `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=17;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;



INSERT INTO `ln_role_node` (`id`, `name`, `pid`, `controller`, `action`, `is_left`, `sort`, `icon`, `create_time`) VALUES ('109', '添加拦截域名配置', '7', 'variable', 'addUrlRecords', '2', '50', '', '0')

