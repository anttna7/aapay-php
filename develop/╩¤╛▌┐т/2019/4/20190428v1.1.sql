ALTER TABLE `ln_shop_assistant` ADD `active_time` INT(11) NOT NULL DEFAULT '50' COMMENT '活跃时间', ADD `ip` VARCHAR(50) NOT NULL DEFAULT '127.0.0.1' COMMENT '回调IP' ;

ALTER TABLE `ln_shop_assistant` ADD `last_off_desc` VARCHAR(100) NOT NULL DEFAULT '0' COMMENT '关闭原因';

