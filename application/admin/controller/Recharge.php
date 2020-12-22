<?php
/**
 * @Author Quincy  2019/1/8 下午5:44 AA支付 <8·58`887`906@qq.com>
 * @Note 充值账号管理控制器
 */

namespace app\admin\controller;


class Recharge extends AdminBase
{
    /** 收款账号管理
     * @author xi 2019/5/16 15:19
     * @Note
     * @return \think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function account(){
        //收款账户列表
        $list = model('RechargeAccounts')->UnitId($this->unitId)->paginate(10, true);

        foreach($list as $k=>$v){
            $list[$k]['account_count_money'] = model('RechargeLog')->where(['recharge_accounts_id'=>$v['id'],'status'=>1])->value('SUM(money)');
        }

        //银行列表
        $bankList = model('Banks')->field('id,name')->select();
        $view_data = [
            'list'      => $list->all(), // 数据列表
            'page'      => $list->render(), // 分页
            'bankList'  => $bankList
        ];
        return view('recharge/account_list', $view_data);
    }


    /** 添加收款账号
     * @author xi 2019/5/16 15:54
     * @Note
     * @return \think\response\Json
     */
    public function addAccount(){
        $postData = input('post.','');
        if(empty($postData)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }
        $postData['unit_id'] = session('admin')['unit_id'];

        //校检账号
        $is = model('RechargeAccounts')->where(['unit_id'=>$postData['unit_id'],'type'=>$postData['type'],'account'=>$postData['account']])->find();
        if($is){
            return json(['code'=>0,'msg'=>'添加失败,已存在收款账号']);
        }
        $data = [
            'unit_id' =>$postData['unit_id'],
            'name' =>$postData['name'],
            'type' =>$postData['type'],
            'account' =>$postData['account'],
            'text' =>$postData['txt'],
            'create_time' =>time(),
        ];
        if($postData['type']==2){
            $data['bank_id'] = $postData['bank'];
        }
        $id = model('RechargeAccounts')->insertGetId($data);
        if($id>0){
            return json(['code'=>1,'msg'=>'添加成功']);
        }

        return json(['code'=>0,'msg'=>'添加失败']);
    }


    /** 删除收款账号
     * @author xi 2019/5/16 16:22
     * @Note
     * @return \think\response\Json
     */
    public function delAccount(){
        $id = input('post.id','');
        if(empty($id)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }
        $is = model('RechargeAccounts')->where(['unit_id'=>session('admin')['unit_id'],'id'=>$id])->delete();
        if($is){
            return json(['code'=>1,'msg'=>'删除成功']);
        }
        return json(['code'=>1,'msg'=>'删除失败']);
    }

    /**
     * @author xi 2019/5/16 21:02
     * @Note    码商充值记录
     * @return \think\response\View
     */
    public function recharge(){

        //查找过期订单，设置过期，修改状态
        model('RechargeLog')->update(['status'=>2],['status'=>0,'create_time'=>[ '<=', time()-24*60*60 ]]);

        $adminId = session('admin')['id'];
        $unit_id = $this->getUnitId(session('admin')['name']);
        $unit_id_val = $this->getUnitIdVal(session('admin')['name']);;

        $order_no = input('get.order_no','');
        $sTime = input('get.st','');
        $tTime = input('get.tt','');

        $merchnat_id = input('get.merchnat_id','');
        $recharge_accounts_id = input('get.recharge_accounts_id','');

        //p($sTime.'|'.$tTime);
        $where = [];
        if ($sTime && $tTime) {
            $where['create_time'] = ['between time', [$sTime, $tTime]];
        }

        if($merchnat_id){
            $where['merchant_id'] = model('Merchants')->where(['name'=>$merchnat_id])->whereOr(['phone'=>$merchnat_id])->value('id');
        }

        if($order_no){
            $where['order_no'] = $order_no;
        }

        if($recharge_accounts_id){
            $where['recharge_accounts_id'] = $recharge_accounts_id;
        }
        // 当前用户是分站
        if ($unit_id) {
            $where['unit_id'] = $unit_id_val;
        }
        
        //收款账户列表
        $accountlist = model('RechargeAccounts')->with('banks')->where(['unit_id'=>$unit_id_val])->select();

        $list = model('RechargeLog')->with('merchants')->UnitId($unit_id_val)->where($where)->order('create_time desc')->paginate(10, true);

        $balance = model('MerchantsBalance')->balanceInfo($adminId);
        //今日订单总
        $allLog = model('RechargeLog')->UnitId($unit_id_val)->field('count(id),sum(money),sum(money_true)')->find();

        $merchnatLog = [];

        if(isset($where['merchant_id']) && $where['merchant_id'] > 0 ){
            //今日订单总
            $merchnatLog = model('RechargeLog')->where(['merchant_id'=>$where['merchant_id']])->field('count(id),sum(money),sum(money_true)')->find();
            $merchnatLog['m_name'] = model('Merchants')->where(['id'=>$where['merchant_id']])->value('name');
        }
        $view_data = [
            'list'      => $list->all(), // 数据列表
            'page'      => $list->render(), // 分页
            'accountlist' =>$accountlist,
            'balance' => $balance,
            'allLog' =>$allLog,
            'merchnatLog'=>$merchnatLog,
            'unit_id'=>$unit_id_val,
            'comment' => ($unit_id_val)
        ];
        return view('recharge/recharge_list', $view_data);
    }

    /**
     * @author Mr.zhou  2019/1/7 11:55 AA支付 <8*5·888`7906@qq.com>
     * @Note  分站充值
     */
    public function recharge_save(){

        $merchantId= session('admin')['id']; // 分站id

        $money = input('money'); // 充值金额

        if ($money < 1000) {
            return json(['code'=>0,'msg'=>'金额错误']);
        }

        $data = [
            'order_no'      => make_order_no(),
            'merchant_id'   => $merchantId,
            'money'         => $money,
            'unit_id'       => session('admin')['id'],
            'create_time'   => time()
        ];

        $res = model('RechargeLog')->insertGetId($data);
        if ($res) {
            return json(['code'=>1,'msg'=>'操作成功']);
        }

        return json(['code'=>0,'msg'=>'操作失败']);
    }

    /** 下发充值
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function accountLog(){
        $id = input('post.id','');
        $accountId = input('post.account_id','');
        $money = input('post.money','');

        if(empty($id) || empty($accountId)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        if($money<= 0 ){
            return json(['code'=>0,'msg'=>'上分充值失败']);
        }

        //管理员确认码商上分

        //银行列表
        $bankList = model('Banks')->field('id,name')->select();

        $unit_id = $this->getUnitId(session('admin')['name']);
        $unit_id_val = $this->getUnitIdVal(session('admin')['name']);
        // if (!$unit_id_val) {
        //     $unit_id_val = -1;
        // }
       $accountInfo = $is = model('RechargeAccounts')->UnitId($unit_id_val)->where(['id'=>$accountId])->find();

        $info = '姓名：【'.$accountInfo['name'].'】<br/>账号:【'.$accountInfo['account'].'】';
        if($accountInfo['type']==2){
            $info .= '<br/>银行名称：';
            foreach($bankList as $k=>$v){
                if($accountInfo['bank_id'] == $v['id']){
                    $info .= '【'.$v['name'].'】';
                }
            }
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id,'status'=>4])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($unit_id && $thisinfo['unit_id'] != $unit_id_val) {
            return json(['code'=>0,'msg'=>'不能下发其他分站的充值信息！']);
        }
        if($unit_id && $thisinfo['unit_id'] == $thisinfo['merchant_id']) {
            return json(['code'=>0,'msg'=>'不能下发自己发起的充值信息！']);
        }
        // 不是总后台，扣减当前充值方余额
        if ($unit_id) {
            $unit_balance_res =  model('MerchantsBalance')->where(['merchant_id'=>$unit_id_val])->find();
            $unit_balance = $unit_balance_res['balance'];
            if ($unit_balance < $thisinfo['money']) {
                return json(['code'=>0, 'msg'=>'分站余额不足2']);
            }
            $unitRecords = [
                'type'         => 1,
                'scene'        => 2,
                'merchant_id'  => $unit_id_val,
                'before_money' => $unit_balance_res['balance'],
                'money'        => $money,
                'after_money'  => $unit_balance_res['balance'] - $money,
                'source_table' => 'merchants',
                'data_id'      => $id,
                'descript'     => '分站['.$unit_id_val.']确认上分，扣除' . $money,
                'extra'        => '',
                'create_time'  => time()
            ];
            $res = model('MerchantsBalance')->operationBalance($unit_id_val,$money,'reduce',$unitRecords);
            if($res['code']!=1){
                return json(['code'=>0, 'msg'=>'扣减分站余额失败！']);
            }
        }
        $balanceMechantId = $thisinfo['merchant_id'];
        // ** 判断是否是给分站充值，当给分站充值时，充值账户为unit_id
        $adminUnitId = model("Admin")->getUnitIdValById($thisinfo['merchant_id']);
        if ($adminUnitId) {
            $balanceMechantId = $adminUnitId;
        }
        // *
        //c查找码商余额信息
        $balance = model('MerchantsBalance')->where(['merchant_id'=>$balanceMechantId])->find();
        // 如果余额信息不存在，创建基础记录。
        if (!$balance) {
            $balance = model('MerchantsBalance')->insertBalance($balanceMechantId);
        }
        $records = [
            'type'         => 1,
            'scene'        => 2,
            'merchant_id'  => $balanceMechantId,
            'before_money' => $balance['balance'],
            'money'        => $money,
            'after_money'  => $balance['balance'] + $money,
            'source_table' => 'merchants',
            'data_id'      => $id,
            'descript'     => '管理员确认充值上分' . $money,
            'extra'        => '',
            'create_time'  => time()
        ];
        // 更新对方余额;
        $res = model('MerchantsBalance')->operationBalance($balanceMechantId,$money,'add',$records);
        if($res['code']==1){
            //修改充值订单
            model('RechargeLog')->update(
                [
                    'status'=>1,
                    'money_true'=>$money,
                ],[
                'id'=>$id,
                'status'=>4
            ]);

            //写入操作记录
            model('AdminLog')->addData(session('admin')['name'].'处理充值上分，充值订单：【'.$thisinfo['order_no'].'】，金额：【'.$money.'】','action',session('admin'),session('admin')['unit_id']);

            //更新码商余额
            (new \app\common\service\Account())->updataMerchantBalancePool(session('admin')['unit_id'],$balanceMechantId,$money,'add');

            return json(['code'=>1,'msg'=>'上分处理成功']);
        }

        return json(['code'=>0,'msg'=>'fail->上分处理失败']);
    }

    /** 提供充值账户
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function recharge_account(){
        $id = input('post.id','');
        $accountId = input('post.account_id','');
        $money = input('post.money','');

        if(empty($id) || empty($accountId)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        if($money<= 0 ){
            return json(['code'=>0,'msg'=>'上分充值失败']);
        }

        //管理员确认码商上分

        //银行列表
        $bankList = model('Banks')->field('id,name')->select();

        $unit_id = $this->getUnitId(session('admin')['name']);
        $unit_id_val = $this->getUnitIdVal(session('admin')['name']);
        $accountInfo = $is = model('RechargeAccounts')->UnitId($unit_id_val)->where(['id'=>$accountId])->find();

        $info = '姓名：【'.$accountInfo['name'].'】<br/>账号:【'.$accountInfo['account'].'】';
        if($accountInfo['type']==2){
            $info .= '<br/>银行名称：';
            foreach($bankList as $k=>$v){
                if($accountInfo['bank_id'] == $v['id']){
                    $info .= '【'.$v['name'].'】';
                }
            }
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id,'status'=>0])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($unit_id && $thisinfo['unit_id'] != $unit_id_val) {
            return json(['code'=>0,'msg'=>'不能下发其他分站的充值信息！']);
        }
        if($unit_id && $thisinfo['unit_id'] == $thisinfo['merchant_id']) {
            return json(['code'=>0,'msg'=>'不能下发自己发起的充值信息！']);
        }
        //修改充值订单
        model('RechargeLog')->update(
            [
                'status'=>3,
                'type'=>$accountInfo['type'],
                'recharge_accounts_id'=>$accountId,
                'info'=>$info,
                'account'=>$accountInfo['account']
            ],[
            'id'=>$id,
            'status'=>0
        ]);

        return json(['code'=>1,'msg'=>'发送收款账号成功']);
    }
    /** 提供汇款审核
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function recharge_apply(){
        $id = input('post.id','');
        $accountId = input('post.account_id','');
        $money = input('post.money','');

        if(empty($id) || empty($accountId)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        if($money<= 0 ){
            return json(['code'=>0,'msg'=>'上分充值失败']);
        }

        //管理员确认码商上分

        //银行列表
        $bankList = model('Banks')->field('id,name')->select();

        $unit_id = $this->getUnitId(session('admin')['name']);
        $unit_id_val = $unit_id;
        if (!$unit_id_val) {
            $unit_id_val = -1;
        }
       $accountInfo = $is = model('RechargeAccounts')->UnitId($unit_id)->where(['id'=>$accountId])->find();

        $info = '姓名：【'.$accountInfo['name'].'】<br/>账号:【'.$accountInfo['account'].'】';
        if($accountInfo['type']==2){
            $info .= '<br/>银行名称：';
            foreach($bankList as $k=>$v){
                if($accountInfo['bank_id'] == $v['id']){
                    $info .= '【'.$v['name'].'】';
                }
            }
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id,'status'=>3])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($unit_id && $thisinfo['unit_id'] != $unit_id) {
            return json(['code'=>0,'msg'=>'不能处理其他分站的充值信息！']);
        }
        if($unit_id && $thisinfo['unit_id'] != $thisinfo['merchant_id']) {
            return json(['code'=>0,'msg'=>'只能处理自己发起的充值信息！']);
        }
        //修改充值订单
        model('RechargeLog')->update(
            [
                'status'=>4,
            ],[
            'id'=>$id,
            'status'=>3
        ]);

        return json(['code'=>1,'msg'=>'发送汇款审核成功']);
    }
    /** 驳回请求
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function recharge_refuse(){

        $merchant_id = session('admin')['id'];
        $id = input('post.id','');

        if(empty($id)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }
        $unit_id = $this->getUnitId(session('admin')['name']);
        $unit_id_val = $unit_id;
        if (!$unit_id_val) {
            $unit_id_val = -1;
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($unit_id && $thisinfo['unit_id'] != $unit_id) {
            return json(['code'=>0,'msg'=>'不能处理其他分站的充值信息！']);
        }
        if($thisinfo['status'] == 1) {
            return json(['code'=>0,'msg'=>'已上分的记录无法驳回！']);
        }
        //修改充值订单
        model('RechargeLog')->update(
            [
                'status'=>5,
            ],[
            'id'=>$id
        ]);

        return json(['code'=>1,'msg'=>'驳回成功']);
    }
    /**
     * 删除码商充值记录
     * @return \think\response\Json
     */
    public function del()
    {
        if ($this->request->isPost()) {
            $postData = input('post.');
            $where = [
                'id' => $postData['id'],
                'status' => ['neq', 1], // 已完成
            ];
            $res = model('RechargeLog')->where($where)->delete();
            //echo model('RechargeLog')->getLastSql();exit;
            if ($res > 0) {
                addAdminLog('删除码商充值记录，编号为' . $postData['id']);
                return json(['code' => 1, 'msg' => '删除成功']);
            }
        }
        return json(['code' => 0, 'msg' => '操作失败']);
    }

}
