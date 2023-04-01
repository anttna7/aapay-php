<?php

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;
use Workerman\Lib\Timer;
use app\common\service\RedisService;
use app\gateway\controller\Service;
use app\gateway\controller\pay;
use app\common\service\Account;
use app\gateway\controller\Praise;
use think\Session;
use Think\Log;

//declare(ticks=1);

date_default_timezone_set('PRC');

/**
 * 主逻辑
 * 主要是处理 onConnect onMessage onClose 三个方法
 * onConnect 和 onClose 如果不需要可以不用实现并删除
 */
class Events
{
    protected static $ReDB;
    protected static $ReDBTwo;

    /**
     * 当客户端连接时触发
     * 如果业务不需此回调可以删除onConnect
     *
     * @param int $client_id 连接id
     */
    public static function onConnect($client_id)
    {
        //print_r($_SERVER);
    }

    /**
     * 当客户端发来消息时触发 AA支付 <85·8·*8·87906@qq.com>
     *
     * @param int   $client_id 连接id
     * @param mixed $message   具体消息
     */
    public static function onMessage($client_id, $messages)
    {
        // self::$ReDB->select(0);
//        echo $messages."\n";
        $message = json_decode($messages, true);
        // 暂时不做此强制限定 TODO： 未来限定必须要版本和应用信息
        if (empty($message) || !isset($message['type']) || !isset($message['version']) || !isset($message['appname'])) {
            
            Log::write("接受参数不完整。".json_encode($message), 'alert');
            // Gateway::sendToClient($client_id, json_encode(array(
            //     'type' => "Unknown",
            //     'code' => 30001,
            //     'msg'  => '缺失必要的参数。'
            // )));
            // return ;
        }

//        Log::write("获得参数。".json_encode($message), 'alert');
        switch ($message['type']) {
            // 验证登录
            case 'login':
                (new Login())::accountLogin($message['params'], $client_id);
                break;
            // 更新订单上传收款二维码
            case 'uploadQrCode':
            case 'uploadQrCodeYunshanfu':
            case 'postNxUrl':
            case 'postSqbUrl':
            case 'uploadQrCodeWeibo':
                (new UploadOrderCode())::uploadOrderCode($message['params'], $client_id);
                break;
            case 'uploadQrCodeShishima_1':
                (new UploadOrderCode())::uploadOrderCode($message['params'], $client_id,2);
                break;
            //  订单成功的  不区分
            case 'notifyurl':
            case 'notifyurlfeiliao':
            case 'notifyurlShishima_1':
                (new AlipayUploadOrder())::uploadOrder($message['params'], $client_id,1);
                break;
            //  订单成功的  不区分
            case 'notifyurltransfer_2':
                (new AlipayUploadOrder())::uploadOrder($message['params'], $client_id,2);
                break;
            //  银行卡订单成功的
            case 'banknotifyurl':
                (new AlipayToBank())::uploadBankOrder($message['params'], $client_id,1);
                break;
            //  复制卡号的
            case 'banknotifyurl_2':
		        Log::write("finished banknotifyurl_2:2:". json_encode($message['params']), 'alert');
                (new AlipayToBank())::uploadBankOrder($message['params'], $client_id,2);
		        Log::write("finished banknotifyurl_2:3:", 'alert');
                break;
            //  获取主动收款信息
            case 'getTransferNo':
                (new GetTransferNo())::getTransferNo($message['params'], $client_id);
                break;
            //  获取钉钉红包信息
            case 'postUploadQrCodeDingding':
                (new GetDingDingJson())::getDingDingJson($message['params'], $client_id,1);
                break;
            //  获取旺信信息
            case 'postUploadQrCodeWangxin':
                (new GetDingDingJson())::getDingDingJson($message['params'], $client_id,2);
                break;
            //  钉钉红包周转让子账号领
            case 'forwarding_dingding':
                (new DingDingTurnoverRed())::turnoverRed($message['params'], $client_id);
                break;
            //  获取钉钉群收款支付链接信息
            case 'postUploadQrCodeDingdingqun':
                (new GetNailGroupCollectionJson())::getNailGroupCollectionJson($message['params'], $client_id);
                break;
            //  钉钉群收款下发个主账号返回的
            case 'nailgroupcollectionpaytype_upload':
                (new UploadNailGroupCollection())::uploadNailGroupCollection($message['params'], $client_id);
                break;
            //  支付宝可变金额转账
            case 'notifyurltransfer':
                (new AlipayTransfer())::uploadVariableTransfer($message['params'], $client_id);
                break;
            //  微信跑分固码上传结果
            case 'notifyurlwechat':
                (new WeChatSolidCode())::uploadWechatRunningPoints($message['params'], $client_id);
                break;
            //  支付宝跑分固码上传结果
            case 'alipaynotice':
                (new SolidCode())::uploadAlipayRunningPoints($message['params'], $client_id,1);
                break;
            //  支付宝跑分固码上传结果2
            case 'alipaynotice1':
                (new SolidCode())::uploadAlipayRunningPoints($message['params'], $client_id,2);
                break;
            //  微信跑分固码上传结果（没有店员通）
            case 'wechat_notice':
                (new SolidCode())::uploadAlipayRunningPoints($message['params'], $client_id,4);
                break;
            //  微聊上传结果
            case 'notifyurlweiliao':
                (new MicroChat())::weiliaoUploadOrder($message['params'], $client_id);
                break;
            //  云闪付上传结果
            case 'notifyurlyunshanfu':
                (new CloudFlashover())::yunshanfuUploadOrder($message['params'], $client_id,1);
                break;
            //  钉钉群收款回调
            case 'notifyurlDingding1':
                (new NailGroupCollection())::uploadOrderDingDing($message['params'], $client_id);
                break;
            //  搜索码回调
            case 'postUploadCodeUrl':
                (new SearchCode())::postUploadCodeUrl($message['params'], $client_id);
                break;
            //  农信
            case 'notifyNx':
                (new RuralCredit())::nongxinUploadOrder($message['params'], $client_id);
                break;
            //  浙江农信订单成功的
            case 'ZJbanknotifyurl':
                (new SolidCodeSMS())::uploadZjBankOrder($message['params'], $client_id,1);
                break;
            case 'nuomiIdnotifyurl':
                (new SolidCodeSMS())::uploadZjBankOrder($message['params'], $client_id,2);
                break;
            case 'sm_notifyurl1':
                (new SolidCodeSMS())::uploadZjBankOrder($message['params'], $client_id,3);
                break;
            //  支付宝网关支付回调
            case 'notifyurltoAlipay':
                (new AlipayGateway())::uploadAlipayOrder($message['params'], $client_id,1);
                break;
            case 'notifyurltoAlipay1':
                (new AlipayGateway())::uploadAlipayOrder($message['params'], $client_id,2);
                break;
            //  银行卡转银行卡
            case 'BankTransferBanknotifyurl':
                (new BankCardTransferBankCard())::uploadBankCardOrder($message['params'], $client_id,1);
                break;
            //  非付吧赞呗
            case 'youzan_notice':
                (new FeiZanBai())::uploadFeiZanBai($message['params'], $client_id,1);
                break;
            case 'notifySqb':
                if ( $message['params']['sqbtype'] == 1 ){
                    (new CollectMoneyAlipay())::uploadOrderSqb($message['params'], $client_id);
                } else {
                    (new SolidCode())::uploadAlipayRunningPoints($message['params'], $client_id,3);
                }
                break;
            //  数字红包回调
            case 'alipay_word':
                (new DigitalPasswordRed())::uploadAlipayWord($message['params'], $client_id);
                break;
            //  主动收款接收到监控回调
            case 'getTransferNo1':
            case 'getTransferNo2':
                self::getTransferUser($message, $client_id);
                break;
            //  主动收款个人转账回调
            case 'notifyTraner':
                (new TranerAndCollet())::uploadTransfer($message['params'], $client_id);
                break;
            //  主动收款回调
            case 'notifyCollet':
                (new TranerAndCollet())::uploadCollet($message['params'], $client_id);
                break;
            //  主动收款回调
            case 'notifyWechatMobileTransfer':
                (new WechatMobileTransfer())::uploadOrder($message['params'], $client_id);
                break;
            //  微博红包回调
            case 'notifyurlweibo':
                (new UploadMicroBlogRed())::UploadMicroBlogRed($message['params'], $client_id);
                break;
            default:
                # code...
                break;
        }
    }

    /**
     * 守护进程时启动  常驻内存
     * AA支付 <858887906@qq.com>
     *
     * @param $businessWorker
     */
    public static function onWorkerStart($businessWorker)
    {
        Log::write("Socket event onWorkerStart:::", "ERROR");
        // 调用Redis模型
        $redis = RedisService::getInstance();
        if (RedisService::$status !== true) {
            exception('redis服务出错' . RedisService::$status);
        }
        self::$ReDB = $redis;
        self::$ReDBTwo = $redis;

        // 只在id编号为0的进程上设置定时器，其它1、2、3号进程不设置定时器
        if ($businessWorker->id === 0) {
            // 定时器1，检查在线状态
            Timer::add(20, function () {
                self::checkOnline();
            });

            // 定时器2，检查待回调订单，自动回调
            Timer::add(5, function () {
                self::callbank();
            });

            // 定时器2
            Timer::add(15, function () {
                self::callbackPraise();
            });

            // 定时器3
            Timer::add(45, function () {
                self::handleOrder();
                self::closeAccount();
            });

            // 定时器4，支付订单超时
            Timer::add(120, function () {
                self::payOrderTimeOut();
            });

            // 定时器5，手动补单后继续回调
            Timer::add(60, function () {
                Log::write("makeUpOrderCallback:::", "DEBUG");
                self::makeUpOrderCallback();
            });
            // 代付订单回调
            Timer::add(5, function() {
                Log::write("remittingNotify:::", "ERROR");
                self::remittingNotify();
            });
            // 定时器5
            //Timer::add(60, function () {
            //    self::obtainDotWormResultNumber();
            //});

            // 定时器6， USDT-TRC20 监听
            Timer::add(5, function () {
                self::usdtTrc20Monitor();
            });
        }
    }

    /**
     * 检测USDT-TRC20 付款信息
     */
    public static function usdtTrc20Monitor() {
        // 获取 usdt-trc20 频道配置信息
        $channelsList = model("Channels")
            ->where(['name'=>'USDT-TRC20'])
            ->select();
        if (empty($channelsList)) {
            return;
        }
        $channel = $channelsList[0];
        // 订单过期时间
        $idleTime = $channel['order_time'];
        $checkTime = time() - $idleTime * 2;
        // 获取 USDT-TRC20 未支付订单，按创建时间排序；关联码商账号，获取所有待查码商账号收款地址。
        $walletList = model('PayOrders')
            ->alias('a')
            ->where(['a.status' => '2'])
            ->where('a.create_time', '>', $checkTime)
            ->where('a.usdt_addr', 'NOT NULL')
            ->group('a.usdt_addr')
            ->field('a.merchant_account_id, a.usdt_addr')
            ->select();
        Log::write("Process wallet: " . json_encode($walletList), 'alert');
        if (empty($walletList)) {
            return;
        }

        foreach($walletList as $wallet) {
            self::scanUsdtTrc20Wallet($wallet, $checkTime);
        }

    }

    /**
     * $wallet 钱包信息
     * $start 开始获取记录的位置
     */
    public static function scanUsdtTrc20Wallet($wallet, $checkTime, $start = 0) {
        $walletAddress = $wallet['usdt_addr'];
        $merchantAccountId = $wallet['merchant_account_id'];
        
        // 每次取 100 条记录
        $transferResp = curl_get('https://apilist.tronscan.org/api/token_trc20/transfers?limit=100&start=' . $start .'&sort=-timestamp&count=true&relatedAddress=' . $walletAddress);
        $transferList = json_decode($transferResp, true);
        if (!$transferList || !isset($transferList['token_transfers'])) {
            return;
        };
        $transferList = $transferList['token_transfers'];
        if (empty($transferList)) {
            Log::wriete("Empty transer data: " . $walletAddress, 'alert');
            return;
        }
        foreach ($transferList as $transfer) {
            // 获取时间
            $transferTimestamp = $transfer['block_ts'] / 1000;
            // 当查询到过早支付的交易当前检查结束
            if ($transferTimestamp < $checkTime) {
                break;
            }
            $transferToAddress = $transfer['to_address'];
            // 忽略出款信息
            if ($transferToAddress != $walletAddress) {
                continue;
            }
            // 尚未确认的订单不处理
            if (!$transfer['confirmed']) {
                continue;
            }
            // 忽略非 TRC20 交易
            if ('trc20' != $transfer['contract_type']) {
                continue;
            }
            
            // 匹配订单
            self::matchOrder($transfer, $merchantAccountId);
        }
    }

    /**
     * $transfer    交易信息
     * $merchantAccountId   当前码商ID
     */
    public static function matchOrder($transfer, $merchantAccountId) {
        // 验证 transaction_id 未被使用
        $transaction_order = model('PayOrders')
            -> where(['usdt_trace' => $transfer['transaction_id']])
            -> find();
        if ($transaction_order) {
            Log::write('trancaction exists: ' . json_encode($transaction_order), 'alert');
            return false;
        }
        $money = $transfer['quant'] / 1000000;
        // 根据付款账号和金额查询匹配订单
        $find_order = model('PayOrders')
            ->where(['merchant_account_id' => $merchantAccountId, 'status' => 2, 'usdt_addr' => $transfer['to_address'], 'usdt_money' => $money])
            ->order('id desc')
            ->field('id,deadline_time,order_no,amount,user_id,out_uid')
            ->find();
            Log::write("matchOrder " . $money. ", " .json_encode($find_order), 'alert');
        // 订单不存在
        if (!$find_order) {
            return false;
        }
        // 订单超时
        if ($find_order['deadline_time'] < (time()-1) ) {

            $hisNoOrder = model('PayNomatchOrders')->where(['callback_source' => 'usdt-trc20:'.$transfer['transaction_id']])->find();
            if ($hisNoOrder) {
                return false;
            }
            $merchantAccount = model('MerchantsAccounts')
                ->where(['id' => $merchantAccountId])
                ->find();
            
            // 插入记录
            $noOrderData['channel_id'] = $merchantAccount['channel_id'];
            $noOrderData['merchant_id'] = $merchantAccount['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $merchantAccountId;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_ip'] = '';
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'usdt-trc20:'.$transfer['transaction_id'];
            $noOrderData['msg_body'] = json_encode($transfer);
            $noOrderData['mark'] = 'USDT 订单超时['.$find_order['order_no']."]";

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);
            return false;
        }
        // 更新订单相关信息
        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_ip'] = '';
        $oidData['callback_source'] = 'usdt-trc20 scanner';
        $oidData['usdt_trace'] = $transfer['transaction_id'];

        // 更新
        model('PayOrders')->where(['id' => $find_order['id']])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($merchantAccountId);
        
        // 释放金额缓存
        Log::write('remove redis key: '.'USDT_MONEY_' . $transfer['to_address'] . '_' . $money);
        $usdtMoneyKey = 'USDT_MONEY_' . $transfer['to_address'] . '_' . $money;
        self::$ReDBTwo->remove($usdtMoneyKey);

        return ture;

    }

    /**
     * 检测设备掉线
     * AA支付 <85`88*87906@qq.com>
     */
    public static function checkOnline()
    {
        $time = time() - 30;
        $endTime = time() - 86400;

        $nowTime = time();

        $strArr = '0,2';
        // 更新账号在线
        $data = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
//            ->where('a.is_receiving', '=', 1)
            ->where('a.is_sign','in',$strArr)
            ->where('a.channel_id','neq',15)
            ->where('d.active_time', '<', $time)
            ->where('d.active_time', '>', $endTime)
            ->field('a.id,a.channel_id,a.merchant_id,a.unit_id')
            ->select();

        // echo model('MerchantsAccounts')->getLastSql();

        if (!empty($data)) {
            // 更新账号在线

            foreach ($data as $v) {
                model('MerchantsAccounts')->where(['id' => $v['id']])->where('is_sign','in',$strArr)->update(['is_receiving' => '2','confirm_ip_status'=>0,'is_training'=>0,'last_off_desc'=>'活跃时间过期']);

                // (new Account())->addLog('merchant_id:'.$v['merchant_id'].'|channel_id:'.$v['channel_id'].'|account_id:'.$v['id']);
                // 删除池子
                (new Account())->updataMerchantPool($v['unit_id'],$v['merchant_id'], $v['channel_id'], $v['id'], 'off');
            }
        }

        // 更新账号在线
        $dataTwo = model('ShopAssistant')
             ->where('type',2)
            ->where('active_time', '<', $time)
            ->where('active_time', '>', $endTime)
            ->field('id,receipt_confirmation')
            ->select();
        if (!empty($dataTwo)) {
            // 更新账号在线

            foreach ($dataTwo as $val) {
                model('ShopAssistant')->where(['id' => $val['id']])->update(['last_off_desc'=>'活跃时间过期']);

                if ( $val['receipt_confirmation'] == 0 ){
                    // 店员
                    $shopData = model('ShopAssistant')->where(['bind_id'=>$val['id']])->field('id')->select();

                    $shopDataStr = [];
                    foreach ($shopData as $aak=>$aaav){
                        $shopDataStr[$aak] = $aaav['id'];
                    }

                    // 判断
                    if ( !empty($shopDataStr) ){
                        $accountData = model('MerchantsAccounts')->where('shop_assistant_id','in',$shopDataStr)->field('merchant_id,id,channel_id,unit_id')->select();

                        if ( !empty($accountData) ){
                            foreach ( $accountData as $vqqq ){
                                $accountsUpdatedata['last_off_desc'] = '活跃时间过期';
                                $accountsUpdatedata['is_receiving'] = '2';
                                $accountsUpdatedata['confirm_ip_status'] = '0';
                                $accountsUpdatedata['is_training'] = 0;
                                model('MerchantsAccounts')->where(['id' => $vqqq['id']])->update($accountsUpdatedata);
                                // 更新池子
                                (new Account())->updataMerchantPool($vqqq['unit_id'],$vqqq['merchant_id'], $vqqq['channel_id'],$vqqq['id'],'off');
                            }
                        }
                    }
                }
            }
        }

        // 更新条码过期时间
        $dataThree = model('QrcodeUrl')->where(['status'=>1,'is_use'=>1])->field('order_no')->select();
        if ( !empty($dataThree) ){
            foreach ($dataThree as $three){
                $deadline_time = model('PayOrders')->where(['order_no' => $three['order_no']])->value('deadline_time');
                if ($nowTime > $deadline_time) {
                    // 更新使用状态
                    model('QrcodeUrl')->where(['order_no'=>$three['order_no'],'status'=>1,'is_use'=>1])->update(['is_use'=>0]);
                }
            }
        }
    }

    /**
     * 需要处理码商、盘口的订单
     * AA支付 <858887**906@qq.com>
     */
    public static function handleOrder()
    {
        // 1 直接查询数据库的结算方式
//        $where['callback_status'] = 2;
//        $where['is_balance'] = 0;
//        $where['socket_send_order_number'] = ['<',3];
//
//        $orderData = model('PayOrders')->where($where)->order('id desc')->field('id,socket_send_order_number')->limit(30)->select();
//
//        if ( !empty($orderData) ){
//            foreach ( $orderData as $v ){
//                (new Service())->callbackBalance($v['id']);
//                $number = $v['socket_send_order_number'] + 1;
//                model('PayOrders')->where('id',$v['id'])->update(['socket_send_order_number'=>$number]);
//            }
//        }

        // 2 查询Redis的结算方式
        self::$ReDBTwo->select(1);
        $data = self::$ReDBTwo->Llen('list_callback_balance_pool');
        Log::write("handleOrder:::".$data, 'alert'); 
        if ($data > 0) {
            for ($i = 0; $i <= $data; $i++) {
                if ( $i < 20 ){
                    $order_no = self::$ReDBTwo->Lindex('list_callback_balance_pool',$i);
                    (new Service())->callbackBalance($order_no);
                }
            }
        }
    }

    /** 手动补单，失败继续回调
     * @author xi 2019/9/10 12:08
     * @Note
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public static function makeUpOrderCallback(){
        // 2 查询Redis的结算方式
        self::$ReDBTwo->select(1);
        $data = self::$ReDBTwo->Llen('list_make_up_order_callback');

        if ($data > 0) {
            for ($i = 0; $i <= $data; $i++) {
                if ( $i < 20 ){
                    $orderId = self::$ReDBTwo->Lindex('list_make_up_order_callback',$i);
                    (new Service())->makeUpCallback($orderId);
                }
            }
        }
    }

    /**
     * 需要回调的订单
     * AA支付 <858887**906@qq.com>
     */
    public static function callbank()
    {
        Log::write("callback:::", 'alert'); 
        //查找所有免签通道，以及跑分固码 sign=0 and sign=2
        $channelListSignNot = model('Channels')->field('id')->where('sign','<>',1)->select();

        $channelListSignNotStr = [];
        foreach ($channelListSignNot as $k=>$v){
            $channelListSignNotStr[$k] = $v['id'];
        }
        $str = implode(",", $channelListSignNotStr);

        // 查询数据
        $data = model('PayOrders')
            ->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->join('ln_merchants_accounts m', 'a.merchant_account_id = m.id')
            ->where('a.channel_id','in',$str)
            ->where(['a.status' => '4', 'a.callback_status' => '1','a.is_balance'=>0, 'callback_ip' => ['<>', '']])
            ->where('d.callback_count', '<=', 5)
            ->where('a.pay_time', '>', (time()-24*60*60))
            ->where('m.notify_type = 0')
            ->order('a.id', 'desc')
            ->limit(0, 30)
            ->field('a.order_no, a.callback_ip, d.callback_count, d.callback_time')
            ->select();

        if (!empty($data)) {
            foreach ($data as $k => $v) {
                // 上游已回调
                if (!empty($v['callback_ip'])) {
                    if ($v['callback_time'] < time() - $v['callback_count'] * 10) {
                        $bool = (new Service())->callBackOne($v['order_no']);
                    }
                }
//                print_r($bool);
            }
        }
    }

    /**
     * 代付订单回调
     * AA支付 <858887**906@qq.com>
     */
    public static function remittingNotify()
    {
        Log::write("remittingNotify callback:::", 'alert'); 
        //查找所有免签通道，以及跑分固码 sign=0 and sign=2
        $data = model('UserWithdrawal')
            ->field('id')
            ->where('callback_status', '=', 1)
            ->where('callback_count', '<', 3) 
            ->where('callback_url', '<>', '')
            ->where('status', 'in', [5, 6])
            ->limit(0, 30)
            ->select();

        if (!empty($data)) {
            foreach ($data as $k => $v) {
                Log::write("callback:::".$v['id'], 'alert'); 
                $bool = model('UserWithdrawal')->callBack($v['id']);
                Log::write("callback:::".$v['id'].":".$bool, 'alert'); 
            }
        }
    }

    /**
     * 关闭通道
     * AA支付 <858887**906@qq.com>
     */
    public static function closeAccount()
    {
        // 查询数据
        $data = model('AccountOffRecord')
            ->alias('a')
            ->join('ln_channels d', 'a.channel_id=d.id')
            ->where('a.channel_id','>',0)
            ->where('a.number','>','d.order_number')
            ->field('a.account_id,a.number,a.channel_id,d.order_number')
            ->select();

        if ( !empty($data) ){
            foreach ($data as $v) {
                if ( $v['order_number'] == 0 &&  $v['number'] > 60 ){
                    $accountData = model('MerchantsAccounts')->where(['id' => $v['account_id']])->field('channel_id,merchant_id,id,unit_id')->find();
                    if (!empty($accountData)) {
                        // 关闭通道
                        model('MerchantsAccounts')->where(['id' => $accountData['id']])->update(['is_receiving' => '2', 'confirm_ip_status' => 0, 'is_training' => 0, 'last_off_desc' => '连续60笔未支付关闭']);

                        // 删除池子
                        (new Account())->updataMerchantPool($accountData['unit_id'], $accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');

                        model('AccountOffRecord')->reduceNumber($v['account_id']);
                    }
                } else if ( $v['order_number'] != 0 ){
                    if( $v['number'] > $v['order_number'] ){
                        $accountData = model('MerchantsAccounts')->where(['id' => $v['account_id']])->field('channel_id,merchant_id,id,unit_id')->find();
                        if (!empty($accountData)) {
                            // 关闭通道
                            model('MerchantsAccounts')->where(['id' => $accountData['id']])->update(['is_receiving' => '2', 'confirm_ip_status' => 0, 'is_training' => 0, 'last_off_desc' => '连续'.$v['order_number'].'笔未支付关闭']);

                            // 删除池子
                            (new Account())->updataMerchantPool($accountData['unit_id'], $accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');

                            model('AccountOffRecord')->reduceNumber($v['account_id']);
                        }
                    }
                }
            }
        }

//        $data = model('AccountOffRecord')
//            ->where('number', '>', 5)
//            ->field('account_id,number,channel_id')->select();
//
//        if (!empty($data)) {
//            foreach ($data as $v) {
//                $accountData = model('MerchantsAccounts')->where(['id' => $v['account_id']])->field('channel_id,merchant_id,id,unit_id')->find();
//
//                if (!empty($accountData)) {
//
//                    if ( $accountData['channel_id'] == 1 ) {
//                        // 关闭通道
//                        model('MerchantsAccounts')->where(['id' => $accountData['id']])->update(['is_receiving' => '2', 'confirm_ip_status' => 0, 'is_training' => 0, 'last_off_desc' => '连续5笔未支付关闭']);
//
//                        // 删除池子
//                        (new Account())->updataMerchantPool($accountData['unit_id'], $accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');
//
//                        model('AccountOffRecord')->reduceNumber($v['account_id']);
//                    } else if ( $accountData['channel_id'] == 65 && $v['number'] > 10 ){
//                        // 关闭通道
//                        model('MerchantsAccounts')->where(['id' => $accountData['id']])->update(['is_receiving' => '2', 'confirm_ip_status' => 0, 'is_training' => 0, 'last_off_desc' => '支付宝数字口令红包连续10笔未支付关闭,请检查监控支付宝是否能继续领取红包']);
//
//                        // 删除池子
//                        (new Account())->updataMerchantPool($accountData['unit_id'], $accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');
//
//                        model('AccountOffRecord')->reduceNumber($v['account_id']);
//                    } else if ( $v['number'] > 61 ) {
//                        // 关闭通道
//                        model('MerchantsAccounts')->where(['id' => $accountData['id']])->update(['is_receiving' => '2','confirm_ip_status'=>0,'is_training'=>0,'last_off_desc'=> '连续未支付关闭']);
//
//                        // 删除池子
//                        (new Account())->updataMerchantPool($accountData['unit_id'],$accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');
//
//                        model('AccountOffRecord')->reduceNumber($v['account_id']);
//                    }
//                }
//            }
//        }
    }

    /**
     * 获取点点虫支付结果次数
     * AA支付 <858887**906@qq.com>
     */
    public static function obtainDotWormResultNumber()
    {
        return 1;
        $where['status'] = 2;
        $where['obtain_dot_worm_result_number'] = ['<',2];
        $where['callback_status'] = 2;
        $where['is_balance'] = 0;
        $where['channel_id'] = 8;
        $data = model('PayOrders')->where($where)->field('order_no')->order('id asc')->select();

        if (!empty($data)) {
            $pay = new Pay();
            foreach ($data as $k => $v) {
                if ( $k < 20 ){
                    $pay->dianDianChongOrderSuccess($v['order_no']);
                }
            }
        }
    }

    /**
     * 有赞回调
     * AA支付 <858887**906@qq.com>
     */
    public static function callbackPraise()
    {
        return false;
        $str1 = 'praise-number';

        $data = self::$ReDBTwo->Llen($str1);

        if ($data > 0) {
            for ($i = 0; $i < $data; $i++) {
                $order_no = self::$ReDBTwo->Lindex($str1,$i);
                if ( !empty($order_no) ){
                    $praiseStatus = new \app\gateway\controller\Praise();
                    $number = $praiseStatus->getOrderStatus($order_no);
                    print_r($number);
                }
            }
        }
    }

    /**
     * 当用户断开连接时触发
     * AA支付 <858**887**906@qq.com>
     *
     * @param int $client_id 连接id
     */
    public static function onClose($client_id)
    {

    }

    /** 查找所有未支付订单，修改状态，释放金额
     * @author xi 2019/4/26 15:46
     * @Note
     */
    public static function payOrderTimeOut(){
        (new Service())->orderTimeOut();
    }

    /**
     * 主动收款接收到监控回调
     */
    public static function getTransferUser($passData, $client_id){
        $order = isset($passData['mark'])?$passData['mark']:0;
        $code= isset($passData['code'])?$passData['code']:0;

        if ( !empty($order) && $code == 200 ){
            model('PayOrders')->where(['order_no' => $order])->update(['obtain_dot_worm_result_number'=>1]);
        }
    }
}
