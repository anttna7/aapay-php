ALTER TABLE `ln_merchants_accounts` ADD `is_sign` TINYINT(3) NULL DEFAULT '0' COMMENT '0 免签 1原生';
ALTER TABLE `ln_user_withdrawal` ADD `account_info` TEXT NULL DEFAULT NULL COMMENT '提现接口提交的账户信息';
UPDATE `ln_merchants_accounts` SET `is_sign`=1 WHERE `channel_id`=9;