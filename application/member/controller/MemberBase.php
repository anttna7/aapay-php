<?php
namespace app\member\controller;
use think\Controller;
use app\common\controller\Base;
use think\Request;
use app\common\service\Sign;


class MemberBase extends Base
{
    protected $merchants = [];
    protected $notLogin = ['Login'];
    protected $setting =  [];

    public function __construct()
    {
        parent::__construct();

        if(!in_array(request()->controller(),$this->notLogin)) {
            // 检测session
            if (!session('?merchants')) {
                header('Location: ' . url('member/Login/index'));
                exit;
            }

            $this->merchants = session('merchants');

            $nowMerchant = model('Merchants')->where('id', $this->merchants['id'])->field('id,switch, is_use_google,passwd,login_ip,login_time,multin')->find();

            // 检测账号是否禁用了
            if ($nowMerchant['switch'] == 2) {
                $this->merchants = [];
                session('merchants', null);
                header('Location: ' . url('/member/Login/index'));
                exit;
            }

            // 如果开启了谷歌验证，上次登录没验证谷歌令牌，轻质退出登录
            if ((request()->action() != 'google') && ($nowMerchant['is_use_google'] == 1) && ($this->merchants['is_use_google'] != $nowMerchant['is_use_google']) && (!isset($this->merchants['noGoogleAuth']))) {
                $this->merchants = [];
                session('merchants', null);
                header('Location: ' . url('/member/Login/index'));
                exit;
            }

            // //验证的登录签名
            // if(!isset($this->merchants['sign']) ||  $this->merchants['sign'] != Sign::loginSign($nowMerchant,$nowMerchant['passwd'])){
            //     $this->merchants = [];
            //     session('merchants', null);
            //     $this->error('账号信息发生改变，如非本人操作，该账号可能存在风险', url('/member/Login/index'));
            //     exit;
            // }

            $this->publicAssign();

            cookie('unitId', $this->merchants['unit_id']);

            $this->setting = getVariable('setting',$this->merchants['unit_id']);
        }

    }

    /**
     * @author LvGang
     * 赋值公共变量
     */
    protected function publicAssign()
    {
        $unitId = session('merchants.unit_id');
        $this->assign([
            'member'    => session('merchants'),
            'setting'   => getVariable('setting',$unitId),
        ]);
    }



}
