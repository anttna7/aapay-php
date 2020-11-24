ALTER TABLE `ln_agents` ADD `tid`  INT(11) NULL DEFAULT '0' COMMENT '上级代理ID';


ALTER TABLE `ln_agents_balance` CHANGE `balance` `balance` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_agents_balance` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_agents_balance` CHANGE `use_money` `use_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_agents_balances_records` CHANGE `before_money` `before_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_agents_balances_records` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_agents_balances_records` CHANGE `after_money` `after_money` DECIMAL(12,3) NULL DEFAULT '0.000';



ALTER TABLE `ln_merchants_balance` CHANGE `balance` `balance` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_merchants_balance` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_merchants_balance` CHANGE `use_money` `use_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_merchants_balance_records` CHANGE `before_money` `before_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_merchants_balance_records` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_merchants_balance_records` CHANGE `after_money` `after_money` DECIMAL(12,3) NULL DEFAULT '0.000';

ALTER TABLE `ln_users_balance` CHANGE `balance` `balance` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_users_balance` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_users_balance` CHANGE `use_money` `use_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_user_balances_records` CHANGE `before_money` `before_money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_user_balances_records` CHANGE `money` `money` DECIMAL(12,3) NULL DEFAULT '0.000';
ALTER TABLE `ln_user_balances_records` CHANGE `after_money` `after_money` DECIMAL(12,3) NULL DEFAULT '0.000';