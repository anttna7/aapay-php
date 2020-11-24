ALTER TABLE `ln_pay_orders` ADD `obtain_dot_worm_result_number` TINYINT(2) NOT NULL DEFAULT '0' COMMENT '获取点点虫获取支付结果的次数' AFTER `clusterId`;

ALTER TABLE `ln_pay_orders` ADD `rec_step` TINYINT(2) NOT NULL DEFAULT '1' COMMENT '主动收款步骤 1 获取userID 2 添加好友 3 发送指令 4 接收订单号 5 请求支付' AFTER `obtain_dot_worm_result_number`;
ALTER TABLE `ln_merchants_accounts` ADD `is_training` TINYINT(3) NOT NULL DEFAULT '0' COMMENT '0 不开启 1 为开启';