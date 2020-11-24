ALTER TABLE `ln_pay_order_assists` ADD `search_code` INT(11) NOT NULL DEFAULT '0' COMMENT '搜索码';

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES ('20', '三方固码', 'bankCode', '0.100', '', '1', '/static/admin/images/bank.png', '0', '0', NULL, '0.010', '50000.000', 'bank', '2');


-- ----------------------------
-- Table structure for `ln_recharge_accounts`
-- ----------------------------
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

-- ----------------------------
-- Table structure for `ln_recharge_log`
-- ----------------------------
DROP TABLE IF EXISTS `ln_recharge_log`;
CREATE TABLE `ln_recharge_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `merchant_id` int(10) NOT NULL DEFAULT '0' COMMENT '码商id',
  `account` varchar(255) NOT NULL DEFAULT '' COMMENT '账号',
  `recharge_accounts_id` int(10) NOT NULL DEFAULT '0' COMMENT 'recharge_accounts表的id',
  `money` decimal(10,3) NOT NULL COMMENT '充值金额',
  `type` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '1支付宝 2银行卡',
  `create_time` int(10) DEFAULT NULL COMMENT '申请时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间',
  `info` text COMMENT '充值信息',
  `unit_id` int(11) DEFAULT '-1' COMMENT '平台id',
  `status` tinyint(3) DEFAULT '0' COMMENT '0 未处理 1已处理下发 2 驳回或者过期未处理 ',
  `money_true` decimal(10,3) DEFAULT '0.000' COMMENT '实际上分金额',
  `order_no` varchar(50) DEFAULT '' COMMENT '订单号',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COMMENT='码商充值记录';

UPDATE `ln_channels` SET `name` = '支付宝手机网站' WHERE `ln_channels`.`id` = 9;