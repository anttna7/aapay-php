INSERT INTO `ln_channels` VALUES ('35', '三方固码微信', 'ThreeWechatCode', '0.300', '', '1', '/static/admin/images/wx.png', '0', '0', null, '0.01', '100000.00', 'wechat', '2', '1');
INSERT INTO `ln_channels` VALUES ('36', '三方固码支付宝', 'ThreeAlipayCode', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', null, '0.01', '100000.00', 'alipay', '2', '1');

UPDATE ln_channels set `name`='三方固码银行卡' where `id`=20;