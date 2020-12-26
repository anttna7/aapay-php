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

class Users extends BaseModel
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
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  删除盘口账号
     * @param $id  收款账号id
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function scopeDelUser($id){
        //开启事务
        $this->startTrans();
        try{

            // 删除码商的收款账号
            $merchantsAccountsBool = Users::destroy($id);

            if ( $merchantsAccountsBool < 1  ){
                $this->rollback();
                return false;
            }

            //删除成功
            $this->commit();
            return true;
        }catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
        }
        return false;
    }

    /**
     * @author LvGang
     * @Note   用户名查询
     * @return mixed
     */
    protected function scopeName($query, $name)
    {
        if ($name) {
            $query->where(['name' => $name]);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   手机号码查询
     * @return mixed
     */
    protected function scopePhone($query, $phone)
    {
        if ($phone) {
            $query->where(['phone' => $phone]);
        }
        return $query;
    }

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
     * 今日收款
     * @author LvGang 2019/6/11 0011 18:42 AA支付 <858887906@qq.com>
     * @return mixed
     */
    public function getOneDayMoneyAttr($key, $value)
    {
        return model('PayOrders')
            ->where(['status' => 4, 'user_id' => $value['id']])
            ->whereTime('create_time', 'between', deal_time(0))
            ->sum('money');
    }

    /**
     * 昨日收款
     * @author LvGang 2019/6/11 0011 18:42 AA支付 <858887906@qq.com>
     * @return mixed
     */
    public function getYesterdayMoneyAttr($key, $value)
    {
        return model('PayOrders')
            ->where(['status' => 4, 'user_id' => $value['id']])
            ->whereTime('create_time', 'between', deal_time(1))
            ->sum('money');
    }

    /**
     * 全部收款
     * @author LvGang 2019/6/11 0011 18:42 AA支付 <858887906@qq.com>
     * @return mixed
     */
    public function getAllMoneyAttr($key, $value)
    {
        return model('PayOrders')
            ->where(['status' => 4, 'user_id' => $value['id']])
            ->sum('money');
    }

    /**
     * @author LvGang
     * @Note   关联金额表 一对一
     * @return \think\model\relation\HasOne
     */
    public function usersBalance()
    {
        return $this->hasOne('UsersBalance', 'user_id', 'id');
    }

    public function userWithdrawalIp(){
        return $this->hasOne('UserWithdrawalIp', 'user_id', 'id');
    }

    /**
     * @author LvGang
     * @Note   关联盘口收入统计表 一对一
     * @return \think\model\relation\HasOne
     */
    public function usersAccountsAnalyzes()
    {
        return $this->hasOne('UsersAccountsAnalyzes', 'user_id', 'id');
    }

    /** 关联平台账号表
     * @author xi 2019/5/29 20:57
     * @Note
     * @return \think\model\relation\HasOne
     */
    public function userUnit()
    {
        return $this->hasOne('Admin', 'id', 'unit_id');
    }

    /**
     * @author LvGang
     * @Note   关联费率表 一对多
     * @return \think\model\relation\hasMany
     */
    public function rates()
    {
        return $this->hasMany('Rates', 'user_id', 'id');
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
            return ['code' => 1, 'msg' => '登录成功', 'data' => url('/user/index/index')];
        }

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

        session('users', $user); // 设置登录session
        cookie('alert', 1); // 设置第一次登录标识（第一次登录公告弹窗）
        handleCache($name . $user['login_ip'], 'del'); // 清除登录密码错误次数缓存

        // 更新登录信息
        $this->where('id', $user['id'])->update(['login_ip' => $user['login_ip'], 'login_time' => $user['login_time']]);

        addAdminLog($user['name'] . '登录', 'login'); // 登录日志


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
        return ['code' => 1, 'msg' => '登录成功', 'data' => url('/user/index/index')];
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
     * @Note  添加盘口用户    操作三张表 ln_users（盘口用户表）、ln_users_balance（用户金额表）、ln_rates（费率设置表）
     * @param $user     用户数据
     * @param $channels 渠道数据
     * @param $unitId   平台id
     */
    public function addData(array $users, $channels, $unitId = 0)
    {
        // 组装用户数据
        $encryptionPasswd = model('Merchants')->encryptionPasswd($users['passwd']);
        $users['passwd'] = $encryptionPasswd['passwd'];
        $users['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        $users['mch_id'] = $this->getMchId();
        $users['mch_key'] = get_rand_char(32);
        $users['unit_id'] = $unitId;
        $users['create_time'] = time();

        $this::startTrans(); // 启动事务
        try{
            // 1. 盘口用户表
            $user_id = $this->insertGetId($users);
            if (!$user_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '用户表增加失败'];
            }

            // 2. 用户金额表
            $balance_id = model('UsersBalance')->insertGetId(['user_id' => $user_id]);
            if (!$balance_id) {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '金额表增加失败'];
            }

            // 3. 费率设置表
            if (!empty($channels)) {
                foreach ($channels as $k => $v) {
                    $ratesData[] = [
                        'type'          => '2',
                        'channel_id'    => $k,
                        'rate'          => $v['rate'],
                        'is_float'      => $v['float'],
                        'user_id'       => $user_id,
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

            // 4 判断是否子商户
            if ( isset($users['agent_id']) && !empty($users['agent_id']) ){
                $agentData['user_id'] = $user_id;
                $agentData['merchant_id'] = $users['agent_id'];

                $designation_id = model('Designation')->insertGetId($agentData);

                if (!$designation_id) {
                    $this::rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '子商户增加失败'];
                }
            }

            // 添加日志
            addAdminLog('新增盘口用户。手机号码为:' . $users['phone'] . '的用户', 'action', array_merge($users, $channels));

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
     * @Note   平台端修改数据 （会修改关联的费率表）
     * @param array $users      用户数据
     * @param array $channels   费率数据
     * @return array
     */
    public function adminUpdate($users, $channels)
    {
        // return ['code' => 0, 'msg' => '用户表增加失败'.json_encode($channels)];
        // 检测费率值
        foreach ($channels as $key=>$v) {
            if ($v == '' || $v < 0) {
                return ['code' => 0, 'msg' => '请设置正确的费率'];
            }
        }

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
                $selectRates = model('Rates')->where(['user_id' => $users['id'], 'type' => '2'])->field('id, channel_id, rate, agent_id')->select();
                $agent_id = 0; // 代理id
                if (!empty($selectRates)) {
                    $selectRates = collection($selectRates)->toArray();
                    $agent_id = $selectRates[0]['agent_id']; // 代理id
                    foreach ($selectRates as $k => $v) {
                        if (isset($channels[$v['channel_id']])) {
                            $selectRates[$k]['rate'] = $channels[$v['channel_id']]['rate'];
                            $selectRates[$k]['is_float'] = $channels[$v['channel_id']]['float'];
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
                            'type'          => '2',
                            'channel_id'    => $k,
                            'rate'          => $v['rate'],
                            'is_float'      => $v['float'],
                            'user_id'       => $users['id'],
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

            } else {
                $this::rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '费率数据错误'];
            }

            addAdminLog('编辑盘口用户。手机号码为:' . $users['phone'] . '的用户', 'action', array_merge($channels, $users)); // 添加日志
            $this::commit(); // 提交事务
            return ['code' => 1, 'msg' => '编辑成功'];
        } catch (\Exception $e) {
            $this::rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }


    /**
     * 获取盘口出入金、抢单金额记录
     *
     * @param $id    码商ID
     * @param string $where  查询条件
     * @param string $nowTime 今天的时间
     *
     */
    public function getCashRecord($id,$where='',$nowTime){

        // 昨天的
        $yesterdayTime = $nowTime - 86400;
        // 明天的
        $tomorrowTime = $nowTime + 86400;
        // 一周的
        $weekTime = deal_time(6);

        // 昨日出金
        $data['yesterday_gold_yield'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>2,'create_time'=>['between time', [$yesterdayTime, $nowTime]]])->sum('money');

        // 昨日入金
        $data['yesterday_gold_entry'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>1,'create_time'=>['between time', [$yesterdayTime, $nowTime]]])->sum('money');

        // 今日出金
        $data['today_gold_yield'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>2,'create_time'=>['between time', [$nowTime, $tomorrowTime]]])->sum('money');

        // 今日入金
        $data['today_gold_entry'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>1,'create_time'=>['between time', [$nowTime, $tomorrowTime]]])->sum('money');

        // 一周出金
        $data['gold_yield'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>2])->where($where)->whereTime('create_time','between', $weekTime)->sum('money');

        // 一周入金
        $data['gold_entry'] = model('UserBalancesRecords')->where(['user_id'=>$id,'type'=>1])->where($where)->whereTime('create_time','between', $weekTime)->sum('money');

        // 抢单成功的
        $data['grab_sheet_ok'] = model('UserWithdrawal')->where(['user_id'=>$id,'status'=>5,'review'=>2])->where($where)->sum('amount');
        // 抢单成功的笔数
        $data['grab_sheet_ok_number'] = model('UserWithdrawal')->where(['user_id'=>$id,'status'=>5,'review'=>2])->where($where)->count('id');
        // 抢单处理中
        $data['grab_sheet_no'] = model('UserWithdrawal')->where(['user_id'=>$id,'status'=>['neq',5],'review'=>1])->where($where)->sum('amount');
        // 抢单处理中笔数
        $data['grab_sheet_no_number'] = model('UserWithdrawal')->where(['user_id'=>$id,'status'=>['neq',5],'review'=>1])->where($where)->count('id');

        return $data;
    }

}
