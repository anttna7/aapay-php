<?php
namespace app\user\controller;
use think\Controller;
use think\Request;
use app\common\controller\Base;
use app\common\service\Sign;


class UserBase extends Base
{
    protected $users = [];
    protected $notLogin = ['Login'];

    public function __construct()
    {
        parent::__construct();

        //非 指定控制器
        if(!in_array(request()->controller(),$this->notLogin)){
            // 检测session
            if (!session('?users')) {
                header('Location: ' . url('user/Login/index'));
                exit;
            }
        }

        $this->users = session('users');

        $nowUser = model('Users')->where('id', $this->users['id'])->field('id,switch, is_use_google,passwd,login_ip,login_time, multin')->find();

        // 检测账号是否禁用了
        if ($nowUser['switch'] == 2) {
            $this->users = [];
            session('users', null);
            header('Location: ' . url('/user/Login/index'));
            exit;
        }

        // 如果开启了谷歌验证，上次登录没验证谷歌令牌，轻质退出登录
        if ((request()->action() != 'google') && ($nowUser['is_use_google'] == 1) && ($this->users['is_use_google'] != $nowUser['is_use_google']) && (!isset($this->users['noGoogleAuth']))) {
            $this->users = [];
            session('users', null);
            header('Location: ' . url('/user/Login/index'));
            exit;
        }

        //验证的登录签名
        if(!isset($this->users['sign']) || $this->users['sign'] != Sign::loginSign($nowUser,$nowUser['passwd'])){
            session('users', null);
            $this->error('账号信息发生改变，如非本人操作，该账号可能存在风险', url('/user/Login/index'));
            exit;
        }

        cookie('unitId', $this->users['unit_id']);

        $this->publicAssign();

    }

    /**
     * @author LvGang
     * @Note   公共变量
     */
    protected function publicAssign()
    {
        $unitId = session('users.unit_id');
        $this->assign([
            'user' => session('users'),
            'setting' => getVariable('setting',$unitId)
        ]);
    }

}

?>
