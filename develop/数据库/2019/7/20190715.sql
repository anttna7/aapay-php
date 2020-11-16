
ALTER TABLE `ln_merchants_accounts_solid_code` ADD `surname` VARCHAR(100) NULL DEFAULT NULL COMMENT '姓氏', ADD `bank_desc` VARCHAR(50) NULL DEFAULT NULL COMMENT '银行简写' AFTER `surname`, ADD `bank_code` VARCHAR(10) NULL DEFAULT NULL COMMENT '银行卡后四位' AFTER `bank_desc`;


ALTER TABLE `ln_merchants_accounts_solid_code` CHANGE `qrcode` `qrcode` VARCHAR(300) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '二维码解析url';

ALTER TABLE `ln_pay_orders`  ADD `bank_desc` VARCHAR(20) NULL DEFAULT NULL COMMENT '银行简写';
