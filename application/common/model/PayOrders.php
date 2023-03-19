<?php
/**
 * @Author: Quincy  2019/1/4 上午10:37
 * @Note: 支付订单类
 */

namespace app\common\model;

use app\common\service\Account;
use app\socket\controller\Api;
use lib\Http;
use app\common\service\OrderDaily as orderDailyService;
use lib\jys\Jys;
use app\gateway\controller\Service;

use think\Log;

class PayOrders extends BaseModel
{

    public function getRecStepStrAttr($value, $data)
    {
        $arr = $this->config['step_status'];
        if (array_key_exists($data['rec_step'], $arr) && $data['channel_id'] == 13) {
            return $arr[$data['rec_step']];
        }
        return $data['rec_step'];
    }

    public function getStatusStrAttr($value, $data)
    {
        $arr = $this->config['order_status'];
        if (array_key_exists($data['status'], $arr)) {
            return $arr[$data['status']];
        }
        return $data['status'];
    }

    public function getPayTimeAttr($value)
    {
        if ($value) {
            return date('Y-m-d H:i:s', $value);
        }
        return '';
    }

    public function getUserRateAttr($value)
    {
        return $value * 100 . '%';
    }

    public function getMerRateAttr($value)
    {
        return $value * 100 . '%';
    }

    public function getAmountAttr($value)
    {
        return number_format($value, 2, '.', '');
    }

    public function getPricingAttr($value)
    {
        return number_format($value, 2, '.', '');
    }

    public function getMoneyAttr($value)
    {
        return number_format($value, 2, '.', '');
    }


    public function getChannelIdStrAttr($value, $data)
    {
        $row = model('Channels')->where(['id' => $data['channel_id']])->field('name')->find();
        return $row['name'];
    }

    public function getMerchantAccountIdStrAttr($value, $data)
    {
        $row = model('MerchantsAccounts')->where(['id' => $data['merchant_account_id']])->field('receipt_name')->find();
        return $row['receipt_name'];
    }

    public function getPayTypeStrAttr($value)
    {
        $arr = $this->config['pay_type'];
        if (array_key_exists($value, $arr)) {
            return $arr[$value];
        }
        return $value;
    }

    public function getCallbackStatusStrAttr($value, $data)
    {
        $arr = $this->config['callback_status'];
        if (array_key_exists($data['callback_status'], $arr)) {
            return $arr[$data['callback_status']];
        }
        return $data['callback_status'];
    }

    public function getStatusColorAttr($value, $data)
    {
        $arr = $this->config['order_status_color'];
        if (array_key_exists($data['status'], $arr)) {
            return $arr[$data['status']];
        }
        return $arr['default'];
    }

    public function getCallbackColorAttr($value, $data)
    {
        $arr = $this->config['callback_status_color'];
        if (array_key_exists($data['callback_status'], $arr)) {
            return $arr[$data['callback_status']];
        }
        return $arr['default'];
    }

    public function getCreationTimeAttr($value, $data)
    {
        return $data['create_time'] ? date('Y-m-d H:i:s', $data['create_time']) : '';
    }

    //系统订单号
    public function scopeNo($query, $orderNo)
    {
        if ($orderNo) {
            $query->where('order_no', '=', $orderNo);
        }
        return $query;
    }

    //商户订单号
    public function scopeOutNo($query, $outTradeNo)
    {
        if ($outTradeNo) {
            $query->where('out_trade_no', '=', $outTradeNo);
        }
        return $query;
    }

    //实付
    public function scopeMoney($query, $money)
    {
        if ($money) {
            $money = number_format($money, 3, '.', '');
            $query->where('money', '=', $money);
        }
        return $query;
    }

    //订单状态
    public function scopeStatus($query, $status)
    {
        if ($status) {
            $query->where('status', '=', $status);
        }
        return $query;
    }

    //订单创建时间
    public function scopeTime($query, $startTime, $endTime)
    {
        if ($startTime && $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $query->where('create_time', '>=', $startTime)->where('create_time', '<', $endTime);
        }
        return $query;
    }
    //订单创建时间
    public function scopePayTime($query, $startTime, $endTime)
    {
        if ($startTime && $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $query->where('pay_time', '>=', $startTime)->where('pay_time', '<', $endTime);
        }
        return $query;
    }
    //订单创建时间
    public function scopeCreateTime($query, $startTime, $endTime)
    {
        if ($startTime && $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $query->where('create_time', '>=', $startTime)->where('pay_time', '<', $endTime);
        }
        return $query;
    }
    //订单创建时间
    public function scopeNotifyTime($query, $startTime, $endTime)
    {
        if ($startTime && $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $query->where('assists.callback_time', '>=', $startTime)->where('pay_time', '<', $endTime);
        }
        return $query;
    }
    //盘口用户user_id
    public function scopeUser($query, $userId)
    {
        if ($userId) {
            $query->where('user_id', '=', $userId);
        }
        return $query;
    }

    //码商用户merchant_id
    public function scopeMerchant($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id', '=', $merchantId);
        }
        return $query;
    }

    //通道支付宝名称merchant_account_id
    public function scopeMerchantAccountId($query, $account_id)
    {
        if ($account_id) {
            $query->where('merchant_account_id', '=', $account_id);
        }
        return $query;
    }

    //码商用户账户merchant_account_id
    public function scopeAccount($query, $accountId)
    {
        if ($accountId) {
            $query->where('merchant_account_id', '=', $accountId);
        }
        return $query;
    }

    public function scopeChannel($query, $channelId)
    {
        if ($channelId) {
            $query->where('channel_id', '=', $channelId);
        }
        return $query;
    }

    public function scopeLikeName($query, $name)
    {
        if ($name) {
            $query->alias('a')
                ->join('ln_users w', 'a.user_id = w.id')
                ->join('ln_merchants c', 'a.merchant_id = c.id')
                ->where('w.name', 'like', "%" . $name . "%")
                ->whereOr('c.name', 'like', "%" . $name . "%");
        }
        return $query;
    }

    public function scopeCallbackStatus($query, $callback_status)
    {
        if ($callback_status) {
            $query->where('callback_status', '=', $callback_status);
        }
        return $query;
    }

    /**
     * @Author Quincy  2019/1/9 上午10:50
     * @Note 一对一 订单对应回调表
     * @return \think\model\relation\HasOne
     */
    public function assists()
    {
        return $this->hasOne('PayOrderAssists', 'order_no', 'order_no');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:50
     * @Note 一对一 订单对应盘口用户表
     * @return \think\model\relation\HasOne
     */
    public function users()
    {
        return $this->hasOne('Users', 'id', 'user_id')->removeOption('soft_delete');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:54
     * @Note    一对一 订单对应码商用户表
     * @return \think\model\relation\HasOne
     */
    public function merchants()
    {
        return $this->hasOne('Merchants', 'id', 'merchant_id')->removeOption('soft_delete');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:54
     * @Note    一对一 订单对应码商收款账户表
     * @return \think\model\relation\HasOne
     */
    public function accounts()
    {
        return $this->hasOne('MerchantsAccounts', 'id', 'merchant_account_id')->removeOption('soft_delete');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:54
     * @Note    一对一 回调
     * @return \think\model\relation\HasOne
     */
    public function callback()
    {
        return $this->hasOne('AppCallbackRecords', 'order_no', 'order_no');
    }
    /**
     * @Author Quincy  2019/1/9 上午10:50
     * @Note 一对一 订单对应手机设备模型
     * @return \think\model\relation\HasOne
     */
    public function mobile()
    {
        return $this->hasOne('MobileModel', 'order_no', 'order_no');
    }


    public function getChannelStats($merchantId, $channelId)
    {
        $whereMerchant = $merchantId ? ['id' => $merchantId] : '';
        $whereChannel = $channelId ? ['id' => $channelId] : '';

        $merchants = model('Merchants')->where($whereMerchant)->field('id,name,phone')->select();
        $channels = model('Channels')->where($whereChannel)->field('id,name')->select();

        $data = [];
        foreach ($merchants as $key => $row) {
            foreach ($channels as $item) {
                $value = [
                    'merchant_id' => $row['id'],
                    'merchant_name' => $row['name'],
                    'merchant_phone' => $row['phone'],
                    'channel_id' => $item['id'],
                    'channel_name' => $item['name'],
                ];
                $data[] = $value;
            }
        }

        if ($data) {
            foreach ($data as $k => $v) {
                $where = [
                    'status' => 4,
                    'channel_id' => $v['channel_id'],
                    'merchant_id' => $v['merchant_id'],
                ];

                $todayMoney = $this->where($where)->whereTime('pay_time', 'between', deal_time(0))->sum('money');
                $data[$k]['today_money'] = number_format($todayMoney, 2, '.', '');

                $data[$k]['today_num'] = $this->where($where)->whereTime('pay_time', 'between', deal_time(0))->count();
                $yesterdayMoney = $this->where($where)->whereTime('pay_time', 'between', deal_time(1))->sum('money');
                $data[$k]['yesterday_money'] = number_format($yesterdayMoney, 2, '.', '');

                $data[$k]['yesterday_num'] = $this->where($where)->whereTime('pay_time', 'between', deal_time(1))->count();
                $weekdayMoney = $this->where($where)->whereTime('pay_time', 'between', deal_time(7))->sum('money');
                $data[$k]['weekday_money'] = number_format($weekdayMoney, 2, '.', '');

                $data[$k]['weekday_num'] = $this->where($where)->whereTime('pay_time', 'between', deal_time(7))->count();
                $moneyMoney = $this->where($where)->whereTime('pay_time', 'between', deal_time(30))->sum('money');
                $data[$k]['month_money'] = number_format($moneyMoney, 2, '.', '');

                $data[$k]['month_num'] = $this->where($where)->whereTime('pay_time', 'between', deal_time(30))->count();
            }
        }

        return $data;
    }

    /**
     *
     * 订单交易查询 今日 昨天 一周
     *
     * @param $userId       盘口用户ID
     * @param $merchantId   码商ID
     * @param $channelId    渠道ID
     * @param $map          筛选条件 （一周用到）
     * @return mixed
     * @throws \think\Exception
     */
    public function getPlatMoney($userId, $merchantId, $channelId, $map = [])
    {
        $where['status'] = 4;

        $todayTime = deal_time(0); // 今日时间范围
        $yesterdayTime = deal_time(1); // 昨日时间范围
        $weekTime = deal_time(6); // 一周时间范围
        // 筛选时间
        $filtTime = [];
        if (isset($map['create_time'])) {
            $filtTime = $map['create_time'][1];
        }

        if ($merchantId) {
            $where['merchant_id'] = $merchantId;
        }
        if ($userId) {
            $where['user_id'] = $userId;
        }
        if ($channelId) {
            $where['channel_id'] = $channelId;
        }

        $where = array_merge($where, $map);

        // 今天
        $todayAmount = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('amount');   // 应付
        $data['today_amount'] = number_format($todayAmount, 2, '.', '');
        $todayMoney = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('money');     // 实付
        $data['today_money'] = number_format($todayMoney, 2, '.', '');
        $todayFees = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('fees');       // 盘口手续费
        $data['today_fees'] = number_format($todayFees, 2, '.', '');
        $data['today_num'] = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->count();  // 订单数
        $todayPlatformGain = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('platform_gain');   // 平台盈利
        $data['today_platform_gain'] = number_format($todayPlatformGain, 2, '.', '');
        $todayMerchantGain = $this->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('merchant_gain');   // 码商盈利
        $data['today_merchant_gain'] = (($data['today_money'] * 100) - (number_format($todayMerchantGain, 2, '.', '') * 100)) / 100;

        // 昨天
        $yesterdayAmount = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('amount');   // 应付
        $data['yesterday_amount'] = number_format($yesterdayAmount, 2, '.', '');
        $yesterdayMoney = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('money');    // 实付
        $data['yesterday_money'] = number_format($yesterdayMoney, 2, '.', '');
        $yesterdayFees = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('fees');    // 盘口手续费
        $data['yesterday_fees'] = number_format($yesterdayFees, 2, '.', '');
        $data['yesterday_num'] = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->count();   // 订单数
        $yesterdayPlatformGain = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('platform_gain');   // 平台盈利
        $data['yesterday_platform_gain'] = number_format($yesterdayPlatformGain, 2, '.', '');
        $yesterdayMerchantGain = $this->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('merchant_gain');   // 码商盈利
        $data['yesterday_merchant_gain'] = (($data['yesterday_money'] * 100) - (number_format($yesterdayMerchantGain, 2, '.', '') * 100)) / 100;

        // 一周
        $moneyAmount = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('amount');   // 应付
        $data['all_amount'] = number_format($moneyAmount, 2, '.', '');
        $moneyMoney = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('money');     // 实付
        $data['all_money'] = number_format($moneyMoney, 2, '.', '');
        $moneyFees = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('fees');      // 盘口手续费
        $data['all_fees'] = number_format($moneyFees, 2, '.', '');
        $data['all_num'] = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->count();   // 订单数
        $allPlatformGain = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('platform_gain');   // 平台盈利
        $data['all_platform_gain'] = number_format($allPlatformGain, 2, '.', '');
        $allMerchantGain = $this->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('merchant_gain');   // 码商盈利
        $data['all_merchant_gain'] = (($data['all_money'] * 100) - (number_format($allMerchantGain, 2, '.', '') * 100)) / 100;

        // 筛选
        if ($filtTime) {
            $moneyAmount = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->sum('amount');   // 应付
            $data['filt_amount'] = number_format($moneyAmount, 2, '.', '');
            $moneyMoney = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->sum('money');     // 实付
            $data['filt_money'] = number_format($moneyMoney, 2, '.', '');
            $moneyFees = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->sum('fees');      // 盘口手续费
            $data['filt_fees'] = number_format($moneyFees, 2, '.', '');
            $data['filt_num'] = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->count();   // 订单数
            $allPlatformGain = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->sum('platform_gain');   // 平台盈利
            $data['filt_platform_gain'] = number_format($allPlatformGain, 2, '.', '');
            $allMerchantGain = $this->where($where)->whereTime('pay_time', 'between', $filtTime)->sum('merchant_gain');   // 码商盈利
            $data['filt_merchant_gain'] = (($data['filt_money'] * 100) - (number_format($allMerchantGain, 2, '.', '') * 100)) / 100;
        }
        else {
            $moneyAmount = $this->where($where)->sum('amount');   // 应付
            $data['filt_amount'] = number_format($moneyAmount, 2, '.', '');
            $moneyMoney = $this->where($where)->sum('money');     // 实付
            $data['filt_money'] = number_format($moneyMoney, 2, '.', '');
            $moneyFees = $this->where($where)->sum('fees');      // 盘口手续费
            $data['filt_fees'] = number_format($moneyFees, 2, '.', '');
            $data['filt_num'] = $this->where($where)->count();   // 订单数
            $allPlatformGain = $this->where($where)->sum('platform_gain');   // 平台盈利
            $data['filt_platform_gain'] = number_format($allPlatformGain, 2, '.', '');
            $allMerchantGain = $this->where($where)->sum('merchant_gain');   // 码商盈利
            $data['filt_merchant_gain'] = (($data['filt_money'] * 100) - (number_format($allMerchantGain, 2, '.', '') * 100)) / 100;    
        }        
        return $data;
    }


    /**
     * @author Mr.zhou  2019/1/8 17:18
     * @Note  获取七天（微信、支付宝）的成功统计 (统计amount这个字段)
     */
    public function senveData()
    {
        // 今天时间
        $nowTime = strtotime(date("Y-m-d", time()) . ' 00:00:00');
        $strTime = '86400';

        $oneTime = $nowTime - ($strTime * 1);
        $twoTime = $nowTime - ($strTime * 2);
        $threeTime = $nowTime - ($strTime * 3);
        $fourTime = $nowTime - ($strTime * 4);
        $fiveTime = $nowTime - ($strTime * 5);
        $sixTime = $nowTime - ($strTime * 6);
        $senveTime = $nowTime - ($strTime * 7);

        // 微信
        $wechat['one'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $oneTime)->sum('money');
        $wechat['two'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $twoTime)->sum('money');
        $wechat['three'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $threeTime)->sum('money');
        $wechat['four'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $fourTime)->sum('money');
        $wechat['five'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $fiveTime)->sum('money');
        $wechat['six'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $sixTime)->sum('money');
        $wechat['senve'] = $this->where(['status' => 4, 'pay_type' => 2])->where('pay_time', '>', $senveTime)->sum('money');

        // 支付宝
        $alipay['one'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $oneTime)->sum('money');
        $alipay['two'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $twoTime)->sum('money');
        $alipay['three'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $threeTime)->sum('money');
        $alipay['four'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $fourTime)->sum('money');
        $alipay['five'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $fiveTime)->sum('money');
        $alipay['six'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $sixTime)->sum('money');
        $alipay['senve'] = $this->where(['status' => 4, 'pay_type' => 1])->where('pay_time', '>', $senveTime)->sum('money');

        return [
            'wechat' => $wechat,
            'alipay' => $alipay,
        ];
    }

    /**
     * @author Mr.zhou  2019/1/9 10:02
     * @Note  订单渠道百分比（废弃）
     */
    public function orderChannelProportion()
    {
        $channelsData = model('Channels')->field('id, name')->select();

        $data['all']['allCount'] = $this->where(['status' => 4])->count('id');
        foreach ($channelsData as $k => $v) {
            $data['find'][$v['id']]['count'] = $this->where(['status' => 4, 'channel_id' => $v['id']])->count('id');
            $data['find'][$v['id']]['name'] = $v['name'];
        }
        return $data;
    }

    /**
     * @author Mr.zhou  2019/1/5 18:41
     * @Note  收款账号的成功率
     */
    /**
     * @param $arr  条件数组 只有id 跟码商id
     * @return mixed  array  返回数组
     * @throws \think\Exception
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author Mr.zhou  2019/1/9 15:12
     * @Note  收款账号的成功率
     */
    public function accountSuccessRate($arr)
    {

        $user = model('MerchantsAccounts')->where($arr)->find();

        $data['username'] = $user['receipt_name'];

        $nowTime = time();

        // 5分钟内
        $fiveTime = $nowTime - 300;
        $fiveWhere = "merchant_account_id = " . $arr['id'] . " and create_time > " . $fiveTime . " and create_time < " . $nowTime . ' and order_status=2';

        // 总订单
        $data['fiveOrderAllNumber'] = $this->where($fiveWhere)->count('id');
        // 成功订单
        $data['fiveOrderSuccessNumber'] = $this->where($fiveWhere)->where(['status' => 4])->count();
        // 失败订单
        $data['fiveOrderfailNumber'] = $this->where($fiveWhere)->where('status', 'in', [2, 3])->count();
        // 支付中订单
        $data['fiveOrderNowNumber'] = $this->where($fiveWhere)->where(['status' => 1])->count();
        // 成功率
        if ($data['fiveOrderAllNumber'] == 0) {
            $data['fiveRate'] = 0;
        } else {
            $data['fiveRate'] = ($data['fiveOrderSuccessNumber'] / $data['fiveOrderAllNumber']) * 100;
        }

        // 10分钟内
        $tenTime = $nowTime - 600;
        $tenWhere = "merchant_account_id = " . $arr['id'] . " and create_time > " . $tenTime . " and create_time < " . $nowTime;

        // 总订单
        $data['tenOrderAllNumber'] = $this->where($tenWhere)->count();
        // 成功订单
        $data['tenOrderSuccessNumber'] = $this->where($tenWhere)->where(['status' => 4])->count();
        // 失败订单
        $data['tenOrderfailNumber'] = $this->where($tenWhere)->where('status', 'in', [2, 3])->count();
        // 支付中订单
        $data['tenOrderNowNumber'] = $this->where($tenWhere)->where(['status' => 1])->count();
        // 成功率
        if ($data['tenOrderAllNumber'] == 0) {
            $data['tenRate'] = 0;
        } else {
            $data['tenRate'] = ($data['tenOrderSuccessNumber'] / $data['tenOrderAllNumber']) * 100;
        }

        // 15分钟内
        $fifteenTime = $nowTime - 900;
        $fifteenWhere = "merchant_account_id = " . $arr['id'] . " and create_time > " . $fifteenTime . " and create_time < " . $nowTime;

        // 总订单
        $data['fifteenOrderAllNumber'] = $this->where($fifteenWhere)->count();
        // 成功订单
        $data['fifteenOrderSuccessNumber'] = $this->where($fifteenWhere)->where(['status' => 4])->count();
        // 失败订单
        $data['fifteenOrderfailNumber'] = $this->where($fifteenWhere)->where('status', 'in', [2, 3])->count();
        // 支付中订单
        $data['fifteenOrderNowNumber'] = $this->where($fifteenWhere)->where(['status' => 1])->count();
        // 成功率
        if ($data['fifteenOrderSuccessNumber'] == 0) {
            $data['fifteenRate'] = 0;
        } else {
            $data['fifteenRate'] = ($data['fifteenOrderSuccessNumber'] / $data['fifteenOrderAllNumber']) * 100;
        }

        // 总计
        $todayTime = deal_time(0);
        $yesterdayTime = deal_time(1);

        $theWhere = "merchant_account_id = " . $arr['id'];

        // 今日收款
        $data['totalMoney'] = $this->where($theWhere)->where(['status' => 4])->whereTime("pay_time", $todayTime)->sum("money");
        // 今日订单
        $data['totalOrder'] = $this->where($theWhere)->where(['status' => 4])->whereTime("pay_time", $todayTime)->count();

        // 昨日收款
        $data['yesterdayMoney'] = $this->where($theWhere)->where(['status' => 4])->whereTime("pay_time", $yesterdayTime)->sum("money");
        // 昨日订单
        $data['yesterdayOrder'] = $this->where($theWhere)->where(['status' => 4])->whereTime("pay_time", $yesterdayTime)->count();
        
        // 总收款
        $data['totalMoney'] = $this->where($theWhere)->where(['status' => 4])->sum("money");
        // 总订单
        $data['totalOrder'] = $this->where($theWhere)->where(['status' => 4])->count();
        
        return $data;
    }

    /**
     * 手动补单     AA支付 <8588***87906@qq.com>
     * 1更改码商和盘口用户余额并写入记录 2修改订单状态 3通知回调
     * @param $order array          订单数据集
     * @param $source string        回调来源， system 系统回调， merchant 码商回调， admin 平台回调
     * @param $descript string      说明
     * @return array
     */
    public function suppleOrder($order, $source = 'system', $descript = '')
    {

        try {
            $usersBalanceMdl = model('UsersBalance');
            $recordsMdl = model('UserBalancesRecords');

            $memberBalanceMdl = model('MerchantsBalance');
            $memberBalanceRecMdl = model('MerchantsBalanceRecords');

            // 如果补单填入的金额和订单应付或者实付金额不同，订单将以此填写金额结算
            if ($order['suppleMoney'] > 0 && $order['suppleMoney'] != $order['amount'] && $order['suppleMoney'] != $order['money']) {

                $profit = model('Order', 'service')->comeputeMoney((float)$order['mer_rate']/100, (float)$order['user_rate']/100, $order['suppleMoney'], $order);
                $order['merchant_gain'] = $profit['mer_reduce'];
                $order['fees'] = $profit['user_fees'];
                $order['platform_gain'] = $profit['plat_get'];
                $order['amount'] = $order['suppleMoney'];
                $descript = $descript . '_修改补单金额：' . $order['suppleMoney'];

            } else {
                $order['suppleMoney'] = 0; // 没有重新统计就把补单值重置成0
            }

            $this->startTrans();

            // 补单不接算，有 redis 自动结算
            if ($order['order_status'] == 2) {

//                $memberBalance = $memberBalanceMdl->where(['merchant_id' => $order['merchant_id']])->find();
//
//                // 验证码商余额
////                if ($memberBalance['balance'] < abs($order['merchant_gain'])) {
////                    exception('码商余额不足');
////                }
//
//                //1. 给用户加钱
//                $userFees = $order['fees'];
//                $userMoney = ($order['amount'] * 1000 - $userFees * 1000) / 1000;
//
//                //用户余额表
//                $userBalance = $usersBalanceMdl->where(['user_id' => $order['user_id']])->find();
//                if ($userBalance) {
//                    $before = $userBalance['balance'];
//                    $beforeAll = $userBalance['money'];
//                    $after = (1000 * $before + $userMoney * 1000) / 1000;
//                    $afterAll = (1000 * $beforeAll + $userMoney * 1000) / 1000;
//
//                    $userRes = $usersBalanceMdl->where(['user_id' => $order['user_id']])->inc('balance',(float)$userMoney)->inc('money',(float)$userMoney)->update();
//                    if ($userRes === false) {
//                        $this->rollback();
//                        exception('更新用户余额表失败');
//                    }
//                } else {
//                    $before = 0;
//                    $after = $userMoney;
//                    $userRes = $usersBalanceMdl->insert(['user_id' => $order['user_id'], 'balance' => $userMoney, 'money' => $userMoney]);
//                    if (!$userRes) {
//                        $this->rollback();
//                        exception('插入用户余额表失败');
//                    }
//
//                }
//                //用户余额记录表
//                $addData = [
//                    'type' => '1', // 类型 1充值 2扣除
//                    'scene' => 2, // 场景 1交易订单 2管理员操作 3提现
//                    'user_id' => $order['user_id'],
//                    'before_money' => $before,
//                    'money' => $userMoney,
//                    'after_money' => $after,
//                    'source_table' => 'pay_orders',
//                    'data_id' => $order['id'],
//                    'descript' => $source . $descript,
//                    'create_time' => time()
//                ];
//                $isUserRc = $recordsMdl->where(['user_id' => $order['user_id'], 'type' => '1', 'scene' => 2, 'data_id' => $order['id']])->count();
//                if ($isUserRc) {
//                    $this->rollback();
//                    exception('盘口用户记录表有重复，请检查');
//                }
//                $userRecRes = $recordsMdl->addData($addData);
//                if (!$userRecRes) {
//                    $this->rollback();
//                    exception('插入用户记录失败');
//                }
//
//                /*
//                //2. 给码商减钱   码商余额允许是负数
//                // 判断是否子商户
//                $parentId = model('Users')->where('id',$order['user_id'])->value('agent_id');
//                if ($parentId) {
//                    $res = $this->sonUsers($order, $descript); // 子商户订单
//                    if ($res['code'] != 1) {
//                        $this->rollback(); // 回滚事务
//                        return $res;
//                    }
//                }*/
//
//                $before = $memberBalance['balance']; // 变动前余额
//                $after = $before - $order['merchant_gain']; // 变动后金额
//                $mUpdateData = [
//                    'use_money' => $before + $order['merchant_gain'],
//                    'balance' => $after
//                ];
//
//
//                $userRes = $memberBalanceMdl->where(['merchant_id' => $order['merchant_id']])->dec('balance',(float)$order['merchant_gain'])->inc('use_money',(float)$order['merchant_gain'])->update();
//                if ($userRes === false) {
//                    $this->rollback(); // 回滚事务
//                    exception('更新用户余额表失败');
//                }
//
//
//                //-------码商上级代理结算---------
//                $mtid = model('Merchants')->where('id', $order['merchant_id'])->value('tid');
//                if ($mtid > 0) {
//                    //$this->rollback();
//                    $this->orderBalanceMerchantTid($order, $mtid);
//                }
//
//                //码商余额记录表
//                $addData = [
//                    'type' => '2', // 类型 1充值 2扣除
//                    'scene' => 2,   // 场景 1交易订单 2管理员操作 3提现
//                    'merchant_id' => $order['merchant_id'],
//                    'before_money' => $before,
//                    //'money'         => $userMoney,
//                    'money' => $order['merchant_gain'],
//                    'after_money' => $after,
//                    'source_table' => 'pay_orders',
//                    'data_id' => $order['id'],
//                    'descript' => $source . $descript. '[' . $order['order_no'] . ']',
//                    'create_time' => time()
//                ];
//                $isMerRc = $memberBalanceRecMdl->where(['merchant_id' => $order['merchant_id'], 'scene' => 2, 'data_id' => $order['id']])->count();
//                if ($isMerRc) {
//                    $this->rollback(); // 回滚事务
//                    exception('码商记录表有重复，请检查');
//                }
//                // 录入码商记录
//                $merRecRes = $memberBalanceRecMdl->addData($addData);
//
//                if (!$merRecRes) {
//                    $this->rollback(); // 回滚事务
//                    exception('码商流水录入失败');
//                }
            }

            $updateOrder = [
                'status' => '4',
//                'is_balance' => 1,
                'callback_ip' => $_SERVER['REMOTE_ADDR'],
                'merchant_gain' => $order['merchant_gain'], // 如果补单，可能重新计算了
                'fees' => $order['fees'], // 如果补单，可能重新计算了
                'platform_gain' => $order['platform_gain'], // 如果补单，可能重新计算了
                'money' => $order['suppleMoney'] > 0 ? $order['suppleMoney'] : $order['money'],
                'fees'  => $order['fees']
            ];
            if ($order['status'] != '4') {
                $updateOrder['pay_time'] = time();
            }

            $orderRes = $this->where(['id' => $order['id']])->update($updateOrder);
            if ($orderRes === false) {
                $this->rollback(); // 回滚事务
                exception('更新订单表失败');
            }
            Log::write("写入callback_content：".$descript, "alert");
            $assistRes = model('PayOrderAssists')
                ->where(['order_no' => $order['order_no']])
                ->update([
                    'callback_content' => 'Waiting',
                    'callback_source' => $source,
                    'callback_time' => time(),
                    'repair_type' => 1,
                    'supple_money' => $order['suppleMoney'],
//                    'feedback' => $descript. '[' . $order['order_no'] . ']'
                ]);
            if ($assistRes === false) {
                $this->rollback(); // 回滚事务
                exception('更新订单附件表失败');
            }

            $this->commit(); // 提交事务
//
//            orderDailyService::optDaily($order['order_no']); // 增加订单统计
//
//            // 下发码商额度
//            self::merchantsMoney($order['merchant_id']);
//            // 下发通道信息
//            self::accountOrderData($order['merchant_account_id']);

            //码商池回收码商余额
//            $Account = new Account();
//            $res = $Account->orderAmount($order['id'], 'Reduce');
//            if ($res === false) {
//                //已过期的订单需要重新扣除码商虚拟余额
//                $AccountS = new Account();
//                $AccountS->updataMerchantBalancePool($order['unit_id'], $order['merchant_id'], $order['merchant_gain'], 'reduce');
//            }

//            return (new Service())->callBackOne($order['order_no'], $source);
//            $this->suppleOrderCallBack($order['id']); // 通知回调
//
//            //码商余额低于最小值，自动关闭通道
//            $memberBalanceMdl->minBalance($order['merchant_id']);

            return ['code' => 1, 'msg' => '补单成功'];
        } catch (\Exception $e) {
            $this->rollback();
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

    }

    // 根据条件查询 今天 昨天 全部的订单信息
    public function orderData($where = array())
    {
        $nowTime = strtotime(date("Y-m-d", time()) . ' 00:00:00');
        $zrTime = strtotime(date("Y-m-d", $nowTime - 86400) . ' 00:00:00'); //昨日的时间
        $where['callback_status'] = 2;

        // 今天收款信息
        $nowOrder = $this->where('create_time', '>', $nowTime)
            ->where($where)
            ->field('sum(money) as money,sum(fees) as fees,count(id) as menber')
            ->find();

        // 昨天收款信息
        $zrOrder = $this->where('create_time', '>', $zrTime)
            ->where('create_time', '<', $nowTime)
            ->where($where)
            ->field('sum(money) as money,sum(fees) as fees,count(id) as menber')
            ->find();

        // 全部收款信息
        $allOrder = $this->where($where)
            ->field('sum(money) as money,sum(fees) as fees,count(id) as menber')
            ->find();

        $data['nowOrder'] = $nowOrder;
        $data['zrOrder'] = $zrOrder;
        $data['allOrder'] = $allOrder;

        return $data;
    }


    /**
     * 返回所有订单的成功数、失败数、成功率
     * @param array $where 查询条件数组
     * @param str $orwhere 查询条件字符串
     * @return array
     * @throws \think\Exception
     * @author LvGang 2019/2/15 0015 18:33 AA支付 <858887906@qq.com>
     */
    public function getOrderSuccessRate($where = array(), $orwhere = '1=1', $unitId = false)
    {

        $data = [];
        // 成功订单
        $data['successOrder'] = $this->UnitId($unitId)->where($where)->where($orwhere)->where(['status' => 4])->count();
        //p($data);
        // 失败订单
        $data['failOrder'] = $this->UnitId($unitId)->where($where)->where($orwhere)->where('status', 'neq', 4)->count();

        if (empty($data['successOrder']) && empty($data['failOrder'])) {
            $data['successRate'] = '0.00';
            return $data;
        }
        // 成功率
        $data['successRate'] = round($data['successOrder'] / ($data['successOrder'] + $data['failOrder']) * 100, 2);

        return $data;
    }


    /**
     * @param $orderId      订单id
     * @param $descript     记录说明
     * @return array|int
     * @throws \think\exception\PDOException
     * @author xi 2019/2/18 12:51
     * @Note    支付订单 码商，盘口结算，并修改今日统计记录
     */
    public function orderBalance($orderId)
    {

        try {
            //开启事务
            $this->startTrans(); // 开启事务

            $order = $this->with('assists')->where([
                'id' => $orderId,
                'callback_status' => 2,
                'is_balance' => 0,
                'order_status' => 2,
                'pay_time' => ['>', time() - 24 * 60 * 60],
            ])->find();
            Log::write("orderBalance debug ： 1", "alert");
            if (empty($order)) {

                //删除队列信息
                (new Account())->payOrderIsBalance($orderId, 'del');
                $this->rollback();
                return ['code' => 0, 'msg' => '找不到订单'];
            }


            if ($order['assists']['balance_count'] >= 3) {
                //删除队列信息
                (new Account())->payOrderIsBalance($orderId, 'del');
                $this->rollback();
                return ['code' => 0, 'msg' => '结算超过三次'];
            }


            //记录结算次数
            model('PayOrderAssists')->where(['order_no' => $order['order_no']])->setInc('balance_count');

            $day = date('Ymd', time());
            $yday = date('Ymd', time() - 24 * 60 * 60);

            //获取码商用户余额信息
            $merchantInfo = model('MerchantsBalance')->where(['merchant_id' => $order['merchant_id']])->find();

            //获取盘口用户余额信息
            $userInfo = model('UsersBalance')->where(['user_id' => $order['user_id']])->find();

            //if( floatval($merchantInfo['balance']*1000) < floatval(abs($order['merchant_gain']*1000)) ){
            //return ['code'=>0,'msg'=>'merchantBalance->商户余额扣除失败，余额不足'];
            // }

            if (empty($merchantInfo)) {
                //删除队列信息
                (new Account())->payOrderIsBalance($orderId, 'del');
                $this->rollback();
                return ['code' => 0, 'msg' => 'maerchant->找不到用户信息'];
            }

            if (empty($userInfo)) {
                //删除队列信息
                (new Account())->payOrderIsBalance($orderId, 'del');
                $this->rollback();
                return ['code' => 0, 'msg' => 'user->找不到用户信息'];
            }

            //-------码商结算---------------------
            $merchantUpdateDate = [
                'balance' => floatval($merchantInfo['balance']) - floatval(abs($order['merchant_gain'])),
                'use_money' => floatval($merchantInfo['use_money']) + floatval(abs($order['merchant_gain'])),
            ];

            //修改商户余额
            $res = model('MerchantsBalance')->where(['merchant_id' => $order['merchant_id']])->dec('balance',floatval(abs($order['merchant_gain'])))->inc('use_money',floatval(abs($order['merchant_gain'])))->update();
            if ($order['merchant_gain'] == 0) $res = 1;
            //扣除成功
            if ($res) {

                // 判断是否子商户
                $parentId = model('Users')->where('id', $order['user_id'])->value('agent_id');

                $title = '订单（' . $order['order_no'] . '）回调成功，扣除余额';

                /*
                if ( $parentId ){
                    // 判断是否子商户
                    $name = model('Users')->where('id',$order['user_id'])->value('name');
                    $title = '子商户['.$name.']订单（'.$order['order_no'].'）回调成功，扣除余额';
                    $descript = '子商户['.$name.']订单（'.$order['order_no'].'）回调成功，增加可提现金额';

                    $res = $this->sonUsers($order, $descript); // 子商户订单
                    if ($res['code'] != 1) {
                        $this->rollback(); // 回滚事务
                        return $res;
                    }
                }*/

                //插入码商余额记录
                $balances_records = [
                    'type' => 2, // 类型 1充值 2扣除
                    'scene' => 1,
                    'merchant_id' => $order['merchant_id'],
                    'money' => $order['merchant_gain'],//变动金额
                    'before_money' => $merchantInfo['balance'],
                    'after_money' => floatval($merchantInfo['balance']) - floatval(abs($order['merchant_gain'])),
                    'source_table' => 'pay_orders',
                    'data_id' => $order['id'],
                    'descript' => $title,
                    'create_time' => time()
                ];
                //插入一条 ercord
                $res = model('MerchantsBalanceRecords')->addData($balances_records);
                if (!$res) {
                    $this->rollback();
                    return ['code' => 0, 'msg' => 'merchant->余额记录更新失败'];
                }
                Log::write("orderBalance debug ： 2", "alert");
                
                //-------码商上级代理结算---------
                $mtid = model('Merchants')->where('id', $order['merchant_id'])->value('tid');
                if ($mtid > 0) {
                    //$this->rollback();
                    $this->orderBalanceMerchantTid($order, $mtid);
                }
                Log::write("orderBalance debug ： 2.1", "alert");

            } else {

                $this->rollback(); // 回滚事务
                return ['code' => 0, 'msg' => 'merchant->余额修改失败'];
            }

            //-------码商结算---------------------

            //-------盘口结算---------------------

            $u_money = floatval(abs($order['amount'])) - floatval(abs($order['fees']));
            Log::write("orderBalance debug ： 2.1.2 ". json_encode($order), "alert");
            Log::write("orderBalance debug ： 2.1.2 ". floatval(abs($order['amount'])) .', '. floatval(abs($order['fees'])) . ', ' . $u_money, "alert");
            
            
            $updata = [
                'balance' => floatval($userInfo['balance']) + $u_money,//余额
                'money' => floatval($userInfo['balance']) + $u_money,//总金额
            ];
            Log::write("orderBalance debug ： 2.2 ". json_encode($updata), "alert");
            // 修改账户信息
            $res = UsersBalance::where(['user_id' => $order['user_id']])->inc('balance',$u_money)->inc('money',$u_money)->update();
            Log::write("orderBalance debug ： 2.3 ". $u_money, "alert");
            
            if ($u_money == 0) $res = 1;
            if ($res) {

                //写入金额流水
                $balances_records = [
                    'user_id' => $userInfo['user_id'],
                    'scene' => 1,
                    'type' => 1,//增加
                    'money' => $u_money,//变动金额
                    'before_money' => floatval($userInfo['balance']),//变动前金额
                    'after_money' => floatval($userInfo['balance']) + $u_money,//变动后金额
                    'source_table' => 'pay_orders',
                    'data_id' => $order['id'],
                    'descript' => '订单（' . $order['order_no'] . '）回调成功，增加余额',
                    'create_time' => time()
                ];

                $res = model('UserBalancesRecords')->addData($balances_records);
                if (!$res) {
                    $this->rollback();
                    return ['code' => 0, 'msg' => 'user->余额记录修改失败'];
                }
                Log::write("orderBalance debug ： 3", "alert");
                
                //-------商户上级代理结算---------
                /*
                $utid = model('Users')->where('id',$order['user_id'])->value('tid');
                if($utid>0) {
                    //$this->rollback();
                    $this->orderBalanceUserTid($order, $utid);
                }*/

            } else {

                $this->rollback();
                return ['code' => 0, 'msg' => 'user->余额修改失败'];
            }

            //-------盘口结算---------------------
            Log::write("orderBalance debug ： 4", "alert");
            

            //p('success');
            $this->commit(); // 提交事务

            //删除队列信息
            (new Account())->payOrderIsBalance($orderId, 'del');
            Log::write("orderBalance debug ： 5", "alert");
            //码商池回收码商余额
            $Account = new Account();
            $res = $Account->orderAmount($orderId, 'Reduce');
            Log::write("orderBalance debug ： 6", "alert");
            // 下发码商额度
            self::merchantsMoney($order['merchant_id']);
            Log::write("orderBalance debug ： 7", "alert");
            // 下发通道信息
            self::accountOrderData($order['merchant_account_id']);
            Log::write("orderBalance debug ： 8", "alert");
            return ['code' => 1, 'msg' => 'success'];

        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

        return ['code' => 0, 'msg' => '结算失败'];

    }

    /**
     * 下发码商的额度
     * AA支付 <85888**7906@qq.com>
     * @param $merchantId
     */
    public static function merchantsMoney($merchantId)
    {
        // 下发到APP客户端
        $lowerHairStatus = new Api();

        // 查询码商户余额
        $merchantData = model('MerchantsBalance')
            ->where(['merchant_id' => $merchantId])
            ->field('balance')
            ->find();

        // 下发码商余额
        $lowerHairStatus->lowerHairMerchantsMoney($merchantId, $merchantData['balance']);
    }

    /**
     * 下发通道的信息
     * AA支付 <8588879··06@qq.com>
     * @param $accountId    账号id
     */
    public static function accountOrderData($accountId)
    {
        // 下发到APP客户端
        $lowerHairStatus = new Api();

        $accountName = model('MerchantsAccounts')
            ->where(['id' => $accountId])
            ->field('channel_id,receipt_name,max_money')
            ->find();

        if (!empty($accountName)) {
            // 获取通道的类型
            $payType = get_channels_type($accountName['channel_id']);

            $nowData = date("Y-m-d", time());

            $accountData = model('OrderDaily')
                ->where(['money_data_id' => $accountId, 'user_type' => 'merchant', 'date' => $nowData])
                ->field('total_money,total_count')
                ->find();

            // 下发通道信息
            $lowerHairStatus->lowerHairAccountOrderData($accountName['receipt_name'], $payType, (int)$accountData['total_money'], $accountData['total_count'], $accountName['max_money']);
        }

    }

    /**
     * 补单通知回调
     * @param string $orderId
     * @author LvGang 2019/3/2 0002 17:17 AA支付 <858887906@qq.com>
     */
    public function suppleOrderCallBack($orderId = '')
    {
        //查找已支付订单
        $order = PayOrders::with(['assists', 'users'])
            ->where(['id' => $orderId])
            ->find()->toArray();

        if (empty($order)) {
            return ['code' => 0, 'msg' => '找到不到订单信息'];
        }

        //开始回调-----------
        //组装回调信息
        $signData['callbacks'] = 'CODE_SUCCESS';
        $signData['appid'] = $order['users']['mch_id'];
        $signData['pay_type'] = payTypeV1_1()[$order['pay_type']];
        $signData['success_url'] = $order['success_url'];
        $signData['error_url'] = $order['error_url'];
        $signData['out_trade_no'] = $order['out_trade_no'];
        $signData['amount'] = $order['amount'];

        //版本兼容
        if (!($order['version'] == 'v1.0')) {
            //v1.0.1 回调新增字段
            $signData['amount_true'] = $order['assists']['supple_money'] > 0 ? $order['assists']['supple_money'] : $order['money'];//实付金额
            $signData['out_uid'] = $order['out_uid'];//用户网站的请求支付用户信息，可以是帐号也可以是数据库的ID
        }

        //生成签名
        $signData['sign'] = model('Sign', 'service')->getSign($order['users']['mch_key'], $signData);

        model('PayOrderAssists')->where(['order_no' => $order['order_no']])->update(['remark' => json_encode($signData)]); // 记录请求回调地址的参数

        //请求回调
        $resCurl = Http::sendRequest($order['assists']['callback_url'], $signData);

        //直接补发三次通知
        if (!$resCurl['ret'] || strtolower($resCurl['msg']) != 'success') {
            //没有返回success，添加到强制回调队列
            (new Account())->makeUpOrderCallback($orderId, 'Add');
        }

        //$res = (new Account())->payOrderIsBalance($order['id'],'add');

        // 如果是淘宝代付，则请求代付修改订单状态接口
        if ($order['channel_id'] == 58) {
            $req['order_id'] = $order['three_order_id'];
            $req['qrcode_id'] = $order['three_qrcode_id'];
            $req['status'] = 4;
            $req['time'] = time();

            $req['sign'] = (new Jys())->taobaoSign($req);

            $url = config('base.AAtaobao') . "/api/tao/edit_status";
            Http::post($url, $req);
        }

    }


    /** 计算码商上级代理盈利
     * @param $order
     * @param $mtid
     * @return bool
     * @author xi 2019/3/4 19:37
     * @Note
     */
    public function orderBalanceMerchantTid($order, $mtid)
    {
        //查找该码商跟代理的费率

        //代理费率
        $tidRate = model('Rates')->where(['type' => 3, 'channel_id' => $order['channel_id'], 'agent_id' => $mtid])->value('rate');
        $rate = (floatval($tidRate) - (floatval($order['mer_rate'])/100) > 0) ? floatval($tidRate) - (floatval($order['mer_rate'])/100) : 0;//码商费率
        if ($rate <= 0) return true;

        //计算代理盈利
        $gain = floatval($order['amount']) * $rate;

        //获取代理余额信息
        $tidInfo = model('AgentsBalance')->balanceInfo($mtid);

        //给代理增加余额
        $updata = [
            'balance' => floatval($tidInfo['balance']) + $gain,//余额
            'money' => floatval($tidInfo['balance']) + $gain,//总金额
        ];

        // 修改账户信息
        $res = model('AgentsBalance')->where(['agent_id' => $mtid])->inc('balance',$gain)->inc('money',$gain)->update();

        if ($res) {

            //写入金额流水
            $balances_records = [
                'agent_id' => $mtid,//扣除
                'scene' => 1,//2 提现
                'money' => $gain,//变动金额
                'before_money' => $tidInfo['balance'],//变动金额
                'after_money' => $updata['balance'],//变动金额
                'data_id' => $order['id'],
                'remark' => '子码商（ID：' . $order['merchant_id'] . '）产生交易订单（' . $order['order_no'] . '），盈利' . $gain,
                'type' => 1,//增加
                'create_time' => time(),
            ];
            model('AgentsBalancesRecords')->addData($balances_records);
        }

        //查找上级代理是否存在父代理
        $fid = model('Agents')->where(['id' => $mtid])->value('tid');
        if ($fid > 0) {
            //上级代理的父代理结算
            $this->orderBalanceAgentFid($order, $fid, $tidRate);
        }

    }


    /** 计算码商上级代理盈利
     * @param $order
     * @param $fid
     * @param $fidRate 代理费率
     * @return bool
     * @author xi 2019/3/4 19:37
     * @Note
     */
    private function orderBalanceAgentFid($order, $fid, $tidRate)
    {
        //查找父代理的费率
        $fidRate = model('Rates')->where(['type' => 3, 'channel_id' => $order['channel_id'], 'agent_id' => $fid])->value('rate');
        $rate = (floatval($fidRate) - floatval($tidRate) > 0) ? floatval($fidRate) - floatval($tidRate) : 0;//码商费率
        if ($rate <= 0) return true;

        //计算代理盈利
        $gain = floatval($order['amount']) * $rate;

        //获取代理余额信息
        $tidInfo = model('AgentsBalance')->balanceInfo($fid);

        //给代理增加余额
        $updata = [
            'balance' => floatval($tidInfo['balance']) + $gain,//余额
            'money' => floatval($tidInfo['balance']) + $gain,//总金额
        ];

        // 修改账户信息
        $res = model('AgentsBalance')->where(['agent_id' => $fid])->inc('balance',$gain)->inc('money',$gain)->update();

        if ($res) {

            //写入金额流水
            $balances_records = [
                'agent_id' => $fid,//扣除
                'scene' => 1,//2 提现
                'money' => $gain,//变动金额
                'before_money' => $tidInfo['balance'],//变动金额
                'after_money' => $updata['balance'],//变动金额
                'data_id' => $order['id'],
                'remark' => '子码商（ID：' . $order['merchant_id'] . '）产生交易订单（' . $order['order_no'] . '），盈利' . $gain,
                'type' => 1,//增加
                'create_time' => time(),
            ];
            model('AgentsBalancesRecords')->addData($balances_records);
        }

    }


    /** 计算商户上级代理盈利
     * @param $order
     * @param $utid
     * @return bool
     * @author xi 2019/3/4 19:37
     * @Note
     */
    public function orderBalanceUserTid($order, $utid)
    {
        //查找该码商跟代理的费率
        //代理费率
        $tidRate = model('Rates')->where(['type' => 3, 'channel_id' => $order['channel_id'], 'agent_id' => $utid])->value('rate');
        $rate = ((floatval($order['user_rate']) / 100) - floatval($tidRate) > 0) ? (floatval($order['user_rate']) / 100) - floatval($tidRate) : 0;//码商费率
        if ($rate <= 0) return true;

        //计算代理盈利
        $gain = floatval($order['amount']) * $rate;
        //trace('费率:'.$rate.'|盈利：'.$gain,'xxxagent');
        //获取代理余额信息
        $tidInfo = model('AgentsBalance')->balanceInfo($utid);

        //给代理增加余额
        $updata = [
            'balance' => floatval($tidInfo['balance']) + $gain,//余额
            'money' => floatval($tidInfo['balance']) + $gain,//总金额
        ];

        // 修改账户信息
        $res = model('AgentsBalance')->where(['agent_id' => $utid])->update($updata);

        if ($res) {

            //写入金额流水
            $balances_records = [
                'agent_id' => $utid,//扣除
                'scene' => 1,//2 提现
                'money' => $gain,//变动金额
                'before_money' => $tidInfo['balance'],//变动金额
                'after_money' => $updata['balance'],//变动金额
                'data_id' => $order['id'],
                'remark' => '子商户（ID：' . $order['user_id'] . '）产生交易订单，盈利' . $gain,
                'type' => 1,//增加
            ];
            model('AgentsBalancesRecords')->addData($balances_records);
        }


    }


    /**
     * @return \think\model\relation\HasOne
     * @author Mr.zhou  2019/1/5 17:56
     * @Note 关联码商帐户订单数据表 关联模型 正向1对1
     */
    public function alipayUserId()
    {
        return $this->hasOne('AlipayRec', 'order_no', 'order_no');
    }

    /**
     * 获取盘口、码商出入金、抢单金额记录
     *
     * @param $id    码商ID
     * @param string $where 查询条件
     * @param string $nowTime 今日时间
     *
     */
    public function getCashRecord($where = '', $nowTime)
    {

        // 昨天的
        $yesterdayTime = $nowTime - 86400;
        // 明天的
        $tomorrowTime = $nowTime + 86400;

        // 准备数据
        $orwhere = [];
//        if ( is_array($where) && !empty($where) ){
//            $orwhere['a.create_time'] = [$where['create_time'][0],[$where['create_time'][0][0],$where['create_time'][0][1]]];
//        }

        // 今日补单数
        $data['today_complement_odd_number'] = $this->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1, 'a.unit_id' => session('admin.unit_id')])
            ->where(['a.pay_time' => ['between time', [$nowTime, $tomorrowTime]]])
            ->where($orwhere)
            ->count('a.id');

        // 昨日补单数
        $data['merchant_complement_odd_number'] = $this->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1, 'a.unit_id' => session('admin.unit_id')])
            ->where(['a.pay_time' => ['between time', [$yesterdayTime, $nowTime]]])
            ->where($orwhere)
            ->count('a.id');

        // 所有补单数
        $data['all_complement_odd_number'] = $this->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1, 'a.unit_id' => session('admin.unit_id')])
            ->where($orwhere)
            ->count('a.id');

        $merRecordsMdl = model('MerchantsBalanceRecords');
        // 码商昨日出金
        $data['merchant_yesterday_gold_yield'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2, 'create_time' => ['between time', [$yesterdayTime, $nowTime]]])->sum('money');
        //码商 昨日入金
        $data['merchant_yesterday_gold_entry'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1, 'create_time' => ['between time', [$yesterdayTime, $nowTime]]])->sum('money');
        // 码商今日出金
        $data['merchant_today_gold_yield'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2, 'create_time' => ['between time', [$nowTime, $tomorrowTime]]])->sum('money');
        // 码商今日入金
        $data['merchant_today_gold_entry'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1, 'create_time' => ['between time', [$nowTime, $tomorrowTime]]])->sum('money');
        // 码商出金
        $data['merchant_gold_yield'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2])->where($where)->sum('money');
        // 码商入金
        $data['merchant_gold_entry'] = $merRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1])->where($where)->sum('money');

        $userRecordsMdl = model('UserBalancesRecords');
        // 盘口昨日出金
        $data['user_yesterday_gold_yield'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2, 'create_time' => ['between time', [$yesterdayTime, $nowTime]]])->sum('money');
        //盘口 昨日入金
        $data['user_yesterday_gold_entry'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1, 'create_time' => ['between time', [$yesterdayTime, $nowTime]]])->sum('money');
        // 盘口今日出金
        $data['user_today_gold_yield'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2, 'create_time' => ['between time', [$nowTime, $tomorrowTime]]])->sum('money');
        // 盘口今日入金
        $data['user_today_gold_entry'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1, 'create_time' => ['between time', [$nowTime, $tomorrowTime]]])->sum('money');
        // 盘口出金
        $data['user_gold_yield'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 2])->where($where)->sum('money');
        // 盘口入金
        $data['user_gold_entry'] = $userRecordsMdl->UnitId(session('admin.unit_id'))->where(['type' => 1])->where($where)->sum('money');

        $UserWithdrawalMdl = model('UserWithdrawal');
        // 抢单成功的
        $data['grab_sheet_ok'] = $UserWithdrawalMdl->UnitId(session('admin.unit_id'))->where(['status' => 5, 'review' => 2])->where($where)->sum('amount');
        // 抢单成功的笔数
        $data['grab_sheet_ok_number'] = $UserWithdrawalMdl->UnitId(session('admin.unit_id'))->where(['status' => 5, 'review' => 2])->where($where)->count('id');
        // 抢单处理中
        $data['grab_sheet_no'] = $UserWithdrawalMdl->UnitId(session('admin.unit_id'))->where(['status' => ['neq', 5], 'review' => 1])->where($where)->sum('amount');
        // 抢单处理中
        $data['grab_sheet_no_number'] = $UserWithdrawalMdl->UnitId(session('admin.unit_id'))->where(['status' => ['neq', 5], 'review' => 1])->where($where)->count('id');

        return $data;
    }

    /**
     * 处理子商户订单，码商增加可提现金额和记录
     * 支付订单 和 手动补单有用到
     * @param $order    订单信息
     * @param $descript 记录说明
     * @return array
     * @author LvGang 2019/3/22 0022 20:36 AA支付 <858***887906@qq.com>
     */
    private function sonUsers($order, $descript)
    {

        $mer_rate = round($order['mer_rate']) * 0.01;   // 码商费率
        $user_rate = round($order['user_rate']) * 0.01; // 盘口费率
        $withdrawal_money = $order['amount'] * ($user_rate - $mer_rate); // 码商可提现金额（总金额 * 盘口与码商的费率差）

        try {
            if ($withdrawal_money > 0) {
                //获取码商用户余额信息
                $merchantInfo = model('MerchantsBalance')->balanceInfo($order['merchant_id']);

                $afterWithdrawalMoney = $merchantInfo['withdrawal_money'] + $withdrawal_money;
                model('MerchantsBalance')->where('merchant_id', $order['merchant_id'])->update([
                    'withdrawal_money' => $afterWithdrawalMoney,
                    'money' => $withdrawal_money + $merchantInfo['money'],
                ]);
                //插入码商可提现金额记录
                $balances_records = [
                    'type' => 1, // 类型 1充值 2扣除
                    'scene' => 1, // 场景 1交易订单 2管理员操作 3盘口提现
                    'tags' => 2, // 金额变动来源 1余额变动 2可提现金额变动
                    'merchant_id' => $order['merchant_id'],
                    'money' => $withdrawal_money,//变动金额
                    'before_money' => $merchantInfo['withdrawal_money'],
                    'after_money' => $afterWithdrawalMoney,
                    'source_table' => 'pay_orders',
                    'data_id' => $order['id'],
                    'descript' => $descript,
                    'create_time' => time()
                ];
                model('MerchantsBalanceRecords')->addData($balances_records);
            }
            return ['code' => 1, 'msg' => 'success'];
        } catch (\Exception $e) {
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

    }

    /**
     * 平台端7天订单统计
     * @param $unitId
     * @return array
     * @author LvGang 2019/6/3 0003 11:16 AA支付 <858887906@qq.com>
     */
    public function sevenOrderInfo($unitId)
    {

        $data = [];
        // 查询条件
        $where = ['status' => 4];
        $repairWhere = ['a.status' => 4];

        // 今日订单
        $time = deal_time(0);
        $todayAmount = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->sum('amount'); // 应付金额
        $data[0]['title'] = '今日订单';
        $data[0]['money'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->sum('money'); // 实付金额
        $data[0]['feeMoney'] = round($todayAmount - $data[0]['money'], 2); // 优惠金额
        $data[0]['orderCount'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->count(); // 订单数量
        $data[0]['platformGain'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->sum('platform_gain'); // 补单数
        // 补单数
        $data[0]['repairOrder'] = $this->UnitId($unitId)
            ->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1])
            ->where($repairWhere)
            ->where(['a.pay_time' => ['between', $time]])
            ->count('a.id');

        // 昨日订单
        $time = deal_time(1);
        $todayAmount = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('amount'); // 应付金额
        $data[1]['title'] = '昨日订单';
        $data[1]['money'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('money'); // 实付金额
        $data[1]['feeMoney'] = round($todayAmount - $data[1]['money'], 2); // 优惠金额
        $data[1]['orderCount'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->count(); // 订单数量
        $data[1]['platformGain'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('platform_gain'); // 补单数
        // 补单数
        $data[1]['repairOrder'] = $this->UnitId($unitId)
            ->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1])
            ->where($repairWhere)
            ->where(['a.pay_time' => ['between', $time]])
            ->cache(7200)
            ->count('a.id');

        // 七天订单
        $time = deal_time(6);
        $todayAmount = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('amount'); // 应付金额
        $data[2]['title'] = '7天订单';
        $data[2]['money'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('money'); // 实付金额
        $data[2]['feeMoney'] = round($todayAmount - $data[2]['money'], 2); // 优惠金额
        $data[2]['orderCount'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->count(); // 订单数量
        $data[2]['platformGain'] = $this->UnitId($unitId)->where($where)->whereTime('pay_time', 'between', $time)->cache(7200)->sum('platform_gain'); // 补单数
        // 补单数
        $data[2]['repairOrder'] = $this->UnitId($unitId)
            ->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type' => 1])
            ->where($repairWhere)
            ->where(['a.pay_time' => ['between', $time]])
            ->cache(7200)
            ->count('a.id');

        return $data;
    }

    /** 获取代理下面的所有订单总额统计
     * @param $mtid
     * @return float|int
     * @author xi 2019/6/24 16:20
     * @Note
     */
    public function agentMerchantsSum($mtid)
    {
        //总收款
        $return['money'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->sum('money');
        $return['amount'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->sum('amount');
        $return['count'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->count('id');
        //今日总收款
        $time = deal_time(0);
        $return['today_money'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->whereTime('pay_time', 'between', $time)->sum('money');
        $return['today_amount'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->whereTime('pay_time', 'between', $time)->sum('amount');
        $return['today_count'] = $this->where(['mtid' => $mtid, 'status' => 4, 'order_status' => 2])->whereTime('pay_time', 'between', $time)->count('id');
        return $return;
    }

    /** 统计单个商户的今日，昨日收款
     * @param $userId
     * @return mixed
     * @throws \think\Exception
     * @author xi 2019/7/26 15:03
     * @Note
     */
    public function payCount($userId)
    {
        // 今日总收款
        $time = deal_time(0);
        $return['today']['order_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $time)->count();
        $return['today']['order_money_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $time)->sum('money');
        // 昨日总收款
        $ytime = deal_time(1);
        $return['yesterday']['order_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $ytime)->count();
        $return['yesterday']['order_money_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $ytime)->sum('money');
        // 一周收入
        $weekTime = deal_time(6);
        $return['all']['order_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $weekTime)->count();
        $return['all']['order_money_sum'] = $this->where(['user_id' => $userId, 'status' => 4])->whereTime('pay_time', 'between', $weekTime)->sum('money');
        return $return;
    }

    /** 统计单个收款账号的，今日，昨日，总收款
     * @param $arr
     * @return mixed
     * @author xi 2019/8/14 10:31
     * @Note
     */
    public function accountStatistics($arr)
    {
        // 今天
        $nowOrderData = model('PayOrders')->whereTime('pay_time', 'between', deal_time(0))->where(['status' => '4', 'merchant_account_id' => $arr['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
        $data['today_total_money'] = (float)$nowOrderData['total_money'];
        $data['today_total_count'] = (float)$nowOrderData['total_count'];

        // 昨天
        $zrOrderData = model('PayOrders')->whereTime('pay_time', 'between', deal_time(1))->where(['status' => '4', 'merchant_account_id' => $arr['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
        $data['yesterday_total_money'] = (float)$zrOrderData['total_money'];
        $data['yesterday_total_count'] = (float)$zrOrderData['total_count'];

        // 全部
        $allOrderData = model('PayOrders')->where(['status' => '4', 'merchant_account_id' => $arr['id']])->field('sum(money) as money,count(id) as total_count')->find();
        $data['all_money'] = (float)$allOrderData['money'];
        $data['all_count'] = (float)$allOrderData['total_count'];

        return $data;
    }


}
