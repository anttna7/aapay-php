<?php
/**
 * @Author Quincy  2019/1/10 上午11:58
 * @Note 码商控制器
 */

namespace app\agent\controller;

use app\common\model\Merchants;
use app\common\model\MerchantsBalanceRecords;
use app\common\model\MerchantsRecharge;
use app\common\model\PayOrders;
use xh\library\session;

class Merchant extends AgentBase
{

    /**
     * @Author Quincy  2019/1/10 下午1:39 AA支付 <85-8、887906@qq.com>
     * @Note 码商管理列表
     */
    public function index()
    {

        $name = trim(input('get.name',''));
        $status = trim(input('get.status',''));
        $auditStatus = trim(input('get.audit_status',''));
        $tid = input('get.tid',0);

        $agentInfo =[];

        if(!$tid>0){
            $tid = $this->users['id'];
        }else{
            $agentInfo = model('Agents')->where(['id'=>$tid,'tid'=>$this->users['id']])->find();
            if(!$agentInfo){
                return json(['code'=>0,'msg'=>'找不到相关信息']);
            }
        }

        //p($tid);

        $where = ['tid'=>$tid];
        if($name) {
            $mer = (new Merchants())->where(['name'=>$name])->whereOr(['phone'=>$name])->field('id')->find();
            if($mer) $where['id'] =['eq',$mer['id']];
        }

        if($status) $where['switch'] = ['eq',$status];
        if($auditStatus) $where['audit_status'] = ['eq',$auditStatus];

        $data = (new Merchants())->getMerchants($where);

        //统计所有下级码商的订单总量
        $merchantTotal = model('PayOrders')->agentMerchantsSum($this->users['id']);

        return view('merchant/index',['channels'=>get_channels(),'data'=>$data,'agent'=>$agentInfo,'merchantTotal'=>$merchantTotal]);
    }


    public function addMerchnatView(){
        $agent_id = session('agents')['id'];
        //p(session('agents'));
        $channels = model('Rates')->getUsersRates($agent_id, 3);
        return view('merchant/add',['channels'=>$channels]);
    }
    public function editMerchnatView(){
        $merchantId =  input('get.merchant_id',0);
        $data = (new Merchants())->getOneMerchant($merchantId)->toArray();
        if(!$data){
            return json(['status'=>-1,'msg'=>'找不到用户信息']);
        }

        if($data['tid']!=$this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$data['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        //基础费率
        $channels = get_channels();
        //代理费率
        $agnetRates = model('Rates')->field('channel_id,rate')->where(['agent_id'=>$data['tid']])->select();
        foreach($channels as $ck=>$cv){
            $myRate[$cv['id']]['id'] = $cv['id'];
            $myRate[$cv['id']]['rate'] = $cv['rate'];
            $myRate[$cv['id']]['name'] = $cv['name'];
            $myRate[$cv['id']]['rate_c'] = 0;
            foreach($agnetRates as $k=>$v){
                if($v['channel_id'] == $cv['id']){
                    $myRate[$cv['id']]['rate'] = $v['rate'];
                }
            }
        }

        foreach($myRate as $ck=>$cv){
            foreach($data['rates'] as $k=>$v){
                if($v['channel_id'] == $cv['id']){
                    $myRate[$cv['id']]['rate_c'] = ($cv['rate']*1000-$v['rate']*1000)/1000 > 0 ? ($cv['rate']*1000-$v['rate']*1000)/1000 : 0;
                }
            }
        }
        //p($myRate);
        //p($data);
        return view('merchant/edit',['channels'=>$channels,'merchnatData'=>$data,'agnetRates'=>$agnetRates,'myRate'=>$myRate]);
    }

    /**
     * @Author Quincy  2019/1/10 下午1:45 AA支付 <8-5-8887906@qq.com>
     * @Note 添加码商
     */
    public function addMerchant()
    {
        $name = trim(input('post.name',''));
        $passwd = trim(input('post.passwd',''));
        $phone = trim(input('post.phone',''));
        $switch = trim(input('post.switch',''));
        $auditStatus = trim(input('post.audit_status',''));
        $merchantStatus = trim(input('post.merchant_status',''));
        $rate = trim(input('post.rate',''));
        $minBalance = trim(input('post.min_balance',0));
        $exurate = trim(input('post.exurate',0));
        $adminId = session('agents')['unit_id'];
       // p($rate);

        $model = model('Merchants');

        if(!$name) return json(['status'=>0,'msg'=>'用户名称未填写']);
        $nameRow = $model->where(['name'=>$name])->find();
        if($nameRow) return json(['status'=>0,'msg'=>'该用户名称已存在，请重新输入']);
        if(!$passwd) return json(['status'=>0,'msg'=>'密码未填写']);
        if(!is_phone($phone)) return json(['status'=>0,'msg'=>'手机号码格式不正确']);
        $phoneRow = $model->where(['phone'=>$phone])->find();
        if($phoneRow) return json(['status'=>0,'msg'=>'该手机号码已存在，请重新输入']);
        if(!in_array($switch,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的账户状态']);
        if(!in_array($auditStatus,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的审核状态']);
        if(!in_array($merchantStatus,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的子商户']);
        $rate = $model->dealRate($rate);
        if($rate === false || !is_array($rate) || empty($rate)) return json(['status'=>0,'msg'=>'请输入合法的费率设置']);

        $result = $model->addMerchant($adminId,$name,$passwd,$phone,$switch,$auditStatus,$rate,$merchantStatus, $minBalance, $exurate, 'tid');

        if($result['code'] != 1) return json(['status'=>0,'msg'=>$result['msg']]);

        return json(['status'=>1,'msg'=>'添加成功']);
    }

    /**
     * 查看码商的信息
     * AA支付 <858·887906@qq.com>
     * @return \think\response\Json
     */
    public function getOneMerchant()
    {
        $merchantId =  input('post.merchant_id',0);
        $data = (new Merchants())->getOneMerchant($merchantId);

        if(!$data){
            return json(['status'=>-1,'msg'=>'找不到用户信息']);
        }

        if($data['tid']!=$this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$data['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        return json(['status'=>1,'data'=>$data]);
    }
    /**
     * @Author Quincy  2019/1/10 下午1:47 AA支付 <858·88·7906@qq.com>
     * @Note 修改码商账号
     */
    public function editMerchant()
    {
        $merchantId = input('post.merchant_id',0);
        $name = trim(input('post.name',''));
        $passwd = trim(input('post.passwd',''));
        $phone = trim(input('post.phone',''));
        $weight = intval(input('post.weight',0));
        $switch = trim(input('post.switch',''));
        $auditStatus = trim(input('post.audit_status',''));
        $minBalance = trim(input('post.min_balance',0));
        $exurate = trim(input('post.exurate',0));
        $rate = trim(input('post.rate',''));

        $merchant = model('Merchants')->where(['id'=>$merchantId])->find();
        if(!$merchant)  return json(['status'=>0,'msg'=>'用户id不存在']);

        if($merchant['tid'] != $this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$merchant['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        if(!$name) return json(['status'=>0,'msg'=>'用户名称未填写']);
        if($merchant['name']!== $name){
            $nameRow = model('Merchants')->where(['name'=>$name])->find();
            if($nameRow) return json(['status'=>0,'msg'=>'该用户名称已存在，请重新输入']);
        }
        if(!is_phone($phone)) return json(['status'=>0,'msg'=>'手机号码格式不正确']);
        if($merchant['phone'] != $phone){
            $phoneRow = model('Merchants')->where(['phone'=>$phone])->find();
            if($phoneRow) return json(['status'=>0,'msg'=>'该手机号码已存在，请重新输入']);
        }
        if(!in_array($switch,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的账户状态']);
        if(!in_array($auditStatus,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的审核状态']);
        $rate = (new Merchants())->dealRate($rate);
        if($rate === false || !is_array($rate) || empty($rate)) return json(['status'=>0,'msg'=>'请输入合法的费率设置']);

        // 代理不能编辑码商密码
        $result = (new Merchants())->updateMerchant($name,'',$phone,$weight,$switch,$auditStatus,$rate,$merchant,$minBalance, $exurate);

        if($result['code'] != 1) return json(['status'=>0,'msg'=>$result['msg']]);

        // 日志
        addAdminLog('编辑码商id：' . $merchantId);

        return json(['status'=>1,'msg'=>'更新成功']);
    }

    /**
     * @Author Quincy  2019/1/15 下午5:06 AA支付 <858·88·7906@qq.com>
     * @Note 修改余额
     */
    public function editBalance()
    {
        $merchantId = input('post.merchant_id',0);
        $operation = input('post.operation',''); // 类型 增加/increase 扣减/decrease
        $money = floatval(input('post.money',0.00));
        $action = $operation == 'increase' ? '增加' : '扣减';

        if(!in_array($operation,['decrease','increase'])) json(['status'=>0,'msg'=>'请选择合法的增减操作']);
        if( $money <=0 ) return json(['status'=>0,'msg'=>'增加或扣减的金额不能小于或等于0']);

        $merchant = model('Merchants')->where(['id'=>$merchantId])->count();
        if(!$merchant)  return json(['status'=>0,'msg'=>'用户id不存在']);
        if($merchant['tid'] != $this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$merchant['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }
        $balance = model('MerchantsBalance')->where(['merchant_id'=>$merchantId])->find();
        if(!$balance) return json(['status'=>0,'msg'=>'用户balance不存在']);

        $records = [
            'type'         => $operation == 'increase' ? 1 : 2,
            'scene'        => 2,
            'merchant_id'  => $merchantId,
            'before_money' => $balance['balance'],
            'money'        => $money,
            'after_money'  => $operation == 'increase' ? $balance['balance'] + $money : $balance['balance'] - $money,
            'source_table' => 'merchants',
            'data_id'      => $merchantId,
            'descript'     => '管理员' . $action . $money,
            'extra'        => '',
            'create_time'  => time()
        ];
        $act = $operation == 'increase' ? 'add' : 'reduce';
        $result = model('MerchantsBalance')->operationBalance($merchantId, $money, $act, $records);

        if($result['code'] != 1) return json(['status'=>0,'msg'=>$result['msg']]);

        addAdminLog($action . '码商用户ID：' . $merchantId . '的金额' . $money, 'action'); // 写入日志

        return json(['status'=>1,'msg'=>'更新成功']);
    }


    /**
     * @Author Quincy  2019/1/15 下午5:07 AA支付 <85-8·88·7906@qq.com>
     * @Note 修改状态
     */
    public function editSwitch()
    {
        $merchantId = input('post.merchant_id',0);

        $merchant = db('merchants')->where(['id'=>$merchantId])->find();

        if(!$merchant)  return json(['status'=>0,'msg'=>'用户id不存在']);

        if($merchant['tid'] != $this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$merchant['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        $result = (new Merchants())->updateSwitch($merchant);

        if($result !== 1) return json(['status'=>0,'msg'=>$result]);

        return json(['status'=>1,'msg'=>'更新成功']);
    }

    /**
     * 码商用户订单 AA支付 <8·58·88·7906@qq.com>
     * @param $id
     * @return \think\response\View
     */
    public function order($id)
    {
        $order = PayOrders::with('assists')
            ->with('users')
            ->Merchant($id)
            ->where(['tid'=>$this->users['id']])
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);

        if(!$order){
            return json(['code'=>0,'msg'=>'找不到信息']);
        }

        $merchant = (new Merchants())->getOneMerchant($id);
        return view('merchant/order',['order'=>$order,'merchant'=>$merchant,'channels'=>get_channels()]);
    }

    /**
     * 码商充值记录 AA支付 <85·8·88·7906@qq.com>
     * @param $id
     * @return \think\response\View
     */
    public function recharge($id)
    {
        $thisInfo = model('Merchants')->where(['id'=>$id])->find();
        if(!$thisInfo){
            return json(['code'=>0,'msg'=>'找不到信息']);
        }
        if($thisInfo['tid'] != $this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$thisInfo['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        $order = MerchantsRecharge::merchant($id)
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);
        $merchant = (new Merchants())->getOneMerchant($id);
        return view('merchant/recharge',['order'=>$order,'merchant'=>$merchant,'channels'=>get_channels()]);
    }

    /**
     * 出入金记录 老牛支付 <8588·879·06@qq.com>
     * @param $id   码商id
     * @return \think\response\View
     */
    public function record($id)
    {
        $thisInfo = model('Merchants')->where(['id'=>$id])->find();
        if(!$thisInfo){
            return json(['code'=>0,'msg'=>'找不到信息']);
        }
        if($thisInfo['tid'] != $this->users['id']){
            $tidInfo = model('Agents')->where(['id'=>$thisInfo['tid']])->find();
            if(!$tidInfo || $tidInfo['tid']!=$this->users['id']){
                return json(['status'=>0,'msg'=>'用户id不存在']);
            }
        }

        $order = MerchantsBalanceRecords::Merchant($id)
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);

        $merchant = (new Merchants())->getOneMerchant($id);
        return view('merchant/record',['order'=>$order,'merchant'=>$merchant,'channels'=>get_channels()]);
    }


    /** 给下级码商转赠余额
     * @author xi 2019/9/10 15:26
     * @Note
     * @return \think\response\Json
     */
    public function gift(){
        if ($this->request->isPost()) {
            $agentId = input('post.id');
            $money = input('post.money');
            $money = (float)$money;
            if(!$agentId || $agentId<1){
                return json(['code' => 0, 'msg' => '参数错误']);
            }
            if(!$money || $money<=0){
                return json(['code' => 0, 'msg' => '请输入大于0的正整数']);
            }

            $tid = session('agents')['id'];


            $iss = model('AgentsBalance')->isWithdrawal($money);
            if(!$iss){
                return json(['code' => 0, 'msg' => '转赠金额大于可用余额或者金额输入不正确']);
            }

            //执行修改转赠
            $res = model('MerchantsBalance')->gift($agentId,$money);
            if($res['code'] == 1){
                return json(['code' => 1, 'msg' => 'success']);
            }
            return json(['code' => 0, 'msg' => $res['msg']]);
        }
        return json(['code' => 0, 'msg' => '操作失败']);
    }

}
