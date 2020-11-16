ALTER TABLE `ln_pay_nomatch_orders` ADD `mark` VARCHAR(150) NOT NULL COMMENT '无匹配订单备注' AFTER `pricing`;

ALTER TABLE `ln_merchants_accounts` ADD `ip` VARCHAR(20) NOT NULL COMMENT '通道绑定的IP地址' AFTER `receive_red`;
ALTER TABLE `ln_merchants_accounts` CHANGE `ip` `ip` VARCHAR(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '通道绑定的IP地址';


ALTER TABLE `ln_pay_orders` ADD `is_get` tinyint(2) DEFAULT '0' AFTER `DingDingJson`;
ALTER TABLE `ln_pay_orders` ADD `callback_ip` VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'APP的回调地址' AFTER `is_get`;

ALTER TABLE `ln_pay_nomatch_orders` ADD `callback_ip` VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'APP的回调地址' AFTER `delete_time`;

ALTER TABLE `ln_pay_nomatch_orders` ADD `no` VARCHAR(100) NULL DEFAULT NULL COMMENT '官方返回的订单号' AFTER `callback_ip`;
