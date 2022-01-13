<?php
/**
 * 码商表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2019/1/3 0003
 * Time: 16:42
 */

namespace app\common\model;

use lib\GoogleAuth;
use think\Exception;
use traits\model\SoftDelete;
use app\common\service\Account;
use app\common\service\Sign;


class Merchants extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    /**
     * @author LvGang
     * @Note   关联码商账号模型 （一对多）
     * @return \think\model\relation\HasMany
     */
    public function merchantsAccounts()
    {
        return $this->hasMany('merchantsAccounts', 'merchant_id', 'id');
    }

    /**
     * @author LvGang
     * @Note   关联码商出入金模型 （一对多）
     * @return \think\model\relation\HasMany
     */
    public function merchantsBalanceRecords()
    {
        return $this->hasMany('MerchantsBalanceRecords', 'merchant_id', 'id');
    }

    /** 关联平台账号表
     * @author xi 2019/5/29 20:57
     * @Note
     * @return \think\model\relation\HasOne
     */
    public function merchantUnit()
    {
        return $this->hasOne('Admin', 'id', 'unit_id');
    }

    public function getLoginTimeStrAttr($key, $value)
    {
        return empty($value['login_time']) ? '' : date('Y-m-d H:i:s', $value['login_time']);
    }

    /**
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  删除码商账号
     * @param $id  收款账号id
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function scopeDelMerchants($id){
        //开启事务
        $this->startTrans();
        try{

            // 更新
            $data = model('MerchantsAccounts')->where(['merchant_id' => $id])->field('unit_id,channel_id,id')->select();

            if ( !empty($data) ){
                $account = new Account();
                foreach ($data as $v){
                    model('MerchantsAccounts')->scopeDelMerchantsAccounts($v['id']);
                    // 更新池子
                    $account->updataMerchantPool($v['unit_id'],$id, $v['channel_id'],$v['id'],'off');
                }
            }

            // 删除码商的收款账号
            $merchantsAccountsBool = Merchants::destroy($id);

            if ( $merchantsAccountsBool < 1  ){
                $this->rollback();
                return false;
            }

            //删除码商的通道数据
//            model('MerchantsAccounts')->where(['merchant_id'=>$id])->delete();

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
     * @Note   用户登录
     *
     * @param array $data 包含用户名(name)，密码(passwd)，谷歌口令(googleCode)
     *
     * @return array
     */
    public function userLogin(array $data)
    {

        $row = $this->where(['name|phone' => $data['name']])->field('id, name, phone, passwd,tid, switch, audit_status, is_use_google, google_token, passwd_salt,merchant_status,unit_id,multin')->find();
        $returnData = [
            'id'    => $row['id'],
            'name'  => $row['name'],
            'phone' => $row['phone'],
            'google_token' => $row['google_token'],
            'status'=> $row['merchant_status'],
            'unit_id' => $row['unit_id'],
            'passwd' => $row['passwd'],
            'is_use_google'=>$row['is_use_google'],
            'multin' => $row['multin'],
            'tid' => $row['tid'],
        ];
        if (empty($row)) {
            return ['code' => 0, 'msg' => '用户不存在', 'data' => request()->token(), 'type' => 'name'];
        } 
        if ($row['switch'] == 2) {
            return ['code' => 0, 'msg' => '账号被禁用了', 'data' => request()->token(), 'type' => 'name'];
        } 
        if ($row['audit_status'] == 2) {
            return ['code' => 0, 'msg' => '账号未审核', 'data' => request()->token(), 'type' => 'name'];
        } 
        if (!$this->checkPasswd($data['passwd'], $row)) {
            // 记录用户密码输错次数 一个小时内输错5次，限制一个小时不能登录
            $lastTime = handleCache(request()->controller() . $data['name'] . request()->ip()); // 上次次数
            handleCache(request()->controller() . $data['name'] . request()->ip(), 'set', $lastTime + 1, 3600);

            return ['code' => 0, 'msg' => '密码错误', 'data' => request()->token(), 'type' => 'passwd'];
        } 
        if ($row['is_use_google'] == 1 && !isset($data['googleCode'])) {
            $returnData['google_token'] = $row['google_token'];

            return ['code' => -1, 'msg' => '开启谷歌验证', 'data' => request()->token()];
        } 
        if ($row['is_use_google'] == 1 && isset($data['googleCode'])) {
            return $this->checkGoogleAuth($data, $returnData);
        }
    
        $this->loginSuccess($data['name'], $returnData);

        return ['code' => 1, 'msg' => '登录成功', 'data' => url('/member/index/index')];
        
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

    /**
     * @author LvGang
     * @Note   更新数据
     *
     * @param $data
     *
     * @return array
     */
    public function editData($data)
    {
        if (empty($data['id']))
            return ['code' => 0, 'msg' => '非法操作'];
        if (isset($data['passwd']) && empty($data['passwd'])) { // 没设置密码值不修改密码
            unset($data['passwd']);
        } elseif (isset($data['passwd']) && !empty($data['passwd'])) { //修改密码
            $encryptionPasswd = $this->encryptionPasswd($data['passwd']);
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
     * @Note   验证密码
     *
     * @param string $passwd 用户提交的明文密码
     * @param array  $data   用户数据 包含 加密后的密码、盐值
     *
     * @return bool
     */
    public function checkPasswd($passwd, $data)
    {
        return ($data['passwd'] == md5($data['passwd_salt'] . $passwd)) ? true : false;
    }

    /**
     * @author LvGang
     * @Note   验证google口令
     *
     * @param array $data 用户提交的数据
     * @param array $user 用户个人信息
     *
     * @return array
     */
    private function checkGoogleAuth(array $data, array $user)
    {
        $res = (new GoogleAuth)->verifyCode($user['google_token'], $data['googleCode'], 2);
        if (!$res)
            return ['code' => 0, 'msg' => '口令验证失败', 'data' => request()->token(), 'type' => 'googleCode'];

        $this->loginSuccess($data['name'], $user);

        return ['code' => 1, 'msg' => '登录成功', 'data' => url('/member/index/index')];
    }

    /**
     * @author LvGang
     * @Note   登录成功后的操作
     *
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
            $this->update(['is_use_google'=>'1'],['id'=>$user['id']]);
            $user['noGoogleAuth'] = 1;
        }

        //生成签名
        $user['login_ip'] = request()->ip();
        $user['login_time'] = time();
        $user['sign'] = Sign::loginSign($user,$user['passwd']);
        unset($user['passwd']);

        session('merchants', $user); // 设置登录session
        cookie('alert', 1); // 设置第一次登录标识（第一次登录公告弹窗）
        handleCache(request()->controller().$name . $user['login_ip'], 'del'); // 清除登录密码错误次数缓存

        // 更新登录时间
        $this->where('id', $user['id'])->update(['login_ip' => $user['login_ip'], 'login_time' => $user['login_time']]);

        addAdminLog($user['name'] . '登录', 'login');

    }

    /**
     * @author Mr.zhou
     * @Note   APP用户登录
     *
     * @param array $data 包含用户名(name)，密码(passwd)
     *
     * @return array
     */
    public function appUserLogin(array $data)
    {
        $row = $this->where(['name|phone' => $data['name']])->field('id, name, phone, passwd, passwd_salt, switch, audit_status')->find();
        if (empty($row)) {
            return ['code' => 0, 'msg' => '用户不存在'];
        } 
        if ($row['switch'] == 2) {
            return ['code' => 0, 'msg' => '账号被禁用了'];
        } 
        if ($row['audit_status'] == 2) {
            return ['code' => 0, 'msg' => '账号未审核'];
        } 
        if (!$this->checkPasswd($data['passwd'], $row)) {
            // 记录用户密码输错次数 一个小时内输错5次，限制一个小时不能登录
           $lastTime = handleCache(request()->controller() . $data['name'] . request()->ip()); // 上次次数
           handleCache(request()->controller() . $data['name'] . request()->ip(), 'set', $lastTime + 1, 3600);
            return ['code' => 0, 'msg' => '密码错误'];
        }
        // handleCache(request()->controller() . $data['name'] . request()->ip(), 'set', $lastTime + 1, 3600);

        $res['id'] = $row['id'];
        $res['name'] = $row['name'];
        $res['phone'] = $row['phone'];
        $res['version'] = config('version');

        // 查询码商户余额
        $merchantData = model('MerchantsBalance')
            ->where(['merchant_id' => $row['id']])
            ->field('balance')
            ->find();

        $res['money'] = $merchantData['balance'];
        $res['ip'] =  request()->ip();

        return ['code' => 1, 'msg' => '登录成功', 'data' => $res];

    }

    //获取码商
    public function getMerchants($map)
    {

        $data = $this->with('merchantUnit')->where($map)->paginate(10, false, ['query' => request()->param()]);
        $channelsId = model('Channels')->where(['switch' => 1])->column('id');
        if (empty($data->all())) return $data;

        $payOrderMdl = model('PayOrders');
        $todayTime = deal_time(0); // 今日时间
        $yesterdayTime = deal_time(1); // 昨日时间
        $weekTime = deal_time(6); // 一周时间

        foreach ($data as $k => $v) {
            //获取上级名称
            if($data[$k]['tid']>=1){
                $data[$k]['tid'] = model('Agents')->field('id,name')->where(['id'=>$v['tid']])->find();
            }

            $where = ['status' => 4, 'merchant_id' => $v['id']];
            $todayMOney = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $todayTime)->sum('money');
            $data[$k]['today_money'] = number_format($todayMOney, 2, '.', '');
            $data[$k]['today_num'] = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $todayTime)->count();

            $yesterdayMoney = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->sum('money');
            $data[$k]['yesterday_money'] = number_format($yesterdayMoney, 2, '.', '');
            $data[$k]['yesterday_num'] = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $yesterdayTime)->count();

            $allMoney = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $weekTime)->sum('money');
            $data[$k]['all_money'] = number_format($allMoney, 2, '.', '');
            $data[$k]['all_num'] = $payOrderMdl->where($where)->whereTime('pay_time', 'between', $weekTime)->count();

            $data[$k]['rates'] = model('Rates')->where(['type' => 1, 'merchant_id' => $v['id'], 'channel_id' => ['in', $channelsId]])->field('channel_id,rate')->select();

            $balance = model('MerchantsBalance')->where(['merchant_id' => $v['id']])->field('balance')->find();
            $balance = $balance ? $balance['balance'] : 0.00;
            $data[$k]['balance'] = number_format($balance, 2, '.', '');
        }

        return $data;
    }

    //获取一个码商的信息
    public function getOneMerchant($merchantId)
    {
        $data = $this->where(['id' => $merchantId])->find();
        if (!$data) return [];

        $payOrdersMdl = model('PayOrders');

        $balance = db('merchants_balance')->where(['merchant_id' => $merchantId])->field('balance')->find();
        $balance = $balance ? $balance['balance'] : 0.00;
        $data['balance'] = $balance;
        $data['rates'] = db('rates')->where(['type' => 1, 'merchant_id' => $merchantId])->field('channel_id,rate')->select();

        $rate = array_column($data['rates'], 'rate', 'channel_id');
        $data['rate'] = $rate;

        $where = ['status' => 4, 'merchant_id' => $merchantId];
        $data['today_money'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(0))->sum('money');
        $data['today_num'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(0))->count();
        $data['yesterday_money'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(1))->sum('money');
        $data['yesterday_num'] = $payOrdersMdl->where($where)->whereTime('create_time', 'between', deal_time(1))->count();
        $data['all_money'] = $payOrdersMdl->where($where)->sum('money');
        $data['all_num'] = $payOrdersMdl->where($where)->count();

        return $data;
    }


    //添加码商
    public function addMerchant($adminId, $name, $passwd, $phone, $switch, $audit_status, $rate,$merchant_status,$minBalance = 0, $exurate = 0,$type='')
    {
        try {
            $this->startTrans();
            $passwdSalt = get_rand_char(24);
            $passwd = md5( $passwdSalt . $passwd);

            $data = [
                'name'         => $name,
                'passwd'       => $passwd,
                'phone'        => $phone,
                'passwd'       => $passwd,
                'passwd_salt'  => $passwdSalt,
                'switch'       => $switch,
                'audit_status' => $audit_status,
                'merchant_status' => $merchant_status,
                'mch_id'       => $this->getMchId(),
                'mch_key'      => get_key(),
                'unit_id'      => $adminId, // 平台id
                'create_time'  => time(),
                'min_balance'  => $minBalance,
                'exurate'       => $exurate,
            ];

            // xi 代理添加码商
            if($type=='tid') $data['tid'] = session('agents')['id'];

            //添加账户
            $merchant = self::create($data);
            if (!$merchant) {
                $this->rollback();
                return ['code' => 0, 'msg' => '添加merchants失败'];
            }
            $merchantId = $merchant->id;

            //添加金额
            $balanceRes = model('MerchantsBalance')->where(['merchant_id' => $merchantId])->find();
            if (!$balanceRes) {
                $balanceRes = model('MerchantsBalance')->insert(['merchant_id' => $merchantId, 'create_time' => time()]);
                if (!$balanceRes) {
                    $this->rollback();
                    return ['code' => 0, 'msg' => '添加merchants的balance失败'];
                }
            }

            //添加费率
            foreach ($rate as $k => $v) {
                $rateData[$k]['type'] = '1';
                $rateData[$k]['channel_id'] = $k;
                $rateData[$k]['rate'] = $v;
                $rateData[$k]['merchant_id'] = $merchantId;
                $rateData[$k]['create_time'] = time();
            }

            $rateRes = model('Rates')->where(['merchant_id' => $merchantId])->select();
            if (!$rateRes) {
                $rateRes = model('Rates')->insertAll($rateData);
                if (!$rateRes) {
                    $this->rollback();
                    return ['code' => 0, 'msg' => '添加merchants的rate失败'];
                }
            }

            // 添加日志
            addAdminLog('新增码商。手机号码为:' . $phone . '的码商', 'action', array_merge($data, $rate));

            $this->commit();

            return ['code' => 1, 'msg' => 'success'];

        } catch (Exception $e) {
            $this->rollback();

            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }


    public function getMchId()
    {
        $number = mt_rand(10000, 99999);
        $number += 1000000;
        do {
            $isset = $this->where(['mch_id' => $number])->value('mch_id');
        } while ($isset);

        return $number;
    }

    //更新码商资料
    public function updateMerchant($name, $passwd, $phone, $weight, $switch, $audit_status, $rate, $merchant,$minBalance = 0, $exurate = 0)
    {
        try {
            $this->startTrans();
            $merchantId = $merchant['id'];

            $updateData = [
                'name'         => $name,
                'phone'        => $phone,
                'weight'       => $weight,
                'switch'       => $switch,
                'audit_status' => $audit_status,
                'update_time'  => time(),
                'min_balance'  => $minBalance,
                'exurate'       => $exurate,
            ];

            if ($passwd) {
                $passwdSalt = get_rand_char(24);
                $updateData['passwd_salt'] = $passwdSalt;
                $updateData['passwd'] = md5( $passwdSalt . $passwd);
            }

            //更新账户
            $merchant = $this->save($updateData, ['id' => $merchantId]);
            if ($merchant === false) throw new Exception('修改merchants失败');


            //更新费率
            $selectRates = model('Rates')->where(['merchant_id' => $merchantId, 'type' => '1'])->field('id, channel_id, rate, agent_id')->select();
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
                        'type'          => '1',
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

    //修改码商状态
    public function updateSwitch($merchant)
    {
        $switch = $merchant['switch'];
        $switch = $switch == '1' ? '2' : '1';

        $merchantRes = $this->save(['switch' => $switch], ['id' => $merchant['id']]);
        if (!$merchantRes) return '更新失败';

        return 1;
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

    /**
     * 获取条码时间
     * @author Liang <858887906@qq.com>
     */
    public function getCodeExpiration($id)
    {
        if (empty($id)) return 0;
        $data = $this->field('id,code_expiration')->where('id', $id)->find();

        return $data['code_expiration'];
    }

    /**
     * 获取码商出入金、抢单金额记录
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

        // 准备数据
        $orwhere = [];
        if ( is_array($where) && !empty($where) ){
            $orwhere['a.create_time'] = [$where['create_time'][0],[$where['create_time'][0][0],$where['create_time'][0][1]]];
        }

        // 补单数
        $data['complement_odd_number'] = model('PayOrders') ->alias('a')
            ->join('ln_pay_order_assists d', 'a.order_no=d.order_no')
            ->where(['d.repair_type'=>1,'a.merchant_id'=>$id])
            ->where($orwhere)
            ->count('a.id');

        // 昨日出金
        $data['yesterday_gold_yield'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>2,'create_time'=>['between time', [$yesterdayTime, $nowTime]]])->sum('money');

        // 昨日入金
        $data['yesterday_gold_entry'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>1,'create_time'=>['between time', [$yesterdayTime, $nowTime]]])->sum('money');

        // 今日出金
        $data['today_gold_yield'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>2,'create_time'=>['between time', [$nowTime, $tomorrowTime]]])->sum('money');

        // 今日入金
        $data['today_gold_entry'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>1,'create_time'=>['between time', [$nowTime, $tomorrowTime]]])->sum('money');

        // 出金
        $data['gold_yield'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>2])->where($where)->sum('money');

        // 入金
        $data['gold_entry'] = model('MerchantsBalanceRecords')->where(['merchant_id'=>$id,'type'=>1])->where($where)->sum('money');

        // 抢单成功的
        $data['grab_sheet_ok'] = model('UserWithdrawal')->where(['merchant_id'=>$id,'status'=>5,'review'=>2])->where($where)->sum('amount');

        // 抢单处理中
        $data['grab_sheet_no'] = model('UserWithdrawal')->where(['merchant_id'=>$id,'status'=>['neq',5],'review'=>1])->where($where)->sum('amount');

        return $data;
    }
}
