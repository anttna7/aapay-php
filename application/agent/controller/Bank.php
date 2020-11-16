<?php
/**
 * @author xi 2019/1/8 10:29
 * @Note
 */
namespace app\agent\controller;
use app\user\controller\UserBase;
use app\common\model\AgentsBanks;
use think\Paginator;
use think\Cache;

class Bank extends AgentBase
{
    public function _empty(){

    }

    /**
     * @author xi 2019/1/15 14:23 AA支付 <85·8·*887`906@qq.com>
     * @Note   我的账户列表
     * @return \think\response\View
     * @throws \think\exception\DbException
     */
    public function index(){
        //实例化
        $userBanks = AgentsBanks::with('banks');

        $list = $userBanks->where(['user_id'=>$this->users['id']])->paginate(10);
        //p($list->toArray());

        //账户类型
        $bankTypeList = config('dictionary')['bank_type'];

        //获取银行列表
        $bankList = model('Banks')->bankList();

       // dump($bankTypeList);
        $view_data=[
            'accountList' => $list,
            'bankTypeList'=>$bankTypeList,
            'bankList'=>$bankList,
        ];

        //输出视图
        return view('bank/bankList',$view_data);
    }


    /**
     * @author xi 2019/1/15 15:45 AA支付 <85·8·*887906@qq.com>
     * @Note 添加收款账号
     * @return \think\response\Json
     */
    public function addAcount(){
        if (request()->isPost()) {
            $postData = input('post.');
            //dump($postData);die;

            //验证参数
            if($postData['account_type']==2){
                //类型为银行卡，验证是否选择银行卡
                $result = $this->validate($postData,'UserBanksValidate.addAcountBank');
            }else{
                $result = $this->validate($postData,'UserBanksValidate.addAcount');
            }
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            //组装数据
            $insertData = [
                'user_id'          => $this->users['id'],
                'bank_type'        => $postData['account_type'],
                'account_number'   => $postData['account_number'],
                'account_name'     => $postData['account_name'],
            ];

            if($insertData['bank_type']=='2'){
                $insertData['bank_id'] = $postData['bank_id'];
            }

            //插入收款账号
            $insertRes = model('AgentsBanks')->insert($insertData);

            if($insertRes){
                return json(['code'=>1,'msg'=>'恭喜您，成功添加收款账号']);
            }

        }
        return json(['code'=>-1,'msg'=>'添加失败']);


    }


    /**
     * @author xi 2019/1/16 11:30 AA支付 <85·8·*887906@qq.com>
     * @Note 删除商户数据
     * @return \think\response\Json
     */
    public function delAcount(){
        if (request()->isGet()) {
            $getData = input('get.','');

            //验证
            $result = $this->validate($getData,'UserBanksValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }


            $thisData = model('AgentsBanks')->Id($getData['id'])->UserId($this->users['id'])->delete();
            if($thisData){
                return json(['code'=>1,'msg'=>'成功删除数据']);
            }
        }
        return json(['code'=>-1,'msg'=>'获取信息失败']);
    }

    /**
     * @author xi 2019/2/12 20:32 AA支付 <85·8·*88790`6@qq.com>
     * @Note 验证收款账号唯一
     * @return \think\response\Json
     */
    public function isAccountNumber(){
        if (request()->isPost()) {
            $postData = input('post.','');

            if($postData['account_number']&&$postData['account_type']){
                $res = model('AgentsBanks')
                    ->where(['account_number'=>$postData['account_number'],'bank_type'=>$postData['account_type']])
                    ->find();
                if(empty($res)){
                    return json(['code'=>1,'msg'=>'success']);
                }
                return json(['code'=>0,'msg'=>'该账号已存在']);
            }

        }
        return json(['code'=>0,'msg'=>'收款账号不能为空']);
    }

}
