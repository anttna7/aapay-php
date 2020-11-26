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

return [
    // +----------------------------------------------------------------------
    // | 应用设置
    // +----------------------------------------------------------------------
    // 系统加密KEY，轻易不要修改此项，否则容易造成旧数据无法使用，如要修改，务必备份原key
    'auth_key' => ']!L]<_w{O}zEIs!.f(T[|ZGQaxS":?#88365138`v%EburotLZi"KdKs@QivlJ[PjWw`.wcT',
    //联系方式
    'contact'  => [
        'qq' => '88888888'
    ],
   // 'domain'   => [
      //  'api'    => 'api.hocan.cn',
//        'member' => 'u.hocan.cn',
//        'user'   => 'm.hocan.cn',
//        'admin'  => 'admin.hocan.cn'
    //],
    'app_name'=>'OnePay',

    'key'   => [
        'value'    => '1234567890123456',
    ],

    'domainKey' => 'sF3SUymkCzQnUGnqRugUFgE2aqFBaYXq', // 授权密钥

    'version' => 'v3.0', // 当前版本

    //淘宝代付平台域名
    'AAtaobao' => 'http://taobao.aatestpay.com', // TODO 域名后面不加斜杠
    //AA拼多多平台域名
    'AAPDD' => 'http://pdd.aatestpay.com', // TODO 域名后面不加斜杠

    //允许登录的ip  多个ip用英文逗号隔开  如  127.0.0.1,127.0.0.2
    //注意  0.0.0.0  为允许所有ip，即不限制
    'login_ip' => '0.0.0.0',

];
