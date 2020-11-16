ALTER TABLE `ln_merchants_balance_records` CHANGE `create_time` `create_time` INT(11) NOT NULL DEFAULT '0' COMMENT '创建时间';

ALTER TABLE `ln_user_balances_records` CHANGE `create_time` `create_time` INT(11) NOT NULL DEFAULT '0' COMMENT '创建时间';

ALTER TABLE `ln_pay_order_assists` ADD `repair_type` TINYINT(2) NOT NULL DEFAULT '0' COMMENT '补单类型 默认 0 系统回调 1是手动补单' AFTER `remark`;
ALTER TABLE `ln_channels` ADD `type` varchar(15) NOT NULL DEFAULT '0' COMMENT 'wechat(微信)、alipay(支付宝)、2(非免签通道)';
ALTER TABLE `ln_pay_orders` CHANGE `version` `version` VARCHAR(8) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'v1.0' COMMENT '当前接口请求的系统版本号';

ALTER TABLE `ln_pay_orders` CHANGE `pay_trade_no` `pay_trade_no` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '官方返回的订单号（微信、支付宝返回的）';

ALTER TABLE `ln_pay_orders` CHANGE `out_trade_no` `out_trade_no` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '外部提交的订单号';