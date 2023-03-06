<?php
/**
 * @Author Quincy  2019/1/19 上午10:06
 * @Note 轮训规则
 */

namespace app\common\service;

use lib\Redis;
use think\Model;
use think\Log;

class Rule extends Model
{
    /*
    protected $redis;
    protected $redisStatus = true;

    protected function initialize()
    {
        $redis = RedisService::getInstance();
        if(RedisService::$status !== true){
            $this->redisStatus = RedisService::$status;
        }
        $this->redis = $redis;
    }
    */

    private $redis = null;

    //自定义初始化
    protected function initialize()
    {
        //需要调用`Model`的`initialize`方法
        parent::initialize();
        $this->redis = RedisService::getInstance();
        // //连接 实例redis
        // $this->redis = new Redis([
        //     'host' => config('redis.hostname'),
        //     'port' => config('redis.hostport'),
        //     'pwd' => config('redis.pwd'),
        // ]);

        // //选择数据库
        $this->redis->select(1);
    }


    //随机算法获取收款账户信息
    public function getRandom($channelId)
    {
        $useMysql = false;

        if ($this->redisStatus !== true) {
            //todo redis服务挂掉 发消息报警管理员

            $useMysql = true;
        } else {
            $data = $this->getRandomRedis($channelId);
            if (!$data) $useMysql = true;
        }

        if ($useMysql === true) $data = $this->getRandomMysql($channelId);

        return $data;
    }

    public function getRandomRedis($channelId)
    {
        $redis = $this->redis;

        //判断可用池
        $num = $redis->sCard('useRandom' . $channelId);
        if ($num == 0) $this->getByRandom($channelId, $redis);

        $id = $redis->sRandMember('useRandom' . $channelId);
        if (!$id) return false;

        $data = $this->getAccountInfo($id);
        if ($data === null || !$data) return false;

        return $data;
    }

    public function getRandomMysql($channelId)
    {
        $activeTime = time() - 30;

        $data = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
            ->where('a.type', 2)
            ->where('a.is_receiving', '1')
            ->where('a.channel_id', $channelId)
            ->where('d.active_time', '>', $activeTime)
            ->field('a.id')
            ->select();

        if (!$data)
            return ['code' => 0];


        foreach ($data as $row) {
            $idArr[] = $row['id'];
        }

        //打乱返回的所有可用的账户
        shuffle($idArr);
        $id = reset($idArr);

        $row = db('merchants_accounts')->where('id', $id)->find();
        if (!$row) return ['code' => 0];;
        return json_encode($row);
    }

    public function getAccountInfo($id)
    {
        $redis = $this->redis;
        $row = $redis->hGet('allAccount', $id);

        if (!$row) {
            $row = db('merchants_accounts')->where(['id' => $id])->find();
            $row = json_encode($row);

            $num = $redis->hLen('allAccount');

            if ($num == 0) {
                $data = db('merchants_accounts')->select();
                $hashData = [];
                foreach ($data as $v) {
                    $hashData[$v['id']] = json_encode($v);
                }
                $redis->hMset('allAccount', $hashData);
            } else {
                $isMember = $redis->hExists('allAccount', $id);
                if (!$isMember) {
                    $redis->hSet('allAccount', $id, $row);
                }
            }
        }

        return $row;
    }

    //随机算法可用池的获取
    public function getByRandom($channelId, $redis)
    {
        $activeTime = time() - 30;

        $data = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
            ->where('a.type', 2)
            ->where('a.is_receiving', '1')
            ->where('a.channel_id', $channelId)
            ->where('d.active_time', '>', $activeTime)
            ->field('a.id')
            ->select();


        if (!$data) return [];

        foreach ($data as $row) {
            $idArr[] = $row['id'];
        }

        $redis->sAddArray('useRandom' . $channelId, $idArr);
    }

    /*
   //顺序算法的获取
    public function getQueue($channelId)
    {
        $useMysql = false;

        if($this->redisStatus !== true){
            //todo redis服务挂掉 发消息报警管理员

            $useMysql = true;
        }else{
            $data = $this->getQueueRedis($channelId);
            if(!$data) $useMysql = true;
        }

        if($useMysql === true) $data = $this->getRandomMysql($channelId);

        return $data;
    }
    */

    /**
     * @param $channelId
     * @return array|bool|false|\PDOStatement|string|Model
     * @author xi 2019/2/15 18:32
     * @Note
     */
    /*
    public function getQueue($channelId)
    {
        $useMysql = false;

        if($this->redisStatus !== true){
            //todo redis服务挂掉 发消息报警管理员

            $useMysql = true;
        }else{
            $data = $this->getQueueRedis($channelId);
            if(!$data) $useMysql = true;
        }

        if($useMysql === true) $data = $this->getRandomMysql($channelId);

        return $data;
    }
*/

    /*
        public function getQueueRedis($channelId)
        {
            $redis = $this->redis;

            $num = $redis->lLen('useQueue'.$channelId);
            if($num == 0) return false;

            $id = $redis->lPop('useQueue'.$channelId);
            if(!$id) return false;

            $data = $this->getAccountInfo($id);
            if($data === null || !$data) return false;

            return $data;
        }
        */


    /**  统一获取轮训池通道-顺序算法
     * @param $version
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $channelType
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/3/21 16:58
     * @Note
     */
    public function getQueueAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training)
    {
        $training = empty($training) ? 1 : $training;


        //查找是否存在指定码商
        $designation = $this->redis->lLen('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id']);
        Log::write("getQueueAccount::l:Len=" . $designation, 'debug');

        if ($userInfo['agent_id'] > 0) {
            $rates = model('Rates')->where(['user_id' => $userInfo['id'], 'channel_id' => $channelId])->find();
            //判断是否存在父码商（该商户是否是子商户）
            //p('is_agent:'.$userInfo['agent_id']);
            $isFloat = true;
            if ($rates) {
                $isFloat = $rates['is_float'];
            }
            $accountId = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, 0, [], $isFloat);

            Log::write("getQueueAccount:0:accountId=" . $accountId, 'debug');
            //echo '|||';p($accountId);

        } elseif ($designation > 0) {

            //存在指定码商
            $accountId = $this->getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training);
            Log::write("getQueueAccount:1:accountId=" . $accountId, 'debug');

        } else {
            //系统轮训算法
            if ($training == 2) {
                $rates = model('Rates')->where(['user_id' => $userInfo['id'], 'channel_id' => $channelId])->find();
                $isFloat = true;
                if ($rates) {
                    $isFloat = $rates['is_float'];
                }
                $accountId = $this->getAccountIdCommon($unitId, $amount, $channelType, 0, [], $isFloat);

                Log::write("getQueueAccount:2:accountId=" . $accountId, 'debug');
            } else {

                $accountId = $this->getAccountId($unitId, $channelId, $amount, $training);
                Log::write("getQueueAccount:3:accountId=" . $accountId, 'debug');
                //p($accountId);
            }

        }

        if ($accountId !== false || $accountId > 0) {

            if ($accountId == '11BankCardTransferBankCard') return ['code' => 1, 'data' => 'BankCardTransferBankCard', 'msg' => 'success'];

            $adminUnitId = ($unitId == 0) ? '-1' : $unitId;
            //获取通道信息
            $data = model('MerchantsAccounts')->where(['id' => $accountId, 'unit_id' => $adminUnitId])->find();

            if (!empty($data)) {
                $ret = ['code' => 1, 'data' => $data, 'msg' => 'success'];
                Log::write("getQueueAccount:4:" . json_encode($ret), 'debug');
                return $ret;
            }
        }
        $ret = ['code' => 0, 'msg' => 'agent_id:' . $userInfo['agent_id'] . ',designation:' . $designation . ',amountid:' . $accountId . ',unitId:' . $unitId . ",amount:" . $amount . ",channelId:" . $channelId . ",channelType:" . $channelType . ",training:" . $training];
        Log::write("getQueueAccount:5:" . json_encode($ret), 'debug');
        return $ret;
    }

    /** 获取指定码商的通道
     * @param $version
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $channelType
     * @param int $count
     * @param array $xpool
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/3/21 16:47
     * @Note
     */
    private function getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count = 0, $xpool = [])
    {
        $designation = $this->redis->lLen('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id']);

        Log::write("getDesignationAccount:0: designation=" . $designation . ", $count=" . $count, "debug");

        //回调次数不能超过关系池长度
        if ($count >= $designation) {
            return false;
        }
        Log::write("getDesignationAccount:1: designation=" . $designation . ", count=" . $count, "debug");

        //根据index 获取list值 获取一个指定码商ID
        $merchantId = $this->redis->lIndex('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id'], $count);
        Log::write("getDesignationAccount:2: merchantId=" . $merchantId, "debug");

        //存在已回调数组，直接回调
        if (in_array($merchantId, $xpool)) {
            $account = $this->getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            Log::write("getDesignationAccount:3: account=" . $account, "debug");
            return $account;
        }

        $xpool[] = $merchantId;

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId);

        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            $account = $this->getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            Log::write("getDesignationAccount:4: account=" . $account, "debug");
            return $account;
        }

        //判断版本
        if ($training == 2) {
            //v1.1 以及后续版本
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount);
            if (!isset($account) || !($account > 0)) {
                $account = $this->getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
                Log::write("getDesignationAccount:5: account=" . $account, "debug");
                return $account;
            }
        } else {
            $account = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training);
            if (!isset($account) || !($account > 0)) {
                $account = $this->getDesignationAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
                Log::write("getDesignationAccount:6: account=" . $account, "debug");
                return $account;
            }
        }

        if ($account == '11BankCardTransferBankCard') {
            return $account;
        }

        //p('list_designation_pool_'.$userInfo['id'].'|||||'.$merchantId);
        //把该码商移到关系池的底部
        $this->pxListEnd('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id'], $merchantId);
        //p($merchantId.'|'.$account);
        Log::write("getDesignationAccount:7: account=" . $account, "debug");
        return $account;
    }


    /** v1.0.3及后续版本 获取指定码商的通道
     * @param $merchantId
     * @param $channelType
     * @param $amount
     * @param int $count
     * @param array $xpool
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/3/21 16:44
     * @Note
     */
    private function getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount, $count = 0, $xpool = [])
    {
        if ($count >= $this->redis->lLen('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $merchantId)) {
            return false;
        }

        //根据index 获取list值
        $accountChannel = $this->redis->lIndex('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $merchantId, $count);

        //记录已轮询的码商的id
        if (in_array($accountChannel, $xpool)) {
            //继续回调获取
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $count + 1, $xpool);
            return $account;
        }
        $xpool[] = $accountChannel;

        //分割成数组 0=>account  1=>channel
        $accountChannelArr = explode('|', $accountChannel);

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($accountChannelArr[2]);
        if (!$channelSwitch) {
            //继续回调获取
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $account;
        }

        $account = $accountChannelArr[0];

        //判断最大最小金额
        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $minMoney = $this->redis->hGet('hash_common_channel_pool', 'min_' . $accountChannelArr[2]);
        $maxMoney = $this->redis->hGet('hash_common_channel_pool', 'max_' . $accountChannelArr[2]);
        //如果hash没有值，则执行插入
        if (!$minMoney || !$maxMoney) {
            $this->channelPoolOn('0', '');
        }
        //p($tmoney);
        if (($amount > $maxMoney) || $amount < $minMoney) {
            //继续回调获取
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $account;
        }

        //判断金额区间
        if ($this->in_amount($account, $amount, $unitId) === false) {
            //继续回调获取
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $account;
        }

        //判断轮训间隔时间
        if ($this->isAccountRestTime($account) === false) {
            //继续回调获取
            $account = $this->getTypeMerchantAccountId($unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $account;
        }

        if (in_array($accountChannelArr[2], [42])) {
            return '11BankCardTransferBankCard';
        }

        //将该码商移到码商池尾部
        $this->pxListEnd('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $merchantId, $accountChannel);

        //生成间隔时间key
        $this->restTimeKey($account);

        return $account;
    }


    /** 获取父级码商通道
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $channelType
     * @param int $count
     * @param array $xpool
     * @return string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/3/21 15:46
     * @Note
     */
    private function getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count = 0, $xpool = [], $isFloat = true)
    {
        $agentId = $userInfo['agent_id'];
        $account = '';

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $agentId);
        Log::write('getParentAccount:tmoney:' . $tmoney . ", agentId:" . $agentId, 'debug');
        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            return false;
        }

        //版本 算法 //v1.1 以及后续版本
        if ($training == 2) {
            //（直接在父码商通道池中获取）
            $accountCount = $this->redis->lLen('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $agentId);
            //找不到通道
            if ($accountCount <= 0) {
                return false;
            }

            //回调次数不能超过list长度
            if ($count >= $accountCount) {
                return false;
            }

            // 根据 index  获取list 信息  格式  ：account|channle
            $accountChannel = $this->redis->lIndex('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $agentId, $count);


            if (in_array($accountChannel, $xpool)) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                return $account;
            }
            $xpool[] = $accountChannel;

            //分割成数组 0=>account_id  1=>merchant_id 2=>channel_id
            $accountChannelArr = explode('|', $accountChannel);

            //判断通道状态
            $channelSwitch = $this->isChannelSwitch($accountChannelArr[2]);
            if (!$channelSwitch) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                return $account;
            }

            $account = $accountChannelArr[0];

            //判断轮训间隔时间
            if ($this->isAccountRestTime($account) === false) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                return $account;
            }

            //判断金额区间
            if ($this->in_amount($account, $amount, $unitId) === false) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                return $account;
            }

            //判断最大最小金额
            //对比码商余额，找不到余额 or 余额不足则 回调方法
            $minMoney = $this->redis->hGet('hash_common_channel_pool', 'min_' . $accountChannelArr[2]);
            $maxMoney = $this->redis->hGet('hash_common_channel_pool', 'max_' . $accountChannelArr[2]);
            //如果hash没有值，则执行插入
            if (!$minMoney || !$maxMoney) {
                $this->channelPoolOn('0', '');
            }
            //p($tmoney);
            if (($amount > $maxMoney) || $amount < $minMoney) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                return $account;
            }

            if (in_array($accountChannelArr[2], [42])) {
                return '11BankCardTransferBankCard';
            }
            if (!$isFloat) {
                // 从 redis 中获取是否存在金额
                $redisKey = md5($account . "_" . $amount);
                //获取redis存的key对应的值（json）
                $keyValueJson = $this->redis->exists($redisKey);
                if ($keyValueJson) {
                    $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool, $isFloat);
                    return $account;
                }
            }

            //将该码商移到码商池尾部
            $this->pxListEnd('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $agentId, $accountChannel);

        } else {

            //判断通道状态
            $channelSwitch = $this->isChannelSwitch($channelId);
            if (!$channelSwitch) {
                return false;
            }

            //（直接在父码商通道池中获取）
            $accountCount = $this->redis->lLen('u' . $unitId . '_' . 'list_account_pool_' . $agentId . '_' . $channelId);
            //p($accountCount);
            //找不到通道
            if ($accountCount <= 0) {
                return false;
            }

            //回调次数不能超过list长度
            if ($count >= $accountCount) {
                return false;
            }

            //根据index 获取list值
            $account = $this->redis->lIndex('u' . $unitId . '_' . 'list_account_pool_' . $agentId . '_' . $channelId, $count);

            if (in_array($account, $xpool)) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
                return $account;
            }

            $xpool[] = $account;

            //判断金额区间
            if ($this->in_amount($account, $amount, $unitId) === false) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
                return $account;
            }

            //判断轮训间隔时间
            if ($this->isAccountRestTime($account) === false) {
                //继续回调获取
                $account = $this->getParentAccount($unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
                return $account;
            }

            if (in_array($channelId, [42])) {
                return '11BankCardTransferBankCard';
            }

            //将该码商移到码商池尾部
            $this->pxListEnd('u' . $unitId . '_' . 'list_account_pool_' . $agentId . '_' . $channelId, $account);


        }
        //生成间隔时间key
        $this->restTimeKey($account);

        return $account;
    }


    /**  顺序轮训算法，获取通道id
     * @param $channelId
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/2/16 20:06
     * @Note
     */
    public function getQueue($channelId, $amount)
    {

        if ($this->redis->status !== true) {
            //redis 异常

            $data = $this->getRandomMysql($channelId);
            //todo 通知管理员
            return $data;
        }

        //从码商通道池里面获取一个码商
        //获取码商池的长度
        if ($this->redis->lLen('list_merchant_pool_' . $channelId) > 0) {

            //获取码商
            $accountId = $this->getAccountId($channelId, $amount);

            if ($accountId !== false) {
                //获取通道信息
                $data = model('MerchantsAccounts')
                    ->where(['id' => $accountId])
                    ->find();
                if (!empty($data)) {
                    return ['code' => 1, 'data' => $data, 'msg' => 'success'];
                }
            }
        }
        return ['code' => 0, 'msg' => '没有可用的码商通道'];
    }


    /** v1.0.3顺序轮训算法，获取通道id
     * @param $amount
     * @param string $ctype
     * @param string $version
     * @author xi 2019/3/19 17:01
     * @Note
     */
    public function getQueueV($amount, $ctype = '', $version = '')
    {
        switch ($version) {
            case 'v1.0':
                break;
            case 'v1.0.1':
                break;
            default:
                $accountId = $this->getAccountIdCommon($amount, $ctype);
                break;
        }

        if ($accountId !== false) {
            //获取通道信息
            $data = model('MerchantsAccounts')
                ->where(['id' => $accountId])
                ->find();
            if (!empty($data)) {
                return ['code' => 1, 'data' => $data, 'msg' => 'success'];
            }
        }
        return ['code' => 0, 'msg' => '没有可用的码商通道'];
    }

    /** v1.0.3 顺序轮训算法
     * @param $amount
     * @param $type
     * @param int $count
     * @param array $xpool
     * @return bool|int
     * @author xi 2019/3/19 17:26
     * @Note
     */
    public function getAccountIdCommon($unitId, $amount, $type, $count = 0, $xpool = [], $isFloat = true)
    {
        $index = 0;
        $account = 0;
        $accountChannelArr = [];
        $accountChannel = '';
        //获取长度
        $length = $this->redis->lLen('u' . $unitId . '_' . 'list_common_channel_pool_' . $type);

        //回调次数不能超过list长度
        if ($count >= $length) {
            return false;
        }

        // 根据 index  获取list 信息  格式  ：account|merchant_id|channle|status
        $accountChannel = $this->redis->lIndex('u' . $unitId . '_' . 'list_common_channel_pool_' . $type, $count);

        Log::write("getAccountIdCommon:found channel: " . json_encode($accountChannel), 'debug');
        if (in_array($accountChannel, $xpool)) {
            //继续回调获取
            $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
            return $account;
        }
        $xpool[] = $accountChannel;

        //分割成数组 0=>account_id  1=>merchant_id 2=>channel_id
        $accountChannelArr = explode('|', $accountChannel);

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($accountChannelArr[2]);
        if (!$channelSwitch) {
            //继续回调获取
            $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
            return $account;
        }

        $account = $accountChannelArr[0];

//        //对比码商余额，找不到余额 or 余额不足则 回调方法
//        $tmoney = $this->redis->hGet('u'.$unitId.'_'.'hash_merchant_balance_pool',$accountChannelArr[1]);
//        if(($tmoney == 'nil') || $tmoney<=0 || (floatval($tmoney) < floatval($amount))){
//            //继续回调获取
//            $account = $this->getAccountIdCommon($unitId,$amount,$type,$count+1,$xpool);
//            return $account;
//        }

        //判断最大最小金额
        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $minMoney = $this->redis->hGet('hash_common_channel_pool', 'min_' . $accountChannelArr[2]);
        $maxMoney = $this->redis->hGet('hash_common_channel_pool', 'max_' . $accountChannelArr[2]);
        //如果hash没有值，则执行插入
        if (!$minMoney || !$maxMoney) {
            $this->channelPoolOn('0', '');
        }
        //p($tmoney);
        if (($amount > $maxMoney) || $amount < $minMoney) {
            //继续回调获取
            $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
            return $account;
        }

        //判断轮训间隔时间
        if ($this->isAccountRestTime($account) === false) {
            //继续回调获取
            $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
            return $account;
        }

        //判断金额区间
        if ($this->in_amount($account, $amount, $unitId) === false) {
            //继续回调获取
            $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
            return $account;
        }

        if (in_array($accountChannelArr[2], [42])) {
            return '11BankCardTransferBankCard';
        }

        // 账号当前订单金额判定

        if (!$isFloat) {
            // 从 redis 中获取是否存在金额
            $redisKey = md5($account . "_" . $amount);
            //获取redis存的key对应的值（json）
            $keyValueJson = $this->redis->exists($redisKey);
            if ($keyValueJson) {
                $account = $this->getAccountIdCommon($unitId, $amount, $type, $count + 1, $xpool, $isFloat);
                return $account;
            }
        }
        //将该码商移到码商池尾部
        $this->pxListEnd('u' . $unitId . '_' . 'list_common_channel_pool_' . $type, $accountChannel);

        //生成间隔时间key
        $this->restTimeKey($account);

        return $account;

    }


    /** 在码商池取出的码商id
     * @param $channelId 通道类型ID
     * @param int $count
     * @return bool or $accountId(int)
     * @author xi 2019/2/16 19:31
     * @Note
     */
    public function getAccountId($unitId, $channelId, $amount, $training, $count = 0, $xpool = [])
    {

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($channelId);
        if (!$channelSwitch) {
            return false;
        }
        Log::write("getAccountId:0:, key=" . 'u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, "debug");
        //回调次数不能超过list长度
        if ($count >= $this->redis->lLen('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId)) {
            return false;
        }

        // 根据 index  获取list 信息
        $merchantId = $this->redis->lIndex('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, $count);
        Log::write("getAccountId:1:, merchantId=" . $merchantId, "debug");

        //记录已轮询的码商的id
        if (in_array($merchantId, $xpool)) {
            //继续回调获取
            $account = $this->getAccountId($unitId, $channelId, $amount, $training, $count + 1, $xpool);
            Log::write("getAccountId:2:, account=" . $account, "debug");
            return $account;
        }
        $xpool[] = $merchantId;


        //判断最大最小金额
        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $minMoney = $this->redis->hGet('hash_common_channel_pool', 'min_' . $channelId);
        $maxMoney = $this->redis->hGet('hash_common_channel_pool', 'max_' . $channelId);
        //如果hash没有值，则执行插入
        if (!$minMoney || !$maxMoney) {
            $this->channelPoolOn('0', '');
        }
        //p($tmoney);
        if (($amount > $maxMoney) || $amount < $minMoney) {
            Log::write("金额范围获取失败： amount=" & $amount & ", min=" & $minMoney & ", max=" & $maxMoney, "debug");
            //继续回调获取
            return false;
        }

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId);
        //p($tmoney);

        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            //继续回调获取
            $account = $this->getAccountId($unitId, $channelId, $amount, $training, $count + 1, $xpool);
            Log::write("getAccountId:4:, account=" . $account, "debug");
            return $account;
        }

        $xpool = [];
        //获取该码商的通道
        $account = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training);
        Log::write("获取码商账号：" & $account, "debug");
        if (!$account) {
            $account = $this->getAccountId($unitId, $channelId, $amount, $training, $count + 1, $xpool);
            return $account;
        }

        return $account;
    }

    /**  码商通道池中 获取码商通道ID
     * @param $merchantId 码商ID
     * @param $channelId 通道类型ID
     * @param int $count 回调次数
     * @return bool or $accountId(int)
     * @author xi 2019/2/16 19:30
     * @Note
     */
    public function getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training = 0, $count = 0, $xpool = [])
    {

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($channelId);
        if (!$channelSwitch) {
            return false;
        }

        if ($count >= $this->redis->lLen('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId)) {
            return false;
        }

        //根据index 获取list值
        $accountId = $this->redis->lIndex('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId, $count);

        //记录已轮询的码商的id
        if (in_array($accountId, $xpool)) {
            //继续回调获取
            $accountId = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training, $count + 1, $xpool);
            return $accountId;
        }
        $xpool[] = $accountId;

        //判断金额区间
        if ($this->in_amount($accountId, $amount, $unitId) === false) {
            //继续回调获取
            $accountId = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training, $count + 1, $xpool);
            return $accountId;
        }

        //判断轮训间隔时间
        if ($this->isAccountRestTime($accountId) === false) {
            //继续回调获取
            $accountId = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training, $count + 1, $xpool);
            return $accountId;
        }


        if ($accountId > 0 && $accountId != 'nil' && $accountId) {

            if (in_array($channelId, [42])) {
                return '11BankCardTransferBankCard';
            }

            //将该码商移到码商池尾部
            $this->pxListEnd('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, $merchantId);
            //将该通道移到该通道池list尾部
            $this->pxListEnd('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId, $accountId);

            //生成间隔时间key
            $this->restTimeKey($accountId);

        } else {
            //回调
            $accountId = $this->getMerchantAccountId($unitId, $merchantId, $channelId, $amount, $training, $count + 1, $xpool);
            return $accountId;
        }


        return $accountId;
    }


    /** 将 value 从 list 中移除，并插入到 list 尾部
     * @param $key key
     * @param $value
     * @author xi 2019/2/16 19:44
     * @Note
     */
    private function pxListEnd($key, $value)
    {
        //移除
        $this->redis->lRem($key, 0, $value);
        if ($this->redis->lLen($key)) {
            //尾部插入
            $this->redis->rPushx($key, $value);
        } else {
            //不存在直接插入
            $this->redis->lPush($key, $value);
        }

    }


    /** 开启网关，增加通道
     * @param $merchantId 码商id
     * @param $channelId 通道类型id
     * @param $accountId 通道id
     * @author xi 2019/2/16 17:06
     * @Note list_merchant_pool   码商池（list）
     * @Note set_merchant_balance_pool    码商余额（有序集合）
     * @Note list_account_pool_码商id_通道类型id    码商通道池(list)
     */
    public function merchantPoolOn($unitId, $merchantId, $channelId, $accountId, $tariningType)
    {
        //获取码商的余额
        $mBalance = model('MerchantsBalance')->where(['merchant_id' => $merchantId])->find();
        $channelType = model('Channels')->where(['id' => $channelId])->value('type');
        //$in_amount = model('MerchantsAccounts')->where(['id'=>$accountId])->value('in_amount');
        $accountInfo = model('MerchantsAccounts')->field('in_amount,rest_time')->where(['id' => $accountId])->find();
        $channelTypeArr = explode('|', $channelType);
        $channelTypeCount = count(explode('|', $channelType));

        if (isset($mBalance) && !empty($mBalance)) {
            $mBalance = $mBalance['balance'];
        } else {
            $mBalance = 0;
        }

        if ($tariningType == 'common') {
            //更新码商池 队列
            if ($this->redis->lLen('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId) > 0) {
                //判断该码商是否存在 hash_merchant_pool_channelid
                if ($this->redis->hExists('u' . $unitId . '_' . 'hash_merchant_pool_' . $channelId, $merchantId) < 1) {
                    //不存在尾部插入
                    $this->redis->rPushx('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, $merchantId);
                }

            } else {
                //echo 2;
                //不存在直接插入
                $this->redis->lPush('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, $merchantId);
                //直接插入对应的码商 hash
                $this->redis->hSet('u' . $unitId . '_' . 'hash_merchant_pool_' . $channelId, $merchantId, 1);
            }
        }

        //获取未支付未过期的订单总额
        $isAmount = model('PayOrders')
            ->where(['callback_status' => 1, 'is_balance' => 0])
            ->where('deadline_time', '>', time())
            ->where(['merchant_id' => $merchantId])
            ->sum('merchant_gain');
        if ($isAmount < 0 || !$isAmount) $isAmount = 0;

        //直接插入码商余额信息
        $this->redis->hSet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId, floatval($mBalance) - floatval($isAmount));

        //直接插入码商金额区间
        $this->redis->hSet('hash_account_in_amount_pool', $accountId, $accountInfo['in_amount']);

        //通道轮训间隔时间
        if (isset($accountInfo['rest_time']) && $accountInfo['rest_time'] > 0) $this->redis->hSet('hash_account_rest_time_pool', $accountId, $accountInfo['rest_time']);


        //新增网关 在通道池中添加通道   account_pool_码商id_通道类型id
        $this->addList('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId, $accountId);

        //---------银行卡转银行卡，获取码串通道-----------
        if ($channelId == 42) {
            $codeList = model('MerchantsAccountsSolidCode')->where(['account_id' => $accountId, 'switch' => 1, 'is_default' => 1])->whereNotNull('qrcode')->whereNotNull('bank_desc')->field('id,account_id,bank_desc')->select();
            if (!empty($codeList) && $codeList) {
                foreach ($codeList as $k => $v) {
                    if ($tariningType == 'common') {
                        $this->addList('u' . $unitId . '_' . 'list_bank_' . $v['bank_desc'], $v['id'] . '|' . $accountId . '|' . $merchantId);
                    }
                    $this->addList('u' . $unitId . '_' . 'list_bank_' . $v['bank_desc'] . '_' . $merchantId, $v['id'] . '|' . $accountId . '|' . $merchantId);
                }
            }
        }
        //---------银行卡转银行卡，获取码串通道-----------

        //---------------v1.1------------------------
        if ($channelType) {
            if ($tariningType == 'common') {
                if ($channelTypeCount > 1) {
                    for ($i = 0; $i < $channelTypeCount; $i++) {
                        // 添加单独码商的类型通道池
                        $this->addList('u' . $unitId . '_' . 'list_common_channel_pool_' . $channelTypeArr[$i], $accountId . '|' . $merchantId . '|' . $channelId);
                    }
                } else {
                    //开启网关 在common类型通道池中添加通道
                    $this->addList('u' . $unitId . '_' . 'list_common_channel_pool_' . $channelType, $accountId . '|' . $merchantId . '|' . $channelId);
                }

            }

            if ($channelTypeCount > 1) {
                for ($i = 0; $i < $channelTypeCount; $i++) {
                    // 添加单独码商的类型通道池
                    $this->addList('u' . $unitId . '_' . 'list_channel_pool_' . $channelTypeArr[$i] . '_' . $merchantId, $accountId . '|' . $merchantId . '|' . $channelId);
                }
            } else {
                // 添加单独码商的类型通道池
                $this->addList('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $merchantId, $accountId . '|' . $merchantId . '|' . $channelId);
            }
        }

    }

    /** 关闭网关 删除通道
     * @param $merchantId 码商id
     * @param $channelId 通道类型id
     * @param $accountId 通道id
     * @author xi 2019/2/16 17:06
     * @Note list_merchant_pool   码商池（list）
     * @Note set_merchant_balance_pool    码商余额（有序集合）
     * @Note list_account_pool_码商id_通道类型id    码商通道池(list)
     */
    public function merchantPoolOff($unitId, $merchantId, $channelId, $accountId)
    {

        //-------------v1.0.1-------------
        //获取该通道的类型
        $channelType = model('Channels')->where(['id' => $channelId])->value('type');
        $channelTypeArr = explode('|', $channelType);
        $channelTypeCount = count(explode('|', $channelType));


        //删除对应通道的区间值
        $this->redis->hdel('hash_account_in_amount_pool', $accountId);

        //删除对应通道的轮训间隔时间
        $this->redis->hdel('hash_account_rest_time_pool', $accountId);

        if ($channelType) {
            if ($channelTypeCount > 1) {
                for ($i = 0; $i < $channelTypeCount; $i++) {
                    //在类型通道池中删除指定 value 值的通道
                    $this->redis->lRem('u' . $unitId . '_' . 'list_common_channel_pool_' . $channelTypeArr[$i], 0, $accountId . '|' . $merchantId . '|' . $channelId);
                }
            } else {
                //在类型通道池中删除指定 value 值的通道
                $this->redis->lRem('u' . $unitId . '_' . 'list_common_channel_pool_' . $channelType, 0, $accountId . '|' . $merchantId . '|' . $channelId);
            }


            //在该码商类型通道池中删除指定 value 值的通道
            $this->redis->lRem('u' . $unitId . '_' . 'list_channel_pool_' . $channelType . '_' . $merchantId, 0, $accountId . '|' . $merchantId . '|' . $channelId);
        }

        //---------银行卡转银行卡，获取码串通道-----------
        if ($channelId == 42) {
            $codeList = model('MerchantsAccountsSolidCode')->where(['account_id' => $accountId])->field('id,account_id,bank_desc')->select();
            if (!empty($codeList) && $codeList) {
                foreach ($codeList as $k => $v) {
                    $this->redis->lRem('u' . $unitId . '_' . 'list_bank_' . $v['bank_desc'] . '_' . $merchantId, 0, $v['id'] . '|' . $accountId . '|' . $merchantId);
                    $this->redis->lRem('u' . $unitId . '_' . 'list_bank_' . $v['bank_desc'], 0, $v['id'] . '|' . $accountId . '|' . $merchantId);
                }
            }
        }
        //---------银行卡转银行卡，获取码串通道-----------

        //在通道池中删除指定 value 值的通道
        $this->redis->lRem('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId, 0, $accountId);

        //如果通道池不存在
        if ($this->redis->lLen('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId) < 1) {

            //删除码商池中对应的码商
            $this->redis->lRem('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, 0, $merchantId);
            //删除码商池中对应的码商 hash
            $this->redis->hdel('u' . $unitId . '_' . 'hash_merchant_pool_' . $channelId, $merchantId);

        }
    }

    /** 码商余额池 增加余额
     * @param $merchantId  码商id
     * @param $money 变动的金额
     * @author xi 2019/2/17 14:58
     * @Note
     */
    public function MerchantBalancePoolAdd($unitId, $merchantId, $money)
    {
        $this->redis->Hincrbyfloat('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId, $money);
    }

    /** 码商余额池 减少余额
     * @param $merchantId  码商id
     * @param $money 变动的金额
     * @author xi 2019/2/17 14:58
     * @Note
     */
    public function MerchantBalancePoolReduce($unitId, $merchantId, $money)
    {
        $this->redis->Hincrbyfloat('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId, -$money);
    }

    /** 累计订单金额
     * @param $orderId 订单号
     * @param $money
     * @author xi 2019/5/5 14:04
     * @Note
     */
    public function OrderAmountOn($orderId)
    {
        $this->addList('list_order_amount_pool', $orderId);
        return true;
    }

    /** 回收订单金额 -删除field
     * @param $orderId
     * @param $money
     * @author xi 2019/5/5 14:04
     * @Note
     */
    public function OrderAmountOff($orderId)
    {
        $res = $this->redis->lRem('list_order_amount_pool', 0, $orderId);
        if ($res > 0) {
            return true;
        } else {
            return false;
        }
    }

    /** 插入结算队列
     * @param $orderId
     * @return array
     * @author xi 2019/2/19 15:32
     * @Note
     */
    public function payOrderIsBalanceAdd($orderId)
    {
        //插入队列
        $return = $this->addList('list_callback_balance_pool', $orderId);

        if ($return > 0) return ['code' => 1, 'success'];
        return ['code' => 0, 'fail'];
    }

    /** 移除结算队列
     * @param $orderId
     * @return array
     * @author xi 2019/2/19 15:38
     * @Note
     */
    public function payOrderIsBalanceDel($orderId)
    {
        //删除结算池的队列
        $res = $this->redis->lRem('list_callback_balance_pool', 0, $orderId);
        if ($res > 0) return ['code' => 1, 'msg' => 'success'];
        return ['code' => 0, 'msg' => 'fail'];
    }


    /** 关闭类型通道，删除通道池数据
     * @param $channelId
     * @param $type
     * @return array
     * @author xi 2019/3/19 13:46
     * @Note
     */
    public function channelPoolOff($channelId, $type)
    {
        $this->channelPoolOn($channelId);
    }

    /** 开启类型通道，更新通道池数据
     * @param $channelId
     * @param string $type
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/3/19 16:27
     * @Note
     */
    public function channelPoolOn($channelId, $type = '')
    {
        //删除key
        $this->redis->del('hash_common_channel_pool');
        //重新写入
        $channels = model('Channels')->select();
        //更新类型通道池的最大值最小值
        //直接插入码商余额信息
        foreach ($channels as $k => $v) {
            if ($v['switch'] == 1) {
                $this->redis->hSet('hash_common_channel_pool', $v['id'], '1');
            } else {
                $this->redis->hSet('hash_common_channel_pool', $v['id'], '0');
            }
            $this->redis->hSet('hash_common_channel_pool', 'min_' . $v['id'], floatval($v['min_amount']));
            $this->redis->hSet('hash_common_channel_pool', 'max_' . $v['id'], floatval($v['max_amount']));
        }
        return 1;

    }

    /** 添加list，二次封装
     * @param $key
     * @param $value
     * @return mixed
     * @author xi 2019/3/21 11:07
     * @Note
     */
    private function addList($key, $value)
    {
        //插入队列
        if ($this->redis->lLen($key) > 0) {
            //在尾部插入一条数据
            $res = $this->redis->rPushx($key, $value);
        } else {
            //不存在直接插入
            $res = $this->redis->lPush($key, $value);
        }
        return $res;
    }


    /** 插入该商户的指定码商关系池
     * @param $userId
     * @param $merchantId
     * @author xi 2019/3/21 11:50
     * @Note
     */
    public function designationPoolOn($unitId, $userId, $merchantId)
    {
        //插入该商户的指定码商关系池
        $this->addList('u' . $unitId . '_' . 'list_designation_pool_' . $userId, $merchantId);

    }

    /** 删除该商户的指定码商关系池
     * @param $userId
     * @param $merchantId
     * @author xi 2019/3/21 11:51
     * @Note
     */
    public function designationPoolOff($unitId, $userId, $merchantId)
    {
        //删除对应的type 的码商通道池
        $this->redis->lRem('u' . $unitId . '_' . 'list_designation_pool_' . $userId, 0, $merchantId);
    }

    /** 增加未结算金额
     * @param $merchantId
     * @param $money
     * @author xi 2019/4/12 14:57
     * @Note
     */
    public function merchantOrderBalanceOn($unitId, $merchantId, $money)
    {
        //获取未结算金额
        $isBalance = $this->redis->hGet('u' . $unitId . '_' . 'hash_is_balance_pool', $merchantId);

        if ($isBalance < 0 || !$isBalance) $isBalance = 0;

        //更新未结算金额
        $this->redis->hSet('u' . $unitId . '_' . 'hash_is_balance_pool', $merchantId, floatval($isBalance) + floatval($money));
    }

    /** 减少未结算金额
     * @param $merchantId
     * @param $money
     * @author xi 2019/4/12 14:57
     * @Note
     */
    public function merchantOrderBalanceOff($unitId, $merchantId, $money)
    {
        //获取未结算金额
        $isBalance = $this->redis->hGet('u' . $unitId . '_' . 'hash_is_balance_pool', $merchantId);

        if ($isBalance < 0 || !$isBalance) $isBalance = 0;

        //更新未结算金额
        $this->redis->hSet('u' . $unitId . '_' . 'hash_is_balance_pool', $merchantId, floatval($isBalance) - floatval($money));
    }

    /** 检查通道总开关状态
     * @param $channelId
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/4/12 18:02
     * @Note
     */
    public function isChannelSwitch($channelId, $count = 0)
    {
        if ($count > 2) {
            return false;
        }
        //查找通道开关状态
        $channelSwitch = $this->redis->hGet('hash_common_channel_pool', $channelId);
        if ($channelSwitch !== false) {
            switch ($channelSwitch) {
                case '1':////开启类型通道
                    return true;
                    break;
                case '0'://关闭类型通道
                    return false;
                    break;
            }
        } else {
            $this->channelPoolOn($channelId);
            return $this->isChannelSwitch($channelId, $count + 1);
        }


    }

    /**  计算in_amount的实际区间，保存在 min_amount和 max_amount中。
     * @param $in_amount
     * 选择的序号
     * @return array[min_amount, max_amount]
     * @author xi 2019/5/7 15:29
     * @Note
     */
    public function in_amount_computed($in_amount)
    {

        switch ($in_amount) {
            case 1:
                return array(0.01, 200);
            case 2:
                return array(200, 500);
            case 3:
                return array(500, 1000);
            case 4:
                return array(1000, 2000);
            case 5:
                return array(2000, 5000);
            case 6:
                return array(5000, -1);
            case 7:
                return array(10, 100);
            case 8:
                return array(10, 10000);
            case 9:
                return array(1, 20000);
            case 10:
                return array(100, 5000);
            case 11:
                return array(50, 99);
            case 12:
                return array(500, 5000);
            case 14:
                return array(300, 5000);
            case 15:
                return array(400, 5000);
            // $res = ($amount>=400 && $amount<=5000) ? true : false;
            // break;
            case 13:
                return array(500, -1);
            // $res = ($amount>=500) ? true : false;
            // break;
            case 16:
                return array(50, 500);
            // $res = ($amount>=50 && $amount<=500) ? true : false;
            // break;
            case 17:
                return array(501, 9999);
            // $res = ($amount>=501 && $amount<=9999) ? true : false;
            // break;
            case 18:
                return array(15001, 30000);
            // $res = ($amount>=15001 && $amount<=30000) ? true : false;
            // break;
            case 19:
                return array(10000, 30000);
            // $res = ($amount>=10000 && $amount<=30000) ? true : false;
            // break;
            case 20:
                return array(300, 10000);
            // $res = ($amount>=300 && $amount<=10000) ? true : false;
            // break;
            case 21:
                return array(300, 50000);
            // $res = ($amount>=300 && $amount<=50000) ? true : false;
            // break;
            case 22:
                $res = ($amount >= 10000 && $amount <= 50000) ? true : false;
                break;
            case 23:
                $res = ($amount >= 10000) ? true : false;
                break;
            case 24:
                $res = ($amount >= 300) ? true : false;
                break;
            case 25:
                $res = ($amount >= 100) ? true : false;
                break;
            case 26:
                $res = ($amount >= 1000 && $amount <= 50000) ? true : false;
                break;
            case 27:
                $res = ($amount >= 1000 && $amount <= 10000) ? true : false;
                break;
            case 28:
                $res = ($amount >= 2000) ? true : false;
                break;
            case 29:
                $res = ($amount >= 5000) ? true : false;
                break;
            case 30:
                $res = ($amount <= 1000) ? true : false;
                break;
            case 31:
                $res = ($amount <= 2000) ? true : false;
                break;
            case 32:
                $res = ($amount <= 5000) ? true : false;
                break;
            case 33:
                $res = ($amount <= 10000) ? true : false;
                break;
            case 34:
                $res = ($amount >= 100 && $amount <= 1000) ? true : false;
                break;
            case 35:
                $res = ($amount >= 99 && $amount <= 500) ? true : false;
                break;
            default:
                $res = true;
                break;
        }
        return $res;
    }

    /**  校检金额区间
     * @param $accountId
     * @param $amount
     * @return bool]
     * @author xi 2019/5/7 15:29
     * @Note
     */
    public function in_amount($accountId, $amount, $unitId)
    {

        $unitId = $unitId == 0 ? '-1' : $unitId;

        //hash_account_in_amount_pool
        ////获取该通道的区间值
        $in_amount = $this->redis->hGet('hash_account_in_amount_pool', $accountId);
        $in_amount = $in_amount ? $in_amount : 0;

        //获取失败-系统设置金额区间开关
        $setting = getVariable('setting', $unitId);
        $isAmount = isset($setting['isAmount']) ? $setting['isAmount'] : 0;
        if ($isAmount == 0) {
            return true;
        }

        $maountArray = model("MerchantsAccounts")->field('min_amount, max_amount, max_money')->where(['id' => $accountId])->find();
        if (!$maountArray) {
            return false;
        }

        // 改为通过 max_amount 和 min_amount 判定，不使用区间设定
        $res = $maountArray['min_amount'] < $amount && ($maountArray['max_amount'] == 0 || $maountArray['max_amount'] > $amount);
        log::write("in_amount : " . $amount . ", " . $maountArray['min_amount'] . ", " . $maountArray['max_amount'], "debug");

        // 判定当日限额
        $maxMoney = $maountArray['max_money'];
        if ($res && $maxMoney > 0) {
            $todaySum = model('PayOrders')
                ->whereTime('create_time','between',deal_time(0))
                ->where(['status'=>'4', 'merchant_account_id'=>$accountId])
                ->field('sum(money) as total_money,count(id) as total_count')
                ->find();
            $res = $todaySum['total_money'] > $maxMoney;
        }
        return $res;

        if ($in_amount == 0) {
            return true;
        }

//        switch ($in_amount) {
//            case 1:
//                $res = ($amount >= 0.01 && $amount <= 200) ? true : false;
//                break;
//            case 2:
//                $res = ($amount >= 200 && $amount <= 500) ? true : false;
//                break;
//            case 3:
//                $res = ($amount >= 500 && $amount <= 1000) ? true : false;
//                break;
//            case 4:
//                $res = ($amount >= 1000 && $amount <= 2000) ? true : false;
//                break;
//            case 5:
//                $res = ($amount >= 2000 && $amount <= 5000) ? true : false;
//                break;
//            case 6:
//                $res = ($amount >= 5000) ? true : false;
//                break;
//            case 7:
//                $res = ($amount >= 10 && $amount <= 100) ? true : false;
//                break;
//            case 8:
//                $res = ($amount >= 10 && $amount <= 10000) ? true : false;
//                break;
//            case 9:
//                $res = ($amount >= 1 && $amount <= 20000) ? true : false;
//                break;
//            case 10:
//                $res = ($amount >= 100 && $amount <= 5000) ? true : false;
//                break;
//            case 11:
//                $res = ($amount >= 50 && $amount <= 99) ? true : false;
//                break;
//            case 12:
//                $res = ($amount >= 500 && $amount <= 5000) ? true : false;
//                break;
//            case 14:
//                $res = ($amount >= 300 && $amount <= 5000) ? true : false;
//                break;
//            case 15:
//                $res = ($amount >= 400 && $amount <= 5000) ? true : false;
//                break;
//            case 13:
//                $res = ($amount >= 500) ? true : false;
//                break;
//            case 16:
//                $res = ($amount >= 50 && $amount <= 500) ? true : false;
//                break;
//            case 17:
//                $res = ($amount >= 501 && $amount <= 9999) ? true : false;
//                break;
//            case 18:
//                $res = ($amount >= 15001 && $amount <= 30000) ? true : false;
//                break;
//            case 19:
//                $res = ($amount >= 10000 && $amount <= 30000) ? true : false;
//                break;
//            case 20:
//                $res = ($amount >= 300 && $amount <= 10000) ? true : false;
//                break;
//            case 21:
//                $res = ($amount >= 300 && $amount <= 50000) ? true : false;
//                break;
//            case 22:
//                $res = ($amount >= 10000 && $amount <= 50000) ? true : false;
//                break;
//            case 23:
//                $res = ($amount >= 10000) ? true : false;
//                break;
//            case 24:
//                $res = ($amount >= 300) ? true : false;
//                break;
//            case 25:
//                $res = ($amount >= 100) ? true : false;
//                break;
//            case 26:
//                $res = ($amount >= 1000 && $amount <= 50000) ? true : false;
//                break;
//            case 27:
//                $res = ($amount >= 1000 && $amount <= 10000) ? true : false;
//                break;
//            case 28:
//                $res = ($amount >= 2000) ? true : false;
//                break;
//            case 29:
//                $res = ($amount >= 5000) ? true : false;
//                break;
//            case 30:
//                $res = ($amount <= 1000) ? true : false;
//                break;
//            case 31:
//                $res = ($amount <= 2000) ? true : false;
//                break;
//            case 32:
//                $res = ($amount <= 5000) ? true : false;
//                break;
//            case 33:
//                $res = ($amount <= 10000) ? true : false;
//                break;
//            case 34:
//                $res = ($amount >= 100 && $amount <= 1000) ? true : false;
//                break;
//            case 35:
//                $res = ($amount >= 99 && $amount <= 500) ? true : false;
//                break;
//            default:
//                $res = true;
//                break;
//        }
        return $res;
    }


    /** 微信固码-三方固码 轮训通道版本
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @return bool|mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/6/13 16:21
     * @Note
     */
    public function solidCodeNotFloat($unitId, $userInfo, $amount, $channelId)
    {

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($channelId);
        if (!$channelSwitch) {
            return false;
        }

        $setting = getVariable('setting', $userInfo['unit_id']);
        $deadline_time = isset($setting['code_expiration']) ? $setting['code_expiration'] : 600;

        //查找是否存在指定码商
        $designation = $this->redis->lLen('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id']);

        if ($userInfo['agent_id'] > 0) {

            //获取可用的通道
            $accountId = $this->getMerchantAccountCode($unitId, $amount, $userInfo, $userInfo['agent_id'], $channelId, $deadline_time);

        } elseif ($designation > 0) {
            //获取所有的指定码商
            $merchantsList = $this->redis->lRange('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id'], 0, -1);

            foreach ($merchantsList as $mk => $mv) {
                //获取可用的通道
                $accountId = $this->getMerchantAccountCode($unitId, $amount, $userInfo, $mv, $channelId, $deadline_time);
            }

        } else {
            //获取所有系统可用的码商
            $merchantsList = $this->redis->lRange('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, 0, -1);

            foreach ($merchantsList as $mk => $mv) {
                //获取可用的通道
                $accountId = $this->getMerchantAccountCode($unitId, $amount, $userInfo, $mv, $channelId, $deadline_time);
            }
        }
        return $accountId;
    }

    /** 获取该码商下的所有可用通道
     * @param $unitId
     * @param $amount
     * @param $userInfo
     * @param $channelId
     * @param $deadline_time
     * @return bool|mixed
     * @author xi 2019/6/13 16:13
     * @Note
     */
    private function getMerchantAccountCode($unitId, $amount, $userInfo, $merchnatId, $channelId, $deadline_time)
    {

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchnatId);

        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            return false;
        }

        //获取该码商的所有可用通道
        $accountList = $this->redis->lRange('u' . $unitId . '_' . 'list_account_pool_' . $merchnatId . '_' . $channelId, 0, -1);

        foreach ($accountList as $k => $v) {
            //获取可用通道
            $accountId = $this->canUseCode($unitId, $merchnatId, $userInfo, $amount, $channelId, $v, $deadline_time, $accountList);
            if ($accountId) {
                return $accountId;
            }
        }
        return false;
    }

    /** 获取该通道下的可用固码
     * @param $merchantId
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $accountId
     * @param $deadline_time
     * @return bool|mixed
     * @author xi 2019/6/13 16:06
     * @Note
     */
    private function canUseCode($unitId, $merchantId, $userInfo, $amount, $channelId, $accountId, $deadline_time, $accountList)
    {
        //----检查 有效时间之后的一分钟内，是否有，用户，金额，收款账号，一样的订单-----start
        /*
        $orderId = model('PayOrders')
            ->where([ 'money' => $amount ,'merchant_id'=>$merchantId,'channel_id'=>$channelId,'merchant_account_id'=>$accountId])
            ->where([ 'create_time' => ['between', [time()-$deadline_time-60,time()+5] ] ])
            ->value('id');
        */

        //判断金额区间
        if ($this->in_amount($accountId, $amount, $unitId) === false) {
            return false;
        }

        //拼接key
        $redisKey = md5($accountId . "_" . $amount);
        $this->redis->select(0);
        $is_can = $this->redis->exists($redisKey);
        $this->redis->select(1);

        if (!$is_can) {   //不存在key，可用金额

            //支付宝跑分固码，无固定金额二维码
            if ($channelId == 16) {

                return $accountId;

            } else {//存在固定金额二维码

                //查找该通道下的固码
                $accountId = model('MerchantsAccountsSolidCode')->where(['account_id' => $accountId, 'money' => $amount])->whereNotNull('qrcode')->value('account_id');

            }

            if ($accountId) {

                //将该码商移到码商池尾部
                $this->pxListEnd('u' . $unitId . '_' . 'list_merchant_pool_' . $channelId, $merchantId);
                //将该通道移到该通道池list尾部
                $this->pxListEnd('u' . $unitId . '_' . 'list_account_pool_' . $merchantId . '_' . $channelId, $accountId);

                return $accountId;
            }
        }
        return false;
    }

    /** 判断该通道是否在轮训间隔时间内，是返回false
     * @param $accountId
     * @return bool
     * @author xi 2019/7/8 17:42
     * @Note
     */
    private function isAccountRestTime($accountId)
    {
        $this->redis->select(0);
        //判断key是否存在
        $isExists = $this->redis->exists('rest_time_' . $accountId);
        $this->redis->select(1);
        if ($isExists) return false;
        return true;
    }

    /** 生成间隔时间判断值-》》key
     * @param $accountId
     * @author xi 2019/7/8 17:48
     * @Note
     */
    private function restTimeKey($accountId)
    {
        if ($accountId === false) return;
        //获取该账号的间隔时间
        $resTime = $this->redis->hGet('hash_account_rest_time_pool', $accountId);
        //生成间隔时间判断值-》》key
        if (isset($resTime) && $resTime > 0) {
            $this->redis->select(0);
            $this->redis->set('rest_time_' . $accountId, 'y', (int)$resTime);
            $this->redis->select(1);
        }
    }

    /** 银行卡转银行卡-获取可用通道
     * @param $bankDesc
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $training
     * @return array|bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/7/16 14:13
     * @Note
     */
    public function getQueueAccount42($bankDesc, $unitId, $userInfo, $amount, $training)
    {
        $training = empty($training) ? 1 : $training;
        $channelId = 42;
        $channelType = 'bank';

        //判断通道状态
        $channelSwitch = $this->isChannelSwitch($channelId);
        if (!$channelSwitch) {
            return false;
        }

        //判断最大最小金额
        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $minMoney = $this->redis->hGet('hash_common_channel_pool', 'min_' . $channelId);
        $maxMoney = $this->redis->hGet('hash_common_channel_pool', 'max_' . $channelId);
        //如果hash没有值，则执行插入
        if (!$minMoney || !$maxMoney) {
            $this->channelPoolOn('0', '');
        }
        //p($tmoney);
        if (($amount > $maxMoney) || $amount < $minMoney) {
            return false;
        }

        //查找是否存在指定码商
        $designation = $this->redis->lLen('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id']);

        if ($userInfo['agent_id'] > 0) {
            //判断是否存在父码商（该商户是否是子商户）
            //p('is_agent:'.$userInfo['agent_id']);
            $accountStr = $this->getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training);
            //echo '|||';p($accountId);

        } elseif ($designation > 0) {

            //存在指定码商
            $accountStr = $this->getDesignationAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training);

        } else {
            $accountStr = $this->getAccountId42($bankDesc, $unitId, $channelId, $amount);
        }

        if ($accountStr !== false) {

            // 0=>solid_code_id  1=>account_id 2=>merchant_id  分割字符串转为数组
            $accountChannelArr = explode('|', $accountStr);
            $data['merchant_id'] = $accountChannelArr[2];

            if ($training == 2) {
                //将该通道移到码商通道池尾部
                $this->pxListEnd('u' . $unitId . '_list_channel_pool_' . $channelType . '_' . $data['merchant_id'], $accountChannelArr[1] . '|' . $data['merchant_id'] . '|' . $channelId);
                //将该通道移到公告通道池尾部
                $this->pxListEnd('u' . $unitId . '_list_common_channel_pool_' . $channelType, $accountChannelArr[1] . '|' . $data['merchant_id'] . '|' . $channelId);
            } else {
                //将该码商移到码商池尾部
                $this->pxListEnd('u' . $unitId . '_list_merchant_pool_' . $channelId, $data['merchant_id']);
                //将该通道移到码商通道池尾部
                $this->pxListEnd('u' . $unitId . '_list_account_pool_' . $data['merchant_id'] . '_' . $channelId, $accountChannelArr[1]);
            }

            //将该固码移到列表最后
            $this->pxListEnd('u' . $unitId . '_list_bank_' . $bankDesc . '_' . $data['merchant_id'], $accountStr);
            $this->pxListEnd('u' . $unitId . '_list_bank_' . $bankDesc, $accountStr);

            //生成间隔时间key
            $this->restTimeKey($accountChannelArr[1]);

            $adminUnitId = ($unitId == 0) ? '-1' : $unitId;
            //获取通道信息
            $data['account_id'] = model('MerchantsAccounts')->where(['id' => $accountChannelArr[1], 'unit_id' => $adminUnitId])->value('id');

            //获取qecode
            $data['qrcode'] = model('MerchantsAccountsSolidCode')->where(['account_id' => $accountChannelArr[1], 'bank_desc' => $bankDesc, 'switch' => 1])->whereNotNull('qrcode')->value('qrcode');

            if ($data['account_id'] && $data['qrcode']) {
                //修改订单信息
                return ['code' => 1, 'data' => $data, 'msg' => '获取通道成功'];
            }
        }

        return false;
    }

    /** 支付宝转银行卡-父码商通道
     * @param $bankDesc
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $channelType
     * @param $training
     * @param int $count
     * @param array $xpool
     * @return bool|string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/7/15 21:42
     * @Note
     */
    private function getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count = 0, $xpool = [])
    {
        $agentId = $userInfo['agent_id'];
        $account = '';

        //（直接在父码商通道池中获取）
        $accountCount = $this->redis->lLen('u' . $unitId . '_' . 'list_bank_' . $bankDesc . '_' . $agentId);
        //找不到通道
        if ($accountCount <= 0) {
            return false;
        }

        //回调次数不能超过list长度
        if ($count >= $accountCount) {
            return false;
        }

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $agentId);

        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            return false;
        }

        // 根据 index  获取list 信息  格式  ：account|channle
        $accountChannel = $this->redis->lIndex('u' . $unitId . '_' . 'list_bank_' . $bankDesc . '_' . $agentId, $count);

        if (in_array($accountChannel, $xpool)) {
            //继续回调获取
            $accountChannel = $this->getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountChannel;
        }
        $xpool[] = $accountChannel;

        //分割成数组 0=>solid_code_id  1=>account_id 2=>merchant_id
        $accountChannelArr = explode('|', $accountChannel);

        $accountId = $accountChannelArr[1];

        //判断轮训间隔时间
        if ($this->isAccountRestTime($accountId) === false) {
            //继续回调获取
            $accountChannel = $this->getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountChannel;
        }

        //判断金额区间
        if ($this->in_amount($accountId, $amount, $unitId) === false) {
            //继续回调获取
            $accountChannel = $this->getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountChannel;
        }

        //金额是否可用
        if ($this->is_money($accountId, $bankDesc, $amount) === false) {
            //继续回调获取
            $accountChannel = $this->getParentAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountChannel;
        }

        $this->restTimeKey($accountId);
        return $accountChannel;
    }

    /** 从指定关系码商池里面获取码商通道
     * @param $bankDesc
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $channelId
     * @param $channelType
     * @param $training
     * @param int $count
     * @param array $xpool
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @author xi 2019/7/16 14:04
     * @Note
     */
    private function getDesignationAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count = 0, $xpool = [])
    {
        $designation = $this->redis->lLen('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id']);

        //回调次数不能超过关系池长度
        if ($count >= $designation) {
            return false;
        }
        //根据index 获取list值 获取一个指定码商ID
        $merchantId = $this->redis->lIndex('u' . $unitId . '_' . 'list_designation_pool_' . $userInfo['id'], $count);

        //存在已回调数组，直接回调
        if (in_array($merchantId, $xpool)) {
            $accountStr = $this->getDesignationAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountStr;
        }

        $xpool[] = $merchantId;

        //对比码商余额，找不到余额 or 余额不足则 回调方法
        $tmoney = $this->redis->hGet('u' . $unitId . '_' . 'hash_merchant_balance_pool', $merchantId);

        if (($tmoney == 'nil') || $tmoney <= 0 || (floatval($tmoney) < floatval($amount))) {
            $accountStr = $this->getDesignationAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountStr;
        }

        $accountStr = $this->getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $amount);
        if (!$accountStr) {
            $accountStr = $this->getDesignationAccount42($bankDesc, $unitId, $userInfo, $amount, $channelId, $channelType, $training, $count + 1, $xpool);
            return $accountStr;
        }

        return $accountStr;
    }

    /** 银行卡转银行卡-获取指定码商的可用固码
     * @param $bankDesc
     * @param $unitId
     * @param $merchantId
     * @param $channelType
     * @param $amount
     * @param int $count
     * @param array $xpool
     * @return bool
     * @author xi 2019/7/16 14:09
     * @Note
     */
    private function getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $amount, $count = 0, $xpool = [])
    {
        $accountCount = $this->redis->lLen('u' . $unitId . '_list_bank_' . $bankDesc . '_' . $merchantId);

        //回调次数不能超过list长度
        if ($count >= $accountCount) {
            return false;
        }

        //根据index 获取list值
        $accountChannel = $this->redis->lIndex('u' . $unitId . '_list_bank_' . $bankDesc . '_' . $merchantId, $count);

        //记录已轮询的通道的id
        if (in_array($accountChannel, $xpool)) {
            //继续回调获取
            $accountChannel = $this->getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $count + 1, $xpool);
            return $accountChannel;
        }
        $xpool[] = $accountChannel;

        //分割成数组0=>solid_code_id  1=>account_id 2=>merchant_id
        $accountChannelArr = explode('|', $accountChannel);

        $account = $accountChannelArr[1];


        //判断金额区间
        if ($this->in_amount($account, $amount, $unitId) === false) {
            //继续回调获取
            $accountChannel = $this->getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $accountChannel;
        }

        //判断轮训间隔时间
        if ($this->isAccountRestTime($account) === false) {
            //继续回调获取
            $accountChannel = $this->getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $accountChannel;
        }
        //金额是否可用
        if ($this->is_money($account, $bankDesc, $amount) === false) {
            //继续回调获取
            $accountChannel = $this->getTypeMerchantAccountId42($bankDesc, $unitId, $merchantId, $channelType, $amount, $count + 1, $xpool);
            return $accountChannel;
        }

        $this->restTimeKey($account);

        return $accountChannel;
    }

    /** 公共轮训池中获取通道
     * @param $bankDesc
     * @param $unitId
     * @param $channelId
     * @param $amount
     * @param int $count
     * @param array $xpool
     * @return bool
     * @author xi 2019/7/16 14:21
     * @Note
     */
    private function getAccountId42($bankDesc, $unitId, $channelId, $amount, $count = 0, $xpool = [])
    {

        if ($count >= $this->redis->lLen('u' . $unitId . '_list_bank_' . $bankDesc)) {
            return false;
        }

        //根据index 获取list值
        $accountChannel = $this->redis->lIndex('u' . $unitId . '_list_bank_' . $bankDesc, $count);

        //记录已轮询的通道的id
        if (in_array($accountChannel, $xpool)) {
            //继续回调获取
            $accountChannel = $this->getAccountId42($bankDesc, $unitId, $channelId, $amount, $count + 1, $xpool);
            return $accountChannel;
        }
        $xpool[] = $accountChannel;

        //分割成数组0=>solid_code_id  1=>account_id 2=>merchant_id
        $accountChannelArr = explode('|', $accountChannel);

        $account = $accountChannelArr[1];


        //判断金额区间
        if ($this->in_amount($account, $amount, $unitId) === false) {
            //继续回调获取
            $accountChannel = $this->getAccountId42($bankDesc, $unitId, $channelId, $amount, $count + 1, $xpool);
            return $accountChannel;
        }

        //判断轮训间隔时间
        if ($this->isAccountRestTime($account) === false) {
            //继续回调获取
            $accountChannel = $this->getAccountId42($bankDesc, $unitId, $channelId, $amount, $count + 1, $xpool);
            return $accountChannel;
        }
        //金额是否可用
        if ($this->is_money($account, $bankDesc, $amount) === false) {
            //继续回调获取
            $accountChannel = $this->getAccountId42($bankDesc, $unitId, $channelId, $amount, $count + 1, $xpool);
            return $accountChannel;
        }

        $this->restTimeKey($account);
        return $accountChannel;

    }

    /** 银行卡转银行卡，检测金额是否可用
     * @param $accountId
     * @param $bankDesc
     * @param $money
     * @return bool
     * @author xi 2019/7/16 18:08
     * @Note
     */
    private function is_money($accountId, $bankDesc, $money)
    {
        $this->redis->select(0);
        $str = md5($accountId . $bankDesc . $money);
        //判断key是否存在
        $isExists = $this->redis->exists($str);
        $this->redis->select(1);
        if ($isExists) return false;
        //插入金额记录
        $this->redis->select(0);
        //生成间隔时间判断值-》》key
        $this->redis->set($str, 'y', 720);
        $this->redis->select(1);
        return true;
    }


    /** 根据unitId清除所有的key
     * @param $unitId
     */
    public function flushdb($unitId)
    {
        $keys = $this->redis->keys('u' . $unitId . '_');
        foreach ($keys as $v) {
            $this->redis->del($v);
        }
    }


    /**增加回调订单id
     * @param $orderId
     * @author xi 2019/9/10 11:54
     * @Note
     */
    public function makeUpOrderCallbackAdd($orderId)
    {
        $this->addList('list_make_up_order_callback', $orderId);
    }

    /** 删除回调订单id
     * @param $orderId
     * @author xi 2019/9/10 11:54
     * @Note
     */
    public function makeUpOrderCallbackReduce($orderId)
    {
        $this->redis->lRem('list_make_up_order_callback', 0, $orderId);
    }


    /** api 提现间隔时间key
     * @param $userId
     * @return bool
     * @author xi 2019/9/18 11:46
     * @Note
     */
    public function withdrawalTimeKey($userId)
    {
        $this->redis->select(0);
        $str = 'withdrawalTimeKey_' . $userId;
        //判断key是否存在
        $isExists = $this->redis->exists($str);

        if ($isExists) {
            $this->redis->select(1);
            return false;
        }
        //插入记录
        $this->redis->select(0);
        //生成间隔时间判断值-》》key
        $this->redis->set($str, 1, 60);
        $this->redis->select(1);
        return true;
    }

    /** 插入提现抢单的数据
     * @param $id
     * @param $money
     * @param $amount 总金额
     * @return bool
     * @author xi 2019/9/19 17:26
     * @Note
     */
    public function withdrawalIdPoolInsert($id, $money, $amount)
    {
        $value = (float)$amount . '|' . (float)$money;
        //插入订单额度信息
        $res = $this->redis->hSet('hash_withdrawal_split_order_pool', (int)$id, $value);
        if ($res) {
            return true;
        }
        return false;
    }

    /** 删除提现抢单的数据
     * @param $id
     * @param $money
     * @return bool
     * @author xi 2019/9/19 17:26
     * @Note
     */
    public function withdrawalIdPoolDel($id, $money)
    {
        //插入订单额度信息
        $res = $this->redis->hdel('hash_withdrawal_split_order_pool', (int)$id);
        if ($res) {
            return true;
        }
        return false;
    }

    /** 增加额度
     * @param $id
     * @param $money
     * @param $amount 总金额
     * @return bool|float
     * @author xi 2019/9/19 17:26
     * @Note
     */
    public function withdrawalIdPoolAdd($id, $money, $amount)
    {
        $newValue = [];

        //获取值
        $value = $this->redis->hGet('hash_withdrawal_split_order_pool', $id);
        if ($value != 'nil' && $value) {
            $value = explode('|', $value);

            if ((float)$value[1] <= 0) {
                //额度用完，删除记录
                $this->withdrawalIdPoolDel($id, $money);
                return false;
            }

            //更新
            $newValue[0] = $value[0];
            $newValue[1] = $newMoney = (float)$value[1] + (float)$money;
            if ((float)$newValue[0] < (float)$newValue[1]) {
                return false;
            }

        } else {
            $this->withdrawalIdPoolInsert($id, $money, $amount);
            return true;
        }

        $newValue = $newValue[0] . '|' . $newValue[1];

        //插入订单额度信息
        $this->redis->hSet('hash_withdrawal_split_order_pool', (int)$id, $newValue);

        return ['code' => 1, 'data' => $newMoney];

    }

    /** 减少额度
     * @param $id
     * @param $money
     * @return bool|float
     * @author xi 2019/9/19 17:26
     * @Note
     */
    public function withdrawalIdPoolReduce($id, $money)
    {
        $newValue = [];

        //获取值
        $value = $this->redis->hGet('hash_withdrawal_split_order_pool', $id);

        if ($value != 'nil' && $value) {
            $value = explode('|', $value);

            if ((float)$value[1] <= 0) {
                //额度用完，删除记录
                $this->withdrawalIdPoolDel($id, $money);
                return false;
            }
            //大于剩余额度
            if ((float)$value[1] < (float)$money) {
                return false;
            }

            //更新
            $newValue[0] = $value[0];
            $newValue[1] = $newMoney = (float)$value[1] - (float)$money;
            if ($newValue[1] == 0) {
                //额度用完，删除记录
                $this->withdrawalIdPoolDel($id, $money);
                return ['code' => 1, 'data' => 0];
            }


        } else {
            return false;
        }

        $newValue = $newValue[0] . '|' . $newValue[1];

        //插入订单额度信息
        $this->redis->hSet('hash_withdrawal_split_order_pool', (int)$id, $newValue);

        return ['code' => 1, 'data' => $newMoney];


    }

    /** 盘都是否存在刷新的key
     * @return bool
     * @author xi 2019/9/26 14:14
     * @Note
     */
    public function noDealOrderKey()
    {
        $str = 'noDealOrderKey';
        $this->redis->select(0);
        //判断key是否存在
        $isExists = $this->redis->exists($str);
        if ($isExists) {
            return true;
        } else {
            $this->redis->set($str, time(), 60);
            return false;
        }
    }


}
