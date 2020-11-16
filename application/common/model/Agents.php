<?php
/**
 * 盘口用户
 * Class UserWithdrawal
 * @package app\member\model
 */
namespace app\common\model;
use lib\GoogleAuth;
use traits\model\SoftDelete;
use app\common\service\Sign;

class Agents extends BaseModel
{

    use SoftDelete;
    protected $deleteTime = 'delete_time';

    // 账户状态
    public $_switch = [
        1 => '正常',
        2 => '禁止'
    ];

    // 审核状态
    public $_auditStatus = [
        1 => '已审核',
        2 => '未审核'
    ];

    /**
     * @author LvGang
     * @Note   用户名查询
     * @return mixed
     */
    protected function scopeSwitch($query, $switch)
    {
        if ($switch) {
            $query->where(['switch' => $switch]);
        }
        return $query;
    }

    public function scopeUserId($query, $userId)
    {
        if ($userId) {
            $query->where(['id' => $userId]);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   关联金额表 一对一
     * @return \think\model\relation\HasOne
     */
    public function agentsBalance()
    {
        return $this->hasOne('AgentsBalance', 'agent_id', 'id');
    }

    /**
     * @author LvGang
     * @Note   关联费率表 一对多
     * @return \think\model\relation\hasMany
     */
    public function rates()
    {
        return $this->hasMany('Rates', 'agent_id', 'id');
    }

    /**
     * @author LvGang
     * @Note   登录时间输出转换
     * @return false|string|null
     */
    public function getLoginTimeShowAttr($key, $value)
    {
        return $value['login_time'] ? date('Y-m-d H:i:s', $value['login_time']) : null;
    }

    /**
     * @author LvGang
     * @Note 用户登录
     * @param array $data   包含用户名(name)，密码(passwd)，谷歌口令(googleCode)
     * @return array
     */
    public function userLogin(array $data)
    {

        $row = $this->where(['name|phone' => $data['name']])->field('id, name, phone, passwd, audit_status, switch, passwd_salt, is_use_google, google_token,unit_id')->find();
        $returnData = [
            'id'    => $row['id'],
            'name'  => $row['name'],
            'phone' => $row['phone'],
            'unit_id' => $row['unit_id'],
            'passwd' => $row['passwd'],
            'is_use_google'=>$row['is_use_google']
        ];

        if (empty($row)) {
            return ['code' => 0, 'msg' => '用户不存在', 'data' => request()->token(), 'type' => 'name'];
        }  elseif ($row['audit_status'] == 2) {
            return ['code' => 0, 'msg' => '账号未审核，请联系管理员', 'data' => request()->token(), 'type' => 'name'];
        } elseif ($row['switch'] == 2) {
            return ['code' => 0, 'msg' => '账号被禁用了', 'data' => request()->token(), 'type' => 'name'];
        } elseif (!$this->checkPasswd($data['passwd'], $row)) {
            // 记录用户密码输错次数 一个小时内输错5次，限制一个小时不能登录
            $lastTime = handleCache(request()->controller() . $data['name'] . request()->ip()); // 上次次数
            handleCache(request()->controller() . $data['name'] . request()->ip(), 'set', $lastTime + 1, 3600);
            return ['code' => 0, 'msg' => '密码错误', 'data' => request()->token(), 'type' => 'passwd'];
        } elseif ($row['is_use_google'] == 1 && !isset($data['googleCode'])) {
            $returnData['google_token'] = $row['google_token'];
            return ['code' => -1, 'msg' => '开启谷歌验证', 'data' => request()->token()];
        } elseif ($row['is_use_google'] == 1 && isset($data['googleCode'])) {
            return $this->checkGoogleAuth($data, $row->toArray());
        } else {
            $this->loginSuccess($data['name'], $returnData);
            return ['code' => 1, 'msg' => '登录成功', 'data' => url('/agent/index/index')];
        }

    }


    /**
     * @author LvGang
     * @Note  验证google口令
     * @param array $data   用户提交的数据
     * @param array $user   用户个人信息
     * @return array
     */
    private function checkGoogleAuth(array $data, array $user)
    {
        $res = (new GoogleAuth)->verifyCode($user['google_token'], $data['googleCode'], 2);
        if (!$res)
            return ['code' => 0, 'msg' => '口令验证失败', 'data' => request()->token(), 'type' => 'googleCode'];

        $this->loginSuccess($data['name'], $user);
        return ['code' => 1, 'msg' => '登录成功', 'data' => url('/agent/index/index')];
    }

    /**
     * @author LvGang
     * @Note  验证密码
     * @param string $passwd    用户提交的明文密码
     * @param array  $data      用户数据 包含 加密后的密码、盐值
     * @return bool
     */
    public function checkPasswd($passwd, $data)
    {
        return $data['passwd'] == md5($data['passwd_salt'] . $passwd);
    }


    /**
     * @author LvGang
     * @Note  登录成功后的操作
     * @param $data         用户登录账号
     * @param $user         用户个人信息
     */
    private function loginSuccess($name, $user)
    {
        //是否强制开启google口令
        $setting = getVariable('setting',$user['unit_id']);
        $mustGoogleAuth = isset($setting['mustGoogleAuth'])?$setting['mustGoogleAuth']:0;
        if($mustGoogleAuth == 1 && $user['is_use_google']==2){
            //强制开启google口令
            $this->update(['is_use_google'=>1],['id'=>$user['id']]);
            $user['noGoogleAuth'] = 1;
        }

        //生成签名
        $user['login_ip'] = request()->ip();
        $user['login_time'] = time();
        $user['sign'] = Sign::loginSign($user,$user['passwd']);
        unset($user['passwd']);
        session('agents', $user); // 设置登录session
        cookie('alert', 1); // 设置第一次登录标识（第一次登录公告弹窗）
        handleCache($name . $user['login_ip'], 'del'); // 清除登录密码错误次数缓存

        // 更新登录信息
        $this->where('id', $user['id'])->update([
            'login_ip'  => $user['login_ip'],
            'login_time'  => $user['login_time'],
        ]);

        addAdminLog($user['name'] . '登录', 'login'); // 登录日志


    }

    /**
     * @author LvGang
     * @Note  添加代理用户    操作三张表 ln_agents（代理表）、ln_agents_balance（代理金额表）、ln_rates（费率设置表）
     * @param $user     用户数据
     * @param $channels 渠道数据
     */
    public function addData(array $agent, array $channels)
    {
        // 组装用户数据
        $encryptionPasswd = model('Merchants')->encryptionPasswd($agent['passwd']);
        $agent['passwd'] = $encryptionPasswd['passwd'];
        $agent['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        $agent['mch_id'] = $this->getMchId();
        $agent['mch_key'] = get_rand_char(32);
        $agent['create_time'] = time();

        $this::startTrans(); // 启动事务
        try{
            // 1. 盘口用户表
            $agent_id = $this->insertGetId($agent);
            if (!$agent_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '代理表增加失败'];
            }

            // 2. 用户金额表
            $balance_id = model('AgentsBalance')->insertGetId(['agent_id' => $agent_id]);
            if (!$balance_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '金额表增加失败'];
            }

            //删除已有的费率信息
            model('Rates')->where(['agent_id'=>$agent_id])->delete();

            // 3. 费率设置表
            if (!empty($channels)) {
                foreach ($channels as $k => $v) {
                    $ratesData[] = [
                        'type'          => '3',
                        'channel_id'    => $k,
                        'rate'          => $v,
                        'agent_id'       => $agent_id,
                        'create_time'   => time()
                    ];
                }
                $ratesId = model('Rates')->insertAll($ratesData);
                if (!$ratesId) {
                    $this::rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '费率设置表增加失败'];
                }
            } else {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '费率数据错误'];
            }

            // 添加日志
            addAdminLog('新增代理用户。手机号码为:' . $agent['phone'] . '的用户', 'action', array_merge($agent, $channels));

            $this::commit(); // 提交事务
            return ['code' => 1, 'msg' => '添加成功'];
        } catch (\Exception $e) {
            $this::rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

    }

    /**
     * @author LvGang
     * @Note   获取商户id
     * @return int
     */
    public function getMchId()
    {
        $number = mt_rand(10000, 99999);
        $number += 1000000;
        do {
            $isset = $this->where(['mch_id' => $number])->value('mch_id');
        } while ($isset);

        return $number;
    }

    /**
     * @author LvGang
     * @Note   更新数据 （不牵扯关联的金额表和费率表用这个方法）
     * @param $data
     * @return array
     */
    public function editData($data)
    {
        if (empty($data['id']))
            return ['code' => 0, 'msg' => '非法操作'];
        if (empty($data['passwd'])) { // 没设置密码值不修改密码
            unset($data['passwd']);
        } elseif (!empty($data['passwd'])) { //修改密码
            $encryptionPasswd = model('Merchants')->encryptionPasswd($data['passwd']);
            $data['passwd'] = $encryptionPasswd['passwd'];
            $data['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        }
        $res = $this->isUpdate(true)->save($data);
        if (!$res)
            return ['code' => 0, 'msg' => '保存失败'];

        return ['code' => 1, 'msg' => '保存成功'];
    }

    /**
     * @author LvGang
     * @Note   平台端修改数据 （会修改关联的费率表）
     * @param array $users      用户数据
     * @param array $channels   费率数据
     * @return array
     */
    public function adminUpdate(array $users, array $channels)
    {

        // 组装用户数据
        if (!empty($users['passwd'])) {
            $encryptionPasswd = model('Merchants')->encryptionPasswd($users['passwd']);
            $users['passwd'] = $encryptionPasswd['passwd'];
            $users['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        } else {
            unset($users['passwd']);
        }
        $users['update_time'] = time();

        $this::startTrans(); // 启动事务
        try{
            // 1. 盘口用户表
            $user_id = $this->isUpdate(true)->save($users);
            if (!$user_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '用户表增加失败'];
            }

            // 2. 费率设置表
            if (!empty($channels)) {
                $selectRates = model('Rates')->where(['agent_id' => $users['id'], 'type' => '3'])->field('id, channel_id, rate, agent_id')->select();
                if (!empty($selectRates)) {
                    $selectRates = collection($selectRates)->toArray();
                    foreach ($selectRates as $k => $v) {
                        if (isset($channels[$v['channel_id']])) {
                            $selectRates[$k]['rate'] = $channels[$v['channel_id']];
                            $selectRates[$k]['update_time'] = time();
                            unset($channels[$v['channel_id']]);
                        }
                    }

                    $ratesId = model('Rates')->saveAll($selectRates);
                    if (!$ratesId) {
                        $this::rollback(); // 回滚事务
                        return ['code' => 0, 'msg' => '费率设置表操作失败'];
                    }
                }

                // 如果新增了渠道，新增费率记录
                if (!empty($channels)) {
                    foreach ($channels as $k => $v) {
                        $ratesData[] = [
                            'type'          => '3',
                            'channel_id'    => $k,
                            'rate'          => $v,
                            'agent_id'      => $users['id'],
                            'create_time'   => time()
                        ];
                    }

                    $ratesId = model('Rates')->insertAll($ratesData);
                    if (!$ratesId) {
                        $this::rollback(); // 回滚事务
                        return ['code' => 0, 'msg' => '费率设置表增加失败'];
                    }
                }
            } else {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '费率数据错误'];
            }

            addAdminLog('编辑代理用户。手机号码为:' . $users['phone'] . '的用户', 'action', array_merge($users, $channels)); // 添加日志
            $this::commit(); // 提交事务
            return ['code' => 1, 'msg' => '编辑成功'];
        } catch (\Exception $e) {
            $this::rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }

    /** 获取下级代理列表
     * @author xi 2019/6/4 11:50
     * @Note
     * @param $map
     * @return \think\Paginator
     * @throws \think\Exception
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getAgents($map)
    {

        $data = $this->with('agentsBalance')->where($map)->paginate(10, false, ['query' => request()->param()]);

        if (empty($data->all())) return $data;

        return $data;
    }


    /**
     * @author LvGang
     * @Note  添加下级代理用户    操作三张表 ln_agents（代理表）、ln_agents_balance（代理金额表）、ln_rates（费率设置表）
     * @param $user     用户数据
     * @param $channels 渠道数据
     */
    public function addAgentData(array $agent, array $channels)
    {
        // 组装用户数据
        $encryptionPasswd = model('Agents')->encryptionPasswd($agent['passwd']);
        $agent['passwd'] = $encryptionPasswd['passwd'];
        $agent['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        $agent['mch_id'] = $this->getMchId();
        $agent['mch_key'] = get_rand_char(32);
        $agent['create_time'] = time();

        $this::startTrans(); // 启动事务
        try{
            // 1. 盘口用户表
            $agent_id = $this->insertGetId($agent);
            if (!$agent_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '代理表增加失败'];
            }

            // 2. 用户金额表
            $balance_id = model('AgentsBalance')->insertGetId(['agent_id' => $agent_id]);
            if (!$balance_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '金额表增加失败'];
            }

            //删除已有的费率信息
            model('Rates')->where(['agent_id'=>$agent_id])->delete();

            // 3. 费率设置表
            if (!empty($channels)) {
                foreach ($channels as $k => $v) {
                    $ratesData[] = [
                        'type'          => '3',
                        'channel_id'    => $k,
                        'rate'          => $v,
                        'agent_id'       => $agent_id,
                        'create_time'   => time()
                    ];
                }
                $ratesId = model('Rates')->insertAll($ratesData);
                if (!$ratesId) {
                    $this::rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '费率设置表增加失败'];
                }
            } else {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '费率数据错误'];
            }

            // 添加日志
            addAdminLog('新增下级代理用户。手机号码为:' . $agent['phone'] . '的用户', 'action', array_merge($agent, $channels));

            $this::commit(); // 提交事务
            return ['code' => 1, 'msg' => '添加成功'];
        } catch (\Exception $e) {
            $this::rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

    }

    /**
     * @author LvGang
     * @Note   密码加密
     * @param $passwd   明文密码
     * @return array
     */
    public function encryptionPasswd($passwd)
    {
        $passwdSalt = get_rand_char(20);

        return ['passwd' => md5($passwdSalt . $passwd), 'passwd_salt' => $passwdSalt];
    }

    //处理费率
    public function dealRate($rate)
    {
        $rate = rtrim($rate, ',');
        $arr = explode(',', $rate);

        foreach ($arr as $row) {
            $temp = explode('-', $row);
            $tempRate = $temp[1];
            if (floatval($tempRate) < 0 || $tempRate == '') return false;

            $data[$temp[0]] = floatval($tempRate);
        }
        return $data;
    }

    //获取一个下级代理的信息
    public function getOneAgent($agentId)
    {
        $data = $this->where(['id' => $agentId])->find();
        if (!$data) return [];

        $payOrdersMdl = model('PayOrders');

        $balance = model('AgentsBalance')->where(['agent_id' => $agentId])->field('balance')->find();
        $balance = $balance ? $balance['balance'] : 0.00;
        $data['balance'] = $balance;
        $data['rates'] = model('Rates')->where(['type' => 3, 'agent_id' => $agentId])->field('channel_id,rate')->select();

        $rate = array_column($data['rates'], 'rate', 'channel_id');
        $data['rate'] = $rate;

        $where = ['status' => 4, 'merchant_id' => $agentId];
        $data['today_money'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(0))->sum('money');
        $data['today_num'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(0))->count();
        $data['yesterday_money'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(1))->sum('money');
        $data['yesterday_num'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(1))->count();
        $data['all_money'] = $payOrdersMdl->where($where)->sum('money');
        $data['all_num'] = $payOrdersMdl->where($where)->count();

        return $data;
    }

    //修改码商状态
    public function updateSwitch($agent)
    {
        $switch = $agent['switch'];
        $switch = $switch == '1' ? '2' : '1';

        $merchantRes = $this->save(['switch' => $switch], ['id' => $agent['id']]);
        if (!$merchantRes) return '更新失败';

        return 1;
    }

    /**
     * 删除代理账号（同时删除下面的所有码商）
     * @author LvGang 2019/6/4 0004 15:58 AA支付 <858887906@qq.com>
     * @param $id   代理id
     * @return array
     */
    public function del($id)
    {

        $res = $this::destroy($id);
        if ($res) {
            $mMdl = model('Merchants');
            $mid = $mMdl->where(['tid' => $id])->field('id')->select();
            if (!empty($mid)) {
                foreach ($mid as $v) {
                    $mMdl->scopeDelMerchants($v['id']);
                }
            }

            return ['code' => 1, 'msg' => '操作成功'];
        }

        return ['code' => 0, 'msg' => '操作失败'];

    }

    //更新码商资料
    public function updateAgent($name, $passwd, $phone, $weight, $switch, $audit_status, $rate, $merchant)
    {
        try {
            $this->startTrans();
            $merchantId = $merchant['id'];

            $updateData = [
                'name'         => $name,
                'phone'        => $phone,
                'switch'       => $switch,
                'audit_status' => $audit_status,
                'update_time'  => time(),
            ];

            if ($passwd) {
                $passwdSalt = get_rand_char(24);
                $updateData['passwd_salt'] = $passwdSalt;
                $updateData['passwd'] = md5( $passwdSalt . $passwd);
            }

            //更新账户
            $merchant = $this->save($updateData, ['id' => $merchantId]);
            if ($merchant === false) throw new Exception('修改下级代理失败');


            //更新费率
            $selectRates = model('Rates')->where(['agent_id' => $merchantId, 'type' => '3'])->field('id, channel_id, rate, agent_id')->select();
            $agent_id = 0;
            if (!empty($selectRates)) {
                $selectRates = collection($selectRates)->toArray();
                $agent_id = $selectRates[0]['agent_id']; // 代理id
                foreach ($selectRates as $k => $v) {
                    if (isset($rate[$v['channel_id']])) {
                        $selectRates[$k]['rate'] = $rate[$v['channel_id']];
                        $selectRates[$k]['update_time'] = time();
                        unset($rate[$v['channel_id']]);
                    }
                }
                $ratesId = model('Rates')->saveAll($selectRates);
                if (!$ratesId) {
                    $this::rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '费率设置表操作失败'];
                }
            }

            // 如果新增了渠道，新增费率记录
            if (!empty($rate)) {
                foreach ($rate as $k => $v) {
                    $ratesData[] = [
                        'type'          => '3',
                        'channel_id'    => $k,
                        'rate'          => $v,
                        'merchant_id'   => $merchantId,
                        'agent_id'      => $agent_id,
                        'create_time'   => time()
                    ];
                }
                $ratesId = model('Rates')->insertAll($ratesData);
                if (!$ratesId) {
                    $this::rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '费率设置表增加失败'];
                }
            }

            $this->commit();

            return ['code' => 1, 'msg' => 'success'];

        } catch (Exception $e) {
            $this->rollback();

            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }

}
