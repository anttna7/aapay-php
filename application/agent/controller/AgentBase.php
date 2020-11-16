<?php
namespace app\agent\controller;
use think\Controller;
use think\Request;
use app\common\controller\Base;
use app\common\service\Sign;


class AgentBase extends Base
{
    protected $users = [];
    protected $notLogin = ['Login'];

    public function _initialize()
    {

        //非 指定控制器
        if(!in_array(request()->controller(),$this->notLogin)){
            // 检测session
            if (!session('?agents')) {
                header('Location: ' . url('agent/Login/index'));
                exit;
            }
            $this->users = session('agents');

            $nowAgent = model('Agents')->where('id', $this->users['id'])->field('id,switch, is_use_google,passwd,login_ip,login_time')->find();

            // 检测账号是否禁用了
            if ($nowAgent['switch'] == 2) {
                $this->users = [];
                session('agents', null);
                header('Location: ' . url('/agent/Login/index'));
                exit;
            }

            // 如果开启了谷歌验证，上次登录没验证谷歌令牌，轻质退出登录
            if ((request()->action() != 'google') && ($nowAgent['is_use_google'] == 1) && ($this->users['is_use_google'] != $nowAgent['is_use_google']) && (!isset($this->users['noGoogleAuth'])) ) {
                $this->users = [];
                session('agents', null);
                header('Location: ' . url('/agent/Login/index'));
                exit;
            }

            //验证的登录签名
            if(!isset($this->users['sign']) ||  $this->users['sign'] != Sign::loginSign($nowAgent,$nowAgent['passwd'])){
                $this->users = [];
                addAdminLog('账号信息发生改变，如非本人操作，该账号可能存在风险', 'login');
                session('agents', null);
                $this->error('账号信息发生改变，如非本人操作，该账号可能存在风险', url('/agent/Login/index'));
                exit;
            }

        }

        if(!in_array(request()->controller(),$this->notLogin)) {
            $this->publicAssign();
        }

    }

    /**
     * @author LvGang
     * @Note   公共变量
     */
    protected function publicAssign()
    {
       // p($this->users);
        $agentInfo = model('Agents')->where(['id'=>$this->users['id']])->find()->toArray();
        $this->assign([
            'agentInfo' => $agentInfo,
            'setting' => getVariable('setting')
        ]);
    }

}

?>
