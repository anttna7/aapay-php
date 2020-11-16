ALTER TABLE `ln_merchants_accounts` CHANGE `passwd` `passwd` VARCHAR(50) NULL DEFAULT NULL COMMENT '收款密码';
INSERT INTO `ln_banks` VALUES ('18', '温州银行', 'BOWZ', '1', '0', '0', null);
INSERT INTO `ln_banks` VALUES ('19', '宁波银行', 'BONB', '1', '0', '0', null);
INSERT INTO `ln_banks` VALUES ('20', '浙江稠州银行', 'BOZJCZ', '1', '0', '0', null);
INSERT INTO `ln_banks` VALUES ('21', '台州银行', 'BOTZ', '1', '0', '0', null);
INSERT INTO `ln_banks` VALUES ('22', '浙江民泰银行', 'BOZJMT', '1', '0', '0', null);


ALTER TABLE `ln_user_withdrawal_ip` ADD `unit_id` INT(11) NOT NULL DEFAULT '-1';
