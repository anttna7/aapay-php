<?php
/**
 * @Author Quincy  2019/1/10 上午11:58
 * @Note 码商控制器
 */

namespace app\agent\controller;

use app\common\model\Agents;

use xh\library\session;

class Agent extends AgentBase
{

    /**
     * @Author Quincy  2019/1/10 下午1:39 AA支付 <85-8、887906@qq.com>
     * @Note 下级代理管理列表
     */
    public function index()
    {

        $name = trim(input('get.name',''));
        $status = trim(input('get.status',''));
        $auditStatus = trim(input('get.audit_status',''));

        $tid = $this->users['id'];
        //p($tid);

        $where = ['tid'=>$tid];
        if($name) {
            $mer = (new Agents())->where(['name'=>$name])->whereOr(['phone'=>$name])->whereOr(['id'=>$name])->field('id')->find();
            if($mer) $where['id'] =['eq',$mer['id']];
        }
        if($status) $where['switch'] = ['eq',$status];
        if($auditStatus) $where['audit_status'] = ['eq',$auditStatus];

        $data = (new Agents())->getAgents($where);
        return view('agent/index',['data'=>$data]);
    }

    /** 添加马上代理页面
     * @author xi 2019/6/4 14:11
     * @Note
     * @return \think\response\View
     */
    public function addMerchnatView(){
        $agent_id = session('agents')['id'];
        //p(session('agents'));
        $channels = model('Rates')->getUsersRates($agent_id, 3);
        return view('agent/add',['channels'=>$channels]);
    }

    /**
     * @Author Quincy  2019/1/10 下午1:45 AA支付 <8-5-8887906@qq.com>
     * @Note 添加下级代理
     */
    public function addMerchant()
    {
        $is_tid = model('Agents')->where(['id'=>$this->users['id']])->value('is_tid');
       if($is_tid<1){
           return json(['status'=>0,'msg'=>'无添加下级代理的权限']);
       }
        $pdata['name'] = trim(input('post.name',''));
        $pdata['passwd'] = trim(input('post.passwd',''));
        $pdata['phone'] = trim(input('post.phone',''));
        $pdata['switch'] = trim(input('post.switch',''));
        $pdata['audit_status'] = trim(input('post.audit_status',''));
        $pdata['tid'] = $this->users['id'];
        $pdata['unit_id'] = $this->users['unit_id'];
        $rate = trim(input('post.rate',''));

        // p($rate);

        $model = new Agents();

        if(!$pdata['name']) return json(['status'=>0,'msg'=>'用户名称未填写']);
        $nameRow = $model->where(['name'=>$pdata['name']])->find();
        if($nameRow) return json(['status'=>0,'msg'=>'该用户名称已存在，请重新输入']);
        if(!$pdata['passwd']) return json(['status'=>0,'msg'=>'密码未填写']);
        if(!is_phone($pdata['phone'])) return json(['status'=>0,'msg'=>'手机号码格式不正确']);
        $phoneRow = $model->where(['phone'=>$pdata['phone']])->find();
        if($phoneRow) return json(['status'=>0,'msg'=>'该手机号码已存在，请重新输入']);
        if(!in_array($pdata['switch'],[1,2])) return json(['status'=>0,'msg'=>'请输入合法的账户状态']);
        if(!in_array($pdata['audit_status'],[1,2])) return json(['status'=>0,'msg'=>'请输入合法的审核状态']);
        $rate = $model->dealRate($rate);
        if($rate === false || !is_array($rate) || empty($rate)) return json(['status'=>0,'msg'=>'请输入合法的费率设置']);

        $result = $model->addAgentData($pdata,$rate);

        if($result['code'] != 1) return json(['status'=>0,'msg'=>$result['msg']]);

        return json(['status'=>1,'msg'=>'添加成功']);
    }

    public function editMerchnatView(){
        $merchantId =  input('get.merchant_id',0);
        $data = (new Agents())->getOneAgent($merchantId)->toArray();
        if(!$data || $data['tid']!=$this->users['id']){
            return json(['code'=>0,'msg'=>'找不到相关信息']);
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
        return view('agent/edit',['channels'=>$channels,'merchnatData'=>$data,'agnetRates'=>$agnetRates,'myRate'=>$myRate]);
    }

    /**
     * @Author Quincy  2019/1/15 下午5:07 AA支付 <85-8·88·7906@qq.com>
     * @Note 修改状态
     */
    public function editSwitch()
    {
        $merchantId = input('post.merchant_id',0);

        $merchant = (new Agents())->where(['id'=>$merchantId,'tid'=>$this->users['id']])->find();
        if(!$merchant)  return json(['status'=>0,'msg'=>'用户id不存在']);

        $result = (new Agents())->updateSwitch($merchant);

        if($result !== 1) return json(['status'=>0,'msg'=>$result]);

        return json(['status'=>1,'msg'=>'更新成功']);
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
        $rate = trim(input('post.rate',''));
        //p($name);
        $merchant = model('Agents')->where(['id'=>$merchantId,'tid'=>$this->users['id']])->find();
        if(!$merchant)  return json(['status'=>0,'msg'=>'用户id不存在']);
        if(!$name) return json(['status'=>0,'msg'=>'用户名称未填写']);
        if($merchant['name']!== $name){
            $nameRow = model('Agents')->where(['name'=>$name])->find();
            if($nameRow) return json(['status'=>0,'msg'=>'该用户名称已存在，请重新输入']);
        }
        if(!is_phone($phone)) return json(['status'=>0,'msg'=>'手机号码格式不正确']);
        if($merchant['phone'] != $phone){
            $phoneRow = model('Agents')->where(['phone'=>$phone])->find();
            if($phoneRow) return json(['status'=>0,'msg'=>'该手机号码已存在，请重新输入']);
        }
        if(!in_array($switch,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的账户状态']);
        if(!in_array($auditStatus,[1,2])) return json(['status'=>0,'msg'=>'请输入合法的审核状态']);
        $rate = model('Agents')->dealRate($rate);
        if($rate === false || !is_array($rate) || empty($rate)) return json(['status'=>0,'msg'=>'请输入合法的费率设置']);


        $result = model('Agents')->updateAgent($name,$passwd,$phone,$weight,$switch,$auditStatus,$rate,$merchant);

        if($result['code'] != 1) return json(['status'=>0,'msg'=>$result['msg']]);

        return json(['status'=>1,'msg'=>'更新成功']);
    }

    /** 给下级代理转赠余额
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
            $res = model('AgentsBalance')->gift($agentId,$money);
            if($res['code'] == 1){
                return json(['code' => 1, 'msg' => 'success']);
            }
            return json(['code' => 0, 'msg' => $res['msg']]);
        }
        return json(['code' => 0, 'msg' => '操作失败']);
    }


}
