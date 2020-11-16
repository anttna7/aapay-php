<?php
/**
 *
 * @User LvGang  2019/3/20 0020 11:59 AA支付 <858887906@qq.com>
 */

namespace app\socket\controller;


class Index
{

    public function index()
    {
        return json(['code' => 0, 'msg' => '访问404，请联系客服获取正确的访问地址，客服QQ：' . config('base.contact')['qq']]);
    }

}