<?php
/**
 * @author Mr.zhou
 * 码商帐户订单数据
 * Class ReceivingAccount
 * @package app\member\model
 */
namespace app\common\model;

use traits\model\SoftDelete;

class MerchantsAccountsSolidCode extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    /**  账号添加数据
     * @author xi 2019/3/26 16:58
     * @Note
     * @param $pdata
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function addChannelData($pdata){
        $this->startTrans();

        try{
            $data = [
                'name' => $pdata['name'],
                'receipt_name' => $pdata['receipt_name'],
                'max_money' => $pdata['max_money'],
                'channel_id' => $pdata['channel_id'],
                'merchant_id' => $pdata['merchant_id'],
                'is_sign' => 1,
                'training_type'=>$pdata['training_type']
            ];
            //插入通道信息
            $accountId = model('MerchantsAccounts')->insertGetId($data);

            if($accountId<1){
                $this->rollback();
                return false;
            }

            //组装通道信息参数
            $data = [];
            $signData = [];
            if($pdata['channel_id'] == 9){
                $signData = [
                    'appid' => $pdata['appid'],
                    'rsa_private_key' => $pdata['rsa_private_key'],
                    'public_key' => $pdata['public_key'],
                ];
            }
            if($pdata['channel_id'] == 14){
                $signData = [
                    'pooul_username' => $pdata['pooul_username'],
                    'pooul_pwd' => $pdata['pooul_pwd'],
                    'pooul_merchant_id' => $pdata['pooul_merchant_id'],
                    'pooul_private_key' => $pdata['pooul_private_key'],
                    'pooul_public_key' => $pdata['pooul_public_key'],
                ];
            }

            $data = [
                'channel_id' => $pdata['channel_id'],
                'merchant_id' => $pdata['merchant_id'],
                'account_id' => $accountId,
                'sign_data' => json_encode($signData),
            ];

            //插入数据
            $thisId = $this->insertGetId($data);
            if($thisId<1){
                $this->rollback();
                return false;
            }

            $this->commit();
            return true;
        } catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            return false;
        }
    }


    /**
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  删除码商收款账号
     * @param $id  收款账号id
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function delChannelData($id){
        //开启事务
        $this->startTrans();
        try{

            // 删除码商的收款账号
            $merchantsAccountsBool = model('MerchantsAccountsSolidCode')::destroy($id);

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
            p($e->getMessage());
        }
        return false;

    }


    /**  原生 修改账号信息
     * @author xi 2019/3/26 18:40
     * @Note
     * @param $data
     * @param $channelId
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function updateSign($data,$channelId){
        $updateSignData=[];
        $updateData = [
            'name'=>$data['name'],
            'max_money'=>$data['max_money'],
        ];

        if($channelId == 9){
            if(!empty($data['appid'])) $updateSignData['appid'] = $data['appid'];
            if(!empty($data['rsa_private_key'])) $updateSignData['rsa_private_key'] = $data['rsa_private_key'];
            if(!empty($data['public_key'])) $updateSignData['public_key'] = $data['public_key'];
        }
        if($channelId == 14){
            if(!empty($data['pooul_username'])) $updateSignData['pooul_username'] = $data['pooul_username'];
            if(!empty($data['pooul_pwd'])) $updateSignData['pooul_pwd'] = $data['pooul_pwd'];
            if(!empty($data['pooul_merchant_id'])) $updateSignData['pooul_merchant_id'] = $data['pooul_merchant_id'];
            if(!empty($data['pooul_private_key'])) $updateSignData['pooul_private_key'] = $data['pooul_private_key'];
            if(!empty($data['pooul_public_key'])) $updateSignData['pooul_public_key'] = $data['pooul_public_key'];
        }

        //开启事务
        $this->startTrans();
        try{

            // 删除码商的收款账号
            $merchantsAccountsBool = model('MerchantsAccounts')->update($updateData,['id'=>$data['id']]);


            $bool = $this->update(['sign_data'=>json_encode($updateSignData)],['account_id'=>$data['id']]);
            $this->commit();
            return $bool;

        }catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            p($e->getMessage());
        }
        return false;
    }

}