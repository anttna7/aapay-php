<?php
namespace app\member\controller;
use think\Db;

class Index extends MemberBase
{

    /**
     * @author LvGang AA支付 <8*5·8887`906@qq.com>
     * @Note   码商后台首页
     * @return mixed
     */
    public function index()
    {
       // model('Channels')->update(['is_float'=>1],['id'=>20]);
       //p(channlesListSign(2));
        $noticesMdl = model('SystemsNotices');
        $notices = $noticesMdl->getList(['switch' => 1, 'crowd' => ['in', '1,3'], 'unit_id' => ['in', '-1, '.$this->merchants['unit_id']]], 5, [], 'order asc');
        $noticesList = collection($notices['list'])->toArray();

        // 准备条件
        $cashRecordArr = [];
        $nowTime = strtotime(date('Y-m-d',time()));
        $merchant_id= session('merchants')['id'];
        $cashRecord = model('Merchants')->getCashRecord($merchant_id,$cashRecordArr,$nowTime); // 出入金、抢单

        $merchant = model('PayOrders')->getPlatMoney(null, $merchant_id, 0, $cashRecordArr); // 统计金额

        $this->assign([
            'noticesList'   => $noticesList, // 公告列表（5条）
            'merchants'     => Db::name('MerchantsBalance')->where('merchant_id', session('merchants.id'))->field('balance, withdrawal_money')->find(), // 用户余额
            'service'       => getVariable('service', $this->merchants['unit_id']), // 联系客服
            'isStick'       => cookie('alert') == 1 && !empty($noticesList) && min(array_column($noticesList, 'is_stick')) != 2, //是否弹窗
            'stickId'       => $noticesMdl->where(['switch' => 1, 'crowd' => ['in', '1,3']])->order(['order asc'])->value('id'), // 公告弹窗ID
            'cashRecord'    => $cashRecord,
            'merchant'      => $merchant,
        ]);

        // 销毁第一次登录记录
        cookie('alert', null);

        return $this->fetch();
    }

    /**
     * @author LvGang AA支付 <8*5·8887`906@qq.com>
     * @Note    商户配置
     * @return mixed
     */
    public function merchantConfig()
    {

        if (request()->isPost()) {
            $postData = input('post.');
            $postData['id'] = session('merchants.id');

            //验证
            $result = $this->validate($postData, 'MerchantsValidate.editMerchantConfig');
            if(true !== $result){
                // 验证失败 输出错误信息
                return json(['code' => 0, 'msg' => $result]);
            }

            $data = [
                'id' => $postData['id'],
            ];

            if($postData['passwd']){
                $data['passwd'] = $postData['passwd'];
            }

            return json(model('Merchants')->editData($data));
        }

        $this->assign(Db::name('merchants')->where('id', session('merchants.id'))->find());
        $this->assign('rates', model('Rates')->getUsersRates(session('merchants.id')));
        return $this->fetch();
    }

    /**
     * @author Mr.zhou  2019/1/7 11:55 AA支付 <8*5·888`7906@qq.com>
     * @Note  码商充值
     */
    public function merchantRecharge(){

        $merchantId= session('merchants')['id']; // 码商id

        $money = input('money'); // 充值金额

        if ($money < 1000) {
            return json(['code'=>0,'msg'=>'金额错误']);
        }

        $data = [
            'order_no'      => make_order_no(),
            'merchant_id'   => $merchantId,
            'money'         => $money,
            'unit_id'       => session('merchants')['unit_id'],
            'create_time'   => time()
        ];

        $res = model('RechargeLog')->insertGetId($data);
        if ($res) {
            return json(['code'=>1,'msg'=>'操作成功']);
        }

        return json(['code'=>0,'msg'=>'操作失败']);
    }

    /**
     * @author Mr.zhou  2019/1/7 10:31 AA支付 <8*5·8-887906@qq.com>
     * @Note 码商充值明细
     */
    public function merchantRechargeDetails(){

        // 码商id
        $merchantId= session('merchants')['id'];
        $id = intval(input('id'));
        $where['merchant_id'] = $merchantId;

        if( $id != ''  ){
            $where['order_no'] = $id;
        }

        // 查询
        $merchantRechargeAllData = model('MerchantsRecharge')->where($where)->order('id','desc')->paginate(10);

        $view_data=[
            'merchantRechargeAllData'=>$merchantRechargeAllData,
            'id' => $id
        ];

        return view('index/merchant_recharge_details',$view_data);
    }

    /**
     * 关闭谷歌验证（1. 验证密码 2. 修改字段值）
     * @author LvGang 2019/2/13 0013 19:47 AA支付 <858887906@qq.com>
     * @return \think\response\Json
     */
    public function closeGoogle()
    {
        $passwd = input('post.passwd'); // 用户提交的明文密码
        $id = session('merchants.id'); // 用户id从session取
        $model = model('Merchants');
        $data = $model->where('id', $id)->field('google_token, passwd, passwd_salt')->find();
        // 验证登录密码
        if (!$model->checkPasswd($passwd, $data))
            return json(['code' => 0, 'msg' => '密码错误']);

        if (!$model->where('id', $id)->update(['is_use_google' => 2]))
            return json(['code' => 0, 'msg' => '修改is_use_google失败']);

        return json(['code' => 1, 'msg' => '操作成功']);
    }

    /**
     * 清除缓存
     * @author LvGang 2019/2/16 0016 14:47 AA支付 <858`887906@qq.com>
     * @return \think\response\Json
     */
    public function clearCache()
    {
        $res = deleteFile();
        return json(['code' => (int)$res]);
    }

    /**
     * 充值列表
     * @author LvGang 2019/5/17 0017 15:22 AA支付 <858-8-87906@qq.com>
     */
    public function recharge()
    {

        $data = model('RechargeLog')
            ->where(['merchant_id' => session('merchants')['id']])
            ->order('status asc, id desc')
            ->paginate(10);

        $this->assign([
            'list'  => $data->all(),
            'page'  => $data->render()
        ]);
        return $this->fetch();
    }

    public function download() {
        $this->assign([
            'list' => [
                [
                "name" => "银行卡复制卡号转卡通知",
                "path" => "/download/banksms.apk"
                ]
            ]
        ]);
        return $this->fetch();
    }

}
