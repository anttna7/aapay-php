DROP TABLE IF EXISTS `ln_recharge_accounts`;
CREATE TABLE `ln_recharge_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) DEFAULT NULL COMMENT '收款姓名',
  `account` varchar(100) DEFAULT '0' COMMENT '账号',
  `update_time` int(11) DEFAULT NULL,
  `delete_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `type` tinyint(3) DEFAULT '1' COMMENT '1 支付宝 2银行卡',
  `bank_id` int(11) DEFAULT '0' COMMENT '银行iD',
  `text` varchar(150) DEFAULT NULL COMMENT '备注',
  `unit_id` int(11) DEFAULT '-1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;