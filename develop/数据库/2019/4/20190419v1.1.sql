INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (15, '微信跑分固码', 'solidCode', '0.200', '', '1', '/static/admin/images/wx.png', '0', '0', NULL, '0.010', '10000.000', 'wechat', '2');
INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (16, '支付宝跑分固码', 'alipaySolidCode', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '10000.000', 'alipay', '2');

ALTER TABLE `ln_merchants_accounts` ADD `shop_assistant_id` INT(11) NOT NULL DEFAULT '0' COMMENT '绑定店员通ID 0没绑定 ' ,ADD `shop_assistant_type` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '绑定情况 0没确认 1确认绑定';

DROP TABLE IF EXISTS `ln_merchants_accounts_solid_code`;
CREATE TABLE `ln_merchants_accounts_solid_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) DEFAULT '0' COMMENT '所属通道id',
  `img` varchar(200) DEFAULT NULL COMMENT '图片url',
  `money` decimal(10,3) DEFAULT '0.000' COMMENT '二维码金额',
  `qrcode` varchar(200) DEFAULT NULL COMMENT '二维码解析url',
  `switch` tinyint(3) DEFAULT '0' COMMENT '0 禁用 1 开启',
  `is_default` tinyint(3) DEFAULT '0' COMMENT '1 为主二维码',
  `delete_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `creat_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=479 DEFAULT CHARSET=utf8;



DROP TABLE IF EXISTS `ln_shop_assistant`;
CREATE TABLE `ln_shop_assistant`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `merchant_id` int(11) NULL DEFAULT 0 COMMENT '码商ID',
  `nick` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '昵称',
  `type` tinyint(1) NULL DEFAULT 1 COMMENT '类型 1 店长 2 店员',
  `bind_id` int(11) NOT NULL DEFAULT '0' COMMENT '绑定ID 店长有用（此ID为店员的ID）',
  `receipt_confirmation` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 软件收 1 手动收',
  `username` VARCHAR(50) NOT NULL DEFAULT '0' COMMENT '登录账号',
  `password` VARCHAR(50) NOT NULL DEFAULT '0' COMMENT '登录密码',
  `is_bind` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0已绑定 1 没绑定',
  `create_time` int(11) NULL DEFAULT NULL,
  `delete_time` int(11) NULL DEFAULT NULL,
  `update_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '管理员用户组' ROW_FORMAT = Fixed;

ALTER TABLE `ln_pay_orders` ADD `is_default` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '1 为无固定金额二维码';