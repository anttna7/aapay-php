<?php
/**
 * @User LvGang  2019/1/19 0019 18:37
 * @Note 日志
 */

namespace app\member\controller;


class Log extends MemberBase
{

    /**
     * @author LvGang AA支付 <8*5·888*7906@qq.com>
     * @Note   日志首页
     * @return mixed
     */
    public function index()
    {
        $act = input('act', 'login');
        $config = [];
        $config['query']['act'] = $act;
        $this->assign(model('AdminLog')->getList(['uid' => session('merchants.id'), 'type' => $act, 'port' => 1], 10, $config, 'id desc'));
        return $this->fetch();
    }

}