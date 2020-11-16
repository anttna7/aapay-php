ALTER TABLE `ln_pay_orders` CHANGE `pay_trade_no` `pay_trade_no` VARCHAR(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '官方返回的订单号（微信、支付宝返回的）';
ALTER TABLE `ln_pay_orders` CHANGE `out_trade_no` `out_trade_no` VARCHAR(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '外部提交的订单号';
ALTER TABLE `ln_pay_orders` CHANGE `order_no` `order_no` VARCHAR(30) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '系统订单号';
ALTER TABLE `ln_pay_orders` CHANGE `qrcode` `qrcode` VARCHAR(300) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '码串/支付地址';

