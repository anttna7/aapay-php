INSERT INTO `ln_role_node` (`id`, `name`, `pid`, `controller`, `action`, `is_left`, `sort`, `icon`, `create_time`) VALUES (100, '授权域名列表', '7', 'variable', 'authorizationUrlList', '2', '50', '', '0');
INSERT INTO `ln_role_node` (`id`, `name`, `pid`, `controller`, `action`, `is_left`, `sort`, `icon`, `create_time`) VALUES (101, '添加授权域名', '7', 'variable', 'addAuthorizationUrl', '2', '50', '', '0');
INSERT INTO `ln_role_node` (`id`, `name`, `pid`, `controller`, `action`, `is_left`, `sort`, `icon`, `create_time`) VALUES (102, '删除授权域名', '7', 'variable', 'delAuthorizationUrl', '2', '50', '', '0');
INSERT INTO `ln_role_node` (`id`, `name`, `pid`, `controller`, `action`, `is_left`, `sort`, `icon`, `create_time`) VALUES (103, '切换授权域名', '7', 'variable', 'editAuthorizationUrl', '2', '50', '', '0');



INSERT INTO `ln_channels` (`id`, `name`, `code_name`, `rate`, `number`, `switch`, `logo`, `create_time`, `update_time`, `delete_time`, `min_amount`, `max_amount`, `type`, `sign`) VALUES (23, '飞聊', 'FlyChat', '0.300', '', '1', '/static/admin/images/zfb.png', '0', '0', NULL, '0.01', '200.00', 'alipay', '0')
