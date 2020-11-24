INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (NULL, '钉钉群收款', 'NailGroupCollection', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '5000.000', 'alipay', '0');


ALTER TABLE `ln_merchants_accounts` ADD `nail_type` TINYINT(2) NOT NULL DEFAULT '1' COMMENT '钉钉群收款 1主(上传支付结果) 2 副(上传支付链接)' AFTER `is_training`;
ALTER TABLE `ln_user_withdrawal` ADD `out_trade_no` varchar (100) NULL DEFAULT '' COMMENT '外部订单号';

ALTER TABLE `ln_merchants_accounts` ADD `dingdingqun_userid` VARCHAR(100) NOT NULL DEFAULT 0 COMMENT '钉钉群收款的用户ID' AFTER `nail_type`;

ALTER TABLE `ln_pay_orders` ADD `bizId` VARCHAR(50) NOT NULL DEFAULT 0 COMMENT '钉钉群收款 主、副通道连接ID' AFTER `DingDingJson`;
