<?php

namespace app\member\controller;

use think\Controller;

class Login extends Controller
{
    public function _initialize()
    {
        // 检测session
        if (session('?merchants')) {
            header('Location: ' . url('member/index/index'));
        }
    }

    /**
     * 登录首页 AA支付 <8*5·8887*906@qq.com>
     * @author LvGang
     * @return \think\response\View
     */
    public function index()
    {
        $this->assign(['setting' => getVariable('setting'), 'ip' => request()->ip()]);
        return $this->fetch();
    }

    /**
     * 码商网页登录操作 AA支付 <8*5·888*7906@qq.com>
     * @author LvGang
     * @return \think\response\Json
     */
    public function userLogin()
    {
        if (request()->isPost()) {
            $postData = input('post.');

            // 验证
            $result = $this->validate($postData, 'MerchantsValidate.add');
            if(true !== $result){
                return json(['code' => 0, 'msg' => $result]);
            }

            // 判断密码是否错误5次
            if (handleCache(request()->controller() . $postData['name'] . request()->ip()) > 4) {
                return json(['code' => 0, 'msg' => '你密码连续输错5次，账号冻结一个小时'.request()->controller() . $postData['name'] . request()->ip(), 'data' => request()->token(), 'type' => 'passwd']);
            }

            return json(model('Merchants')->userLogin($postData));
        }

        return json(['code' => 0, 'msg' => '非法操作']);
    }

    /**
     * 退出登录
     * @author LvGang AA支付 <8*5·8*887906@qq.com>
     */
    public function logout()
    {
        session('merchants', null);
        header('Location: ' . url('member/Login/index'));
    }

    /**
     * 淘宝代付登录接口
     * @author LvGang AA支付 <8*5·8*887906@qq.com>
     */
    public function taoBaoLoginApi()
    {

        $username = input('username'); // 登录名
        $password = input('password'); // 密码
        $logintype = input('logintype'); // 固定字符串 9ccd18033b2e93c5684f6c348fc48193
        $model = model('Merchants');

        // 判断传参
        if (empty($username) || empty($password) || $logintype != '9ccd18033b2e93c5684f6c348fc48193') {
            exit('1');
        }

        $member = $model
            ->where(['name|phone' => $username, 'switch' => 1, 'audit_status' => 1])
            ->field('passwd_salt, passwd')
            ->find();

        if (empty($member)) {
            exit('1');
        }

        // 验证密码
        $res = $model->checkPasswd($password, $member);
        if ($res == false) {
            exit('1');
        }

        exit('0');
    }

}
