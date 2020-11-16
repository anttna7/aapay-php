DROP TABLE IF EXISTS `ln_role_group`;
CREATE TABLE `ln_role_group`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '组名称',
  `role_node_id` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT '权限id',
  `create_time` int(10) NOT NULL DEFAULT 0 COMMENT '创建时间',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '权限分组' ROW_FORMAT = Compact;

-- ----------------------------
-- Records of ln_role_group
-- ----------------------------
INSERT INTO `ln_role_group` VALUES (1, '代理', '14,15,16,29,30,31,32,33,34,35,36,37,38,39,40,41,42,63,64,65,66,67,79,80,82,83,11,12,13,43,44,45,46,47,17,48,49,50,51,52,53,54,18,55,56,57,76,88,19,20,21,58,22,59,60,61,23,24,25,26,27,28,81,92', 0);
