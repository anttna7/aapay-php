ALTER TABLE `ln_merchants_balance` ADD `withdrawal_money` decimal(10,3) NOT NULL DEFAULT '0.000' COMMENT '可提现余额（来源子商户交易）' AFTER `money`;
ALTER TABLE `ln_merchants_balance_records` ADD `tags` tinyint(1) NOT NULL DEFAULT '1' COMMENT '金额变动来源 1余额变动 2可提现金额变动' AFTER `scene`;


SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for ln_mobile_model
-- ----------------------------
DROP TABLE IF EXISTS `ln_mobile_model`;
CREATE TABLE `ln_mobile_model`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_no` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT ' ' COMMENT '订单号',
  `pay_type` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '跳转类型',
  `type` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT ' ' COMMENT '手机类型',
  `model` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT ' ' COMMENT '系统',
  `create_time` int(11) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT 0,
  `delete_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Compact;


SET FOREIGN_KEY_CHECKS = 1;