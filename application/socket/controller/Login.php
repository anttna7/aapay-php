<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 登录
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;
use app\common\service\Account;

class Login extends SocketBase
{
    /**
     * 自动关闭通道
     * AA支付 <858**887**906@qq.com>
     *
     * @param $receipt_name   设备key
     * @param $channel_id     渠道ID
     * @param $merchant_id    码商ID
     * @param $account_id     通道ID
     */
    public static function automaticCloseAccount($receipt_name,$channel_id,$merchant_id,$account_id,$unit_id='-2')
    {
        $accountsUpdatedata['last_off_desc'] = 'ip异常主动关闭';
        $accountsUpdatedata['is_receiving'] = '2';
        $accountsUpdatedata['confirm_ip_status'] = '0';
        $accountsUpdatedata['is_training'] = 0;
        model('MerchantsAccounts')->where(['receipt_name' => $receipt_name, 'channel_id' => $channel_id,'merchant_id'=>$merchant_id])->update($accountsUpdatedata);

        // 删除池子
        (new Account())->updataMerchantPool($unit_id,$merchant_id, $channel_id, $account_id, 'off');
    }

    /**
     *
     * 登陆
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function accountLogin($passData, $client_id)
    {
        self::$ReDB->select(0);
        // 码商ID
        $merchant_id = $passData['merchant_id'];
        // 支付宝固码
        $alipay_id = isset($passData['alipay_id'])?$passData['alipay_id']:'';
        // 微信固码
        $wechat_id = isset($passData['wechat_id'])?$passData['wechat_id']:'';
        // 支付宝转银行卡
        $bank_id = isset($passData['bank_id'])?$passData['bank_id']:'';
        // 支付宝红包
        $red_packet_id = isset($passData['red_packet_id'])?$passData['red_packet_id']:'';
        // 支付宝主动收款
        $alipay_pattern_id = isset($passData['alipay_pattern_id'])?$passData['alipay_pattern_id']:'';
        // 支付宝个人转账
        $alipay_transfer_id = isset($passData['alipay_transfer_id'])?$passData['alipay_transfer_id']:'';
        // 钉钉红包
        $dingding_id = isset($passData['dingding_id'])?$passData['dingding_id']:'';
        // 点点虫
        $diandian_id = isset($passData['diandian_id'])?$passData['diandian_id']:'';
        // 支付宝官方用户ID
        $alipay_account_user_id = isset($passData['alipay_account_user_id'])?$passData['alipay_account_user_id']:'';
        // 点点冲token
        $diandian_token = isset($passData['diandian_token'])?$passData['diandian_token']:'';
        // 旺信红包
        $wangxin_id = isset($passData['wangxin_id'])?$passData['wangxin_id']:'';
        // 聊天宝
        $ziDanDuanXin_id = isset($passData['ZiDanDuanXin_id'])?$passData['ZiDanDuanXin_id']:'';
        // 钉钉群收款
        $nailGroupCollection_id = isset($passData['dingdingqun_id'])?$passData['dingdingqun_id']:'';
        // 钉钉群收款的用户ID
        $dingdingqun_userid = isset($passData['dingdingqun_userid'])?$passData['dingdingqun_userid']:'';
        // 钉钉群ID
        $dingdingqun_cid = isset($passData['dingdingqun_cid'])?$passData['dingdingqun_cid']:'';
        // 支付宝可变转账
        $alipay2_id = isset($passData['alipay2_id'])?$passData['alipay2_id']:'';
        // 微信跑分固码
        $wechat_dianyuanid = isset($passData['wechat_dianyuanid'])?$passData['wechat_dianyuanid']:'';
        // 支付宝跑分固码单个
        $alipay_notice = isset($passData['alipay_notice'])?$passData['alipay_notice']:'';
        // 个人转账支付宝固码
        $alipay_account_user_qr = isset($passData['alipay_account_user_qr'])?$passData['alipay_account_user_qr']:'';
        // 吱口令
        $alipay3_id = isset($passData['alipay3_id'])?$passData['alipay3_id']:'';
        // 微聊
        $weiliao_id = isset($passData['weiliao_id'])?$passData['weiliao_id']:'';
        // 微聊userid
        $weiliao_account_user_id = isset($passData['weiliao_account_user_id'])?$passData['weiliao_account_user_id']:'';
        // 云闪付
        $yunshanfu_uid = isset($passData['yunshanfu_uid'])?$passData['yunshanfu_uid']:'';
        // 搜索码ID
        $search_id = isset($passData['search_id'])?$passData['search_id']:'';
        // 农信易扫
        $nx_id = isset($passData['nx_id'])?$passData['nx_id']:'';
        // 飞聊
        $feiliao_id= isset($passData['feiliao_id'])?$passData['feiliao_id']:'';
        // 浙江农信
        $ZJbank_id= isset($passData['ZJbank_id'])?$passData['ZJbank_id']:'';
        // 支付宝网关支付
        $bankToAlipay = isset($passData['bankToAlipay'])?$passData['bankToAlipay']:'';
        // 快捷建设
        $bankToAlipay1 = isset($passData['bankToAlipay1'])?$passData['bankToAlipay1']:'';
        // 支付宝网关cookie
        $cookies = isset($passData['cookies'])?$passData['cookies']:'';
        // 农信易扫类型
        $ysftype = isset($passData['ysftype'])?$passData['ysftype']:'';
        // 极简支付
        $alipay4_id = isset($passData['alipay4_id'])?$passData['alipay4_id']:'';
        // 三方固码短信回调
        $bankSmsType = isset($passData['bankSmsType'])?$passData['bankSmsType']:'';
        // 糯米店铺支付宝模式
        $idnuomiid = isset($passData['idnuomiid'])?$passData['idnuomiid']:'';
        // 银行卡转银行卡模式
        $BankTransferBank_id = isset($passData['BankTransferBank_id'])?$passData['BankTransferBank_id']:'';
        // 菲付个人收款码
        $sm_id = isset($passData['sm_id1'])?$passData['sm_id1']:'';
        // 菲付赞呗
        $youzan_notice_id = isset($passData['youzan_notice_id'])?$passData['youzan_notice_id']:'';
        // 复制卡号
        $bank_id_2 = isset($passData['bank_id_2'])?$passData['bank_id_2']:'';
        // 支付宝转账
        $alipay_account_user_id_2 = isset($passData['alipay_account_user_id_2'])?$passData['alipay_account_user_id_2']:'';
        // 支付宝固码转账
        $alipay_notice1 = isset($passData['alipay_notice1'])?$passData['alipay_notice1']:'';
        // 收钱吧
        $sqb_id = isset($passData['sqb_id'])?$passData['sqb_id']:'';
        // 收钱吧 0 微信 1 支付宝
        $sqbtype = isset($passData['sqbtype'])?$passData['sqbtype']:'';
        // 微信跑分固码 没有店员通的
        $wechat_notice = isset($passData['wechat_notice'])?$passData['wechat_notice']:'';
        // 支付宝数字口令红包
        $alipay_word = isset($passData['alipay_word'])?$passData['alipay_word']:'';
        // 小额支付宝时时码
        $alipay_shishima_id = isset($passData['alipay_shishima_id'])?$passData['alipay_shishima_id']:'';
        // 微信手机转账
        $wechatMobileTransfer_id = isset($passData['wechatMobileTransfer_id'])?$passData['wechatMobileTransfer_id']:'';
        // 支付宝活动收款
        $alipay_activity_id = isset($passData['alipay_activity'])?$passData['alipay_activity']:'';
        // 微博红包
        $weibo_channel_id = isset($passData['weibo_channel_id'])?$passData['weibo_channel_id']:'';
        // 微博群ID
        $weibo_groupid = isset($passData['weibo_groupid'])?$passData['weibo_groupid']:'';
        $uid =  isset($passData['int_uid'])?$passData['int_uid']:'1';
        $weibo_channel_id = trim($weibo_channel_id);
        $weibo_groupid = trim($weibo_groupid);
        $uid = trim($uid);
        $alipay_activity_id = trim($alipay_activity_id);
        $alipay_shishima_id = trim($alipay_shishima_id);
        $wechatMobileTransfer_id = trim($wechatMobileTransfer_id);
        $alipay_word = trim($alipay_word);
        $wechat_notice = trim($wechat_notice);
        $sqb_id = trim($sqb_id);
        $alipay_account_user_id_2 = trim($alipay_account_user_id_2);
        $alipay_notice1 = trim($alipay_notice1);
        $wechat_id = trim($wechat_id);
        $alipay_id = trim($alipay_id);
        $bank_id = trim($bank_id);
        $red_packet_id = trim($red_packet_id);
        $alipay_pattern_id = trim($alipay_pattern_id);
        $alipay_transfer_id = trim($alipay_transfer_id);
        $diandian_id = trim($diandian_id);
        $wangxin_id = trim($wangxin_id);
        $nailGroupCollection_id = trim($nailGroupCollection_id);
        $dingdingqun_userid = trim($dingdingqun_userid);
        $dingdingqun_cid = trim($dingdingqun_cid);
        $alipay2_id = trim($alipay2_id);
        $wechat_dianyuanid = trim($wechat_dianyuanid);
        $alipay_notice = trim($alipay_notice);
        $alipay3_id = trim($alipay3_id);
        $weiliao_id = trim($weiliao_id);
        $yunshanfu_uid = trim($yunshanfu_uid);
        $search_id = trim($search_id);
        $nx_id = trim($nx_id);
        $feiliao_id = trim($feiliao_id);
        $weiliao_account_user_id = trim($weiliao_account_user_id);
        $ZJbank_id = trim($ZJbank_id);
        $bankToAlipay = trim($bankToAlipay);
        $cookies = trim($cookies);
        $ysftype = trim($ysftype);
        $alipay4_id = trim($alipay4_id);
        $bankSmsType = trim($bankSmsType);
        $idnuomiid = trim($idnuomiid);
        $bankToAlipay1 = trim($bankToAlipay1);
        $BankTransferBank_id = trim($BankTransferBank_id);
        $sm_id = trim($sm_id);
        $youzan_notice_id = trim($youzan_notice_id);
        $bank_id_2 = trim($bank_id_2);
        $alipay_account_user_id = str_replace(' ','',$alipay_account_user_id);
        $phoneId = trim($passData['phoneId']);

        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 当前时间
        $nowTime = time();

        // 支付宝的网关状态  1 开启  2关闭
        $alipayGatewayStatus = 2;
        // 微信的网关状态  1 开启  2关闭
        $wechatGatewayStatus = 2;
        // 支付宝红包的网关状态  1 开启  2关闭
        $alipayRedGatewayStatus = 2;
        // 支付宝主动收款的网关状态  1 开启  2关闭
        $alipayRecGatewayStatus = 2;
        // 转账固码的网关状态  1 开启  2关闭
        $alipayTraGatewayStatus = 2;
        // 钉钉的网关状态   1 开启  2关闭
        $dingdingGatewayStatus = 2;
        // 钉钉模式下是否为主账号   1 是主账号  2 子账号
        $dingdingMiantatus = 2;
        // 钉钉模式下主账号是否能领取红包  1能领取红包 2 不能
        $dingdingReceiveRed = 2;

        // 支付宝登录
        if (!empty($alipay_id) || !empty($alipay_shishima_id)  ) {

            if ( empty($alipay_id) ){
                $zfbChannelId = 73;
                $zfbChannelSign = 'AlipayTimeCode';
                $alipay_id = $alipay_shishima_id;
            } else {
                $zfbChannelId = 1;
                $zfbChannelSign = 'alipay';
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId, 'receipt_name' => $alipay_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝通道不存在'
                )));
            }

            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay_id,'merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId])->value('ip');

            // 获取支付宝时时码redis 存储值
            $alipayRedisData = self::$ReDB->get($zfbChannelSign.$alipay_id);
            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipayRedisData) && self::$ReDB->get($zfbChannelSign.$alipay_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set($zfbChannelSign.$alipay_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($zfbChannelSign.$alipay_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay_id,'merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set($zfbChannelSign.$alipay_id, $phoneId, 21);

            $alipayGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay_id, 'merchant_id' => $merchant_id,'channel_id' => $zfbChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 微信登录
        if (!empty($wechat_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 2, 'receipt_name' => $wechat_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微信通道不存在'
                )));
            }

            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $wechat_id,'merchant_id' => $merchant_id, 'channel_id' => 2])->value('ip');

            // 获取微信时时码redis 存储值
            $wechatRedisData = self::$ReDB->get('wechat'.$wechat_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($wechatRedisData) && self::$ReDB->get('wechat'.$wechat_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('wechat'.$wechat_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($wechat_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该微信设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('wechat'.$wechat_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机白名单
                model('MerchantsAccounts')->where(['receipt_name' => $wechat_id,'merchant_id' => $merchant_id, 'channel_id' => 2])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('wechat'.$wechat_id, $phoneId, 21);

            $wechatGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $wechat_id,'merchant_id' => $merchant_id, 'channel_id' => 2])->update(['equipment_id' => $phoneId]);
        }

        // 银行卡登录
        if (!empty($bank_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 4, 'receipt_name' => $bank_id])->field('id,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该银行卡通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $bank_id,'merchant_id' => $merchant_id, 'channel_id' => 4])->value('ip');

            // 获取支付宝转银行卡redis 存储值
            $bankRedisData = self::$ReDB->get('bank'.$bank_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($bankRedisData) && self::$ReDB->get('bank'.$bank_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('bank'.$bank_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($bank_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该银行卡设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。',
                        'ip'=>$ip
                    )));
                }

                // 更新通道的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $bank_id,'merchant_id' => $merchant_id, 'channel_id' => 4])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('bank'.$bank_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $bank_id,'merchant_id' => $merchant_id, 'channel_id' => 4])->update(['equipment_id' => $phoneId]);
        }

        // 红包登录
        if (!empty($red_packet_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 3, 'receipt_name' => $red_packet_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该红包通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $red_packet_id,'merchant_id' => $merchant_id, 'channel_id' => 3])->value('ip');

            // 获取支付宝红包redis 存储值
            $alipayRedRedisData = self::$ReDB->get('alipay_red'.$red_packet_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipayRedRedisData) && self::$ReDB->get('alipay_red'.$red_packet_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('alipay_red'.$red_packet_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($red_packet_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该红包设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('alipay_red'.$red_packet_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $red_packet_id,'merchant_id' => $merchant_id, 'channel_id' => 3])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('alipay_red'.$red_packet_id, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $red_packet_id,'merchant_id' => $merchant_id, 'channel_id' => 3])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝主动收款登录
        if (!empty($alipay_pattern_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 5, 'receipt_name' => $alipay_pattern_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay_pattern_id,'merchant_id' => $merchant_id, 'channel_id' => 5])->value('ip');

            // 获取支付宝主动收款redis 存储值
            $alipayRecRedisData = self::$ReDB->get('alipay_rec'.$alipay_pattern_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipayRecRedisData) && self::$ReDB->get('alipay_rec' . $alipay_pattern_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('alipay_rec'.$alipay_pattern_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay_pattern_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30)  && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝收款设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。'
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay_pattern_id, 'channel_id' => 5])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('alipay_rec'.$alipay_pattern_id, $phoneId, 21);

            $alipayRecGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay_pattern_id, 'channel_id' => 5])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝个人转账
        if (!empty($alipay_transfer_id) || !empty($alipay_account_user_id_2)) {

            if ( empty($alipay_transfer_id) ){
                $zfbChannelId = 54;
                $zfbChannelSign = 'PersonalZhuanz';
                $alipay_transfer_id = $alipay_account_user_id_2;
            } else {
                $zfbChannelId = 6;
                $zfbChannelSign = 'alipay_tra';
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId, 'receipt_name' => $alipay_transfer_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay_transfer_id,'merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId])->value('ip');

            // 获取支付宝个人转账redis 存储值
            $alipayTraRedisData = self::$ReDB->get($zfbChannelSign.$alipay_transfer_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipayTraRedisData) && self::$ReDB->get($zfbChannelSign. $alipay_transfer_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set($zfbChannelSign.$alipay_transfer_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay_transfer_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝个人转账设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($zfbChannelSign.$alipay_transfer_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay_transfer_id,'merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set($zfbChannelSign.$alipay_transfer_id, $phoneId, 21);

            $alipayTraGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay_transfer_id,'merchant_id' => $merchant_id, 'channel_id' => $zfbChannelId])->update(['equipment_id' => $phoneId]);
        }

        //钉钉红包
        if(!empty($dingding_id)){

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 7, 'receipt_name' => $dingding_id])->field('id,is_receiving,parent_id,receive_red,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝钉钉收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();

            // 获取钉钉redis 存储值
            $DingDingTraRedisData = self::$ReDB->get('DingDing'.$dingding_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($DingDingTraRedisData) && self::$ReDB->get('DingDing' . $dingding_id) == $phoneId) {
                // 获取通道绑定的ip
                $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $dingding_id,'merchant_id' => $merchant_id, 'channel_id' => 7])->value('ip');

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('DingDing'.$dingding_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($dingding_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30)) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝钉钉收款设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。'
                    )));
                }

                // 更新手机设备的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $dingding_id, 'channel_id' => 7])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('DingDing'.$dingding_id, $phoneId, 21);

            $dingdingGatewayStatus = $bool['is_receiving'];

            // 是否是主账号
            if ( $bool['parent_id'] == 0 ){
                $dingdingReceiveRed = $bool['receive_red'];
                $dingdingMiantatus = 1;
            }

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $dingding_id, 'channel_id' => 7])->update(['equipment_id' => $phoneId]);
        }

        //点点虫
        if(!empty($diandian_id)){
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 8, 'receipt_name' => $diandian_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝点点虫收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();

            // 获取钉钉群收款redis 存储值
            $DianDianChongRedisData = self::$ReDB->get('DianDianChong'.$diandian_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($DianDianChongRedisData) && self::$ReDB->get('DianDianChong' . $diandian_id) == $phoneId) {
                // 获取通道绑定的ip
                $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $diandian_id, 'channel_id' => 8])->value('ip');

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('DianDianChong'.$diandian_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($diandian_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30)) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝点点虫收款设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。'
                    )));
                }

                // 更新手机设备的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $diandian_id, 'channel_id' => 8])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('DianDianChong'.$diandian_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $diandian_id, 'channel_id' => 8])->update(['equipment_id' => $phoneId,'diandian_token'=>$diandian_token]);
        }

        //旺信红包
        if(!empty($wangxin_id)){

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 10, 'receipt_name' => $wangxin_id])->field('id,is_receiving,parent_id,receive_red,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝旺信收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $wangxin_id, 'merchant_id' => $merchant_id,'channel_id' => 10])->value('ip');

            // 获取旺信红包redis 存储值
            $WangXinRedisData = self::$ReDB->get('WangXin'.$wangxin_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($WangXinRedisData) && self::$ReDB->get('WangXin' . $wangxin_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('WangXin'.$wangxin_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($wangxin_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝旺信设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。'
                    )));
                }

                // 更新手机设备的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $wangxin_id, 'channel_id' => 10])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('WangXin'.$wangxin_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $wangxin_id, 'channel_id' => 10])->update(['equipment_id' => $phoneId]);
        }

        //钉钉群收款
        if(!empty($nailGroupCollection_id)){

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 12, 'receipt_name' => $nailGroupCollection_id])->field('id,is_receiving,parent_id,receive_red,channel_id,merchant_id,nail_type')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该钉钉群收款模式（新）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $nailGroupCollection_id,'merchant_id' => $merchant_id, 'channel_id' => 12])->value('ip');

            // 获取钉钉群收款redis 存储值
            $NailGroupCollectionRedisData = self::$ReDB->get('NailGroupCollection'.$nailGroupCollection_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($NailGroupCollectionRedisData) && self::$ReDB->get('NailGroupCollection' . $nailGroupCollection_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('NailGroupCollection'.$nailGroupCollection_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($nailGroupCollection_id,$bool['channel_id'],$bool['merchant_id'],$bool['id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {

                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该钉钉群收款设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。'
                    )));
                }

                // 更新手机设备的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $nailGroupCollection_id,'merchant_id' => $merchant_id, 'channel_id' => 12])->update(['ip'=>$ip,'dingdingqun_userid'=>$dingdingqun_userid]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'dingdingqun_cid'=>$dingdingqun_cid]);
            }

            //设置缓存
            self::$ReDB->set('NailGroupCollection'.$nailGroupCollection_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $nailGroupCollection_id,'merchant_id' => $merchant_id, 'channel_id' => 12])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝可变转账登录
        if (!empty($alipay2_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 13, 'receipt_name' => $alipay2_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝可变转账通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay2_id,'merchant_id' => $merchant_id, 'channel_id' => 13])->value('ip');

            // 获取钉钉群收款redis 存储值
            $alipayVariableTransferRedisData = self::$ReDB->get('alipayVariableTransfer'.$alipay2_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipayVariableTransferRedisData) && self::$ReDB->get('alipayVariableTransfer'.$alipay2_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('alipayVariableTransfer'.$alipay2_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay2_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝可变转账设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('alipayVariableTransfer'.$alipay2_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay2_id, 'merchant_id' => $merchant_id,'channel_id' => 13])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('alipayVariableTransfer'.$alipay2_id, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay2_id,'merchant_id' => $merchant_id, 'channel_id' => 13])->update(['equipment_id' => $phoneId]);
        }

        // 微信跑分固码
        if (!empty($wechat_dianyuanid)) {
            // 查询
            $bool = model('ShopAssistant')->where(['merchant_id' => $merchant_id, 'username' => $wechat_dianyuanid,'type'=>2])->field('id,active_time,ip,receipt_confirmation')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微信跑分固码通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 获取通道绑定的ip
            $accountsIp = $bool['ip'];

            // 获取钉钉群收款redis 存储值
            $solidCodeRedisData = self::$ReDB->get('solidCode'.$wechat_dianyuanid);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($solidCodeRedisData) && self::$ReDB->get('solidCode'.$wechat_dianyuanid) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('solidCode'.$wechat_dianyuanid, $phoneId, 21);

                    if ( $bool['receipt_confirmation'] == 0 ){
                        // 店员
                        $shopData = model('ShopAssistant')->where(['bind_id'=>$bool['id']])->field('id')->select();

                        $shopDataStr = [];
                        foreach ($shopData as $k=>$v){
                            $shopDataStr[$k] = $v['id'];
                        }

                        // 判断
                        if ( !empty($shopDataStr) ){
                            $accountData = model('MerchantsAccounts')->where('shop_assistant_id','in',$shopDataStr)->field('merchant_id,id,channel_id,receipt_name,unit_id')->select();

                            if ( !empty($accountData) ){
                                foreach ( $accountData as $v ){
                                    // 删除池子
                                    self::automaticCloseAccount($v['receipt_name'],$v['channel_id'],$v['merchant_id'],$v['id'],$v['unit_id']);
                                    // (new Account())->updataMerchantPool($v['merchant_id'], $v['channel_id'],$v['id'],'off');
                                }
                            }
                        }

                        return Gateway::sendToClient($client_id, json_encode(array(
                            'type' => 'login',
                            'code' => 5000,
                            'msg'  => 'cdn已换！请重新绑定ip',
                            'ip'=>$ip
                        )));
                    }
                }

                // 更新心跳时间
                model('ShopAssistant')->where('id', $bool['id'])->update(['active_time' => time()]);
            } else {
                if ($bool['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该微信跑分固码设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('solidCode'.$wechat_dianyuanid).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新心跳时间
                model('ShopAssistant')->where('id', $bool['id'])->update(['active_time' => time(),'ip'=>$ip]);
            }

            //设置缓存
            self::$ReDB->set('solidCode'.$wechat_dianyuanid, $phoneId, 21);
        }

        // 支付宝跑分固码单个
        if (!empty($alipay_notice) || !empty($alipay_notice1)) {
            // 类型
            if ( empty($alipay_notice) ){
                $alipayNoticeChannelId = 13;
                $alipayNoticeToAlipay = $alipay_notice1;
                $alipayNoticeChannelSign = 'alipaySolidTransfer';
            } else {
                $alipayNoticeChannelId = 16;
                $alipayNoticeToAlipay = $alipay_notice;
                $alipayNoticeChannelSign = 'alipaySolidCode';
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'receipt_name' => $alipayNoticeToAlipay])->field('id,is_receiving,merchant_id,channel_id,unit_id, auto_on')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝固码通道不存在'
                )));
            }
            $alipayNoticeChannelId = $bool['channel_id'];
            if ($alipayNoticeChannelId == 13) {
                $alipayNoticeChannelSign = 'alipaySolidTransfer';
            }
            else if ($alipayNoticeChannelId == 16) {
                $alipayNoticeChannelSign = 'alipaySolidCode';
            }
            else {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '未知的通道ID：' . $alipayNoticeChannelId
                )));
            }

            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipayNoticeToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $alipayNoticeChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $alipaySolidCodeRedisData = self::$ReDB->get($alipayNoticeChannelSign.$alipayNoticeToAlipay);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipaySolidCodeRedisData) && self::$ReDB->get($alipayNoticeChannelSign.$alipayNoticeToAlipay) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set($alipayNoticeChannelSign.$alipayNoticeToAlipay, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipayNoticeToAlipay,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip，请点击关闭按钮，等2分钟后再进行操作',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝固码设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($alipayNoticeChannelSign.$alipayNoticeToAlipay).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipayNoticeToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $alipayNoticeChannelId])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set($alipayNoticeChannelSign.$alipayNoticeToAlipay, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipayNoticeToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $alipayNoticeChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝吱口令
        if (!empty($alipay3_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 17, 'receipt_name' => $alipay3_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝吱口令通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay3_id,'merchant_id' => $merchant_id, 'channel_id' => 17])->value('ip');

            // 获取钉钉群收款redis 存储值
            $alipaySqueakRedisData = self::$ReDB->get('alipaySqueak'.$alipay3_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipaySqueakRedisData) && self::$ReDB->get('alipaySqueak'.$alipay3_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('alipaySqueak'.$alipay3_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay3_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝吱口令设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('alipaySqueak'.$alipay2_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay3_id, 'channel_id' => 17])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('alipaySqueak'.$alipay3_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay3_id,'merchant_id' => $merchant_id, 'channel_id' => 17])->update(['equipment_id' => $phoneId]);
        }

        // 微聊红包
        if (!empty($weiliao_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 18, 'receipt_name' => $weiliao_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微聊红包通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $weiliao_id,'merchant_id' => $merchant_id, 'channel_id' => 18])->value('ip');

            // 获取钉钉群收款redis 存储值
            $MicroChatRedRedisData = self::$ReDB->get('MicroChatRed'.$weiliao_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($MicroChatRedRedisData) && self::$ReDB->get('MicroChatRed'.$weiliao_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('MicroChatRed'.$weiliao_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($weiliao_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该微聊红包设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('MicroChatRed'.$alipay2_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($weiliao_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传微聊用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $weiliao_id, 'channel_id' => 18])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'weiliao_account_user_id'=>$weiliao_account_user_id]);
            }

            //设置缓存
            self::$ReDB->set('MicroChatRed'.$weiliao_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $weiliao_id,'merchant_id' => $merchant_id, 'channel_id' => 18])->update(['equipment_id' => $phoneId]);
        }

        // 云闪付
        if (!empty($yunshanfu_uid)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 19, 'receipt_name' => $yunshanfu_uid])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该云闪付通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $yunshanfu_uid,'merchant_id' => $merchant_id, 'channel_id' => 19])->value('ip');

            // 获取钉钉群收款redis 存储值
            $CloudFlashoverRedisData = self::$ReDB->get('CloudFlashover'.$yunshanfu_uid);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($CloudFlashoverRedisData) && self::$ReDB->get('CloudFlashover'.$yunshanfu_uid) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('CloudFlashover'.$yunshanfu_uid, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($yunshanfu_uid,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该云闪付设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('CloudFlashover'.$yunshanfu_uid).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $yunshanfu_uid,'merchant_id' => $merchant_id, 'channel_id' => 19])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('CloudFlashover'.$yunshanfu_uid, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $yunshanfu_uid,'merchant_id' => $merchant_id, 'channel_id' => 19])->update(['equipment_id' => $phoneId]);
        }

        // 搜索码
        if (!empty($search_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 88888888, 'receipt_name' => $search_id,'nail_type'=>2])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该搜索码通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $search_id,'merchant_id' => $merchant_id, 'channel_id' => 88888888,'nail_type'=>2])->value('ip');

            // 获取钉钉群收款redis 存储值
            $SearchRedisData = self::$ReDB->get('Search'.$search_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($SearchRedisData) && self::$ReDB->get('Search'.$search_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('Search'.$search_id, $phoneId, 21);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该搜索码设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('CloudFlashover'.$yunshanfu_uid).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $search_id, 'channel_id' => 88888888,'nail_type'=>2])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('Search'.$search_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $search_id,'merchant_id' => $merchant_id, 'channel_id' => 88888888,'nail_type'=>2])->update(['equipment_id' => $phoneId]);
        }

        // 农信易扫
        if (!empty($nx_id)) {

            // 类型
            switch ($ysftype) {
                case '0':
                    $NXChannelId = 22;
                    $NXChannelSign = 'RuralCreditWechat';
                    break;
                case '1':
                    $NXChannelId = 27;
                    $NXChannelSign = 'RuralCreditAlipay';
                    break;
                case '2':
                    $NXChannelId = 28;
                    $NXChannelSign = 'RuralCreditCloudFlashover';
                    break;
                case '3':
                    $NXChannelId = 29;
                    $NXChannelSign = 'RuralCreditBank';
                    break;
                default:
                    $NXChannelId = 22;
                    $NXChannelSign = 'RuralCreditWechat';
                    break;
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $NXChannelId, 'receipt_name' => $nx_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该农信易扫通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $nx_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $RuralCreditRedisData = self::$ReDB->get($NXChannelSign.$nx_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($RuralCreditRedisData) && self::$ReDB->get($NXChannelSign.$nx_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set($NXChannelSign.$nx_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($nx_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该农信易扫设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($NXChannelSign.$nx_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $nx_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set($NXChannelSign.$nx_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $nx_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 飞聊
        if (!empty($feiliao_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 23, 'receipt_name' => $feiliao_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该飞聊通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();

            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $feiliao_id,'merchant_id' => $merchant_id, 'channel_id' => 23])->value('ip');

            // 获取钉钉群收款redis 存储值
            $FlyChatRedisData = self::$ReDB->get('FlyChat'.$feiliao_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($FlyChatRedisData) && self::$ReDB->get('FlyChat'.$feiliao_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('FlyChat'.$feiliao_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($feiliao_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该飞聊设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('FlyChat'.$feiliao_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $feiliao_id, 'channel_id' => 23])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('FlyChat'.$feiliao_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $feiliao_id,'merchant_id' => $merchant_id, 'channel_id' => 23])->update(['equipment_id' => $phoneId]);
        }

        // 三方固码短信组手回调
        if (!empty($ZJbank_id)) {

            // 类型
            switch ($bankSmsType) {
                case '0':
                    $bankSmsChannelId = 25;
                    $bankSmsChannelSign = 'ZheJiangNongxin';
                    break;
                case '1':
                    $bankSmsChannelId = 33;
                    $bankSmsChannelSign = 'bankCodeAlipay';
                    break;
                case '2':
                    $bankSmsChannelId = 34;
                    $bankSmsChannelSign = 'bankCodeWechat';
                    break;
                default:
                    $bankSmsChannelId = 25;
                    $bankSmsChannelSign = 'ZheJiangNongxin';
                    break;
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId, 'receipt_name' => $ZJbank_id])->field('id,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该浙江农信通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $ZJbank_id,'merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $bankCodeRedisData = self::$ReDB->get($bankSmsChannelSign.$ZJbank_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($bankCodeRedisData) && self::$ReDB->get($bankSmsChannelSign.$ZJbank_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set($bankSmsChannelSign.$ZJbank_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($ZJbank_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该三方固码短信组手回调更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。',
                        'ip'=>$ip
                    )));
                }

                // 更新通道的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $ZJbank_id,'merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set($bankSmsChannelSign.$ZJbank_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $ZJbank_id,'merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝网关支付
        if (!empty($bankToAlipay) || !empty($bankToAlipay1) ) {

            // 类型
            if ( empty($bankToAlipay) ){
                $bankChannelId = 41;
                $bankToAlipay = $bankToAlipay1;
                $bankChannelSign = 'FastConstruction';
            } else {
                $bankChannelId = 26;
                $bankChannelSign = 'AlipayGateway';
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $bankChannelId, 'receipt_name' => $bankToAlipay])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝网关支付通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $bankToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $bankChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $AlipayGatewayRedisData = self::$ReDB->get($bankChannelSign.$bankToAlipay);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($AlipayGatewayRedisData) && self::$ReDB->get($bankChannelSign.$bankToAlipay) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set($bankChannelSign.$bankToAlipay, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($bankToAlipay,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                if ( empty($cookies) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝网关支付cookie'
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'alipay_gateway_cookie'=>$cookies]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该支付宝网关支付设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($bankChannelSign.$bankToAlipay).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($cookies) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝网关支付cookie'
                    )));
                }

                // 更新通道的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $bankToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $bankChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'alipay_gateway_cookie'=>$cookies]);
            }

            self::$ReDB->set($bankChannelSign.$bankToAlipay, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $bankToAlipay,'merchant_id' => $merchant_id, 'channel_id' => $bankChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 极简支付
        if (!empty($alipay4_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 31, 'receipt_name' => $alipay4_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该极简支付支付通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay4_id,'merchant_id' => $merchant_id, 'channel_id' => 31])->value('ip');

            // 获取钉钉群收款redis 存储值
            $MinimalistPaymentRedisData = self::$ReDB->get('MinimalistPayment'.$alipay4_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($MinimalistPaymentRedisData) && self::$ReDB->get('MinimalistPayment'.$alipay4_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('MinimalistPayment'.$alipay4_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay4_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'alipay_gateway_cookie'=>$cookies]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该极简支付设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('MinimalistPayment'.$alipay4_id).' app上传的ID:'.$phoneId,
                    )));
                }

                if ( empty($alipay_account_user_id) ){
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '请上传支付宝用户ID'
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay4_id,'merchant_id' => $merchant_id, 'channel_id' => 31])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('MinimalistPayment'.$alipay4_id, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay4_id,'merchant_id' => $merchant_id, 'channel_id' => 31])->update(['equipment_id' => $phoneId]);
        }

        // 糯米店铺支付宝模式
        if (!empty($idnuomiid)) {
            $bankSmsChannelId = 37;
            $bankSmsChannelSign = 'NuomiAlipay';

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId, 'receipt_name' => $idnuomiid])->field('id,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该糯米店铺支付宝模式通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $idnuomiid,'merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $NuomiAlipayPaymentRedisData = self::$ReDB->get($bankSmsChannelSign.$idnuomiid);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($NuomiAlipayPaymentRedisData) && self::$ReDB->get($bankSmsChannelSign.$idnuomiid) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set($bankSmsChannelSign.$idnuomiid, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($idnuomiid,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该糯米店铺支付宝模式回调更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。',
                        'ip'=>$ip
                    )));
                }

                // 更新通道的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $idnuomiid,'merchant_id' => $merchant_id, 'channel_id' => $bankSmsChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set($bankSmsChannelSign.$idnuomiid, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $idnuomiid, 'channel_id' => $bankSmsChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 银行卡转银行卡
        if (!empty($BankTransferBank_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 42, 'receipt_name' => $BankTransferBank_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该银行卡转银行卡支付通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $BankTransferBank_id,'merchant_id' => $merchant_id, 'channel_id' => 42])->value('ip');

            // 获取钉钉群收款redis 存储值
            $BankCardRedisData = self::$ReDB->get('BankCardTransferBankCard'.$BankTransferBank_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($BankCardRedisData) && self::$ReDB->get('BankCardTransferBankCard'.$BankTransferBank_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('BankCardTransferBankCard'.$BankTransferBank_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($BankTransferBank_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'alipay_gateway_cookie'=>$cookies]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该银行卡转银行卡设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('BankCardTransferBankCard'.$BankTransferBank_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $BankTransferBank_id,'merchant_id' => $merchant_id, 'channel_id' => 42])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('BankCardTransferBankCard'.$BankTransferBank_id, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $BankTransferBank_id,'merchant_id' => $merchant_id, 'channel_id' => 42])->update(['equipment_id' => $phoneId]);
        }

        // 菲付个人收款码
        if (!empty($sm_id)) {

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 47, 'receipt_name' => $sm_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该菲付个人收款码支付通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $sm_id,'merchant_id' => $merchant_id, 'channel_id' => 47])->value('ip');

            // 获取钉钉群收款redis 存储值
            $BankCardRedisData = self::$ReDB->get('FeiCode'.$sm_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($BankCardRedisData) && self::$ReDB->get('FeiCode'.$sm_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('FeiCode'.$sm_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($sm_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'alipay_gateway_cookie'=>$cookies]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该菲付个人收款码设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('FeiCode'.$sm_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $sm_id,'merchant_id' => $merchant_id, 'channel_id' => 47])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('FeiCode'.$sm_id, $phoneId, 21);

            $alipayRedGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $sm_id,'merchant_id' => $merchant_id, 'channel_id' => 47])->update(['equipment_id' => $phoneId]);
        }

        // 菲付赞呗
        if (!empty($youzan_notice_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 50, 'receipt_name' => $youzan_notice_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该赞呗通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $youzan_notice_id,'merchant_id' => $merchant_id, 'channel_id' => 50])->value('ip');

            // 获取钉钉群收款redis 存储值
            $alipaySolidCodeRedisData = self::$ReDB->get('FeiZanBai'.$alipay_notice);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($alipaySolidCodeRedisData) && self::$ReDB->get('FeiZanBai'.$youzan_notice_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('FeiZanBai'.$youzan_notice_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($youzan_notice_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该赞呗设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('FeiZanBai'.$youzan_notice_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $youzan_notice_id,'merchant_id' => $merchant_id, 'channel_id' => 50])->update(['alipay_user_id' => $alipay_account_user_id,'ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('FeiZanBai'.$youzan_notice_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $youzan_notice_id,'merchant_id' => $merchant_id, 'channel_id' => 50])->update(['equipment_id' => $phoneId]);
        }

        // 复制转卡
        if (!empty($bank_id_2)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 51, 'receipt_name' => $bank_id_2])->field('id,merchant_id,channel_id,unit_id, is_receiving, is_training, auto_on')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该复制转卡通道不存在:['.$bank_id_2.']'
                )));
            }

            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $bank_id_2,'merchant_id' => $merchant_id, 'channel_id' => 51])->value('ip');

            // 获取支付宝转银行卡redis 存储值
            $bankRedisData = self::$ReDB->get('CopyToBank'.$bank_id_2);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($bankRedisData) && self::$ReDB->get('CopyToBank'.$bank_id_2) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('CopyToBank'.$bank_id_2, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($bank_id_2,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip'.$ip.",".$accountsIp,
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该复制转卡设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。',
                        'ip'=>$ip
                    )));
                }

                // 更新通道的白名单
                model('MerchantsAccounts')->where(['receipt_name' => $bank_id_2,'merchant_id' => $merchant_id, 'channel_id' => 51])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('CopyToBank'.$bank_id_2, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $bank_id_2,'merchant_id' => $merchant_id, 'channel_id' => 51])->update(['equipment_id' => $phoneId]);
        }

        // 农信易扫
        if (!empty($sqb_id)) {

            // 类型
            switch ($sqbtype) {
                case '0':
                    $NXChannelId = 57;
                    $NXChannelSign = 'collectMoneyWecaht';
                    break;
                case '1':
                    $NXChannelId = 56;
                    $NXChannelSign = 'collectMoneyAlipay';
                    break;
            }

            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => $NXChannelId, 'receipt_name' => $sqb_id])->field('id,is_receiving,channel_id,merchant_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该收钱吧通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $sqb_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->value('ip');

            // 获取钉钉群收款redis 存储值
            $RuralCreditRedisData = self::$ReDB->get($NXChannelSign.$sqb_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($RuralCreditRedisData) && self::$ReDB->get($NXChannelSign.$sqb_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set($NXChannelSign.$sqb_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($sqb_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip，请点击关闭按钮，等2分钟后再进行操作',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该收钱吧设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get($NXChannelSign.$sqb_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机设备的唯一ID
                model('MerchantsAccounts')->where(['receipt_name' => $sqb_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set($NXChannelSign.$sqb_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $sqb_id,'merchant_id' => $merchant_id, 'channel_id' => $NXChannelId])->update(['equipment_id' => $phoneId]);
        }

        // 微信跑分固码（没有店员通）
        if (!empty($wechat_notice)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 61, 'receipt_name' => $wechat_notice])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微信跑分固码（没有店员通）通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $wechat_notice,'merchant_id' => $merchant_id, 'channel_id' => 61])->value('ip');


            // 获取钉钉群收款redis 存储值
            $wechatSolidCodeRedisData = self::$ReDB->get('wechatSolidCode'.$wechat_notice);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($wechatSolidCodeRedisData) && self::$ReDB->get('wechatSolidCode'.$wechat_notice) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('wechatSolidCode'.$wechat_notice, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($wechat_notice,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该微信跑分固码（没有店员通）设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('wechatSolidCode'.$wechat_notice).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $wechat_notice,'merchant_id' => $merchant_id, 'channel_id' => 61])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('wechatSolidCode'.$wechat_notice, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $wechat_notice,'merchant_id' => $merchant_id, 'channel_id' => 61])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝数字口令红包
        if (!empty($alipay_word)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 65, 'receipt_name' => $alipay_word])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝数字口令红包通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay_word,'merchant_id' => $merchant_id, 'channel_id' => 65])->value('ip');


            // 获取钉钉群收款redis 存储值
            $digitalPasswordRedRedisData = self::$ReDB->get('digitalPasswordRed'.$alipay_word);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($digitalPasswordRedRedisData) && self::$ReDB->get('digitalPasswordRed'.$alipay_word) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('digitalPasswordRed'.$alipay_word, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay_word,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '支付宝数字口令红包设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('digitalPasswordRed'.$alipay_word).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay_word,'merchant_id' => $merchant_id, 'channel_id' => 65])->update(['ip'=>$ip]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('digitalPasswordRed'.$alipay_word, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay_word,'merchant_id' => $merchant_id, 'channel_id' => 65])->update(['equipment_id' => $phoneId]);
        }

        // 微信手机转账登录
        if (!empty($wechatMobileTransfer_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 82, 'receipt_name' => $wechatMobileTransfer_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微信手机转账通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $wechatMobileTransfer_id,'merchant_id' => $merchant_id, 'channel_id' => 82])->value('ip');

            // 获取微信时时码redis 存储值
            $wechatRedisData = self::$ReDB->get('wechatMobileTransfer'.$wechatMobileTransfer_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($wechatRedisData) && self::$ReDB->get('wechatMobileTransfer'.$wechatMobileTransfer_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    self::$ReDB->set('wechatMobileTransfer'.$wechatMobileTransfer_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($wechatMobileTransfer_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '该微信手机转账设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('wechatMobileTransfer'.$wechatMobileTransfer_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 更新手机白名单
                model('MerchantsAccounts')->where(['receipt_name' => $wechatMobileTransfer_id,'merchant_id' => $merchant_id, 'channel_id' => 82])->update(['ip'=>$ip]);

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            self::$ReDB->set('wechatMobileTransfer'.$wechatMobileTransfer_id, $phoneId, 21);

            $wechatGatewayStatus = $bool['is_receiving'];

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $wechatMobileTransfer_id,'merchant_id' => $merchant_id, 'channel_id' => 82])->update(['equipment_id' => $phoneId]);
        }

        // 支付宝活动收款
        if (!empty($alipay_activity_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 85, 'receipt_name' => $alipay_activity_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该支付宝活动收款通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id,int_uid')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $alipay_activity_id,'merchant_id' => $merchant_id, 'channel_id' => 85])->value('ip');

            if ( $uid != $activeTime['int_uid'] ){
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '此账号已经其他地方登录！'
                )));
            }


            // 获取钉钉群收款redis 存储值
            $AlipayActivitiesReceivablesRedisData = self::$ReDB->get('AlipayActivitiesReceivables'.$alipay_activity_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($AlipayActivitiesReceivablesRedisData) && self::$ReDB->get('AlipayActivitiesReceivables'.$alipay_activity_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('AlipayActivitiesReceivables'.$alipay_activity_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($alipay_activity_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'expiration_date'=>time() + 300]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '支付宝活动收款设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('AlipayActivitiesReceivables'.$alipay_activity_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $alipay_activity_id,'merchant_id' => $merchant_id, 'channel_id' => 85])->update(['ip'=>$ip,'alipay_user_id' => $alipay_account_user_id,]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time(),'expiration_date'=>time() + 300]);
            }

            //设置缓存
            self::$ReDB->set('AlipayActivitiesReceivables'.$alipay_activity_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $alipay_activity_id,'merchant_id' => $merchant_id, 'channel_id' => 85])->update(['equipment_id' => $phoneId]);
        }

        // 微博红包
        if (!empty($weibo_channel_id)) {
            // 查询
            $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id, 'channel_id' => 86, 'receipt_name' => $weibo_channel_id])->field('id,is_receiving,merchant_id,channel_id,unit_id')->find();

            if (empty($bool)) {
                return Gateway::sendToClient($client_id, json_encode(array(
                    'type' => 'login',
                    'code' => 404,
                    'msg'  => '该微博红包通道不存在'
                )));
            }
            $merchantAccountId = $bool['id'];

            // 活跃时间  小于30m在线  则不能登陆
            $activeTime = model('MerchantsAccountsData')->where(['merchant_account_id' => $bool['id']])->field('active_time,id')->find();
            // 获取通道绑定的ip
            $accountsIp = model('MerchantsAccounts')->where(['receipt_name' => $weibo_channel_id,'merchant_id' => $merchant_id, 'channel_id' => 86])->value('ip');

            // 获取钉钉群收款redis 存储值
            $MicroblogRedRedisData = self::$ReDB->get('MicroblogRed'.$weibo_channel_id);

            // 验证是否已经登陆 、只能一台设备挂这个通道
            if (!empty($MicroblogRedRedisData) && self::$ReDB->get('MicroblogRed'.$weibo_channel_id) == $phoneId) {

                if ( $ip != $accountsIp ){
                    //设置缓存
                    self::$ReDB->set('MicroblogRed'.$weibo_channel_id, $phoneId, 21);

                    // 删除池子
                    self::automaticCloseAccount($weibo_channel_id,$bool['channel_id'],$bool['merchant_id'],$bool['id'],$bool['unit_id']);

                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 5000,
                        'msg'  => 'cdn已换！请重新绑定ip',
                        'ip'=>$ip
                    )));
                }

                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            } else {
                if ($activeTime['active_time'] >= ($nowTime - 30) && $ip != $accountsIp  ) {
                    return Gateway::sendToClient($client_id, json_encode(array(
                        'type' => 'login',
                        'code' => 403,
                        'msg'  => '微博红包设备id更换，设备重新绑定中，请点击关闭按钮，等2分钟后再进行操作。服务端保存的设备ID：'.self::$ReDB->get('MicroblogRed'.$weibo_channel_id).' app上传的ID:'.$phoneId,
                    )));
                }

                // 绑定支付宝用户ID
                model('MerchantsAccounts')->where(['receipt_name' => $weibo_channel_id,'merchant_id' => $merchant_id, 'channel_id' => 86])->update(['ip'=>$ip,'dingdingqun_userid' => $weibo_groupid]);
                // 更新心跳时间
                model('MerchantsAccountsData')->where('id', $activeTime['id'])->update(['active_time' => time(), 'heartbeats_num' => time()]);
            }

            //设置缓存
            self::$ReDB->set('MicroblogRed'.$weibo_channel_id, $phoneId, 21);

            // 更新手机设备的唯一ID
            model('MerchantsAccounts')->where(['receipt_name' => $weibo_channel_id,'merchant_id' => $merchant_id, 'channel_id' => 86])->update(['equipment_id' => $phoneId]);
        }

        // 绑定
        Gateway::bindUid($client_id, $phoneId);

        // 把当前的链接放到一个组里面
        Gateway::joinGroup($client_id, 'AApay:' . $merchant_id);

        $retMsg = '';
        $retCode = 200;

        // 手动启用网关和轮询
        if ($bool['auto_on'] == 0) {
            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => 'login',
                'code' => 204,
                'bank_id' => $bank_id_2,
                'msg'  => '['.$bank_id_2.']: 当前账号处于禁用状态，请联系管理员。'
            )));
        }
        else {
            if ($merchantAccountId) {
                // 自动开启网关
                $recevingRes = self::autoReceiving($merchantAccountId);
                // 网关开启成功
            if ($recevingRes['status'] == 1) {
                $retMsg = $retMsg . "，网关开启";
                $recevingRes = self::training($merchantAccountId);
                if ($recevingRes['code'] == 1) {
                    $retMsg = $retMsg . "，轮询开启";
                }
                else {
                    $retMsg = $retMsg . "，" . $recevingRes['msg'];
                    $retCode = 202;
                }
            }
            else {
                $retMsg = $retMsg . ", " . $recevingRes['msg'];
                $retCode = 201;
                }
            }
            else {
                $retCode = 203;
            }
        }

        return Gateway::sendToClient($client_id, json_encode(array(
            'type'         => 'login',
            'code'         => $retCode,
            'bank_id'       => $bank_id_2,
            'msg'          => '登陆成功' . $retMsg,
            'alipaystatus' => $alipayGatewayStatus,
            'wuchatstatus' => $wechatGatewayStatus,
            'redstatus' => $alipayRedGatewayStatus,
            'recstatus' => $alipayRecGatewayStatus,
            'trastatus' => $alipayTraGatewayStatus,
            'ddstatus'=>$dingdingGatewayStatus,
            'dingdingReceiveRed'=>$dingdingReceiveRed,
            'dingdingMiantatus'=>$dingdingMiantatus,
            'ip'=>$ip,
            'expiration_date'=> time() + 300
        )));

    }

    /**
     * 激活当前账号
     */
    public static function autoReceiving($id) {
        
        // 查询活跃时间
        $data = model('MerchantsAccounts')::with('merchantsAccountsData')->where(['id'=>$id])->find()->toArray();

        //判断是否禁止类型通道
        if(!(model('Channels')->isMerchantChannel($data['channel_id'],$data['merchant_id']))){
            return ['status' => 0, 'msg' => '该通道类型被禁止'];
        }

        // channel signe 处理，暂时不做修改。复制卡号转卡 sign = 0
        $channelInfo = model('Channels')->where([ 'id' => $data['channel_id' ]])->find();
        if($channelInfo['sign'] == 1){
            return self::editReceivingSign($id);
        }
        if($channelInfo['sign'] == 2){
            return self::editReceivingSignCode($id);
        }

        $nowTime = time();
        if ($data['merchants_accounts_data']['active_time'] == 0 || $nowTime - $data['merchants_accounts_data']['active_time'] > 30) {
            return ['status' => -1, 'msg' => '通道在线才能开启网关哦!'];
        }

        // 判断钉钉群收款
        if ( $data['channel_id' ] == 12 && $data['nail_type' ] == 1 ){
            if ( date('Ymd',time()) == $data['merchants_accounts_data']['now_data'] ){
                $num = 30 - $data['merchants_accounts_data']['dingding_number'];
                if ( $num < 1 ){
                    return ['status' => -1, 'msg' => '当天拉取码的次数已经达到上限！请切换其他主通道继续收款'];
                }
            }
        }

        // 拼接数据
        $accountsdata['is_receiving'] = 1;
        $accountsdata['confirm_ip_status'] = 1;

        // // 关闭网关，这里只设定为激活
        // if ($data['is_receiving'] == 1) {
        //     $accountsdata['is_receiving'] = 2;
        //     $accountsdata['last_off_desc'] = 'pc手动关闭';
        //     $accountsdata['confirm_ip_status'] = 0;
        //     // 0 关闭轮训 1 开启
        //     $accountsdata['is_training'] = 0;
        // }

        // 判断是否是子账号开启网关  子账号不加Redis
        if ( $data['parent_id'] > 0 ){
            // 更新
            $updateSonRes = model('MerchantsAccounts')->where(['id' => $id])->update($accountsdata);

            if ( $accountsdata['is_receiving'] == 1 ){

                $accountCallbackIPData['account_id'] = $id;
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'pc';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);

                // 推送白名单ip
                (new Api())->lowerHairGatewayIp($data['equipment_id'],$data['receipt_name'],$data['ip']);
            }

            if ($updateSonRes !== false) {

                return ['status' => 1, 'msg' => '修改成功'];
            }

            return ['status' => 0, 'msg' => '修改失败'];
        }

        $nowTime = date('Y-m-d', time());

        // 查询今日收了多少款
        $nowOrderData = model('OrderDaily')
            ->where(['date' => $nowTime, 'user_type' => 'merchant', 'money_data_id' => $data['id']])
            ->field('total_money')->find();

        // 收款达到上限，关闭
        if (!empty($nowOrderData) && $nowOrderData['total_money'] > $data['max_money']) {
            $accountsdata['is_receiving'] = 2;
            $accountsdata['last_off_desc'] = 'pc检测收款达到上限关闭';
            $sign = 1;
            // 0 关闭轮训 1 开启
            $accountsdata['is_training'] = 0;
        }

        // 判断微聊
        if ($accountsdata['is_receiving'] == 1 && $data['channel_id'] == 18 && $data['nail_type'] == 1 ){
            $time = time() - 30;
            $activeTime = model('MerchantsAccounts')
                ->alias('a')
                ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
                ->where('a.id','eq',$data['micro_chat_id'])
                ->where('d.active_time', '>', $time)
                ->value('d.active_time');
            if ( empty($activeTime) ){
                return ['status' => -1, 'msg' => '当前微聊绑定的副通道不在线！'];
            }
        }

        // 更新
        $updateRes = model('MerchantsAccounts')->where(['id' => $id])->update($accountsdata);

        if ($updateRes !== false) {

            $str = 'on';
            if ($accountsdata['is_receiving'] == 2) {
                // 关闭
                $str = 'off';
                // 更新池子
                (new Account())->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'],$data['id'],'off');
            }

            if( $str == 'on' ){
                $accountCallbackIPData['account_id'] = $id;
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'pc';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);

                // 推送白名单ip
                //(new Api())->lowerHairGatewayIp($data['equipment_id'],$data['receipt_name'],$data['ip']);
            }

            // 更新池子
           // (new Account())->updataMerchantPool($data['merchant_id'], $data['channel_id'],$data['id'],$str);


            // 推送网关状态
            (new Api())->lowerHairGatewayStatus($data['equipment_id'],$accountsdata['is_receiving']);

            if (isset($sign)) {
                return ['status' => -1, 'msg' => '当前通道收款达到上限'];
            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }

    /** 修改轮训状态
     * @author xi 2019/3/22 19:44
     * @Note
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public static function training($id, $type = 'common'){
       
        //查找通道信息
        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id])->find();
        if(!$accountInfo){
            return ['code'=>0,'msg'=>'没有找到通道信息'];
        }

        $is_training = 1; //$accountInfo['is_training'] == 1 ? 0 : 1;

        $msg = '开启轮训成功';

        if($is_training == 1){
            if( !($accountInfo['is_receiving'] == 1) ){
                return ['code'=>0,'msg'=>'请先开启网关'];
            }
        }

        //修改轮训状态
        $res = model('MerchantsAccounts')->where(['id'=>$id])->update(['is_training'=>$is_training]);
        if($res){
            // Log::write("updateMerchantPool...".json_encode($accountInfo), "alert");
	        if($is_training==1){
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'on',$type);
            }else{
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');
            }
        }    
            return ['code'=>1,'msg'=>$msg];
        // }
        return ['code'=>0,'msg'=>'开启轮询失败'];

    }
        /**  修改网关 原生通道版本
     * @author xi 2019/3/26 17:16
     * @Note
     * @param $id
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public static function editReceivingSign($id){

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id])->find();
        if(!$accountInfo){
            return ['code'=>0,'msg'=>'找不到通道信息'];
        }

        if($accountInfo['is_receiving'] == 1){
            $data['is_receiving'] = 2;
            $data['is_training'] = 0;
            $data['last_off_desc'] = 'pc手动关闭';
        }else{
            $data['is_receiving'] = 1;
            $data['last_off_desc'] = 'pc手动打开';
        }

        $updateSonRes = model('MerchantsAccounts')->update( $data,[ 'id' => $id ] );

        if ( $updateSonRes ) {
            if($data['is_receiving'] == 2){
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');

            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }

    /**  修改网关 跑分固码
     * @author xi 2019/3/26 17:16
     * @Note
     * @param $id
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public static function editReceivingSignCode($id){

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id])->find();
        if(!$accountInfo){
            return ['code'=>0,'msg'=>'找不到通道信息'];
        }

        if ( $accountInfo['channel_id']==15 && $accountInfo['shop_assistant_id'] < 1 ){
            return ['status' => -1, 'msg' => '请先绑定店员'];
        }

        if ( $accountInfo['channel_id']==15 && $accountInfo['shop_assistant_type'] == 0  ) {
            return ['status' => -1, 'msg' => '确认微信手动绑定了店员通,如果已绑定！请点击通道的确认绑定关系按钮'];
        }

        // if($accountInfo['is_receiving'] == 1){
        //     $data['is_receiving'] = 2;
        //     $data['is_training'] = 0;
        //     $data['last_off_desc'] = 'pc手动关闭';
        // }else{

            if ( $accountInfo['channel_id']==15 ) {
                $bindId = model('ShopAssistant')->where('id', $accountInfo['shop_assistant_id'])->value('bind_id');

                if ($accountInfo['channel_id'] == 15 && empty($bindId)){
                    return ['status' => -1, 'msg' => '请先绑定店员'];
                }

                // 绑定店员信息
                $clerk = model('ShopAssistant')->where('id', $bindId)->field('active_time,receipt_confirmation,nick')->find();

                // 软件回调
                if($accountInfo['channel_id'] == 15 && $clerk['receipt_confirmation'] == 0 ){
                    // 不在线
                    if ( (time() - $clerk['active_time']) > 30 ){
                        return ['status' => -1, 'msg' => '当前店员:['.$clerk['nick'].']为软件确认回调！并且不在线！请挂通道'];
                    }
                }
            }

            if ( in_array($accountInfo['channel_id'],[15,16,20,25,42,35,36,47,50,55,57,61,62,85])) {

                $wh['account_id'] = $id;
                $wh['is_default'] = 1;
                $wh['switch'] = 1;

                if ( $accountInfo['channel_id'] == 85 ){
                    $wh['is_default'] = 0;
                }

                //判断是否有可用的二位码
                $defaultCode = model('MerchantsAccountsSolidCode')->field('id,qrcode')->where($wh)->find();
                if(!$defaultCode || empty($defaultCode['qrcode'])){
                    return ['status' => 0, 'msg' => '没有上传无固定金额的二维码'];
                }
            }

            $data['is_receiving'] = 1;
            $data['last_off_desc'] = '自动打开';
        // }

        $updateSonRes = model('MerchantsAccounts')->update( $data,[ 'id' => $id ] );

        if ( $updateSonRes ) {

            if($data['is_receiving'] == 2){
                  // 关闭
                    $str = 'off';
                    // 更新池子
                    (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');

            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }

}
