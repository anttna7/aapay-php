<?php
/**
 * @User LvGang  2019/1/10 0010 14:52
 * @Note 日志
 */

namespace app\common\model;

class AdminLog extends BaseModel
{

    // 1码商 2盘口 3平台
    protected $_port = [
        'member'    => 1,
        'user'      => 2,
        'admin'     => 3,
        'agent'     => 4
    ];

    // 根据操作模块从session种取数据
    protected $_session = [
        1   => 'merchants',
        2   => 'users',
        3   => 'admin',
        4   => 'agents'
    ];

    protected $_portShow = [
        1 => '码商',
        2 => '盘口',
        3 => '平台',
        4 => '代理'
    ];

    /**
     * @author LvGang
     * @Note  操作类型展示
     * @param $key
     * @param $value
     * @return string
     */
    public function getTypeShowAttr($key, $value)
    {
        return $value['type'] == 'action' ? '操作': '登录';
    }

    /**
     * 关联admin
     * @author LvGang 2019/5/23 0023 11:31 AA支付 <858887906@qq.com>
     * @return \think\model\relation\HasOne
     */
    public function admin()
    {
        return $this->hasOne('Admin', 'id', 'uid')->field('id, name');
    }

    /**
     * @author LvGang
     * @Note  操作端口展示
     * @param $key
     * @param $value
     * @return string
     */
    public function getPortShowAttr($key, $value)
    {
        return $this->_portShow[$value['port']];
    }

    /**
     * @author LvGang
     * @Note  录入日志记录
     * @param $info     操作内容
     * @param $type     类型 操作类型（login登录，action操作）
     * @param $extra    额外信息
     */
    public function addData($info, $type, $extra = [],$unitId=0)
    {
        $module = strtolower(request()->module());
        $post = $this->_port[$module];
        $user = session($this->_session[$post]);
        /*if (!empty($extra)) {
            $user = array_merge($user, $extra);
        }*/
        $this->insert([
            'uid'       => $user['id'],
            'username'  => $user['name'],
            'info'      => $info,
            'port'      => $post,
            'ip'        => request()->ip(),
            'type'      => $type,
            'log_json'  => json_encode($user),
            'create_time'=> time(),
            'unit_id'   =>$unitId
        ]);
    }

}