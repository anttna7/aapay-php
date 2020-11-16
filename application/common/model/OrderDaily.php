<?php
/**
 * @User Mr.zhou  2019/1/9 0009 17:26
 * @Note    测试通道的开启和关闭
 */

namespace app\common\model;

class OrderDaily extends BaseModel
{

    /**
     * @author Mr.zhou  2019/1/8 17:18
     * @Note   获取七天（微信、支付宝）的成功统计 (统计total_money这个字段)
     * $unitId  平台id
     */
    public function senveData($unitId){

        $wechatId = [2, 14, 15]; // 微信通道id
        $alipayId = [1, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 16, 17, 18]; // 支付宝通道id

        // 时间
        $senveTime = [
            date("Y-m-d",time()),
            date('Y-m-d',strtotime("-1 day")),
            date('Y-m-d',strtotime("-2 day")),
            date('Y-m-d',strtotime("-3 day")),
            date('Y-m-d',strtotime("-4 day")),
            date('Y-m-d',strtotime("-5 day")),
            date('Y-m-d',strtotime("-6 day"))
        ];

        // 微信
        $wechat = [
            $this->UnitId($unitId)->where(['date'=>$senveTime[0],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[1],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[2],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[3],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[4],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[5],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[6],'user_type'=>'plat','money_data_id'=>['in', $wechatId]])->sum('total_money')
        ];

        // 支付宝
        $alipay = [
            $this->UnitId($unitId)->where(['date'=>$senveTime[0],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[1],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[2],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[3],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[4],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[5],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money'),
            $this->UnitId($unitId)->where(['date'=>$senveTime[6],'user_type'=>'plat','money_data_id'=>['in', $alipayId]])->sum('total_money')
        ];

        return [
            'wechat'    => $wechat,
            'alipay'    => $alipay,
            'senveTime' => array_map(function ($str) {
                $arr = explode('-', $str);
                $newStr = $arr[1] . '-' . $arr[2];
                return $newStr;
            }, $senveTime)
        ];
    }



    public function getChannelByMer($merchantId)
    {
        $curDate = date('Y-m-d');
        $yesterDate = date('Y-m-d',strtotime("-1 day"));
        $weekDate = date('Y-m-d',strtotime("-7 day"));
        $monthDate = date('Y-m-d',strtotime("-30 day"));

        $channels = get_channels();

        $data = [];
        foreach($channels as $k=>$v){
            $where = ['user_type'=>'merchant','data_id'=>$merchantId,'money_type'=>'channel','money_data_id'=>$k];
            $curRow = $this->where($where)->where(['date'=>$curDate])->find();
            $yesterRow = $this->where($where)->where(['date'=>$yesterDate])->find();
            $weekRow = $this->where($where)
                ->where('date','between',[$weekDate,$yesterDate])
                ->field("sum(total_money) as money, sum(total_count) as num")->find();

            $monthRow = $this->where($where)
                ->where('date','between',[$monthDate,$yesterDate])
                ->field("sum(total_money) as money, sum(total_count) as num")->find();

            $data[$k]['today_money'] = number_format($curRow['total_money'],2,'.','');
            $data[$k]['today_num'] = $curRow['total_count']?$curRow['total_count']:0;
            
            $data[$k]['yesterday_money'] = number_format($yesterRow['total_money'],2,'.','');
            $data[$k]['yesterday_num'] = $yesterRow['total_count']?$yesterRow['total_count']:0;
            $data[$k]['weekday_money'] = number_format($weekRow['money'],2,'.','');
            $data[$k]['weekday_num'] = $weekRow['num']?$weekRow['num']:0;
            $data[$k]['month_money'] = number_format($monthRow['money'],2,'.','');
            $data[$k]['month_num'] = $monthRow['num']?$monthRow['num']:0;
            $data[$k]['channel_name'] = $v['name'];
        }

        return $data;
    }

    /**
     * 各通道收入统计
     * @param $merchantId   码商id
     * @param $channelId    通道id
     * @return array
     */
    public function getChannelStats($merchantId,$channelId)
    {
        $merchantId = $merchantId ?: false;
        $merchants = model('Merchants')->UnitId(cookie('unitId'))->Id($merchantId)->field('id,name,phone')->limit(5)->select();
        $channels = model('Channels')->Id($channelId)->where('switch', 1)->field('id,name')->select();
        //p($merchants);
        $data = [];
        foreach ($merchants as $key=>$row) {
            foreach($channels as $item){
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
        $curDate = date('Y-m-d');
        $yesterDate = date('Y-m-d',strtotime("-1 day"));
        $weekDate = date('Y-m-d',strtotime("-7 day"));
        $monthDate = date('Y-m-d',strtotime("-30 day"));

        if ($data) {
            foreach ($data as $k=>$v) {

                $where = ['user_type'=>'merchant','data_id'=>$v['merchant_id'],'money_type'=>'channel','money_data_id'=>$v['channel_id']];
                $curRow = $this->where($where)->where(['date'=>$curDate])->find();
                $yesterRow = $this->where($where)->where(['date'=>$yesterDate])->find();
                $weekRow = $this->where($where)
                    ->where('date','between',[$weekDate,$yesterDate])
                    ->field("sum(total_money) as money, sum(total_count) as num")->find();

                $monthRow = $this->where($where)
                    ->where('date','between',[$monthDate,$yesterDate])
                    ->field("sum(total_money) as money, sum(total_count) as num")->find();

                $data[$k]['today_money'] = number_format($curRow['total_money'],2,'.','');
                $data[$k]['today_num'] = $curRow['total_count']?$curRow['total_count']:0;

                $data[$k]['yesterday_money'] = number_format($yesterRow['total_money'],2,'.','');
                $data[$k]['yesterday_num'] = $yesterRow['total_count']?$yesterRow['total_count']:0;
                $data[$k]['weekday_money'] = number_format($weekRow['money'],2,'.','');
                $data[$k]['weekday_num'] = $weekRow['num']?$weekRow['num']:0;
                $data[$k]['month_money'] = number_format($monthRow['money'],2,'.','');
                $data[$k]['month_num'] = $monthRow['num']?$monthRow['num']:0;
            }
        }

        return $data;
    }

    /**
     * 获取今天所有渠道的收款
     * @author LvGang 2019/2/15 0015 15:19 AA支付 <85`8`8`8*7906@qq.com>
     * @param $userType string     plat:平台 merchant:码商 user:用户
     * @param $unitId   平台id
     * @return array
     */
    public function getToDayData($userType = 'plat', $unitId)
    {

        // 今天日期
        $nowTime = date('Y-m-d',time());

        // 所有渠道
        $channels = model('Channels')->where('switch', 1)->column('id, name, logo', 'id');
        $data = collection($channels)->toArray();

        $toDay = model('OrderDaily')
            ->UnitId($unitId)
            ->where(['user_type' => 'plat', 'money_type' => 'channel', 'date' => $nowTime])
            ->field('money_data_id, total_money, total_count')
            ->select();

        foreach ($data as $k => $v) {
            $data[$k]['total_money'] = '0.00';
            $data[$k]['total_count'] = 0;
            foreach ($toDay as $kk => $vv) {
                if ($k == $vv['money_data_id']) {
                    $data[$k]['total_money'] = $vv['total_money'];
                    $data[$k]['total_count'] = $vv['total_count'];
                }

            }
        }

        return $data;
    }

    /**
     * 获取七天所有通道的统计
     * @author LvGang 2019/2/15 0015 21:09 AA支付 <858887906@qq.com>
     * @return array
     */
    public function getSevenData($color)
    {

        $time = [];
        $time[0] = date("Y-m-d",time());
        $time[1] = date('Y-m-d',strtotime("-1 day"));
        $time[2] = date('Y-m-d',strtotime("-2 day"));
        $time[3] = date('Y-m-d',strtotime("-3 day"));
        $time[4] = date('Y-m-d',strtotime("-4 day"));
        $time[5] = date('Y-m-d',strtotime("-5 day"));
        $time[6] = date('Y-m-d',strtotime("-6 day"));
        // 所有渠道
        $channels = model('Channels')->where('switch', 1)->field('id, name')->select();
        $data = collection($channels)->toArray();

        foreach ($data as $k => $v) {
            foreach ($time as $kk => $vv) {
                $data[$k]['money'][] = $this->where(['date'=>$vv, 'user_type'=>'plat', 'money_data_id'=>$v['id']])->sum('total_money');
                $data[$k]['color'] = $color[$k];
            }
        }
        return $data;
    }

}