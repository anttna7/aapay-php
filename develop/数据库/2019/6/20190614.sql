ALTER TABLE `ln_pay_order_assists` ADD `return_type` varchar(20) NOT NULL DEFAULT 'pc' COMMENT '请求支付标识app、pc、mobile';

UPDATE `ln_channels` SET `name` = '农信易扫微信', `code_name` = 'RuralCreditWechat', `logo` = '/static/admin/images/wx.png' WHERE `ln_channels`.`id` = 22;

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (27, '农信易扫支付宝', 'RuralCreditAlipay', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '10000.00', 'alipay', '0', '0');

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (28, '农信易扫云闪付', 'RuralCreditCloudFlashover', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '10000.00', 'unionpay', '0', '0');

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (29, '农信易扫银联', 'RuralCreditBank', '0.300', '', '1', '/static/admin/images/bank.png', '0', '0', NULL, '0.01', '10000.00', 'bank', '0', '0');
