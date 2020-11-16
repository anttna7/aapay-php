INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (17, '支付宝吱口令', 'alipaySqueak', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '10000.000', 'alipay', '0');

ALTER TABLE `ln_merchants_accounts` ADD `squeak` VARCHAR(150) NOT NULL DEFAULT '0' COMMENT '吱口令';
ALTER TABLE `ln_merchants_accounts` ADD `in_amount` TINYINT(3) NOT NULL DEFAULT '0' COMMENT '金额区间';

ALTER TABLE `ln_pay_orders` CHANGE `money` `money` DECIMAL(10,2) NULL DEFAULT '0.00' COMMENT '实付';

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (18, '微聊红包', 'MicroChatRed', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.010', '200.000', 'alipay', '0');

ALTER TABLE `ln_merchants_accounts_data` ADD `weiliao_account_user_id` VARCHAR(100) NOT NULL DEFAULT '0' COMMENT '微聊userid';


ALTER TABLE `ln_channels` CHANGE `max_amount` `max_amount` DECIMAL(10,2) NULL DEFAULT '1.00';

ALTER TABLE `ln_channels` CHANGE `min_amount` `min_amount` DECIMAL(10,2) NULL DEFAULT '0.01';



INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (19, '云闪付', 'CloudFlashover', '0.200', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '10000.00', 'unionpay', '0');

ALTER TABLE `ln_merchants_accounts` ADD `micro_chat_id` INT(11) NOT NULL DEFAULT '0' COMMENT '0 副通道 大于0就父ID';
