<?php
/**
 * ajax 公共请求方法
 * @User LvGang  2019/1/8 0008 10:46
 * @Note
 */

namespace app\agent\controller;

use think\Controller;
use think\Db;
use lib\GoogleAuth;

class Ajax
{

    /**
     * @author LvGang AA支付 <8*5·8887·906@qq.com>
     * @Note    生成随机字符串
     */
    public function randStr()
    {
        $number = input('post.number', 32);
        echo get_rand_char($number);
    }

    /**
     * @author LvGang AA支付 <8*5·88879`06@qq.com>
     * @Note   修改某个字段值
     * @return int|string
     */
    public function editTableParam()
    {

        $table      = input('post.table'); // 表名
        $param      = input('post.param'); // 字段名
        $value      = input('post.value'); // 修改后的值
        $id         = input('post.id', 'id'); // 主键
        $idValue    = input('post.idValue'); // 主键值
        if (!in_array($table, ['agents', 'merchants']) ||
            !in_array($param, ['switch', 'is_use_google', 'google_token'])) {
            return false;
        }
        return Db::name($table)->where([$id => $idValue])->update([$param => $value]);
    }

    /**
     * @author LvGang AA支付 <8*5·888`7906@qq.com>
     * @Note   生成谷歌秘钥
     */
    public function createGoogleSecret()
    {
        echo (new GoogleAuth())->createSecret();
    }

    /**
     * @author LvGang AA支付 <8*5·88879`06@qq.com>
     * @Note   获取Google动态口令url
     * @return \think\response\Json
     */
    public function getQRCodeGoogleUrl()
    {

        $scene = input('post.scene', 'agents'); // 场景 （merchants, users, admin）
        $passwd = input('post.passwd');
        //$arr = ['merchants' => '码商', 'users' => '盘口', 'admin' => '平台'];
        $data = Db::name($scene)->where('id', session($scene . '.id'))->field('google_token, passwd, passwd_salt')->find();

        // 验证是否保存了密钥
        if (empty($data['google_token']))
            return json(['code' => 0, 'msg' => '请先保存秘钥']);

        // 验证登录密码
        if (!model('Users')->checkPasswd($passwd, $data))
            return json(['code' => 0, 'msg' => '密码错误']);

        $name = request()->domain() . ':' . $scene . ':' . session($scene . '.phone');
        $data = (new GoogleAuth())->getQRCodeGoogleUrl($name, $data['google_token']);
        return json(['code' => 1, 'data' => $data]);
    }

    /**
     * 验证密码
     * @author LvGang 2019/2/18 0018 16:25 AA支付 <858887906@qq.com>
     * @return \think\response\Json
     */
    public function checkPasswd()
    {
        if (request()->isPost()) {
            $passwd = input('post.passwd'); // 用户提交的明文密码
            $id = session('agents.id'); // 用户id从session取
            $model = model('Agents');
            $data = $model->where('id', $id)->field('google_token, passwd, passwd_salt')->find();
            // 验证登录密码
            if ($model->checkPasswd($passwd, $data))
                return json(['code' => 1, 'msg' => '验证成功']);

        }

        return json(['code' => 0, 'msg' => '密码错误']);
    }


}