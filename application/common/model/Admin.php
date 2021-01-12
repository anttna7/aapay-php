<?php
/**
 * @User LvGang  2019/1/9 0009 17:26
 * @Note    平台用户
 */

namespace app\common\model;

use app\common\service\Sign;
use lib\GoogleAuth;
use traits\model\SoftDelete;

class Admin extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    /**
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  删除盘口账号
     * @param $id  收款账号id
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function scopeDelAdmin($id){
        //开启事务
        $this->startTrans();
        try{

            // 删除码商的收款账号
            $merchantsAccountsBool = Admin::destroy($id);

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
     * @Note   状态中文输出
     * @return string
     */
    public function getSwitchShowAttr($key, $value)
    {
        return $value['switch'] == 1 ? '启用' : '禁用';
    }

    public function platformRates()
    {
        return $this->hasMany('PlatformRates', 'unit_id', 'unit_id');
    }
    public function merchantsBalance()
    {
        return $this->hasOne('merchantsBalance', 'merchant_id', 'unit_id');
    }
    /**
     * @author LvGang
     * @Note 用户登录
     * @param array $data   包含用户名(name)，密码(passwd)，谷歌口令(googleCode)
     * @return array
     */
    public function userLogin(array $data)
    {

        $row = $this->where(['name|phone' => $data['name']])->field('id, name, phone, passwd, switch, passwd_salt, is_use_google, google_token, unit_id')->find();
        $returnData = [
            'id'    => $row['id'],
            'name'  => $row['name'],
            'phone' => $row['phone'],
            'passwd' => $row['passwd'],
            'unit_id' => $row['unit_id'],
            'is_use_google' => $row['is_use_google']
        ];

        //验证ip
        $isLoginIp = config('base.login_ip');
        if($isLoginIp && $isLoginIp != '0.0.0.0'){
            $isLoginIp = explode(',',$isLoginIp);
            if( !in_array(request()->ip(),$isLoginIp) ){
                return ['code' => 0, 'msg' => '不允许的登录IP：'.request()->ip(), 'data' => request()->token(), 'type' => 'name'];
            }
        }

        if (empty($row)) {
            return ['code' => 0, 'msg' => '用户不存在', 'data' => request()->token(), 'type' => 'name'];
        } 
        if ($row['switch'] == 2) {
            return ['code' => 0, 'msg' => '账号被禁用了', 'data' => request()->token(), 'type' => 'name'];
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
            return $this->checkGoogleAuth($data, $row->toArray());
        }
        
        $this->loginSuccess($data['name'], $returnData);
        return ['code' => 1, 'msg' => '登录成功', 'data' => url('admin/stats/index')];
    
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
        $user['sign'] = Sign::loginSign($user, $user['passwd']);
        unset($user['passwd']);
        session('admin', $user); // 设置登录session
        cookie('alert', 1); // 设置第一次登录标识（第一次登录公告弹窗）
        handleCache($name . $user['login_ip'], 'del'); // 清除登录密码错误次数缓存
        $this->where('id', $user['id'])->update(['login_ip' => $user['login_ip'], 'login_time' => $user['login_time']]);
        // 登录日志
        addAdminLog('账号：' . $user['name'] . '登录成功', 'login');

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
        if (!$res) {
            // 记录用户密码输错次数 一个小时内输错5次，限制一个小时不能登录
            $lastTime = handleCache(request()->controller() . $data['name'] . request()->ip()); // 上次次数
            handleCache(request()->controller() . $data['name'] . request()->ip(), 'set', $lastTime + 1, 3600);

            return ['code' => 0, 'msg' => '口令验证失败', 'data' => request()->token(), 'type' => 'googleCode'];
        }
        $this->loginSuccess($data['name'], $user);
        return ['code' => 1, 'msg' => '登录成功', 'data' => url('/admin/stats/index')];
    }

    /**
     * @author LvGang
     * @Note   更新数据
     * @param $data
     * @return array
     */
    public function editData($data)
    {
        if (empty($data['id'])) {
            return ['code' => 0, 'msg' => '非法操作'];
        }

        // 没设置密码值不修改密码， 设置了密码才修改
        if (!empty($data['passwd'])) {
            $encryptionPasswd = model('Merchants')->encryptionPasswd($data['passwd']);
            $data['passwd'] = $encryptionPasswd['passwd'];
            $data['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        } else {
            unset($data['passwd']);
        }

        $res = $this->isUpdate(true)->save($data);
        if (!$res)
            return ['code' => 0, 'msg' => '保存失败'];

        addAdminLog('编辑管理员（ID:' . $data['id'] . '）', 'action', $data);
        return ['code' => 1, 'msg' => '保存成功'];
    }

    /**
     * 添加账号
     * @author LvGang 2019/2/21 0021 10:30 AA支付 <858887906@qq.com>
     * @param $data 数据集
     * @return array
     */
    public function addData($data)
    {
        unset($data['id']);
        $encryptionPasswd = model('Merchants')->encryptionPasswd($data['passwd']);
        $data['passwd_salt'] = $encryptionPasswd['passwd_salt'];
        $data['passwd'] = $encryptionPasswd['passwd'];
        $data['mch_id'] = $this->getMchId();
        $data['create_time'] = time();
        $data['mch_key'] = get_rand_char(32);
        $res = $this->insertGetId($data);

        // 插入的平台的ID
        $unitIdLog = $res;

        // 添加代理（平台id就是自己id）
        if ( isset($data['platform_name']) ){
            $this->where('id',$res)->update(['unit_id'=>$unitIdLog]);
        } else {
            // 平台ID
            $unitIdLog = session('admin.unit_id');
            // 平台名称
            $platformName = $this->where('id', session('admin.id'))->value('platform_name');

            $this->where('id',$res)->update(['unit_id'=>$unitIdLog,'platform_name'=>$platformName]);
        }

        if (!$res) {
            return ['code' => 0, 'msg' => '添加失败','id'=>0];
        }
        addAdminLog('新增管理员,ID：' . $res, 'action', $data, $unitIdLog); // 日志
        return ['code' => 1, 'msg' => '添加成功','id'=>$res];
    }

    //获取一个平台的信息
    public function getOneAdmin($adminId)
    {
        $data = $this->where(['id' => $adminId])->field('name,phone,unit_id,switch,id')->find();
        if (!$data) return [];

        $data['channels'] = model('PlatformRates')->where([ 'unit_id' => $data['unit_id']])->field('channel_id,rate, is_float')->select();

        // $rate = array_column($data['rates'], 'rate', 'channel_id');
        // $data['rate'] = $rate;

        return $data;
    }

    //更新平台资料
    public function updateMerchant($name, $passwd, $phone, $switch,  $rate, $merchant)
    {
        try {
            $this->startTrans();
            $merchantId = $merchant['id'];

            $unitId = $merchant['unit_id'];

            $updateData = [
                'name'         => $name,
                'phone'        => $phone,
                'switch'       => $switch,
                'update_time'  => time(),
            ];

            if ($passwd) {
                $passwdSalt = get_rand_char(24);
                $updateData['passwd_salt'] = $passwdSalt;
                $updateData['passwd'] = md5( $passwdSalt . $passwd);
            }

            //更新账户
            $merchant = $this->save($updateData, ['id' => $merchantId]);
            if ($merchant === false) throw new Exception('修改merchants失败');

            //更新费率和浮动
            $selectRes = model('PlatformRates')->where([ 'unit_id' => $unitId ])->field('id,channel_id,rate, is_float')->select();

            if (!empty($selectRes)) {
                foreach ( $rate as $key => $val ){
                    foreach ($selectRes as $v) {
                        if ( $key == $v['channel_id'] ) {
                            unset($updateData);
                            $updateData['rate'] = $val;
                            
                            model('PlatformRates')->where(['unit_id' => $unitId,'channel_id'=>$key])->update($updateData);
                        } else {

                            $insertBool = model('PlatformRates')->where(['unit_id' => $unitId,'channel_id'=>$key])->field('id')->find();

                            if ( empty($insertBool) ){
                                $insertData['rate'] = $val;
                                $insertData['channel_id'] = $key;
                                $insertData['unit_id'] = $unitId;
                                model('PlatformRates')->insert($insertData);
                            }
                        }
                    }
                }
            } else {
                foreach ($rate as $k => $v) {
                    $ratesData[] = [
                        'channel_id'    => $k,
                        'rate'          => $v,
                        'unit_id'       => $unitId,
                        'create_time'   => time()
                    ];
                }
                $ratesId = model('PlatformRates')->insertAll($ratesData);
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
    //更新平台资料，该方法会替换原有的方法
    public function updateMerchant2($name, $passwd, $phone, $switch,  $channels, $merchant)
    {
        try {
            $this->startTrans();
            $merchantId = $merchant['id'];

            $unitId = $merchant['unit_id'];

            $updateData = [
                'name'         => $name,
                'phone'        => $phone,
                'switch'       => $switch,
                'update_time'  => time(),
            ];

            if ($passwd) {
                $passwdSalt = get_rand_char(24);
                $updateData['passwd_salt'] = $passwdSalt;
                $updateData['passwd'] = md5( $passwdSalt . $passwd);
            }

            //更新账户
            $merchant = $this->save($updateData, ['id' => $merchantId]);
            if ($merchant === false) throw new Exception('修改merchants失败');

            //更新费率和浮动
            $selectRes = model('PlatformRates')->where([ 'unit_id' => $unitId ])->field('id,channel_id,rate, is_float')->select();

            if (!empty($selectRes)) {
                foreach ( $channels as $key => $val ){
                    foreach ($selectRes as $v) {
                        if ( $key == $v['channel_id'] ) {
                            unset($updateData);
                            $updateData['rate'] = $val['rate'];
                            $updateData['is_float'] = $val['float'];                            
                            model('PlatformRates')->where(['unit_id' => $unitId,'channel_id'=>$key])->update($updateData);
                        } else {

                            $insertBool = model('PlatformRates')->where(['unit_id' => $unitId,'channel_id'=>$key])->field('id')->find();

                            if ( empty($insertBool) ){
                                $insertData['rate'] = $val['rate'];
                                $insertData['is_float'] = $val['float'];
                                $insertData['channel_id'] = $key;
                                $insertData['unit_id'] = $unitId;
                                model('PlatformRates')->insert($insertData);
                            }
                        }
                    }
                }
            } else {
                foreach ($rate as $k => $v) {
                    $ratesData[] = [
                        'channel_id'    => $k,
                        'rate'          => $v['rate'],
                        'is_float'      => $v['float'],
                        'unit_id'       => $unitId,
                        'create_time'   => time()
                    ];
                }
                $ratesId = model('PlatformRates')->insertAll($ratesData);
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
     * 根据平台名称获取平台id（主平台返回false）
     * @author LvGang 2019/4/12 0012 10:57 AA支付 <858887906@qq.com>
     * @param $unitName
     * @return bool
     */
    public function getUnitId($unitName)
    {

        $result = $this->where(['name' => $unitName])->field('id, unit_id')->find();

        if (empty($result)) {
            $id = -999;
        } else {
            $id = $result['unit_id'] == -1 ? false : $result['id'];
        }

        cookie('unitId', $id); // cookie值也更新

        return $id;
    }

    /**
     * 根据平台名称获取平台id（主平台返回false）
     * @author LvGang 2019/4/12 0012 10:57 AA支付 <858887906@qq.com>
     * @param $unitName
     * @return int
     */
    public function getUnitIdVal($unitName)
    {

        $result = $this->where(['name' => $unitName])->field('id, unit_id')->find();

        cookie('unitId', $result['unit_id']); // cookie值也更新

        return $result['unit_id'];
    }
    /**
     * 根据平台名称获取平台id（主平台返回false）
     * @author LvGang 2019/4/12 0012 10:57 AA支付 <858887906@qq.com>
     * @param $unitName
     * @return int
     */
    public function getUnitIdValById($adminId)
    {
        $result = $this->where(['id' => $adminId])->field('id, unit_id')->find();
        if ($result) {
            return $result['unit_id'];
        }
        else{
            return null;
        }
    }

}
