<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket socket 主控制器
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;
use app\common\service\RedisService;

class SocketBase
{
    protected static $ReDB;
    protected static $socketRegisterAddress = '127.0.0.1:1237';

    public function __construct()
    {
        //由于是手动添加，因此需要注册命名空间，方便自动加载，具体代码路径以实际情况为准
        \think\Loader::addNamespace([
            'Workerman'     => EXTEND_PATH . 'workerman/workerman',
            'GatewayWorker' => EXTEND_PATH . 'workerman/gateway-worker/src',
        ]);
        // 调用Redis模型
        $redis = RedisService::getInstance();
        if (RedisService::$status !== true) {
            exception('redis服务出错' . RedisService::$status);
        }
        self::$ReDB = $redis;
        self::$ReDB->select(0);
    }

}
