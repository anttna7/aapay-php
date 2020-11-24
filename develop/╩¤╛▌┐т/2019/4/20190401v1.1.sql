INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (10, '旺信', 'WangXin', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '100000.000', 'alipay', '0');
ALTER TABLE `ln_admin` ADD `mch_id` int(11) NOT NULL DEFAULT '0';
ALTER TABLE `ln_admin` ADD `mch_key` VARCHAR(40) NOT NULL DEFAULT '0';

ALTER TABLE `ln_user_withdrawal` ADD `is_api` TINYINT(3) NULL DEFAULT 0;
ALTER TABLE `ln_users_balance` ADD `update_time` int(11) NULL DEFAULT 0;
ALTER TABLE `ln_users_balance` ADD `delete_time` INT(11) NULL DEFAULT 0;
ALTER TABLE `ln_users_balance` ADD `create_time` int(11) NULL DEFAULT 0;
ALTER TABLE `ln_user_balances_records` ADD `update_time` int(11) NULL DEFAULT 0;
ALTER TABLE `ln_user_balances_records` ADD `delete_time` int(11) NULL DEFAULT 0;
ALTER TABLE `ln_user_balances_records` ADD `create_time` int(11) NULL DEFAULT 0;

