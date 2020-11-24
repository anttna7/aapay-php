ALTER TABLE `ln_channels` ADD `sign` TINYINT(3) NOT NULL DEFAULT '0' COMMENT '1 原生 0 免签';
INSERT INTO `ln_channels` VALUES ('9', '手机网站', 'alipayWap', '0.300', '', '1', '', '0', '0', null, '0.010', '100000.000', 'alipay', '1');

DROP TABLE IF EXISTS `ln_merchants_accounts_sign_data`;
CREATE TABLE `ln_merchants_accounts_sign_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `channel_id` int(11) DEFAULT '0' COMMENT '通道类型id',
  `account_id` int(11) DEFAULT '0' COMMENT '通道ID',
  `merchant_id` int(11) DEFAULT '0' COMMENT '码商ID',
  `sign_data` text COMMENT '存储调用接口的参数',
  `delete_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;