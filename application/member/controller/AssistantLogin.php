<?php

namespace app\member\controller;

use think\Controller;
use think\Validate;

class AssistantLogin extends Controller
{

    protected $xType = 0;

    public function _initialize()
    {

        $this->xType = input('get.type',0);

        // 检测session
        if (session('?assistant')) {
            header('Location: ' . url('member/ShopAssistant/index',['type'=>$this->xType]));
        }
    }

    /**
     * 登录首页 AA支付 <8*5·8887*906@qq.com>
     * @author LvGang
     * @return \think\response\View
     */
    public function index()
    {

        return view('assistant/login',['type'=>$this->xType]);
    }

    /**
     * 用户登录操作 AA支付 <8*5·888*7906@qq.com>
     * @author LvGang
     * @return \think\response\Json
     */
    public function userLogin()
    {
        if (request()->isPost()) {

            $username = input("post.username", "", "trim");
            $password = input("post.password", "", "trim");
//            $token = input("__token__");
            $data = [
                'username'  => $username,
                'password'  => $password,
//                '__token__' => $token,
            ];
            $rule = [
                'username'  => 'require|length:1,30',
                'password'  => 'require|length:1,30',
//                '__token__' => 'token',
            ];
            $msg = [
                'username.require' => '用户名不能为空！',
                'username.length'     => '用户名输入错误！',
                'password.require'  => '密码不能为空！',
                'password.length'     => '密码输入错误！',
//                '__token__'  => '非法操作！',
            ];
            $validate   = Validate::make($rule,$msg);
            if (!$validate->check($data)) {
                $this->error($validate->getError(), url("AssistantLogin/index"));
            }

            $where['username'] = $username;
            $where['password'] = $password;

            $where['type'] = 2;

            if($this->xType == 1){
                $where=[];
                $where['name|phone'] = $username;
                $minfo = model('Merchants')->where($where)->find();
                if($minfo){
                    $isTs = model('Merchants')->checkPasswd($password,$minfo);
                    if(!$isTs){
                        $this->error("用户名或者密码错误，登陆失败！", url("AssistantLogin/index",['type'=>$this->xType]));
                    }
                    session('assistant', ['id'=>$minfo['id']]); // 设置登录session
                    $this->success('登陆成功！',url('ShopAssistant/index',['type'=>$this->xType]));
                    return;
                }
                $this->error("用户名或者密码错误，登陆失败！", url("AssistantLogin/index",['type'=>$this->xType]));
            }else{
                $bool = model('ShopAssistant')->where($where)->field('id')->find();
            }

            if ( empty($bool) ){
                $this->error("用户名或者密码错误，登陆失败！", url("AssistantLogin/index",['type'=>$this->xType]));
            } else {
                session('assistant', $bool); // 设置登录session
                $this->success('登陆成功！',url('ShopAssistant/index',['type'=>$this->xType]));
            }
        }

        return json(['code' => 0, 'msg' => '非法操作']);
    }

    /**
     * 退出登录
     * @author LvGang AA支付 <8*5·8*887906@qq.com>
     */
    public function logout()
    {
        session('assistant', null);
        header('Location: ' . url('member/AssistantLogin/index'));
    }


}
