INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`, `is_float`) VALUES (41, '快捷中国建设银行', 'FastConstruction', '0.200', '', '1', '/static/admin/images/bank.png', '0', '0', NULL, '0.01', '50000.00', 'bank', '0', '0');
ALTER TABLE `ln_merchants_accounts` ADD `rest_time` INT(11) NULL DEFAULT 0 COMMENT '轮训通道间隔时间';

CREATE TABLE IF NOT EXISTS `ln_app_callback_records` (
  `id` bigint(20) unsigned NOT NULL,
  `order_no` varchar(150) NOT NULL DEFAULT '' COMMENT '订单号',
  `title` text COMMENT 'app提交的参数',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='平台操作日志';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ln_app_callback_records`
--
ALTER TABLE `ln_app_callback_records`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ln_app_callback_records`
--
ALTER TABLE `ln_app_callback_records`
  MODIFY `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT;



