DROP TABLE IF EXISTS `ln_channels`;
CREATE TABLE `ln_channels`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '',
  `code_name` varchar(30) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '代号名字',
  `rate` decimal(4, 3) NULL DEFAULT 0.000,
  `number` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '',
  `switch` enum('1','2') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '1',
  `logo` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT 'logo',
  `create_time` int(11) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT 0,
  `delete_time` int(11) NULL DEFAULT NULL,
  `min_amount` decimal(10, 2) NULL DEFAULT 0.01,
  `max_amount` decimal(10, 2) NULL DEFAULT 1.00,
  `type` varchar(17) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT 'wechat(微信)、alipay(支付宝)、2(非免签通道)',
  `sign` tinyint(3) NULL DEFAULT 0 COMMENT '1 原生 0 免签',
  `is_float` tinyint(3) NULL DEFAULT 1 COMMENT '0 不浮动 1 浮动',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 38 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of ln_channels
-- ----------------------------
INSERT INTO `ln_channels` VALUES (1, '支付宝', 'alipay', 0.100, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (2, '微信', 'wechat', 0.200, '', '1', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 15000.00, 'wechat', 0, 0);
INSERT INTO `ln_channels` VALUES (3, '支付宝红包', 'alipay_red', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (4, '支付宝转银行卡', 'bank', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (5, '支付宝收款', 'alipay_rec', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (6, '支付宝个人转账', 'alipay_tra', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 4999.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (7, '钉钉红包', 'DingDing', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 9999.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (8, '点点虫', 'DianDianChong', 0.200, '', '2', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 9999.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (9, '支付宝手机网站', 'alipayWap', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 1, 0);
INSERT INTO `ln_channels` VALUES (10, '旺信', 'WangXin', 0.300, '', '2', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (11, '聊天宝', 'ZiDanDuanXin', 0.300, '', '2', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (12, '钉钉群收款', 'NailGroupCollection', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 5000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (13, '支付宝个人转账(金额浮动)', 'alipayVariableTransfer', 0.300, '', '2', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (14, '普尔微信扫码', 'pooulWechatScan', 0.500, '', '2', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 5000.00, 'wechat', 1, 0);
INSERT INTO `ln_channels` VALUES (15, '微信跑分固码', 'solidCode', 0.200, '', '1', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 5000.00, 'wechat', 2, 1);
INSERT INTO `ln_channels` VALUES (16, '支付宝跑分固码', 'alipaySolidCode', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 2, 1);
INSERT INTO `ln_channels` VALUES (17, '支付宝吱口令', 'alipaySqueak', 0.200, '', '2', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (18, '微聊红包', 'MicroChatRed', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 200.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (19, '云闪付', 'CloudFlashover', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'unionpay', 0, 0);
INSERT INTO `ln_channels` VALUES (20, '三方固码银行卡', 'bankCode', 0.100, '', '1', '/static/admin/images/bank.png', 0, 0, NULL, 0.01, 50000.00, 'bank', 2, 1);
INSERT INTO `ln_channels` VALUES (21, '拼多多', 'pddAlipay|pddWechat', 0.300, '', '1', '/static/admin/images/pinduoduo.png', 0, 0, NULL, 0.01, 10000.00, 'alipay|wechat', 1, 0);
INSERT INTO `ln_channels` VALUES (22, '农信易扫微信', 'RuralCreditWechat', 0.300, '', '1', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 10000.00, 'wechat', 0, 0);
INSERT INTO `ln_channels` VALUES (23, '飞聊', 'FlyChat', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (24, '步步高', 'bubugaoBank', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'alipay', 1, 0);
INSERT INTO `ln_channels` VALUES (25, '三方固码银行卡短信', 'ZheJiangNongxin', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'bank', 2, 0);
INSERT INTO `ln_channels` VALUES (26, '卡转支付宝', 'AlipayGateway', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (27, '农信易扫支付宝', 'RuralCreditAlipay', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (28, '农信易扫云闪付', 'RuralCreditCloudFlashover', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 10000.00, 'unionpay', 0, 0);
INSERT INTO `ln_channels` VALUES (29, '农信易扫银联', 'RuralCreditBank', 0.300, '', '1', '/static/admin/images/bank.png', 0, 0, NULL, 0.01, 10000.00, 'bank', 0, 0);
INSERT INTO `ln_channels` VALUES (31, '极简支付', 'MinimalistPayment', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'alipay', 0, 0);
INSERT INTO `ln_channels` VALUES (32, '支付宝当面付', 'F2FPay', 0.500, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 1, 0);
INSERT INTO `ln_channels` VALUES (33, '三方固码支付宝短信', 'bankCodeAlipay', 0.200, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 50000.00, 'alipay', 2, 1);
INSERT INTO `ln_channels` VALUES (34, '三方固码微信短信', 'bankCodeWechat', 0.200, '', '1', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 50000.00, 'wechat', 2, 1);
INSERT INTO `ln_channels` VALUES (35, '三方固码微信', 'ThreeWechatCode', 0.300, '', '1', '/static/admin/images/wx.png', 0, 0, NULL, 0.01, 100000.00, 'wechat', 2, 1);
INSERT INTO `ln_channels` VALUES (36, '三方固码支付宝', 'ThreeAlipayCode', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 2, 1);
INSERT INTO `ln_channels` VALUES (37, '糯米店铺支付宝模式', 'NuomiAlipay', 0.300, '', '1', '/static/admin/images/zfb.png', 0, 0, NULL, 0.01, 100000.00, 'alipay', 2, 1);
