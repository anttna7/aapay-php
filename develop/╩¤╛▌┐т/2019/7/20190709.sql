ALTER TABLE `ln_user_withdrawal` ADD `is_split` tinyint(3) DEFAULT '0' COMMENT '0 默认全额 1 分发抢单订单';
ALTER TABLE `ln_pay_orders` ADD `agent_tid` int(11) DEFAULT '0' COMMENT '上级码商代理的上级id';

CREATE TABLE `ln_user_withdrawal_assists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `withdrawal_id` int(11) DEFAULT NULL COMMENT '提现订单号',
  `merchant_id` int(11) DEFAULT '0' COMMENT '码商id',
  `user_id` int(11) DEFAULT '0' COMMENT '商户ID',
  `amount` decimal(10,3) DEFAULT '0.000' COMMENT '订单总提现金额',
  `money` decimal(10,3) DEFAULT '0.000' COMMENT '抢单金额',
  `status` tinyint(3) DEFAULT '1' COMMENT ' 1 抢单成功  2 已打款 3取消抢单 4 商户已确认 5平台确认',
  `remark` varchar(255) NOT NULL DEFAULT '' COMMENT '备注',
  `img` varchar(250) DEFAULT NULL COMMENT '打款记录',
  `create_time` int(11) DEFAULT '0' COMMENT '抢单时间',
  `update_time` int(11) DEFAULT NULL,
  `delete_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8;