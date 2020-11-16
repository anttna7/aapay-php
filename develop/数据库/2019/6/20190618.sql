INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (31, '极简支付', 'MinimalistPayment', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '50000.00', 'alipay', '0', '0');


ALTER TABLE `ln_merchants_accounts` ADD `bank_rate`  DECIMAL(10,3) NULL DEFAULT '0.000' COMMENT '第三方费率';