<?php
/**
 * @User mr.zhou  2019/2/28 0019 18:37
 * @Note 子商户
 */

namespace app\member\controller;
use app\common\model\MerchantsBalanceRecords;

class Merchant extends MemberBase
{

    /**
     * @author mr.zhou  AA支付 <8*5·888*7906@qq.com>
     * @Note   子商户列表
     * @return mixed
     */
    public function index()
    {
        // 码商ID
        $merchantId = session('merchants')['id'];
        $day = date('Ymd');

        $channels = model('Channels')->where('switch', 1)->column('name, rate', 'id');

        $data = model('Users')
            ->where(['agent_id'=>$merchantId])
            ->with([
                'usersBalance',
                'rates' => function($query) use ($channels){
                    return $query->where(['type' => '2', 'channel_id' => ['in', array_keys($channels)]]);
                },
                /*
                'usersAccountsAnalyzes' => function($query) use ($day){
                    return $query->where(['day' => $day]);
                }*/
            ])
            ->order('id desc')
            ->paginate(10, false, ['query' => $this->request->param()]);

        foreach($data as $dk=>$dv){
            //今日、昨日收款统计
            $data[$dk]['countData'] = model('PayOrders')->payCount($dv['id']);
        }

        $rate = model('Rates')->where(['type'=>1,'merchant_id'=>$merchantId])->column('channel_id,rate', 'id');

        // 组装数据
        foreach ($channels as $key => $value){
            foreach ($rate as $val){
                if ( $value['id'] == $val['channel_id'] ){
                    $channels[$key]['rate'] = $val['rate']+0.02; // 默认最少2
                }
            }
        }

        $view_data = [
            'data'  =>  $data,
            'channels'  => $channels, // 渠道费率设置
        ];

        return view('merchant/index', $view_data);
    }

    /**
     * @author mr.zhou AA支付 <8·5888-7906@qq.com>
     * @Note   添加用户
     * @return \think\response\Json
     */
    public function addUsers()
    {

        if ($this->request->isPost()) {

            // 码商ID
            $merchantId = session('merchants')['id'];

            $postData = input('post.');

            $users = [
                'name'      => $postData['name'],
                'phone'     => $postData['phone'],
                'passwd'    => $postData['passwd'],
                'switch'    => $postData['switch'],
                'audit_status'    => $postData['audit_status'],
                'agent_id'   => $merchantId
            ];


            $channels = $postData['channels'];



            // 验证users数据
            $result = $this->validate($users,'app\admin\validate\UsersValidate.addUsers');
            if (true !== $result) {
                return json(['code' => 0, 'msg' => $result]);
            }

            $nameBool = model('Users')->where('name',$users['name'])->count('id');
            $phoneool = model('Users')->where('phone',$users['phone'])->count('id');

            // 验证name唯一 'name'   => 'unique:user',
            if ($nameBool) {
                return json(['code' => 0, 'msg' => '用户名已存在']);
            }

            if ($phoneool) {
                return json(['code' => 0, 'msg' => '手机号已存在']);
            }

            return json(model('Users')->addData($users, $channels, session('merchants.unit_id')));
        }
        return json(['code' => 0, 'msg' => '非法操作']);
    }

    /**
     * @author mr.zhou AA支付 <8·5888-7906@qq.com>
     * @Note   交易流水
     * @return \think\response\Json
     */
    public function record(){
        // 码商ID
        $merchantId = session('merchants')['id'];
        $order = model('MerchantsBalanceRecords')
            ->where(['merchant_id'=>$merchantId])
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);

        return view('merchant/record',['order'=>$order]);
}
}