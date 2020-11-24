ALTER TABLE `ln_merchants_accounts` ADD `equipment_id` VARCHAR(250) NOT NULL COMMENT '手机设备的唯一ID' AFTER `bank_name`;
ALTER TABLE `ln_pay_orders` ADD `DingDingJson` text NOT NULL COMMENT '钉钉账号';
INSERT INTO `ln_channels` VALUES ('7', '钉钉红包', 'DingDing', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', null, '0.010', '9999.000');