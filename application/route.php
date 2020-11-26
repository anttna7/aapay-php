<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

use think\Route;
// 注册路由到index模块的News控制器的read操作
//Route::rule('pay/:key','gateway/pay/payOrder');
Route::get('aapay/:order_no','gateway/pay/payOrder'); // 定义GET请求路由规则
Route::get('tocard/:order_no','gateway/pay/openBank'); // 定义GET请求路由规则

return [
    '__pattern__' => [
        'name' => '\w+',
    ],
    '[hello]'     => [
        ':id'   => ['index/hello', ['method' => 'get'], ['id' => '\d+']],
        ':name' => ['index/hello', ['method' => 'post']],
    ],


    // 域名路由

    '__domain__'=>[
        'user-onepay'      => 'user',
        'member-onepay'      => 'member',
        'admin-onepay'  => 'admin',
        'socket-onepay' => 'socket',
        'gateway-onepay'    => 'gateway',
        'agent-onepay'  => 'agent',
        'index-onepay'    => 'index',
        // 泛域名规则建议在最后定义
        //'*'      => 'index',
    ],





];
