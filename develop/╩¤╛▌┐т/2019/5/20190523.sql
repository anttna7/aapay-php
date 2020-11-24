-- ----------------------------
-- Table structure for `ln_user_withdrawal_ip`
-- ----------------------------
DROP TABLE IF EXISTS `ln_user_withdrawal_ip`;
CREATE TABLE `ln_user_withdrawal_ip` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `status` tinyint(3) DEFAULT '0' COMMENT '1 正常 0 待审核',
  `update_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `delete_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;




ALTER TABLE `ln_merchants_accounts_data` ADD `authorization` INT(11) NULL DEFAULT NULL COMMENT '授权码' , ADD `status` INT(11) NOT NULL DEFAULT '1' COMMENT '状态' , ADD `create_ime` INT(11) NOT NULL DEFAULT '0' COMMENT '创建时间';
