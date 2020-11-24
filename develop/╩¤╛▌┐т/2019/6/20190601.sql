DROP TABLE IF EXISTS `ln_user_withdrawal_ip`;
CREATE TABLE `ln_user_withdrawal_ip` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `status` tinyint(3) DEFAULT '0' COMMENT '1 正常 0 待审核',
  `update_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `delete_time` int(11) DEFAULT NULL,
  `unit_id` int(11) NOT NULL DEFAULT '-1' COMMENT '平台ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8;