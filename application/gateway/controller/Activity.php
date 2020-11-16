<?php
/**
 * Class Index
 * @package app\gateway\controller
 */

namespace app\gateway\controller;

class Activity extends GatewayBase
{
    private  $key = '1118e878e31e2658'; //密钥，16个字节
    private  $iv = 'd8222257f444403g'; //加密向量，16个字节

    /**
     * pc监控支付宝通知回调地址
     * AA支付 <8588·*87906@qq.com>
     */
    public function pcCallBack()
    {
        $input = file_get_contents('php://input');
        $data = $this->pcDecrypt($input,$this->iv);
        trace(print_r($data,true), 'xxxxxxx');
        $secret = $this->key;

        // 限定
        if ( empty($data) ){
            echo '知道小猪佩奇吗？';
            exit;
        }

        // 去空
        $data = array_filter($data);

        $pcSign = $data['sign'];

        if ( isset($data['sign']) && !empty($data['sign']) ){
            unset($data['sign']);
        }

        //签名步骤一：按字典序排序参数
        ksort($data);
        $string_a = http_build_query($data);

        $string_a = urldecode($string_a);

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . "&key=" . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        $data['sign'] = $sign;
        $data['pcSign'] = $pcSign;

        if ( $sign != $pcSign ){
            trace(print_r($data,true), 'xxxxxxx');
            echo '签名错误';
            exit;
        }

        if ( !isset($data['order_number'])  ){
            echo '没有支付宝交易流水号！';
            exit;
        }

        $money = $data['amount'];  // 金额

        // 查询通道
        $bool = model('MerchantsAccounts')->where(['channel_id'=>85,'merchant_id'=>$data['merchant_id'],'receipt_name'=>$data['key']])->field('id,ip,alipay_user_id')->find();

        // 判断
        if ( empty($bool) || empty($bool['alipay_user_id']) ){
            // 插入记录
            $noOrderData['channel_id'] = 85;
            $noOrderData['merchant_id'] = $data['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 1;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $data['key'];
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo 'error:通道不存在'.$data['key'];
            exit;
        }

        // 判断IP白名单
        if ( $bool['ip'] != request()->ip() ) {
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $data['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $data['key'];
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此ip'.request()->ip().'不是通道的白名单';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo '此ip'.request()->ip().'不是通道的白名单';
            exit;
        }

        // 判断设备ID
        if ( $bool['alipay_user_id'] != $data['id'] ) {
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $data['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $data['key'];
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '设备ID不一致';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo '设备ID不一致';
            exit;
        }

        // 查订单
        $find_order =  model('PayOrders')
            ->where(['channel_id'=>85,'status'=>2,'merchant_id'=>$data['merchant_id'],'merchant_account_id' => $bool['id'],'amount'=>$money])
            ->order('id desc')
            ->field('id,deadline_time,merchant_id,merchant_account_id,order_no,unit_id')->find();

        if ( empty($find_order) ){

            // 插入记录
            $noOrderData['channel_id'] = 85;
            $noOrderData['merchant_id'] = $data['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $data['key'];
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此订单找不到';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo 'error:无匹配订单';
            exit;
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $noOrderData['channel_id'] = 85;
            $noOrderData['merchant_id'] = $find_order['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $find_order['merchant_account_id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此订单已超时';
            $noOrderData['unit_id'] = $find_order['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo 'error:无匹配订单';
            exit;
        }

        // 过滤
        $orderDataTwo = model('PayOrders')
            ->where(['pay_trade_no' => $data['order_number'],'status'=>4])
            ->field('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id')->find();

        if ( !empty($orderDataTwo) ){

            // 插入记录
            $data['channel_id'] = $orderDataTwo['channel_id'];
            $data['merchant_id'] = $orderDataTwo['merchant_id'];
            $data['user_id'] = $orderDataTwo['user_id'];
            $data['merchant_account_id'] = $orderDataTwo['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $data['order_number'];
            $data['callback_source'] = 'mobile';
            $data['no'] = $data['order_number'];
            $data['callback_ip'] = request()->ip();
            $data['mark'] = '此官方订单已存在';
            $data['create_time'] = time();
            $data['unit_id'] = $orderDataTwo['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            echo 'error:此支付宝交易流水号已经存在';
            exit;
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_source'] = 'pc';
        $oidData['pay_trade_no'] = $data['order_number'];
        $oidData['callback_ip'] = request()->ip();

        // 更新
        model('PayOrders')->where(['id'=>$find_order['id']])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($find_order['merchant_account_id']);

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($data);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        echo 'success';
        exit;
    }

    /**
     * Pc AES 解密
     */
    public function pcDecrypt($decrypt,$key){
        $encryptedData = base64_decode($decrypt);
        $decrypted = openssl_decrypt($encryptedData, 'aes-128-ecb', $key, true, '');
        return json_decode(str_replace("'",'"',base64_decode($decrypted)),true);
    }

    /**
     * pc监控支付宝通知回调地址
     * AA支付 <8588·*87906@qq.com>
     */
    public function pcCallBackxxxxx()
    {
        $data = input('post.');

        if( empty(config('base.key')['value']) ){
            echo '授权秘钥不对！';
            exit;
        }

        $secret = config('base.key')['value'];

        // 限定
        if ( empty($data) ){
            echo '知道小猪佩奇吗？';
            exit;
        }

        // 去空
        $data = array_filter($data);

        $pcSign = $data['sign'];

        if ( isset($data['sign']) && !empty($data['sign']) ){
            unset($data['sign']);
        }

        //签名步骤一：按字典序排序参数
        ksort($data);
        $string_a = http_build_query($data);

        $string_a = urldecode($string_a);

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . "&key=" . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        $data['sign'] = $sign;
        $data['pcSign'] = $pcSign;

        if ( $sign != $pcSign ){
            trace(print_r($data,true), 'xxxxxxx');
            echo '签名错误';
            exit;
        }

        $money = $data['amount'];  // 金额

        // 查订单
        $find_order =  model('PayOrders')
            ->where(['channel_id'=>85,'status'=>2,'amount'=>$money])
            ->order('id desc')
            ->field('id,deadline_time,merchant_id,merchant_account_id,order_no')->find();

        if ( empty($find_order) ){

            // 插入记录
            $noOrderData['channel_id'] = 85;
            $noOrderData['merchant_id'] = 1;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 1;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $data['name'];
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此订单找不到';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo 'error:无匹配订单';
            exit;
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $noOrderData['channel_id'] = 85;
            $noOrderData['merchant_id'] = $find_order['merchant_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $find_order['merchant_account_id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_source'] = 'pc';
            $noOrderData['callback_ip'] = request()->ip();
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此订单已超时';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            echo 'error:无匹配订单';
            exit;
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_source'] = 'pc';
        $oidData['callback_ip'] = request()->ip();

        // 更新
        model('PayOrders')->where(['id'=>$find_order['id']])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($find_order['merchant_account_id']);

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($data);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);


        echo 'success';
        exit;

    }
}
