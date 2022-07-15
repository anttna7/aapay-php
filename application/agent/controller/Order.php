<?php
/**
 * @Author Quincy  2019/1/8 上午10:27
 * @Note 盘口订单管理控制器
 */

namespace app\agent\controller;

use app\common\model\UserBalancesRecords;
use lib\Csv;
use app\common\model\PayOrders;

class Order extends AgentBase
{

    /**
     * 交易记录
     * @author 老牛支付 <858-887-906@qq.com>
     * @return \think\response\View
     */
    public function index()
    {
        
        $orderNo = input('get.order_no','');
        $outTradeNo = input('get.out_trade_no','');
        $status = input('get.status','');
        $money = floatval(input('get.money',0.00));
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $userId = session('users')['id'];
        $name = input('get.name','');

        $where = [];
        if ($startTime || $endTime) {
            //$startTime = strtotime($start_time);
            //$endTime = strtotime($end_time);
            $where['create_time'] = ['between time', [$startTime, $endTime]];
        }

        $order = PayOrders::with('assists')
            ->Status($status)
            ->No($orderNo)
            ->OutNo($outTradeNo)
            ->Money($money)
            ->User($userId)
//            ->Time($startTime,$endTime)
            ->where(['mtid'=>$this->users['id']])
            ->whereOr(['utid'=>$this->users['id']])
            ->whereOr(['agent_tid'=>$this->users['id']])
//            ->LikeName($name)
            ->where($where)
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);
//        echo model('PayOrders')->getLastSql();
//        exit;
           // p($order->toArray());
//        echo model('PayOrders')->getLastSql();
//        exit;

        $agentsBalancesRecords = model('AgentsBalancesRecords');
        foreach($order as $k=>$v){
            $mtidGain = 0;
            $utidGain = 0;

            if($v['mtid']>0) $mtidGain = $agentsBalancesRecords->where(['agent_id'=>$v['mtid'],'data_id'=>$v['id']])->value('money');
            if($v['utid']>0) $utidGain = $agentsBalancesRecords->where(['agent_id'=>$v['utid'],'data_id'=>$v['id']])->value('money');

            $order[$k]['tidGain'] = floatval($mtidGain) + floatval($utidGain);
        }

        //总收入
        $totalMoney = $agentsBalancesRecords->alias('a')->join('ln_pay_orders p','a.data_id = p.id')->where(['a.agent_id'=> $this->users['id'],'a.scene'=>1,'a.type'=>1])->sum('a.money');

        $dictionary =  config('dictionary');

        return view('order/index',['order'=>$order,'config'=>$dictionary['order_status'],'totalMoney'=>$totalMoney]);
    }

    /**
     * 导出订单
     * @author AA支付 <858-8879-06@qq.com>
     */
    public function exportOrder()
    {
        $orderNo = input('get.order_no','');
        $outTradeNo = input('get.out_trade_no','');
        $status = input('get.status','');
        $money = floatval(input('get.money',0.00));
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $userId = session('users')['id'];
        $userName = session('users')['name'];

        $query = PayOrders::with('assists')
            ->User($userId);

        if (!empty($status)) {
            $query = $query->Status($status);
        }
        if (!empty($orderNo)) {
            $query = $query->No($orderNo);
        }
        if (!empty($outTradeNo)) {
            $query = $query->OutNo($outTradeNo);
        }
        if ($money > 0) {
            $query = $query->Money($money);
        }

        if ($startTime && $endTime) {
            $query = $query->where(['create_time'=>['>=', strtotime($startTime)], 'create_time'=>['<', strtotime($endTime)]]);
        }
        $query = $query->where(['mtid'=>$this->users['id']])
        ->whereOr(['utid'=>$this->users['id']]);
       
        $coulumnName = [ '系统订单号', '商户订单号', '通道',  '应付','实付','条码金额','费率','接口手续费','创建时间','支付时间','回调时间','订单状态','回调状态','回调内容','重试次数'];
        $fieldName = [ 'order_no', 'out_trade_no','channel_id', 'pricing', 'money', 'amount', 'user_rate','fees','create_time', 'pay_time','callback_time@assists','status_str', 'callback_status_str',  'callback_content@assists', 'callback_count@assists'];
        $csvName = $userName. date('Y-m-d').'.csv';
//         print_r(strtotime($startTime).'----------------------------'.strtotime($endTime));
//         $data  = $query->select();
//         print_r($query->getLastSql());
//         die;
        Csv::downCsv($query, $coulumnName, $fieldName,$csvName);
        
//         print_r($query->getLastSql());
        
    }

    /**
     * 余额明细
     * @author LvGang AA支付 <85-88-87906@qq.com>
     * @return \think\response\View
     */
    public function userRecords()
    {
        $userId = session('users')['id'];
        $scene = input('scene');
        $type = input('type');
        $data = UserBalancesRecords::UserId($userId)
            ->Scene($scene)
            ->Type($type)
            ->order('id desc')
            ->paginate(15);

        return view('order/records',[
            'data'  => $data,
            'scene' => config('dictionary')['user_record_scene']
        ]);
    }

    /**
     * @author LvGang AA支付 <85、88-87906@qq.com>
     * @Note   导出余额明细
     */
    public function exportBalancesRecords()
    {
        $user = session('users');
        $scene = input('scene');
        $type = input('type');
        $query = UserBalancesRecords::UserId($user['id'])
            ->Scene($scene)
            ->Type($type);

        $coulumnName = ['操作场景', '金额类型', '操作前余额', '金额', '操作后余额', '说明'];
        $fieldName = ['scene_str', 'type_str', 'before_money', 'money', 'after_money', 'descript'];
        $csvName = $user['name'] . '_余额明细_' . date('Y-m-d').'.csv';

        Csv::downCsv($query, $coulumnName, $fieldName, $csvName);

    }


}