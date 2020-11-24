ALTER TABLE `ln_channels` ADD `order_number` INT(11) NOT NULL DEFAULT '0' COMMENT '多少笔未支付下线通道';
ALTER TABLE `ln_account_off_record` ADD `channel_id` INT(11) NOT NULL DEFAULT '0' COMMENT '通道ID';