<?php
/**
 * @author xi 2019/1/8 10:29
 * @Note
 */
namespace app\agent\controller;
use app\user\controller\UserBase;
use app\common\model\AgentsWithdrawal;
use think\Paginator;
use think\Cache;
use lib\Csv;
use lib\GoogleAuth;

class Withdrawal extends AgentBase
{

    public function _initialize()
    {
        parent::_initialize();

    }

    /**
     * @author xi 2019/1/8 10:39 AA支付 <858**887906@qq.com>
     * @Note 盘口提现订单列表
     */
    public function index(){

        //帅选条件 type
        $type = input('post.type','0');
        $sOrderStime = input('s','');
        $sOrderTtime = input('t','');
        $where['tid'] = $this->users['id'];
        $where['unit_id'] = $this->users['unit_id'];
        if($type){
            $where['status'] = $type;
        }
        if($sOrderStime && $sOrderTtime){
            // $where['rob_time'] = $sOrderBankType;
            $where['create_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }

        //实例化
        $AgentsWithdrawal = AgentsWithdrawal::with('agentsBank');


         //找出所有符合条件的提现订单
        $withdrawalList = $AgentsWithdrawal->where($where)->order('create_time desc')->paginate(10);



        $withdrawOrderStatus = config('dictionary')['agent_withdraw_status'];//提现订单状态

        $view_data=[
            'users' => model('agents')->where('id', session('agents.id'))->find(),
            'bankType' => config('dictionary')['bank_type'],
            'withdrawalList' => $withdrawalList,
            'withdrawOrderStatus' => $withdrawOrderStatus
        ];

        //输出视图
        return view('withdrawal/withdrawal',$view_data);
    }

    /**
     * @author xi 2019/1/8 13:43 AA支付 <858**887906@qq.com>
     * @Note 盘口取消提现订单操作
     */
    public function cancelOrder(){

        $postData['id']=input('post.order_id','0');
        $postData['remark']=input('post.order_txt','');

        //验证参数
        $result = $this->validate($postData,'app\member\validate\GrabSheetValidate');
        if( $result != 1 ){
            return json(['code'=>-1,'msg'=>$result]);
        }

        //查询订单
        $is = model('AgentsWithdrawal')->where(['id'=>$postData['id'],'tid'=>$this->users['id']])->count();
        if(!$is){
            return json(['code'=>0,'msg'=>'参数错误']);
        }

        //取消提现订单
        $res = model('AgentsWithdrawal')->cancelOrder($postData);

        if($res == true){
            return json(['code'=>'1','msg'=>'取消订单成功']);
        }

        return  json(['code'=>'0','msg'=>'取消订单失败']);

    }


    /**
     * @author xi 2019/1/8 15:08 AA支付 <858**887906@qq.com>
     * @Note 校检盘口提现金额
     */
    public function isWithdrawal(){

        //接收提现金额
        $money = input('get.money','0');

        //对比余额
        $res = model('AgentsBalance')->isWithdrawal($money);
        if($res){
            return  json(['code'=>'1','msg'=>'金额可以提现']);
        }

        return  json(['code'=>'0','msg'=>'余额不足请重新输入']);
    }

    /**
     * @author xi 2019/1/8 15:37 AA支付 <858**887906@qq.com>
     * @Note 提现申请，生成提现订单
     */
    public function withdrawalOrder(){


        //接收提现金额
        $money = input('get.money','0');
        $agentsBankId = input('get.user_bank_id','0');
        $bankType = input('get.bank_type','0');
        $googleCode = input('get.googleCode');
        $is_use_google = input('get.is_use_google');

        if(!$agentsBankId>0){
            return  json(['code'=>'0','msg'=>'请选择提现收款账号']);
        }

        //校检提现金额
        $res = model('AgentsBalance')->isWithdrawal($money);
        if(!$res){
            return  json(['code'=>'0','msg'=>'提现金额不足或提现的金额必须大于0']);
        }

        // 检测是否需要验证谷歌令牌
        if ($is_use_google == 1 && !(new GoogleAuth)->verifyCode(model('Agents')->where('id', session('agents.id'))->value('google_token'), $googleCode)) {
            return  json(['code'=>'0','msg'=>'谷歌令牌错误']);
        }

        //修改用户账户信息,并生成订单
        $res = model('AgentsBalance')->updateBalance($money,$agentsBankId,$bankType);
        if($res !== 1){
            return  json(['code'=>'0','msg'=>$res]);
        }

        return  json(['code'=>'1','msg'=>'申请提现成功']);
    }

    /**
     * @author xi 2019/1/8 17:59 AA支付 <858**887906@qq.com>
     * @Note 获取对应类型的账户
     */
    public function agentsBank(){
        //获取账户类型
        $type = input('get.bank_type');

        //获取该用户该类型的全部收款账号
        $blist=model('AgentsBanks')->agentsBankList($type);
        if(!$blist){
            return  json(['code'=>'-1','msg'=>'type->参数错误']);
        }
        $blistStr='<option value="0">请选择</option>';
        foreach($blist as $k => $v){
            $blistStr .= '<option value="'.$v['id'].'">'.$v['account_number'].'</option>';
        }
        return json(['code'=>'1','msg'=>'type->OK','data'=>$blistStr]);

    }


    /**
     * 导出excel
     * AA支付 <8`588`87906@qq.com>
     */
    public function exportOrder()
    {
        $csvName = '提现订单';
        //帅选条件 type
        $type = input('type','0');
        $sOrderStime = input('start','');
        $sOrderTtime = input('end','');
        $where['user_id'] = $this->users['id'];
        if($type>0){
            $where['status'] = $type;
        }
        if($sOrderStime && $sOrderTtime){
            // $where['rob_time'] = $sOrderBankType;
            $where['create_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }
        //p($where);
        //实例化
        $AgentsWithdrawal = AgentsWithdrawal::with('agentsBank')
            ->where($where);

        //找出所有符合条件的提现订单
//        $withdrawalList = $AgentsWithdrawal->where($where)->order('create_time desc');


        $coulumnName = [ '系统ID', '订单号', '提现前金额',  '提现金额','提现后金额','订单状态','接口手续费','申请时间','抢单码商','码商ID','上次抢单时间','抢单次数','提现账号','提现账号类型','收款人姓名','审核状态'];
        $fieldName = [ 'id', 'order_no','old_amount', 'amount', 'new_amount', 'status_str','fees','create_time', 'name@merchants','merchant_id','rob_time','rob_count', 'account_number@user_bank',  'bank_type_str','account_name@user_bank', 'review_str'];
        $csvName = $csvName. date('Y-m-d').'.csv';

        Csv::downCsv($AgentsWithdrawal, $coulumnName, $fieldName,$csvName);
    }


}
