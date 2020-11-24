ALTER TABLE `ln_pay_orders` ADD INDEX(`create_time`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`delete_time`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`user_id`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`unit_id`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`status`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`merchant_account_id`);
ALTER TABLE `ln_pay_orders` ADD INDEX(`out_trade_no`);
