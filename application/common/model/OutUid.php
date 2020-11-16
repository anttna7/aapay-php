<?php
/**
 * @User LvGang  2019/1/14 0014 11:54
 * @Note 系统变量
 */

namespace app\common\model;

class OutUid extends BaseModel
{

    /** 获取单条信息
     * @author xi 2019/10/16 10:19
     * @Note
     * @param $userId
     * @param $outUid
     * @return array|false|\PDOStatement|string|\think\Model
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
   public function getInfo($userId,$outUid){
       $info = $this->where(['user_id'=>$userId,'out_uid'=>$outUid])->find();
       if(!$info || empty($info)){
            //插入新的数据
           $data = [
               'user_id' => $userId,
               'out_uid'=>$outUid,
               'update_time' => time(),
               'count' => 0,
               'count_flase'=>0,
           ];
           $id = $this->insertGetId($data);
           if($id){
               $data['id'] = $id;
           }
           $info = $data;
       }
       return $info;
   }

    /** 判断是否能生成订单
     * @author xi 2019/10/16 10:35
     * @Note
     * @param $userId
     * @param $outUid
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
   public function isSetOrder($userId,$outUid,$money){
        $info = $this->getInfo($userId,$outUid);

        //连续未支付不超过 5 笔，否则600秒之后才可以在发起订单
        if($info['count_flase'] >=5  &&  ( (time() - (int)$info['update_time']) < 600) ){
            return ['code'=>0,'msg'=>'您获取的订单未支付过多 请600秒后在次获取...'];
        }

        //必须不足3000的订单成功了3单，才可以发起3000以上金额的订单
        if((float)$money > 3000 && $info['count']<3){
            return ['code'=>0,'msg'=>'您还不能生成大于 3000 的订单'];
        }

        $this->where(['user_id'=>$userId,'out_uid'=>$outUid])->inc('count_flase')->update();
        return ['code'=>1,'msg'=>'success'];
   }

    /** 修改成功次数，清零连续未支付
     * @author xi 2019/10/16 10:49
     * @Note
     * @param $userId
     * @param $outUid
     * @param $money
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
   public function successInfo($userId,$outUid,$money){
       $info = $this->getInfo($userId,$outUid);

       $where = ['user_id'=>$userId,'out_uid'=>$outUid];


       if((float)$money <= 3000 && (int)$info['count']<3){
           //订单成功
           $this->where($where)->inc('count')->update(['count_flase'=>0,'update_time'=>time()],$where);
           return true;
       }

       //订单成功
       $this->update(['count_flase'=>0,'update_time'=>time()],$where);
       return true;

   }


}
