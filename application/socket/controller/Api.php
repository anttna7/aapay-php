<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket http接口
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;
use app\common\service\RedisService;
use app\common\model\MerchantsAccounts;
use app\common\service\Account;

class Api
{

    protected $redis;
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
        $this->redis = $redis;
    }

    /**
     * @author Mr.zhou  2019/1/14 17:17 AA支付 <85·8·*887906@qq.com>
     * @Note   app账号登陆（码商登陆）
     */
    public function login()
    {
        // 接收参数
        $data['name'] = input('name');
        $data['passwd'] = input('pass');

        // 查询
        $msg = model('Merchants')->appUserLogin($data);

        return json($msg);
    }

    /**
     * @author Mr.zhou  2019/1/14 17:17 AA支付 <85·8·*887906@qq.com>
     * @Note   app账号登陆（授权码登陆）
     */
    public function authorization()
    {
        // 接收参数
        $authorization = input('value');

        $bool = model('MerchantsAccountsData')->where('authorization',$authorization)->where('status',1)->value('merchant_account_id');

        // 判断
        if ( empty($bool) ){
            return json(['code' => 0, 'msg' => '此授权码不存在']);
        }

        $row = model('MerchantsAccounts')->where('id',$bool)->field('merchant_id,channel_id,receipt_name')->find();

        // 判断
        if ( empty($row) ){
            return json(['code' => 0, 'msg' => '此授权码不存在']);
        }

        $res['code'] = 1;
        $res['msg'] = '登录成功';
        $res['data']['id'] = $row['merchant_id'];
        $res['data']['name'] = model('Merchants')->where('id',$row['merchant_id'])->value('name');
        $res['data']['phone'] = model('Merchants')->where('id',$row['merchant_id'])->value('phone');
        $res['data']['version'] = '1.1';
        $res['data']['ysftype'] = 0;
        $res['data']['expiration_date'] = time() + 300;

        $uid = make_uid();
        model('MerchantsAccountsData')->where('authorization',$authorization)->where('status',1)->update(['expiration_date'=>time() + 300,'int_uid'=>$uid]);

        $res['data']['uid'] = $uid;

        // 类型
        switch ($row['channel_id']) {
            case '22':
                $res['data']['ysftype'] = 0;
                break;
            case '27':
                $res['data']['ysftype'] = 1;
                break;
            case '28':
                $res['data']['ysftype'] = 2;
                break;
            case '29':
                $res['data']['ysftype'] = 3;
                break;
            case '33':
                $res['data']['bankSmsType'] = 1;
                break;
            case '34':
                $res['data']['bankSmsType'] = 2;
                break;
            case '25':
                $res['data']['bankSmsType'] = 0;
                break;
            case '56':
                $res['data']['ysftype'] = 1;
                break;
            case '57':
                $res['data']['ysftype'] = 0;
                break;
        }

        // 查询码商户余额
        $merchantData = model('MerchantsBalance')
            ->where(['merchant_id' => $row['merchant_id']])
            ->value('balance');

        $res['data']['money'] = $merchantData;
        $res['data']['ip'] =  request()->ip();
        $res['data']['key'] =  $row['receipt_name'];
        $res['data']['channels_id'] =  $row['channel_id'];

        return json($res);
    }

    /**
     * @author Mr.zhou  2019/1/14 17:37 AA支付 <85·8·*887`906@qq.com>
     * @Note   开启网关
     */
    public function startGateway()
    {

        // 码商ID
        $merchants_id = intval(input('merchants_id'));
        // 微信
        $wechat_id = input('wechatid');
        // 支付宝
        $alipay_id = input('alipayid');
        // 开关状态   true 开启  false 关闭
        $gatewayBool = input('bool');

        if (empty($wechat_id) && empty($alipay_id) || !$merchants_id) {
            return json(['code' => 0, 'msg' => '开启失败']);
        }


        // 拼接数据  网关开启 1 开启 2 关闭
        $accountsdata['is_receiving'] = 2;

        // 0 没绑定 1 绑定
        $accountsdata['confirm_ip_status'] = 0;


        $pool = new Account();

        $nowTime = date('Y-m-d', time());

        if (!empty($alipay_id)) {
            // 查询活跃时间
            $data = MerchantsAccounts::with('merchantsAccountsData')
                ->where(['receipt_name' => $alipay_id, 'merchant_id' => $merchants_id])
                ->find();

            //判断是否禁止类型通道
            if(!(model('Channels')->isMerchantChannel($data['channel_id'],$data['merchant_id']))){
                return json(['status' => 0, 'msg' => '该通道类型被禁止']);
            }

            //判断是否禁止类型通道
            if( $data['nail_type'] == 2 ){
                return json(['status' => 0, 'msg' => '该通道禁止开启网关']);
            }

            // 查询通道
            $isBool = model('Channels')->where('id',$data['channel_id'])->value('switch');

            if ( $isBool == 2 ){
                return json(['code' => 0, 'msg' => '当前通道已关闭！请联系平台']);
            }

            // 查询不出
            if (empty($data)) {
                return json(['code' => 0, 'msg' => '参数错误']);
            }

            // 查询今日收了多少款
            $nowOrderData = model('OrderDaily')
                ->where(['date' => $nowTime, 'user_type' => 'merchant', 'money_data_id' => $data['id']])
                ->field('total_money')->find();

            // 收款上限
            if (empty($nowOrderData) && $nowOrderData['total_money'] > $data['max_money']) {
                $accountsdata['is_receiving'] = 2;
                $accountsdata['last_off_desc'] = 'app检测收款达到上限关闭';
                $oneSign = 1;
                // 0 关闭轮训 1 开启
                $accountsdata['is_training'] = 0;
            }

            if ($gatewayBool == 'true' && !isset($oneSign)) {
                if ($data['merchants_accounts_data']['active_time'] == 0 || time() - $data['merchants_accounts_data']['active_time'] > 30) {
                    return json(['code' => 0, 'msg' => '在线才能修改哦']);
                }

                // 拼接数据  网关开启
                $accountsdata['is_receiving'] = 1;
                // 0 没绑定 1 绑定
                $accountsdata['confirm_ip_status'] = 1;

                // 判断是否是子账号开启网关  子账号不加Redis
                //if ( $data['parent_id'] < 1 ){
                    // 添加池子
                 //   $pool->updataMerchantPool($data['merchant_id'], $data['channel_id'], $data['id'], 'on');
                //}

                $accountCallbackIPData['account_id'] = $data['id'];
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'mobile';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);
            }

            if ($accountsdata['is_receiving'] == 2) {
                // 0 关闭轮训 1 开启
                $accountsdata['is_training'] = 0;
                $accountsdata['last_off_desc'] = 'app手动关闭';
                // 删除池子
                $pool->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'], $data['id'], 'off');
            }

            model('MerchantsAccounts')->where(['receipt_name' => $alipay_id, 'merchant_id' => $merchants_id])->update($accountsdata);
        }

        if (!empty($wechat_id)) {
            // 查询活跃时间
            $data = MerchantsAccounts::with('merchantsAccountsData')
                ->where(['receipt_name' => $wechat_id, 'merchant_id' => $merchants_id])
                ->find();

            //判断是否禁止类型通道
            if( $data['nail_type'] == 2 ){
                return json(['status' => 0, 'msg' => '该通道禁止开启网关']);
            }

            //判断是否禁止类型通道
            if(!(model('Channels')->isMerchantChannel($data['channel_id'],$data['merchant_id']))){
                return json(['status' => 0, 'msg' => '该通道类型被禁止']);
            }

            // 查询通道
            $isBool = model('Channels')->where('id',$data['channel_id'])->value('switch');

            if ( $isBool == 2 ){
                return json(['code' => 0, 'msg' => '当前通道已关闭！请联系平台']);
            }

            // 查询不出
            if (empty($data)) {
                return json(['code' => -2, 'msg' => '参数错误']);
            }

            // 查询今日收了多少款
            $nowOrderData = model('OrderDaily')
                ->where(['date' => $nowTime, 'user_type' => 'merchant', 'money_data_id' => $data['id']])
                ->field('total_money')->find();

            // 收款上限
            if (empty($nowOrderData) && $nowOrderData['total_money'] > $data['max_money']) {
                $accountsdata['is_receiving'] = 2;
                $accountsdata['last_off_desc'] = 'app检测收款达到上限关闭';
                $twoSign = 2;
            }

            if ($gatewayBool == 'true' && !isset($twoSign)) {
                if ($data['merchants_accounts_data']['active_time'] == 0 || time() - $data['merchants_accounts_data']['active_time'] > 30) {
                    return json(['code' => 0, 'msg' => '在线才能修改哦']);
                }

                // 拼接数据  网关开启
                $accountsdata['is_receiving'] = 1;
                // 0 没绑定 1 绑定
                $accountsdata['confirm_ip_status'] = 1;

                // 判断是否是子账号开启网关  子账号不加Redis
                //if ( $data['parent_id'] < 1 ){
                    // 添加池子
                //    $pool->updataMerchantPool($data['merchant_id'], $data['channel_id'], $data['id'], 'on');
                //}

                // 推送白名单ip
                //$this->lowerHairGatewayIp($data['equipment_id'],$data['receipt_name'],$data['ip']);

                $accountCallbackIPData['account_id'] = $data['id'];
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'mobile';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);
            }

            if ($accountsdata['is_receiving'] == 2) {
                $accountsdata['last_off_desc'] = 'app关闭';
                // 删除池子
                $pool->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'], $data['id'], 'off');
            }

            model('MerchantsAccounts')->where(['receipt_name' => $wechat_id, 'merchant_id' => $merchants_id])->update($accountsdata);
        }

        if (isset($oneSign)) {
            return json(['code' => -1, 'msg' => '修改失败,当前支付宝通道收款额度已上限', 'data' => ['is_receiving' => $accountsdata['is_receiving']]]);
        }

        if (isset($twoSign)) {
            return json(['code' => -1, 'msg' => '修改失败,当前微信通道收款额度已上限', 'data' => ['is_receiving' => $accountsdata['is_receiving']]]);
        }

        if (isset($twoSign) && isset($oneSign)) {
            return json(['code' => -1, 'msg' => '修改失败,当前支付宝、微信通道收款额度已上限', 'data' => ['is_receiving' => $accountsdata['is_receiving']]]);
        }

        return json(['code' => 1, 'msg' => '修改成功', 'data' => ['is_receiving' => $accountsdata['is_receiving']]]);
    }

    /**
     * @author Mr.zhou  2019/1/14 18:37 AA支付 <85·8·*887`906@qq.com>
     * @Note   获取码商的收款账户
     */
    public function accountList()
    {
        // 码商ID
        $merchant_id = intval(input('merchant_id'));
        // 类型  1  支付宝  2 微信
        $type = intval(input('type'));
        // 分页次数
        $page = intval((input('page', 1) - 1) * 10);

        if ($type == 2) {
            $channelsId = [2];
        } else {
            $channelsId = [1,3,5,6];
        }

        // 拿通道类型
        // $channelId = model('Channels')->where('name', $title)->field('id')->find();

        // 活跃时间 30m之内
        $activeTime = time() - 30;

        // 查询数据
        $data = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
            ->where(['a.merchant_id' => $merchant_id, 'a.is_receiving' => 2])
            ->where('a.channel_id','in',$channelsId)
            ->where('d.active_time', '<', $activeTime)
            ->order('d.active_time', 'desc')
            ->limit($page, 10)
            ->field('a.id,a.name,a.max_money,a.receipt_name,a.channel_id')
            ->select();
        if (empty($data)) {
            return json(['code' => 0, 'msg' => '暂无数据']);
        }

        return json(['code' => 1, 'msg' => '获取成功', 'data' => $data]);
    }

    /**
     * @author Mr.zhou  2019/1/16 14:37 AA支付 <85·8·*8879·06@qq.com>
     * @Note   获取码商的余额明细列表
     */
    public function balanceList()
    {
        // 码商ID
        $merchant_id = intval(input('merchant_id'));
        // 分页次数
        $page = intval((input('page', 1) - 1) * 10);

        $data = model('MerchantsBalanceRecords')
            ->where(['merchant_id' => $merchant_id])
            ->order('id', 'desc')
            ->limit($page, 10)
            ->field('type,money,create_time')
            ->select();

        if (empty($data)) {
            return json(['code' => 0, 'msg' => '暂无数据']);
        }

        return json(['code' => 1, 'msg' => '获取成功', 'data' => $data]);
    }

    /**
     *
     * 下发订单 AA支付 <85·8·*8879·06@qq.com>
     *
     * @param        $merchant_id     码商ID
     * @param        $client_id_uid   通道key
     * @param        $mark            订单id
     * @param        $money           订单金额
     * @param string $paytype         通道类型
     * @param string $dingdingqun_userid        钉钉群收款的用户ID
     */
    public function getQrCode($merchant_id,$client_id_uid, $mark, $money, $paytype = 'alipay',$dingdingqun_userid='')
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $jsonArr = [
            'type'        => 'AlipayTimeCode',
            'mark'        => $mark,
            'money'       => (string)$money,
            'key_id'      => $client_id_uid,
            'paytype'     => $paytype,
            'dingdingqun_userid'     => $dingdingqun_userid,
            'messageuuid' => mt_rand(100000, 999999999),
            'number'      => ceil($money/200)
        ];

        // 查询渠道ID
        $channelsID = model('Channels')->where('code_name',$paytype)->value('id');

        // 类型
        switch ($paytype) {
            case 'AlipayTimeCode':
                $jsonArr['type'] = 'alipay_shishima_1';
                $jsonArr['type'] = 'alipay_shishima_1';
                break;
            case 'DingDing':
                $jsonArr['type'] = 'dingdingpaytype';
                break;
            case 'WangXin':
                $jsonArr['type'] = 'wangxinpaytype';
                break;
            case 'NailGroupCollection':
                $jsonArr['mark'] = getChineseLibrary($mark);
                $jsonArr['type'] = 'nailgroupcollectionpaytype';
                break;
            case 'MicroChatRed':
                $receive_user_id = 123;

                $receive_user_id_p = model('MerchantsAccounts')
                    ->alias('a')
                    ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
                    ->where('a.channel_id','eq',$channelsID)
                    ->where('a.receipt_name', 'eq', $client_id_uid)
                    ->where('a.merchant_id', 'eq', $merchant_id)
                    ->value('a.micro_chat_id');

                // 获取微聊的用户ID
                $receive_user_id = model('MerchantsAccounts')
                    ->alias('a')
                    ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
                    ->where('a.channel_id','eq',$channelsID)
                    ->where('a.id', 'eq', $receive_user_id_p)
                    ->where('a.merchant_id', 'eq', $merchant_id)
                    ->value('d.weiliao_account_user_id');
                $jsonArr['receive_user_id'] = $receive_user_id;
                $jsonArr['type'] = 'getweiliaourl';
                break;
            case 'CloudFlashover':
                $jsonArr['type'] = 'yunshanfu_url';
                break;
            case 'RuralCreditWechat':
            case 'RuralCreditAlipay':
            case 'RuralCreditCloudFlashover':
            case 'RuralCreditBank':
                $jsonArr['type'] = 'getNxUrl';
                break;
            case 'FlyChat':
                $jsonArr['type'] = 'getfeiliaourl';
                break;
            case 'collectMoneyAlipay':
                $jsonArr['type'] = 'getSqbUrl';
                break;
            case 'MicroblogRed':
                $jsonArr['money'] = intval($money);
                $jsonArr['type'] = 'getMicroblogRedUrl';
                break;
            default:
                $jsonArr['type'] = 'paytype';
                break;
        }

        $jsonData = json_encode($jsonArr);

        // 设备的唯一ID
        $client_id = model('MerchantsAccounts')->where(['merchant_id'=>$merchant_id,'channel_id'=>$channelsID,'receipt_name'=>$client_id_uid])->value('equipment_id');

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);
    }

    /**
     *
     * 下发支付链接 AA支付 <85·8·*8879·06@qq.com>
     *
     * @param        $merchant_id     码商ID
     * @param        $mark            订单id
     * @param string $paytype         支付链接
     */
    public function getSearchCode($merchant_id, $mark, $paytype = 'alipay')
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $activeTime = time() -30;

        $data = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d','a.id=d.merchant_account_id')
            ->where('a.merchant_id',$merchant_id)
            ->where('a.nail_type','2')
            ->where('a.channel_id',88888888)
            ->where('d.active_time','>',$activeTime)
            ->field('a.equipment_id,a.receipt_name')
            ->select();

        if(!$data)
            return ['code' => 0];

        // 随机
        $randomNum = rand(0,count($data)-1);

        $client_id = $data[$randomNum]['equipment_id'];

        $jsonArr = [
            'type'        => 'getSearchCode',
            'mark'        => $mark,
            'key_id'      => $data[$randomNum]['receipt_name'],
            'pay_url'     => $paytype,
            'messageuuid' => mt_rand(100000, 999999999),
        ];

        $jsonData = json_encode($jsonArr);


        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);

        return ['code' => 1];
    }

    /**
     *
     * 下发当前通道的网关状态 AA支付 <85·8·*8·87906@qq.com>
     *
     * @param $client_id_uid   绑定链接的别名
     * @param $key_id          通道的唯一字符串
     * @param $status          网关状态 1开启 2关闭
     */
    public function lowerHairGatewayStatus($client_id_uid, $status = 1)
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $jsonData = json_encode([
            'type'        => 'gatewaystatus',
            'messageuuid' => mt_rand(100000, 999999999),
            'key_id'      => $client_id_uid,
            'status'      => $status
        ]);

        $client_id = $this->redis->get($client_id_uid);

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);
    }


    /**
     *
     * 下发当前通道的订单状态 AA支付 <85··8·*887906@qq.com>
     *
     * @param        $client_id_uid      绑定链接的别名
     * @param        $key_id             通道的唯一字符串
     * @param string $paytype            通道类型
     * @param int    $nowAllMoney        今日通道订单总额
     * @param int    $nowAllMenber       今日通道订单总笔数
     * @param int    $quota              通道限额
     */
    public function lowerHairAccountOrderData($client_id_uid, $paytype = 'alipay', $nowAllMoney = 0, $nowAllMenber = 0, $quota = 0)
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $jsonData = json_encode([
            'type'         => 'accountorderdata',
            'messageuuid'  => mt_rand(100000, 999999999),
            'key_id'       => $client_id_uid,
            'paytype'      => $paytype,
            'nowAllMoney'  => $nowAllMoney,
            'nowAllMenber' => (int)$nowAllMenber,
            'quota'        => $quota,
        ]);

//        $str = $paytype.$client_id_uid;
//
//        $client_id = $this->redis->get($str);

        // 查询渠道ID
        $channelsID = model('Channels')->where('code_name',$paytype)->value('id');

        // 设备的唯一ID
        $client_id = model('MerchantsAccounts')->where(['channel_id'=>$channelsID,'receipt_name'=>$client_id_uid])->value('equipment_id');

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);
    }

    /**
     *
     * 下发码商的金额 AA支付 <85·8·*8879·06@qq.com>
     *
     * @param $merchantsID        码商的id
     * @param $money              当前码商金额
     */
    public function lowerHairMerchantsMoney($merchantsID, $money = 100)
    {

        $jsonData = json_encode([
            'type'        => 'merchantsmoney',
            'messageuuid' => mt_rand(100000, 999999999),
            'money'       => $money,
        ]);

        Gateway::$registerAddress = self::$socketRegisterAddress;
        // 向任意uid的网站页面发送数据
        Gateway::sendToGroup('AApay:' . $merchantsID, $jsonData);
    }

    /**
     *
     * 获取主动收款订单号 AA支付 <85·8·*8879·06@qq.com>
     *
     * @param        $client_id_uid   绑定链接的别名
     * @param        $mark            订单id
     * @param        $money           订单金额
     * @param        $key_id          通道的唯一ID
     * @param string $paytype         通道类型
     */
    public function getTransferNo($client_id_uid, $mark, $money, $user_id, $paytype = 'alipay')
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;
        $jsonData = json_encode([
            'type'        => 'getTransferNo',
            'mark'        => $mark,
            'user_id'     => $user_id,
            'key_id'      => $client_id_uid,
            'money'       => (string)$money,
            'paytype'     => $paytype,
            'messageuuid' => mt_rand(100000, 999999999),
        ]);

//        $str = $paytype.$client_id_uid;
//
//        $client_id = $this->redis->get($str);
        // 查询渠道ID
        $channelsID = model('Channels')->where('code_name',$paytype)->value('id');

        // 设备的唯一ID
        $client_id = model('MerchantsAccounts')->where(['channel_id'=>$channelsID,'receipt_name'=>$client_id_uid])->value('equipment_id');

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);

    }

    /**
     *
     * 获取主动收款订单号 AA支付 <85·8·*8879·06@qq.com>
     *
     * @param        $client_id_uid   绑定链接的别名
     * @param        $mark            订单id
     * @param        $money           订单金额
     * @param        $key_id          通道的唯一ID
     * @param string $paytype         通道类型
     * @param string $merchantsId     码商ID
     */
    public function getTransferUser($client_id_uid, $mark, $money, $user_id, $paytype = 'alipay',$merchantsId)
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $sign = model('MobileModel')->where(['order_no' => $mark])->value('pay_type');

        $jsonData = json_encode([
//            'type'        => 'getTransferNo2',
            'type'        => 'getTransferNo1',
            'mark'        => $mark,
            'user_id'     => $user_id,
            'key_id'      => $client_id_uid,
            'money'       => (string)$money,
//            'sign'       => $sign ? $sign : 'mobile',
            'sign'       => 'mobile',
            'messageuuid' => mt_rand(100000, 999999999),
        ]);

        // 查询渠道ID
        $channelsID = model('Channels')->where('code_name',$paytype)->value('id');

        // 设备的唯一ID
        $client_id = model('MerchantsAccounts')->where(['channel_id'=>$channelsID,'receipt_name'=>$client_id_uid,'merchant_id'=>$merchantsId])->value('equipment_id');

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id, $jsonData);
    }


    /** 下发支付宝收款订单号
     * AA支付 <85888***7906@qq.com>
     * @Note
     */
    public function httpReturnOrderInfo()
    {
        $account_id = input('get.account_id/s', '');//通道id
        $equipment_id = input('get.equipment_id/s', '');//设备id
        $getSign = input('get.sign/s', '');//设备id
        $sign = md5($account_id.$equipment_id.'httpReturnOrderInfo');
        //trace(print_r($account_id.'|'.$equipment_id,true).'|'.date('Y-m-d his',time()),'httpReturnOrderInfo');
        if(!($sign == $getSign)){
            return json(['code'=>0,'msg'=>'签名错误']);
        }
        $isAccount = model('MerchantsAccounts')->field('id,receipt_name')->where(['receipt_name'=>$account_id,'equipment_id'=>$equipment_id,'channel_id'=>5])->find();

        if(empty($isAccount)){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $datas = model('PayOrders')::with('alipayUserId')->field('order_no,amount,alipay_transfer_no')->where(['merchant_account_id'=>$isAccount['id'],'is_get'=>0,'status'=>2,'channel_id'=>5,'deadline_time'=>['GT',time()]])->limit(10)->select();
        if(empty($datas)){
            return json(['code'=>0,'msg'=>'没有找到订单数据']);
        }
        $data = [];
        foreach($datas as $k=>$v){

            if(!empty($v['alipayUserId']) && strlen($v['alipay_transfer_no'])<5){

                $data[$k]['order_no'] = $v['order_no'];
                $data[$k]['amount'] = $v['amount'];
                $data[$k]['receipt_name'] = $isAccount['receipt_name'];
                $data[$k]['alipay_user_id'] = $v['alipayUserId']['alipay_user_id'];
                model('PayOrders')->update(['is_get'=>1],['order_no'=>$v['order_no']]);
            }
        }
        //trace(print_r($data,true).'|'.date('Y-m-d his',time()),'httpReturnOrderInfo2');
        //p($data);
        return json(['code'=>1,'msg'=>'success','data'=>array_values($data)]);

    }

    /**
     *
     * 下发当前通道白名单的ip <85·8·*8·87906@qq.com>
     *
     * @param $client_id_uid   绑定链接的别名
     * @param $key_id          通道的唯一字符串
     * @param $ip              ip
     */
    public function lowerHairGatewayIp($client_id_uid,$key_id, $ip)
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $jsonData = json_encode([
            'type'        => 'gatewayip',
            'messageuuid' => mt_rand(100000, 999999999),
            'key_id'      => $key_id,
            'ip'          => $ip
        ]);

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id_uid, $jsonData);
    }

    /**
     *
     * 下发数字口令红包 <85·8·*8·87906@qq.com>
     *
     * @param $client_id_uid   绑定链接的别名
     * @param $key_id          通道的唯一字符串
     * @param $alipay_word     数字口令
     */
    public function digitalPasswordRed($client_id_uid,$key_id, $alipay_word)
    {
        Gateway::$registerAddress = self::$socketRegisterAddress;

        $jsonData = json_encode([
            'type'        => 'alipay_word_check',
            'messageuuid' => mt_rand(100000, 999999999),
            'key_id'      => $key_id,
            'alipay_word'          => $alipay_word
        ]);

        // 向任意uid的网站页面发送数据
        Gateway::sendToUid($client_id_uid, $jsonData);
    }

}