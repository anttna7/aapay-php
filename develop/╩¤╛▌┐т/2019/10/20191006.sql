ALTER TABLE `ln_user_withdrawal` ADD INDEX(`user_id`);
ALTER TABLE `ln_user_withdrawal` ADD INDEX(`status`);
ALTER TABLE `ln_user_withdrawal` ADD INDEX(`create_time`);
ALTER TABLE `ln_user_withdrawal` ADD INDEX(`merchant_id`);
ALTER TABLE `ln_user_withdrawal` ADD INDEX(`review`);

ALTER TABLE `ln_merchants` ADD INDEX(`name`);
ALTER TABLE `ln_merchants` ADD INDEX(`phone`);
ALTER TABLE `ln_merchants` ADD INDEX(`switch`);
ALTER TABLE `ln_merchants` ADD INDEX(`mch_id`);

ALTER TABLE `ln_merchants_accounts` ADD INDEX(`merchant_id`);
ALTER TABLE `ln_merchants_accounts` ADD INDEX(`is_receiving`);
ALTER TABLE `ln_merchants_accounts` ADD INDEX(`channel_id`);
ALTER TABLE `ln_merchants_accounts` ADD INDEX(`is_training`);
ALTER TABLE `ln_merchants_accounts` ADD INDEX(`receipt_name`);

ALTER TABLE `ln_merchants_balance` ADD INDEX(`merchant_id`);

ALTER TABLE `ln_users` ADD INDEX(`name`);
ALTER TABLE `ln_users` ADD INDEX(`phone`);
ALTER TABLE `ln_users` ADD INDEX(`switch`);
ALTER TABLE `ln_users` ADD INDEX(`agent_id`);
ALTER TABLE `ln_users` ADD INDEX(`unit_id`);

ALTER TABLE `ln_users_balance` ADD INDEX(`user_id`);