ALTER TABLE `ln_pay_orders` CHANGE `DingDingJson` `DingDingJson` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '钉钉账号';
ALTER TABLE `ln_authorization_url` CHANGE `create_time` `create_time` INT(11) NOT NULL DEFAULT '0';
ALTER TABLE `ln_shop_assistant` CHANGE `update_time` `update_time` INT(11) NOT NULL DEFAULT '0';