ALTER TABLE `ln_users` ADD `min_money` INT(11) NULL DEFAULT '0' COMMENT '商户请求最小的金额', ADD `max_money` INT(11) NULL DEFAULT '0' COMMENT '商户请求最大的金额';
ALTER TABLE `ln_merchants` ADD `min_balance` INT(11) NOT NULL DEFAULT '0' COMMENT '允许的最小余额';
