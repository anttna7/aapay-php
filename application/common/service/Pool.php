<?php
/**
 * @Author Quincy  2019/1/19 上午10:32
 * @Note redis缓存数据池
 */

namespace app\common\service;
use think\Model;

class Pool extends Model
{
    public $redis;

    protected function initialize()
    {
        $redis = RedisService::getInstance();
        if(RedisService::$status !== true){
            return ['code'=>0,'msg'=>RedisService::$status];
        }
        $this->redis = $redis;
    }

    //一：收款账户的信息(hash)
    public function addAccountPool($key,$value)
    {
        $isMember = $this->redis->hExists('allAccount', $key);
        if(!$isMember){
            $this->redis->hSet('allAccount',$key,$value);
        }
        return ['code'=>1,'msg'=>'success'];
    }
    public function delAccountPool($key)
    {
        $isMember = $this->redis->hExists('allAccount', $key);
        if($isMember){
            $this->redis->hDel('allAccount', $key);
        }
        return ['code'=>1,'msg'=>'success'];
    }


    public function addUsePool($value,$channelId)
    {
        $this->addByRandom($value,$channelId);
        $this->addByQueue($value,$channelId);
    }

    public function delUsePool($value,$channelId)
    {
        $this->delByRandom($value,$channelId);
        $this->delByQueue($value,$channelId);
    }


    //二：随机算法下的可用收款账户池的操作
    public function addByRandom($value,$channelId)
    {
        $name = 'useRandom'.$channelId;

        $isMember = $this->redis->sIsMember($name, $value);
        if(!$isMember){
            $this->redis->sAdd($name,$value);
        }
    }
    public function delByRandom($value,$channelId)
    {
        $name = 'useRandom'.$channelId;
        $isMember = $this->redis->sIsMember($name, $value);
        if($isMember){
            $this->redis->sRem($name,$value);
        }
    }


    //三：顺序算法下的可用收款账户池的操作
    public function addByQueue($value,$channelId)
    {
        $name = 'useQueue'.$channelId;
        $this->redis->rPush($name, $value);
    }
    public function delByQueue($value,$channelId)
    {
        $name = 'useQueue'.$channelId;
        $this->redis->lrem($name, $value);
    }

}