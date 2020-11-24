DELETE FROM `ln_channels` WHERE `id`=21;

INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (42, '银行卡转银行卡', 'BankCardTransferBankCard', '0.300', '', '1', '/static/admin/images/bank.png', '0', '0', NULL, '0.01', '100000.00', 'bank', '2', '0');
