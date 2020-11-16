ALTER TABLE `ln_merchants_accounts_solid_code` ADD `order_time` INT(11) NULL DEFAULT NULL COMMENT '使用码的时间';
ALTER TABLE `ln_merchants_accounts_solid_code` ADD `expiration_date` INT(11) NULL DEFAULT NULL COMMENT '二维码过期时间';

ALTER TABLE `ln_merchants_accounts_data` ADD `expiration_date` INT NULL DEFAULT NULL COMMENT '过期时间';

ALTER TABLE `ln_merchants_accounts_data` ADD `int_uid` VARCHAR(100) NULL DEFAULT NULL COMMENT '单点登录的UID';

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`, `order_time`, `order_number`) VALUES (85, '支付宝活动收款', 'AlipayActivitiesReceivables', '0.200', '', '1', '/static/admin/images/alipay.png', '0', '0', NULL, '0.01', '2000.00', 'activity', '2', '1', '0', '0');