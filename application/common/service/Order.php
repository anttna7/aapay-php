<?php
/**
 * @Author Quincy  2019/1/19 上午10:45
 * @Note   订单服务类
 */

namespace app\common\service;


use think\Hook;
use think\Model;
use app\socket\controller\Api;
use app\gateway\controller\Pay;
use app\gateway\controller\Praise;
use app\common\service\RedisService;

use think\Log;

class Order extends Model
{
    protected $amount = 0;
    protected static $ReDB;

    //返回qrcode支付链接的通道 如固码
    protected  $aloidCodeChannel = [ 15,20,25,33,34,35,36,37,47,50,55,57,62,61,78];

    //不需要下发二维码的通道，status=2
    protected  $channelsStatus2 = [ 3, 4, 5, 6, 8, 13, 15, 16,17,20,25,26,31,33,34,35,36,37,41,47,50,51,54,55,57,62,61,65,67,68,69,70,71,72,78,82,85, 84];

    //走redis浮动金额的非固码通道  需要走浮动的模式
    protected  $redisFloatChannels = [4,6,13,17,19,22,23,27,28,29,26,41,42,43,51,54,62,82];

    /**
     * 创建支付订单   AA支付 <858---887906@qq.com>
     * @param $orderType        订单类型(1码商下单 2盘口下单)
     * @param $orderNo          订单号
     * @param $channelId        通道id
     * @param $account          码商收款账号
     * @param $data             客户端传送过来的数据
     * @param $payUrlCode       支付地址
     * @param $channelCodeName  通道代号
     * @param $falseBool        是否为假数据  1 不是 2 是
     * @return array
     */
    public function createOrder($orderType, $orderNo, $channelId, $account, $data, $payUrlCode, $channelCodeName,$falseBool)
    {
        try {
            $nowTime = time();

            // 是否下发给apk
            $qrcodeUrlStatus = 1;

            $agent_tid = 0;

            //-----------银行卡转银行卡--------
            if( in_array( $channelId ,[ 42 ] ) &&  $orderType==2) {

                $data['mer_rate'] = 0;
                $data['mtid'] = 0;
                $qrcodeUrlStatus = 2;

                if($account == 0){
                    $account = [
                        'id'            => 0,
                        'merchant_id'   => 0
                    ];
                }
            }
            //-----------银行卡转银行卡--------
            //平台id
            if($data['user_id']){
                $rates = model('Rates')->where(['user_id'=>$data['user_id'], 'channel_id'=>$channelId])->find();
            }else{
                $rates = model('Rates')->where(['merchant_id'=>$account['merchant_id'], 'channel_id'=>$channelId])->find();
            }
            $merchant = model('Merchants')->where(['id'=>$account['merchant_id']])->field('unit_id, exurate')->find();
            $unitId = $merchant['unit_id'];
            $exurate = $merchant['exurate'];
            Log::write('exurate::' . $exurate, 'alert');
            //获取订单过期时间---优先从通道表获取
            $channelOrderTime = model('Channels')->where(['id'=>$channelId])->value('order_time');
            $channelOrderTime = (int)$channelOrderTime;
            if($channelOrderTime && $channelOrderTime>0){
                $deadline_time = $channelOrderTime;
            }else{
                //获取失败-系统设置的过期时间
                $setting = getVariable('setting',$unitId);

                $deadline_time = isset($setting['code_expiration'])?$setting['code_expiration']:600;
            }

//            if ( $channelId == 4 ) $deadline_time = 1200;

            // 准备参数
            $status = '1';
            $amount = $data['amount'];  // 应付
            $money  = $amount;  // 实付

            $bizId = 0;

            // 活动收款
            if ( $channelId == 85 ){
                $activitiesData = $this->alipayActivitiesReceivables($orderType,$data,$unitId,($nowTime-$deadline_time),$account);

                if ( $activitiesData['code'] == -1 ){
                    exception($activitiesData['msg']);
                } else {
                    if ( $activitiesData['type'] == 1 ){
                        $payUrlCode = $activitiesData['qrcode'];
                        $bizId = $activitiesData['qrcodeId'];
                    } else {
                        $payUrlCode = $activitiesData['qrcode'];
                        $bizId = $activitiesData['qrcodeId'];
                        $data['mer_rate'] = $activitiesData['mer_rate'];
                        $account = model('MerchantsAccounts')->where('id',$activitiesData['account_id'])->find();
                    }
                }
            }

            if ( $channelId == 10 ){
                if ( ($data['amount']*1000) != 500000 ){
                    exception('创建订单失败,此模式只接受整数【500】RMB');
                }
            }

            if ( $channelId == 86 ){
                $intAmount = (int)$data['amount'];
                if ( $data['amount'] != $intAmount ){
                    exception('创建订单失败,此模式只接受整数');
                }

                // 获取该模式在线通道
                $intAccount = (new Account())->merchantAccountCount($unitId,$channelId,$account['merchant_id']);

                if ( !$intAccount || $intAccount < ceil($data['amount']/200) ){
                    exception('创建订单失败,当前金额所属通道数额不满！');
                }
            }

            // 时时码
            if ( $channelId == 11111111 ){
                $qrcodeUrl['account_id'] = $account['id'];
                $qrcodeUrl['money'] = $money;
                $qrcodeUrl['is_use'] = 1;
                $qrcodeUrl['status'] = 1;

                // 查询
                $qrcodeUrlBool = model('QrcodeUrl')->where($qrcodeUrl)->value('id');

                if ( !empty($qrcodeUrlBool) ){
                    // 下发
                    $qrcodeUrlStatus = 1;
                } else {
                    // 不下发 直接从库中抽
                    $qrcodeUrl['is_use'] = 0;
                    $qrcodeUrl['status'] = 0;

                    // 查询二次
                    $qrcodeUrlTwoBool = model('QrcodeUrl')->where($qrcodeUrl)->find();

                    if ( empty($qrcodeUrlTwoBool) ){
                        // 没有码  下发
                        $qrcodeUrlStatus = 1;
                    } else {

                        $orderStutus = model('PayOrders')->where(['order_no' => $qrcodeUrlTwoBool['qrcode_order_no']])->field('deadline_time,status')->find();

                        if ( $orderStutus['status'] == 2 && time() < $orderStutus['deadline_time'] ){
                            // 当前码没有过期  下发
                            $qrcodeUrlStatus = 1;
                        } else {
                            $qrcodeUrlStatus = 0;
                            $status = 2;
                            $payUrlCode = $qrcodeUrlTwoBool['pay_url'];

                            model('QrcodeUrl')->where(['id'=>$qrcodeUrlTwoBool['id']])->update(['status'=>1,'is_use'=>1,'order_no'=>$orderNo]);
                        }
                    }
                }

            }


            if ( $channelId == 31 && $amount != '0.01'   ){
                $minimalistPaymentArr['unit_id'] = $unitId;
                $minimalistPaymentArr['amount'] = $amount;
                $minimalistPaymentArr['merchant_account_id'] = $account['id'];
                $minimalistPaymentArr['status'] = 2;
                $minimalistPaymentArr['channel_id'] = $channelId;
                $minimalistPaymentArr['create_time'] = ['>',$nowTime-($deadline_time+60)];
                $minimalistPaymentBool =  model('PayOrders')->where($minimalistPaymentArr)->count('id');
                if ( $minimalistPaymentBool ){
                    exception('创建订单失败,该金额通道已满,请换金额再生成订单即可！');
                }
            }

            if ( in_array($channelId ,$this->channelsStatus2) ) {
                $status = '2';
            }

            // 获取商户金额
            $moneyBool = $this->accountIsFloat($account['id'], $amount,1,$channelId,$deadline_time, $rates['is_float']);
            if ($moneyBool['code']==0) exception('创建订单失败,该金额通道已满,请使用金额'.$moneyBool['money']);
            $money = $moneyBool['money'];
            // if ( in_array($channelId ,$this->redisFloatChannels)) {
            //     //类型通道信息
            //     $channelsInfo = channlesList($channelId);
            //     // 拿浮动金额
            //     $moneyBool = $this->accountIsFloat($account['id'], $amount,1,$channelId,$deadline_time,$channelsInfo['is_float']);

            //     if ($moneyBool['code']==0) exception('创建订单失败,该金额通道已满,请使用金额'.$moneyBool['money']);

            //     $money = $moneyBool['money'];
            // }
            $is_default = 0;
            $solidCode = $this->getAmount($amount,$account['id'],$channelId,$data['user_id'],$deadline_time);
            ///solidCode 模式 返回qrcode，money
            if( in_array($channelId ,$this->aloidCodeChannel) ) {

                /*
                  //--开放整数开启--- 优先使用 整数固码金额
                $accountId = false;
                if($orderType == 2 && $data['user_id']>0){
                    $userInfo = model('Users')->where(['id'=>$data['user_id']])->find();
                    //微信固码、三方固码通道 版本
                    $accountId = (new \app\common\service\Account)->solidCodeNotFloat($unitId,$userInfo,$amount,$channelId);
                }

                if($accountId){
                    //存在未使用金额
                    //重新赋值通道
                    $account = model('MerchantsAccounts')->where(['id'=>$accountId])->find();

                }
                 //--开放整数开启--- 优先使用 整数固码金额
                */

                //不存在，获取金额二维码
                
                if($solidCode===false){
                    exception('创建订单失败,找不到可以使用的金额');
                }

                if($solidCode && $solidCode['code']==0){
                    exception('创建订单失败，该金额该金额通道已满。请使用金额：'.$solidCode['money']);
                }

            }
            if($solidCode && $solidCode['code']==1){
                $money = $solidCode['amount'];
                $is_default = $solidCode['is_default'];
            }

            //获取码商代理的上级id
            if($data['mtid']) $agent_tid = model('Agents')->where(['id'=>$data['mtid']])->value('tid');


            // 创建订单来源的ip
            $ip = request()->ip();

            // 绑定 usdt 支付信息
            // 订单过期时间
            $expired_time = time() + $deadline_time;
            $addData = [
                'order_no'            => $orderNo,
                'out_trade_no'        => $data['out_trade_no'],
                'pay_type'            => $this->getPayType($data['pay_type']),
                'pricing'             => $amount,
                'amount'              => $amount,
                'money'               => $money,
                'ip'                  => request()->ip(),
                'user_id'             => $data['user_id'],
                'channel_id'          => $channelId,
                'merchant_account_id' => $account['id'],
                'merchant_id'         => $account['merchant_id'],
                'status'              => $status,
                'order_status'        => $orderType,
                'callback_status'     => '1',
                'success_url'         => $data['success_url'],
                'error_url'           => $data['error_url'],
                'user_rate'           => $data['user_rate'],
                'mer_rate'            => $data['mer_rate'],
                'out_uid'             => $data['out_uid'],
                'version'             => $data['version'],
                'create_time'         => $nowTime,
                'deadline_time'       => $expired_time,
                'mtid'                => $data['mtid'],
                'utid'                => $data['utid'],
                'create_source'       => $ip,
                'is_default'          => $is_default,
                'unit_id'             => $unitId,
                'agent_tid'           => $agent_tid,
                'bizId'               => $bizId,
            ];

            if($falseBool == 2){
                exception('非法访问');
                $randBool = rand(1,100);
                if ( $randBool > 30 ){
                    $addData['create_time'] = $nowTime - rand(10,64);
                    $addData['pay_time'] = $nowTime;
                    $addData['status'] = 4;
                } else if ( $randBool > 1 && $randBool < 10 ){
                    $addData['create_time'] = $nowTime - rand(1,34);
                    $addData['status'] = 3;
                } else {
                    $addData['create_time'] = $nowTime - rand(1,34);
                }
            }

            if(isset( $data['order_name'] )){
                $addData['order_name'] = $data['order_name'];
            }

            //---费率-----------
            $signStatus = 1;

            // 判断是否子商户
            $parentId = model('Users')->where('id',$data['user_id'])->value('agent_id');

            // 空则不是子商户
            if ( $parentId ) $signStatus = 2;

            $profit = $this->comeputeMoney($data['mer_rate'], $data['user_rate'], $data['amount'], $addData);
            $addData['fees']          = $profit['user_fees'];
            $addData['merchant_gain'] = $profit['mer_reduce'];
            $addData['platform_gain'] = $profit['plat_get'];
            //---费率-----------

            if (!empty($payUrlCode) && $payUrlCode != null) {
                $addData['qrcode'] = $payUrlCode;
            }

            // solidCode
            if( in_array($channelId ,$this->aloidCodeChannel) ) $addData['qrcode'] = $solidCode['qrcode'];
            if ($solidCode && $channelId == 16) {
                $addData['qrcode'] = $solidCode['qrcode'];
            }

            // usdt 支付，同步金额和地址到 usdt_*
            if ($account['channel_id'] == 84) {
                $addData['usdt_addr'] = $account['receipt_name'];
                $addData['usdt_amount'] = $addData['amount'];
                $addData['usdt_money'] = $addData['money'];
            }
            // 判定是否有加密支付扩展 channel_id = 84
            $usdtSolidCode = model('MerchantsAccountsSolidCode') 
                -> where(['account_id' => $account['id'], 'channel_id' => 84, 'is_default' => 1])
                ->find();
            if ($usdtSolidCode && $exurate > 0) {
                $usdtAddr = $usdtSolidCode['qrcode'];
                $usdtMoney = -1;
                $usdtMoneyTry = $addData['money'] * $exurate;
                while ($usdtMoney < 0) {
                    for($delta = 0; $delta < 100; $delta ++) {
                        $usdtMoneyTry = $usdtMoneyTry + $delta * 0.000001;
                        $usdtMoneyKey = 'USDT_MONEY_' . $usdtAddr . '_' . $usdtMoneyTry;
                        // 尝试设置当前金额的过期时间，如果已经存在，增加金额再试。
                        Log::write('set redis key: ' . $usdtMoneyKey, 'alert');
                        if (self::$ReDB->set($usdtMoneyKey, $expired_time, ['nx', 'ex' => $deadline_time * 2])) {
                            $usdtMoney = $usdtMoneyTry;
                            break;
                        }
                    };
                    if ($usdtMoney > 0) {
                        break;
                    }
                    sleep(1000);
                }
                // 从 redis 获取对应金额
                $addData['usdt_addr'] = $usdtAddr;
                $addData['usdt_amount'] = $addData['amount'] * $exurate;
                $addData['usdt_money'] = $usdtMoney;
            }

            $orderRes = model('PayOrders')->insertGetId($addData);
            if (!$orderRes) exception('创建订单失败');

            $assistData = [
                'type'         => 'create_order',
                'order_no'     => $orderNo,
                'callback_url' => $data['callback_url'],
                'create_time'  => $nowTime,
                'return_type'  => $data['return_type']
            ];

            Hook::listen('create_order', $params, $assistData);

            //$mark = mt_rand(1, 10) . '|' . $orderNo;

            // 钉钉群收款的用户ID
            $dingdingqun_userid = '';

            // 判断钉钉群收款
            if ( $channelId == 12 ){
                $dingdingqun_userid = model('MerchantsAccounts')->where(['merchant_id' => $account['merchant_id'], 'channel_id' => 12, 'nail_type' => 2])->value('dingdingqun_userid');
            }

            $qrcode = $payUrlCode;
            if ( $qrcodeUrlStatus == 1 ){

                $nxArr = ['RuralCreditWechat','RuralCreditAlipay','RuralCreditCloudFlashover','RuralCreditBank'];
                $num = 1;
                if ( in_array($channelCodeName,$nxArr) ){
                    $num = 3;
                }
                for ($ai=0;$ai<$num;$ai++){
                    //获取二维码
                    $qrcode = $this->instruction($account['merchant_id'],$account['receipt_name'], $orderNo, $money, $data['pay_type'], $channelCodeName,$dingdingqun_userid);
                }
            }

            //固码返回码串
            if( in_array($channelId ,$this->aloidCodeChannel) ) $qrcode = $solidCode['qrcode'];

            return ['code' => 1, 'data' => ['id'=>$orderRes,'order_no' => $orderNo, 'qrcode' => $qrcode,'merchant_gain'=>$addData['merchant_gain'], 'money' => $addData['money']]];

        } catch (\Exception $e) {
            Log::write($e, 'error');
            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }

    /**
     * 获取二维码    AA支付 <8588***87906@qq.com>
     * @param $receipt_name
     * @param $mark
     * @param $amount
     * @param $pay_type
     * @param $channelCodeName
     * @return string|void
     */
    public function instruction($merchant_id,$receipt_name, $mark, $amount, $pay_type, $channelCodeName,$dingdingqun_userid='')
    {
        switch ($channelCodeName) {
            case "alipay":
            case "wechat":
            case "DingDing":
            case "WangXin":
            case "CloudFlashover":
            case "MicroChatRed":
            case "RuralCredit":
            case "FlyChat":
            case "RuralCreditWechat":
            case "RuralCreditAlipay":
            case "RuralCreditCloudFlashover":
            case "RuralCreditBank":
            case "collectMoneyAlipay":
            case "AlipayTimeCode":
            case "MicroblogRed":
                $qrcode = (new Api())->getQrCode($merchant_id,$receipt_name, $mark, $amount, $channelCodeName,$dingdingqun_userid);
                break;
            case "NailGroupCollection":
                // 下发第一次
                $qrcode = (new Pay())->getDingDingQunJson($mark,$amount,$receipt_name);
            case "Praise":
                // 有赞单独下发
                $qrcode = (new Praise())->carateOrder($mark);
                break;
            default:
                $qrcode = "";
                break;
        }

        return $qrcode;

    }

    /**
     * 计算所有费用   AA支付 <858887906@qq.com>
     * @param $merRate      码商费率
     * @param $userRate     盘口费率
     * @param $amount       订单金额
     * @param $order        订单信息
     * @return array
     */
    public function comeputeMoney($merRate, $userRate, $amount, $order = [])
    {
        $merRate = number_format($merRate, 3, '.', '');
        $userRate = number_format($userRate, 3, '.', '');
        $amount = number_format($amount, 3, '.', '');

        //盘口手续费、盘口余额加多少
        if ($userRate<=0) {
            $userAdd = $amount;
            $userFees = 0;
        } else {
            $userFees = $userRate * $amount;
            $userFees = number_format($userFees, 3, '.', '');
            $userAdd = ($amount * 1000 - $userFees * 1000) / 1000;
        }

        //码商手续费 码商余额扣减
        if ($merRate<=0) {
            $merReduce = $amount;
            $merFees = 0;
        } else {
            $merFees = $merRate * $amount;
            $merFees = number_format($merFees, 3, '.', '');
            $merReduce = ($amount * 1000 - $merFees * 1000) / 1000;
        }

        //平台盈利  平台盈利 = 商户扣除金额 - 码商盈利 - 代理盈利（可能有两级）
        if($merRate==0 && $userRate==0){
            $platGet = 0;
        } else {
            $platGet = ($userFees * 1000 - $merFees * 1000) / 1000;

            // 如果有代理
            if ($order['agent_tid'] > 0 || $order['mtid'] > 0) {
                //代理费率
                if ($order['agent_tid'] > 0) {
                    $tidRate = model('Rates')->where(['type' => 3, 'channel_id' => $order['channel_id'], 'agent_id' => $order['agent_tid']])->value('rate');
                } else {
                    $tidRate = model('Rates')->where(['type' => 3, 'channel_id' => $order['channel_id'], 'agent_id' => $order['mtid']])->value('rate');
                }

                $rate = $tidRate - $merRate > 0 ? $tidRate - $merRate : 0; // 代理与码商之间的费率差

                if ($rate > 0) {
                    $agentGain = $amount * $rate; // 代理盈利
                    $platGet = $platGet - $agentGain;
                }

            }
        }

        return [
            'user_fees'  => $userFees,  // 盘口手续费
            'user_add'   => $userAdd,   // 盘口余额增加金额
            'mer_fees'   => $merFees,   // 码商费率金额
            'mer_reduce' => $merReduce, // 码商余额扣减金额
            'plat_get'   => $platGet,   // 平台盈利
        ];
    }

    /**
     * 获取订单信息
     * @author Liang <858887906@qq.com>
     */

    public function getOrderInfo($order_no, $field = '')
    {
        if (empty($order_no)) return [];

        return model('PayOrders')->where('order_no', $order_no)->find();

    }

    public function updateName($order_no, $name)
    {
        if (empty($order_no)) return false;

        return model('PayOrders')->where(['order_no' => $order_no])->update(['payer' => $name]);
    }

    /**
     * 更新socket发送状态
     * @author Liang <858887906@qq.com>
     */

    public function editSendSocket($order_no)
    {
        if (empty($order_no)) return false;

        return model('PayOrders')->where(['order_no' => $order_no])->update(['send_socket' => 1]);
    }

    /**
     *
     * 支付宝转账 redis 记录 操作
     *
     * @param int    $id         通道id
     * @param string $amount     订单金额
     * @param string $amountTrue 订单金额
     * @param int    $dec
     * @param int $isFloat 1开启浮动，默认  | 0 不开启浮动
     * @return bool|int
     */
    private function amountRedis($id, $amount, $amountTrue, $dec = 1,$channelId=1,$deadline_time=600,$isFloat=1)
    {
        if ( $amount == '0.01' ){
            return '0.01';
        }
        if($amountTrue <= 0){
            return false;
        }

        //有效时间
        $deadline_time = $deadline_time+60;

        // 调用Redis模型
        $redis = RedisService::getInstance();
        if (RedisService::$status !== true) {
            exception('redis服务出错' . RedisService::$status);
        }
        self::$ReDB = $redis;

        $this->amount = $amountTrue;
        if(in_array($channelId,[22,25,27,28,29])){
            //农信易扫，浮动3次，每次1元
            if (($dec > 99) || ($amountTrue < $amount-3)) {
                $this->amount = false;
            }
        }else{
            if( in_array($channelId,[47]) ){
                if(($amountTrue >= $amount+1) || ($dec > 9)) $this->amount = false;

            }elseif( in_array($channelId,[50]) ){

                 if(($amountTrue >= $amount+0.8) || ($dec > 8)) $this->amount = false;

            }else if (($dec > 99) || ($amountTrue < $amount-1)) {
                $this->amount = false;
            }
        }

        // echo $dec.'<br/>';
        if (empty($this->amount) || ($this->amount <= 0)) return false;

        //拼接key
        $redisKey = md5($id . "_" . $amountTrue);
        //获取redis存的key对应的值（json）
        $keyValueJson = self::$ReDB->exists($redisKey);
        Log::write('redisKey:'.$redisKey.":".$id . "_" . $amountTrue. ':' . $deadline_time . ':' . json_encode($keyValueJson), 'debug');
        
        //不开启浮动
        if($isFloat<1){
            if($keyValueJson){
                return false;
            } else{
                self::$ReDB->set($redisKey, 'y', $deadline_time);
                return $amountTrue;
            }
        }


        if ( in_array($channelId,[22,25,27,28,29]) ){

            if(in_array($channelId,[22,27,28,29])) {//农信开启整数
                // 验证金额的值是否存在
                if (!$keyValueJson) {
                    self::$ReDB->set($redisKey, 'y', $deadline_time);
                    $this->amount = $amountTrue;

                    return $this->amount;
                }
            }else{
                // 验证金额的值是否存在
                if (!$keyValueJson && $amount != $amountTrue && $amountTrue> 0) {
                    self::$ReDB->set($redisKey, 'y', $deadline_time);
                    $this->amount = $amountTrue;

                    return $this->amount;
                }
            }

            $amountTrue = floatval($amountTrue) - 1;
        } else if(in_array($channelId,[47])){
            //验证金额的值是否存在
            if (!$keyValueJson && $amountTrue> 0 && $amount != $amountTrue) {
//                不存在直接写入redis 记录值，返回实际金额  金额向上浮动
                self::$ReDB->set($redisKey, 'y', $deadline_time);
                $this->amount = $amountTrue;

                return $this->amount;
            }
            $amountTrue = floatval($amountTrue) + 0.1;
        }else if(in_array($channelId,[50])){
            //验证金额的值是否存在
            if (!$keyValueJson && $amountTrue> 0 ) {
//                不存在直接写入redis 记录值，返回实际金额  金额向上浮动
                self::$ReDB->set($redisKey, 'y', $deadline_time);
                $this->amount = $amountTrue;

                return $this->amount;
            }
            $amountTrue = floatval($amountTrue) + 0.1;
        }else{
//            验证金额的值是否存在
            if (!$keyValueJson && $amount != $amountTrue && $amountTrue> 0) {
//                不存在直接写入redis 记录值，返回实际金额  金额向下浮动
                self::$ReDB->set($redisKey, 'y', $deadline_time);
                $this->amount = $amountTrue;

                return $this->amount;
            }

            $amountTrue = floatval($amountTrue) - 0.01;
        }

        $dec += 1;
        //回调
        $this->amountRedis($id, $amount, $amountTrue, $dec,$channelId,$deadline_time,$isFloat);
        if (empty($this->amount) || ($this->amount <= 0)) return false;
        return $this->amount;
    }

    /**
     * 获取订单的 pay_type
     * @author LvGang 2019/3/12 0012 10:20 AA支付 <858887906@qq.com>
     * @param $type     用户传递的 pay_type
     * @return int   1 支付宝 2微信 3 云闪付 4 三方固码（银行码）
     */
    private function getPayType($type)
    {
        $type = model('Channels')->where(['code_name' => $type])->value('type');
        switch ($type) {
            case 'alipay':
                $pay_type = 1;
                break;
            case 'wechat':
                $pay_type = 2;
                break;
            case 'unionpay':
                $pay_type = 3;
                break;
            case 'bank':
                $pay_type = 4;
                break;
            case 'activity':
                $pay_type = 5;
                break;
            //case 'bank': $pay_type = 4; break;
            default:
                $pay_type = 1;

        }

        return $pay_type;
    }


    /** 获取实付金额、qrcode 金额浮动版本
     * @author xi 2019/4/22 14:39
     * @Note
     * @param $amount 请求的订单金额
     * @param $accountId 通道ID
     * @param $channelId 通道类型ID
     * @param $userId userid
     * @param $accountId 通道ID
     * @param $deadline_time 订单有效时间
     * @return array|bool
     */
    private function getAmount($amount,$accountId,$channelId,$userId,$deadline_time){
        if ( $channelId == 78 ){
            //类型通道信息
            $channelsInfo = channlesList($channelId);

            // 从redis拿浮动金额
            $moneyBool = $this->amountRedis($accountId, $amount, $amount,1,$channelId,$deadline_time,$channelsInfo['is_float']);
            if(!$moneyBool){
                if($channelsInfo['is_float']==0){
                    $newMoney = $this->isUseAmount($accountId,$amount,$deadline_time);
                    if($newMoney>0) return ['code'=>0,'money'=>$newMoney];
                }
                return false;
            }
            $amount = $moneyBool;

            $newData = date('Ymd',time());

            //获取正序的二维码
            $qrcodeList = model('MerchantsAccountsSolidCode')
                ->field('money,qrcode,id')
                ->where(['account_id'=>$accountId,'switch'=>1])
                ->where(['record_date'=>['neq',$newData]])
                ->whereNotNull('qrcode')
                ->order('id asc')
                ->find();
            if ( empty($qrcodeList) ){
                return false;
            }
            $xxxBool = model('MerchantsAccountsSolidCode')->where('id',$qrcodeList['id'])->update(['record_date'=>$newData]);

            if ( $xxxBool !== false ){
                return ['code'=>1,'amount'=>$amount,'is_default'=>1,'qrcode'=>$qrcodeList['qrcode']];
            }
        } else {
            //类型通道信息
            $channelsInfo = channlesList($channelId);

            //获取所有的金额二维码
            $qrcodeList = model('MerchantsAccountsSolidCode')
                ->field('money,qrcode')
                ->where(['account_id'=>$accountId,'switch'=>1])
                ->whereNotNull('qrcode')
                ->select();

            if(empty($qrcodeList)){
                return false;
            }

            //所有的二维码-$codeList
            $codeList = [];
            foreach($qrcodeList as $k=>$v){
                $codeList[ (string)floatval($v['money']) ] = $v['qrcode'];
            }

            // 从redis拿浮动金额
            $moneyBool = $this->amountRedis($accountId, $amount, $amount,1,$channelId,$deadline_time,$channelsInfo['is_float']);
            if(!$moneyBool){
                if($channelsInfo['is_float']==0){
                    $newMoney = $this->isUseAmount($accountId,$amount,$deadline_time);
                    if($newMoney>0) return ['code'=>0,'money'=>$newMoney];
                }
                return false;
            }
            $amount = $moneyBool;

            //获取金额二维码
            if(isset($codeList[(string)floatval($amount)])){
                return ['code'=>1,'amount'=>$amount,'is_default'=>0,'qrcode'=>$codeList[(string)floatval($amount)]];
            }else{
                return ['code'=>1,'amount'=>$amount,'is_default'=>1,'qrcode'=>$codeList[0]];
            }
        }

        return false;
    }

    /** 向下浮动金额
     * @author xi 2019/4/22 14:29
     * @Note
     */
    private function amountTrue($amount,$moneyList,$xpool=[]){
        //p($amount);
        if ( $amount == '0.01' ){
            return '0.01';
        }
        $amountTrue = $amount - 0.01;

        if( $amountTrue < ($amount-1) ||  $amountTrue<=0){
            return false;
        }

        if( in_array((string)$amountTrue, $moneyList) || in_array((string)$amountTrue,$xpool)){
            $xpool[] = $amountTrue;
            $amountTrue = $this->amountTrue($amountTrue,$moneyList,$xpool);
            return $amountTrue;
        }

        return $amountTrue;
    }


    /** 获取实付金额、qrcode  三方固码，不浮动金额，允许重复金额版本
     * @author xi 2019/4/22 14:39
     * @Note
     * @param $amount 请求的订单金额
     * @param $accountId 通道ID
     * @param $channelId 通道类型ID
     * @param $userId userid
     * @param $accountId 通道ID
     * @return array|bool
     */
    private function getAmount2($amount,$accountId){

        $amountList = [];
        $moneyList = [];
        //获取30分钟内的所有订单

        //获取所有的金额二维码
        $qrcodeList = model('MerchantsAccountsSolidCode')
            ->field('money,qrcode')
            ->where(['account_id'=>$accountId,'switch'=>1])
            ->whereNotNull('qrcode')
            ->select();

        if(empty($qrcodeList)){
            return false;
        }

        $codeList = [];
        foreach($qrcodeList as $k=>$v){
            $codeList[ (string)floatval($v['money']) ] = $v['qrcode'];
        }

        if(empty($amountList) || !in_array((string)floatval($amount), $amountList) ){
            //获取金额二维码
            if(isset($codeList[(string)floatval($amount)])){
                return ['amount'=>$amount,'is_default'=>0,'qrcode'=>$codeList[(string)floatval($amount)]];
            }else{
                return ['amount'=>$amount,'is_default'=>1,'qrcode'=>$codeList[0]];
            }
        }

    }


    /** 银行卡转银行卡-二次修改订单
     * @author xi 2019/7/16 15:06
     * @Note
     * @param $order_no
     * @param $bankDesc
     * @param $data
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function updateOrderAccount($order_no,$bankDesc,$data){

        //查找订单
        $orderSInfo = model('PayOrders')->where(['order_no' => $order_no,'merchant_id'=>0,'merchant_account_id'=>0])->find();
        if(empty($orderSInfo)){
            return ['code'=>0,'msg'=>'无可用通道'];
        }

        $amount = $orderSInfo['amount'];

        //查找码商
        $merchant = model('Merchants')->where(['id'=>$data['merchant_id'],'switch'=>'1'])->find();
        if(!$merchant){
            return ['code'=>0,'msg'=>'找不到码商'];
        }

        //获取码商费率
        $merRate = model('Rates')->where(['type' => 1, 'channel_id' => $orderSInfo['channel_id'], 'merchant_id' => $data['merchant_id']])->value('rate');
        $useRate = model('Rates')->where(['type' => 1, 'channel_id' => $orderSInfo['channel_id'], 'user_id' => $orderSInfo['user_id']])->value('rate');
        $signStatus = 1;

        // 判断是否子商户
        $parentId = model('Users')->where('id',$orderSInfo['user_id'])->value('agent_id');
        // 空则不是子商户
        if ( $parentId ) $signStatus = 2;
        $rateData = $this->comeputeMoney($merRate,$useRate,$amount, $orderSInfo);

        //获取码商代理的上级id
        $agent_tid = 0;
        if($merchant['tid']) $agent_tid = model('Agents')->where(['id'=>$merchant['tid']])->value('tid');

        $update = [
            'merchant_id'            => $merchant['id'],
            'merchant_account_id'    => $data['account_id'],
            'qrcode'                 => $data['qrcode'],
            'mtid'                   => $merchant['tid'],
            'mer_rate'               => $merRate,
            'merchant_gain'          => $rateData['mer_reduce'],
            'platform_gain'          => $rateData['plat_get'],
            'agent_tid'              => $agent_tid,
            'bank_desc'              => $bankDesc,
            'status'                 => 2,
        ];

        $res = model('PayOrders')->update($update,['order_no' => $order_no,'merchant_id'=>0,'merchant_account_id'=>0]);
        if($res){
            //订单生成成功，扣除码商余额池里面的余额
            $AccountS = new Account();
            $AccountS->updataMerchantBalancePool($orderSInfo['unit_id'],$merchant['id'],$rateData['mer_reduce'],'reduce');
            $AccountS->orderAmount($orderSInfo['id'],'Add');

            return ['code'=>1,'msg'=>'success'];
        }
        return ['code'=>0,'msg'=>'无法继续订单'];
    }

    /** 单通道测试
     * @author xi 2019/7/17 13:23
     * @Note
     * @param $orderNo
     * @param $bankDesc
     * @param $accountId
     * @return bool
     */
    public  function getQrcode42($orderNo,$bankDesc,$accountId){
        //查找该通道下的
        $qrcode = model('MerchantsAccountsSolidCode')
            ->field('qrcode')
            ->where(['account_id'=>$accountId,'switch'=>1,'bank_desc'=>$bankDesc])
            ->whereNotNull('qrcode')
            ->value('qrcode');

        if(!$qrcode) return false;

        $res = model('PayOrders')->update(['qrcode'=>$qrcode,'status'=>2,'bank_desc'=>$bankDesc],['order_no'=>$orderNo,'order_status'=>1]);
        if($res) return true;
        return false;

    }


    /** 判断金额是否可用
     * @author xi 2019/9/11 14:10
     * @Note
     * @param $id
     * @param $money
     * @param int $deadline_time
     * @param int $count
     * @return bool|int
     * @throws \Exception
     */
    private function isUseAmount($id,$money,$deadline_time=600,$count=1){

        if($count == 30){
            return 0;
        }

        $money = $money+1;
        //有效时间
        $deadline_time = $deadline_time+60;

        // 调用Redis模型
        $redis = RedisService::getInstance();
        if (RedisService::$status !== true) {
            exception('redis服务出错' . RedisService::$status);
        }
        self::$ReDB = $redis;

        if (empty($money) || ($money <= 0)) return false;

        //拼接key
        $redisKey = md5($id . "_" . $money);

        //获取redis存的key对应的值（json）
        $keyValueJson = self::$ReDB->exists($redisKey);
        if($keyValueJson){
            $money = $this->isUseAmount($id,$money,$deadline_time,$count+1);
            return $money;
        } else{
            self::$ReDB->set($redisKey, 'y', $deadline_time);
            return $money;
        }
    }

    /** 免签关闭浮动，判断金额是否存在
     * @author xi 2019/9/19 12:34
     * @Note
     * @param $accountId
     * @param $amount
     * @param $amount
     * @param $dev
     * @param $channelId
     * @param $deadline_time
     * @param $isFloat
     * @return array
     * @throws \Exception
     */
    public function accountIsFloat($accountId,$amount,$dev,$channelId,$deadline_time,$isFloat){
        $moneyBool = $this->amountRedis($accountId, $amount, $amount,$dev,$channelId,$deadline_time,$isFloat);
        if($moneyBool === false){
            if($isFloat==0){
                $newMoney = $this->isUseAmount($accountId,$amount,$deadline_time);
                if($newMoney>0) return ['code'=>0,'money'=>$newMoney];
            }
        }else{
            return ['code'=>1,'money'=>$moneyBool];
        }
    }

    /**
     * @param $orderType   1 测试订单 2 正常订单
     * @param $data        写入订单数据
     * @param $unitId      平台ID
     * @param $deadline_time  订单有效时间
     * @param $account       收款通道时间
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function alipayActivitiesReceivables($orderType,$data,$unitId,$deadline_time,$account){

        $orderWhere['unit_id'] = $unitId;
        $orderWhere['status'] = 2;
        $orderWhere['channel_id'] = 85;
        $orderWhere['create_time'] = ['>',$deadline_time];
        $orderWhere['money'] = $data['amount'];
        $bool = model('PayOrders')->where($orderWhere)->value('id');

        if ( $bool ){
            return ['code'=>-1,'msg'=>'当前金额正在使用中！请改换金额重新请求~~'];
        }

        // 单通道测试
        if ( $orderType == 1 ){
            //获取二维码
            $qrcodeList = model('MerchantsAccountsSolidCode')
                ->field('qrcode,id')
                ->where(['account_id'=>$account['id'],'switch'=>1,'money'=>$data['amount'],'expiration_date'=>['>',time()]])
                ->whereNotNull('qrcode')
                ->order('order_time asc')
                ->find();

            if ( empty($qrcodeList) ){
                return ['code'=>-1,'msg'=>'改金额的支付码不存在！'];
            }

            // 更新活跃时间
            model('MerchantsAccountsSolidCode')->where('id',$qrcodeList['id'])->update(['order_time'=>time()]);

            return ['code'=>1,'msg'=>'获取成功！','qrcode'=>$qrcodeList['qrcode'],'qrcodeId'=>$qrcodeList['id'],'type'=>1];
        } else {

            // 每张码  每个用户只能支付一次！
            if ( empty($data['out_uid']) ){
                return ['code'=>-1,'msg'=>'out_uid参数必须是唯一标识且不能为空！'];
            }

            $outUidWhere['out_uid'] = $data['out_uid'];
            $outUidWhere['unit_id'] = $unitId;
            $outUidWhere['channel_id'] = 85;
            $outUidWhere['status'] = 4;

            $outUidBool = model('PayOrders')->where($outUidWhere)->field('bizId')->select();

            if ( !empty($outUidBool) ){
                $qrcodeIdData = [];
                foreach ($outUidBool as $ak=>$aav){
                    $qrcodeIdData[$ak] = $aav['bizId'];
                }

                $where['a.id'] = ['not in',$qrcodeIdData];
            }

            // 获取是否指定流量
            $designationData = model('Designation')->where('user_id',$data['user_id'])->field('merchant_id')->select();

            // 准备条件 转义
            if ( !empty($designationData) ){
                $merchantIdData = [];
                foreach ($designationData as $aak=>$aaav){
                    $merchantIdData[$aak] = $aaav['merchant_id'];
                }

                $where['d.merchant_id'] = ['in',$merchantIdData];
            }

            $where['a.switch'] = 1;
            $where['a.money'] = $data['amount'];
            $where['a.expiration_date'] = ['>',time()];

            $qrcodeList = model('MerchantsAccountsSolidCode')
                ->alias('a')
                ->join('ln_merchants_accounts d', 'a.account_id=d.id')
                ->where('d.unit_id',$unitId)
                ->where('d.channel_id',85)
                ->where('d.is_receiving',1)
                ->where('d.is_training',1)
                ->where($where)
                ->field('a.qrcode,a.id,d.id as account_id,d.merchant_id as merchant_id')
                ->order('a.order_time asc')
                ->find();

            if ( empty($qrcodeList) ){
                return ['code'=>-1,'msg'=>'当前金额无可用通道！请更换金额再次请求'];
            }

//            $orderWhere['unit_id'] = $unitId;
//            $orderWhere['status'] = 2;
//            $orderWhere['channel_id'] = 85;
//            $orderWhere['merchant_account_id'] = $qrcodeList['account_id'];
//            $orderWhere['create_time'] = ['>',$deadline_time];
//            $orderWhere['money'] = $data['amount'];
//            $bool = model('PayOrders')->where($orderWhere)->value('id');
//
//            if ( $bool ){
//                return ['code'=>-1,'msg'=>'当前金额正在使用中！请改换金额重新请求~~'];
//            }

            // 更新活跃时间
            model('MerchantsAccountsSolidCode')->where('id',$qrcodeList['id'])->update(['order_time'=>time()]);

            $merRate = model('Rates')->where(['type' => 1, 'channel_id' => 85, 'merchant_id' => $qrcodeList['merchant_id']])->find();
            if (!$merRate || $merRate === null) {
                $channelRate = model('Channels')->where('id',85)->value('rate');
                if ($channelRate < 0) {
                    return ['code'=>-1,'msg'=>'码商用户费率不存在'];
                }
                $merRate = $channelRate;
            } else {
                if ($merRate['rate'] < 0) {
                    return ['code'=>-1,'msg'=>'码商用户费率不正确'];
                }
                $merRate = $merRate['rate'];
            }

            return ['code'=>1,'msg'=>'获取成功！','mer_rate'=>$merRate,'qrcode'=>$qrcodeList['qrcode'],'qrcodeId'=>$qrcodeList['id'],'account_id'=>$qrcodeList['account_id'],'type'=>2];
        }

    }
}
