
INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (25, '三方固码银行卡短信', 'ZheJiangNongxin', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '50000.00', 'bank', '2', '0');

ALTER TABLE `ln_pay_orders` CHANGE `pay_trade_no` `pay_trade_no` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '官方返回的订单号（微信、支付宝返回的）';

ALTER TABLE `ln_pay_nomatch_orders` CHANGE `order_no` `order_no` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '系统生成的订单号';


