

ALTER TABLE `ln_merchants_accounts` ADD `training_type` TINYINT(3) NULL DEFAULT '0' COMMENT '记录上次开启的轮训方式：1系统公共轮训池 2为码商轮训池' AFTER `is_training`;
ALTER TABLE `ln_user_withdrawal` ADD `callback_url` varchar (250) NULL DEFAULT '' COMMENT 'api申请提现回调地址';


INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (11, '聊天宝', 'ZiDanDuanXin', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '100000.000', 'alipay', '0');
INSERT INTO `ln_role_node` VALUES (88, '驳回提现订单', '6', 'withdraw', 'adminWithdrawalOrderbh', '2', '0');