ALTER TABLE `ln_pay_orders` CHANGE `pay_type` `pay_type` TINYINT(2) NULL DEFAULT '1' COMMENT '1 支付宝 2微信,3 云闪付,4三方固码';


ALTER TABLE `ln_agents` ADD `is_tid`  tinyint(3) NULL DEFAULT '0' COMMENT '1 允许开设二级代理 0 不允许';

