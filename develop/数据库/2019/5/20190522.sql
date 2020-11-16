DROP TABLE IF EXISTS `ln_banks`;
CREATE TABLE IF NOT EXISTS `ln_banks` (
  `id` smallint(6) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `bank_id` varchar(20) DEFAULT '0',
  `switch` enum('1','2') DEFAULT '1',
  `create_time` int(11) DEFAULT '0',
  `update_time` int(11) DEFAULT '0',
  `delete_time` int(11) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `ln_banks`
--

INSERT INTO `ln_banks` (`id`, `name`, `bank_id`, `switch`, `create_time`, `update_time`, `delete_time`) VALUES
(1, '中国银行', 'BOC', '1', 0, 0, NULL),
(2, '招商银行', 'CMB', '1', 0, 0, NULL),
(3, '民生银行', 'CMBC', '1', 0, 0, NULL),
(5, '建设银行', 'CCB', '1', 0, 0, NULL),
(6, '农业银行', 'ABC', '1', 0, 0, NULL),
(7, '中国邮政储蓄银行', 'PSBC', '1', 0, 0, NULL),
(8, '工商银行', 'ICBC', '1', 0, 0, NULL),
(9, '交通银行', 'COMM', '1', 0, 0, NULL),
(10, '华夏银行', 'HXBANK', '1', 0, 0, NULL),
(11, '中信银行', 'CITIC', '1', 0, 0, NULL),
(12, '平安银行', 'SPABANK', '1', 0, 0, NULL),
(13, '浦发银行', 'SPDB', '1', 0, 0, NULL),
(14, '光大银行', 'CEB', '1', 0, 0, NULL),
(15, '兴业银行', 'CIB', '1', 0, 0, NULL),
(16, '北京银行', 'BJBANK', '1', 0, 0, NULL),
(17, '广发银行', 'GDB', '1', 0, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ln_banks`
--
ALTER TABLE `ln_banks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_banks`
--
ALTER TABLE `ln_banks`
  MODIFY `id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;




















ALTER TABLE `ln_pay_nomatch_orders` CHANGE `mark` `mark` VARCHAR(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT '无匹配订单备注';




--
-- 表的结构 `ln_authorization_url`
--

CREATE TABLE IF NOT EXISTS `ln_authorization_url` (
  `id` int(11) unsigned NOT NULL,
  `app_id` varchar(50) DEFAULT '0' COMMENT '支付宝官方应用ID',
  `app_key` text COMMENT '商户私钥',
  `url` varchar(100) NOT NULL DEFAULT '0' COMMENT '授权URL',
  `status` int(11) NOT NULL DEFAULT '2' COMMENT '1 开启 2关闭',
  `delete_time` int(11) DEFAULT NULL,
  `update_time` int(11) NOT NULL DEFAULT '0',
  `create_time` int(11) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='管理员用户组';

--
-- Indexes for table `ln_authorization_url`
--
ALTER TABLE `ln_authorization_url`
  ADD PRIMARY KEY (`id`) USING BTREE;



--
ALTER TABLE `ln_authorization_url`
  MODIFY `id` int(11) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;



