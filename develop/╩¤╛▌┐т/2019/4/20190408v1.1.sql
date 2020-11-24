ALTER TABLE `ln_merchants_accounts` ADD `card_id` VARCHAR(50) NULL DEFAULT 0 COMMENT 'card_id';
ALTER TABLE `ln_merchants_accounts` ADD `account_no` VARCHAR(50) NOT NULL DEFAULT 0 COMMENT '带*卡号';