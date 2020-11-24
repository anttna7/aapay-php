/*
Navicat MySQL Data Transfer

Source Server         : 112.74.182.203
Source Server Version : 50637
Source Host           : 112.74.182.203:3306
Source Database       : test_iswoole_com

Target Server Type    : MYSQL
Target Server Version : 50637
File Encoding         : 65001

Date: 2019-05-29 11:30:15
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `ln_role_node`
-- ----------------------------
DROP TABLE IF EXISTS `ln_role_node`;
CREATE TABLE `ln_role_node` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '操作权限名称',
  `pid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父id',
  `controller` varchar(50) NOT NULL COMMENT '操作控制器',
  `action` varchar(50) NOT NULL COMMENT '操作方法',
  `is_left` enum('1','2') NOT NULL DEFAULT '2' COMMENT '是否左边栏展示 1是 2否',
  `sort` tinyint(255) NOT NULL DEFAULT '50' COMMENT '排序（正序）',
  `icon` varchar(255) NOT NULL DEFAULT '' COMMENT 'icon图标',
  `create_time` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8 COMMENT='权限控制';

-- ----------------------------
-- Records of ln_role_node
-- ----------------------------
INSERT INTO `ln_role_node` VALUES ('1', '首页', '0', '', '', '1', '1', 'home', '1545555555');
INSERT INTO `ln_role_node` VALUES ('3', '用户管理', '0', '', '', '1', '2', 'user', '0');
INSERT INTO `ln_role_node` VALUES ('4', '交易管理', '0', '', '', '1', '50', 'usd', '0');
INSERT INTO `ln_role_node` VALUES ('5', '通道账号管理', '0', '', '', '1', '50', 'th-list', '0');
INSERT INTO `ln_role_node` VALUES ('6', '抢单管理', '0', '', '', '1', '50', 'transfer', '0');
INSERT INTO `ln_role_node` VALUES ('7', '系统配置', '0', '', '', '1', '50', 'wrench', '0');
INSERT INTO `ln_role_node` VALUES ('8', '系统公告', '0', '', '', '1', '50', 'bullhorn', '0');
INSERT INTO `ln_role_node` VALUES ('9', '日志', '0', '', '', '1', '50', 'list-alt', '0');
INSERT INTO `ln_role_node` VALUES ('10', '权限管理', '0', '', '', '1', '50', 'lock', '0');
INSERT INTO `ln_role_node` VALUES ('11', '各通道统计收入', '4', 'order', 'channel', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('12', '历史订单', '4', 'order', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('13', '无匹配订单', '4', 'order', 'nomatch', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('14', '统计', '1', 'stats', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('15', '码商账号列表', '3', 'merchant', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('16', '用户列表', '3', 'user', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('17', '收款账号列表', '5', 'account', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('18', '提现抢单列表', '6', 'withdraw', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('19', '基本设置', '7', 'variable', 'setting', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('20', '客服管理', '7', 'variable', 'service', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('21', '数据管理', '7', 'variable', 'data', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('22', '公告管理', '8', 'notices', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('23', '查看日志', '9', 'log', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('24', '添加管理员', '10', 'rbac', 'addAdmin', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('25', '编辑管理员', '10', 'rbac', 'editAdmin', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('26', '管理员列表', '10', 'rbac', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('27', '查看管理权限', '10', 'rbac', 'readRole', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('28', '修改管理员权限', '10', 'rbac', 'handleChecked', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('29', '添加码商', '3', 'merchant', 'addMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('30', '查看码商的信息', '3', 'merchant', 'getOneMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('31', '修改码商账号', '3', 'merchant', 'editMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('32', '修改码商余额', '3', 'merchant', 'editBalance', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('33', '修改码商状态', '3', 'merchant', 'editSwitch', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('34', '查看订单', '3', 'merchant', 'order', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('35', '充值记录', '3', 'merchant', 'recharge', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('36', '出入金记录', '3', 'merchant', 'record', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('37', '添加用户', '3', 'user', 'addUsers', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('38', '添加用户', '3', 'user', 'addUsers', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('39', '编辑用户', '3', 'user', 'editUsers', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('40', '修改余额', '3', 'user', 'operationBalance', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('41', '交易订单', '3', 'user', 'transactionOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('42', '提现记录', '3', 'user', 'withdrawal', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('43', '导出各通道统计收入', '4', 'order', 'exportChannel', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('44', '导出历史订单', '4', 'order', 'exportOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('45', '导出无匹配订单', '4', 'order', 'exportNomatch', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('46', '手动补单', '4', 'order', 'suppleOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('47', '处理无匹配订单', '4', 'order', 'suppleNomatchOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('48', '添加收款账号', '5', 'account', 'add', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('49', '修改收款账号', '5', 'account', 'edit', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('50', '修改网关', '5', 'account', 'editReceiving', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('51', '删除账号', '5', 'account', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('52', '查看收款账号的成功率', '5', 'account', 'accountSuccessRate', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('53', '码商充值记录', '5', 'account', 'rechargeDetails', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('54', '检测收款账号（单通道测试）', '5', 'account', 'singleChannelTest', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('55', '取消订单', '6', 'withdraw', 'cancleWithdrawalOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('56', '查看订单详情', '6', 'withdraw', 'getOrderInfo', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('57', '审核打款', '6', 'withdraw', 'orderReview', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('58', '修改设置', '7', 'variable', 'addEditValue', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('59', '新增公告', '8', 'notices', 'add', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('60', '编辑公告', '8', 'notices', 'edit', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('61', '删除公告', '8', 'notices', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('63', '流量指向', '3', 'designation', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('64', '查找码商', '3', 'designation', 'setMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('65', '插入指定码商关系', '3', 'designation', 'addDesignation', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('66', '查看已匹配通道', '3', 'designation', 'getMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('67', '指定码商操作', '3', 'designation', 'qMerchnat', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('68', '代理管理', '0', '', '', '1', '3', 'tree-conifer', '0');
INSERT INTO `ln_role_node` VALUES ('69', '代理列表', '68', 'agent', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('70', '添加代理', '68', 'agent', 'addUsers', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('71', '修改代理', '68', 'agent', 'editUsers', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('72', '修改代理余额', '68', 'agent', 'operationBalance', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('73', '代理提现', '68', 'agent', 'withdrawal', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('74', '确认代理提现', '68', 'agent', 'editWithdrawal', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('75', '代理出入金记录', '68', 'agent', 'record', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('76', '平台直接确认', '6', 'withdraw', 'adminWithdrawalOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('77', '通道管理', '5', 'account', 'channels', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('78', '修改通道状态', '5', 'account', 'editChannelsSwitch', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('79', '删除码商', '3', 'merchant', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('80', '删除用户', '3', 'user', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('81', '删除管理员', '10', 'rbac', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('82', '码商类型通道管理', '3', 'merchant', 'channelList', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('83', '修改码商类型通道开关', '3', 'merchant', 'editMerchantsChannels', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('84', '分站管理', '0', '', '', '1', '4', 'tree-conifer', '0');
INSERT INTO `ln_role_node` VALUES ('85', '代理列表', '84', 'platform', 'index', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('86', '添加代理', '84', 'platform', 'add', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('87', '代理流水', '84', 'platform', 'order', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('88', '驳回提现订单', '6', 'withdraw', 'adminWithdrawalOrderbh', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('89', '显示修改代理信息', '84', 'platform', 'getOneMerchant', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('90', '修改代理', '84', 'platform', 'editPlat', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('91', '导出代理流水', '84', 'platform', 'exportOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('92', '谷歌口令管理', '10', 'rbac', 'google', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('93', '充值账户管理', '0', 'recharge', 'accounts', '1', '50', 'tree-conifer', '0');
INSERT INTO `ln_role_node` VALUES ('94', '充值账户列表', '93', 'recharge', 'account', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('95', '添加收款账号', '93', 'recharge', 'addAccount', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('96', '码商充值记录', '93', 'recharge', 'recharge', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('97', '删除收款账号', '93', 'recharge', 'delAccount', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('98', '下发充值', '93', 'recharge', 'accountLog', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('99', '审核提现IP', '3', 'withdraw', 'userWithdrawalIp', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('100', '授权域名列表', '7', 'variable', 'authorizationUrlList', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('101', '添加授权域名', '7', 'variable', 'addAuthorizationUrl', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('102', '删除授权域名', '7', 'variable', 'delAuthorizationUrl', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('103', '切换授权域名', '7', 'variable', 'editAuthorizationUrl', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('104', '审核提现IP', '6', 'withdraw', 'userip', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('105', '关闭/开启指定关系', '3', 'designation', 'statusMerchnat', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('106', '关闭/开启代理谷歌口令', '68', 'agent', 'editGoogle', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('107', '删除代理', '68', 'agent', 'del', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('108', '补发通知', '4', 'order', 'notifyOrder', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('109', '添加拦截域名配置', '7', 'variable', 'addUrlRecords', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('110', '剔除码商通道在线', '3', 'merchant', 'offChannels', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('111', '强制下线', '5', 'Account', 'closeAccount', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('112', '分发提现抢单', '6', 'withdraw', 'indexsplit', '1', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('113', '码商分发抢单列表', '6', 'withdraw', 'merchnatWithdrawal', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('114', '分发抢单操作记录', '6', 'withdraw', 'getOrderRecords', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('115', '管理员确认分发订单', '6', 'withdraw', 'splitOrderSuccss', '2', '50', '', '0');
INSERT INTO `ln_role_node` VALUES ('116', '修改通道订单过期时间', 5, 'account', 'updateOrderTime', '2', 50, '', 0);
INSERT INTO `ln_role_node` VALUES ('117', '清除重要数据缓存', 7, 'variable', 'flushdb', '2', 50, '', 0);
INSERT INTO `ln_role_node` VALUES ('118', '修改通道多少笔下线', 5, 'variable', 'updateOrderNumber', '2', 50, '', 0);
INSERT INTO `ln_role_node` VALUES ('119', '修改通道浮动开关', 5, 'variable', 'floatStatus', '2', 50, '', 0);


