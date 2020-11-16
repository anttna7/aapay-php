ALTER TABLE `ln_designation` ADD `status`  TINYINT(3) NULL DEFAULT '1' COMMENT '0 禁止 1开启';

ALTER TABLE `ln_designation` ADD `create_time` INT(11) NULL DEFAULT NULL;
ALTER TABLE `ln_designation` ADD `update_time` INT(11) NULL DEFAULT NULL;
ALTER TABLE `ln_designation` ADD `delete_time` INT(11) NULL DEFAULT NULL;

