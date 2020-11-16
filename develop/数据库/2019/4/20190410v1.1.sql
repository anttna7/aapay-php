ALTER TABLE `ln_merchants_accounts` ADD `surname` VARCHAR(20) NOT NULL DEFAULT '0' COMMENT '可变金额转账的收款账号真实名字的姓' AFTER `account_no`;

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (NULL, '支付宝个人转账（金额浮动）', 'alipayVariableTransfer', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '10000.000', 'alipay', '0');

