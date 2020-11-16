<?php
/**
 * @author Mr.zhou
 * 码商帐户订单数据
 * Class ReceivingAccount
 * @package app\member\model
 */
namespace app\common\model;

use traits\model\SoftDelete;

class MerchantsAccountsSignData extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    /**  原生账号添加数据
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
                'unit_id' => $pdata['unit_id'],
                'in_amount'=> $pdata['in_amount'],
                'is_sign' => 1,
                'training_type'=>$pdata['training_type'],
                'rest_time'=>$pdata['rest_time']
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
            if( in_array( $pdata['channel_id'], [9] ) ){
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
            if($pdata['channel_id'] == 74 || $pdata['channel_id'] == 84){
                $signData = [
                    'key' => $pdata['key'],
                ];
            }
            if(in_array($pdata['channel_id'] ,[32,38,75])){
                $signData = [
                    'appid' => $pdata['appid'],
                    'privateKey' => $pdata['privateKey'],
                    'publicKey' => $pdata['publicKey'],
                ];
            }

            if(in_array($pdata['channel_id'] ,[21,24,39,40,43,44,45,46,48,49,52,59,60,63,64,67,68,69,70,71,72,76,77,79,80,81,83])){
                $signData = [
                    'appid' => $pdata['appid'],
                    'key' => $pdata['key'],
                ];
                if(in_array($pdata['channel_id'] ,[48,49])){
                    $signData['secret'] =  $pdata['secret'];
                }
                if(in_array($pdata['channel_id'] ,[52])){
                    $signData['jid'] =  $pdata['jid'];
                }
            }
            if(in_array($pdata['channel_id'] ,[53])){
                $signData['phone'] =  $pdata['phone'];
                $signData['sign'] =  $pdata['sign'];
            }
            if(in_array($pdata['channel_id'] ,[58])){
                $signData['shop_id'] =  $pdata['shop_id'];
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
            $merchantsAccountsBool = model('MerchantsAccounts')::destroy($id);

            if ( $merchantsAccountsBool < 1  ){
                $this->rollback();
                return false;
            }


            $bool = MerchantsAccountsSignData::destroy(['account_id'=>$id]);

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
            'in_amount'=>$data['in_amount'],
            'rest_time'=>$data['rest_time']
        ];

        if(in_array( $channelId , [ 9 ] )){
            if(!empty($data['appid'])) $updateSignData['appid'] = $data['appid'];
            if(!empty($data['rsa_private_key'])) $updateSignData['rsa_private_key'] = $data['rsa_private_key'];
            if(!empty($data['public_key'])) $updateSignData['public_key'] = $data['public_key'];
        }
        if(in_array( $channelId , [ 74,84 ] )){
            if(!empty($data['key'])) $updateSignData['key'] = $data['key'];
        }
        if($channelId == 14){
            if(!empty($data['pooul_username'])) $updateSignData['pooul_username'] = $data['pooul_username'];
            if(!empty($data['pooul_pwd'])) $updateSignData['pooul_pwd'] = $data['pooul_pwd'];
            if(!empty($data['pooul_merchant_id'])) $updateSignData['pooul_merchant_id'] = $data['pooul_merchant_id'];
            if(!empty($data['pooul_private_key'])) $updateSignData['pooul_private_key'] = $data['pooul_private_key'];
            if(!empty($data['pooul_public_key'])) $updateSignData['pooul_public_key'] = $data['pooul_public_key'];
        }

        if(in_array($channelId ,[32,38,75])){
            if(!empty($data['appid'])) $updateSignData['appid'] = $data['appid'];
            if(!empty($data['privateKey'])) $updateSignData['privateKey'] = $data['privateKey'];
            if(!empty($data['publicKey'])) $updateSignData['publicKey'] = $data['publicKey'];
        }

        if(in_array($channelId ,[21,24,39,40,43,44,45,46,48,49,52,59,60,63,64,67,68,69,70,71,72,76,77,79,80,81,83])){
            if(!empty($data['appid'])) $updateSignData['appid'] = $data['appid'];
            if(!empty($data['key'])) $updateSignData['key'] = $data['key'];
            if(in_array($channelId ,[48,49])){
                if(!empty($data['secret'])) $updateSignData['secret'] = $data['secret'];
            }
            if(in_array($channelId ,[52])){
                if(!empty($data['jid'])) $updateSignData['jid'] = $data['jid'];
            }
        }
        if(in_array($channelId ,[53])){
            if(!empty($data['phone'])) $updateSignData['phone'] = $data['phone'];
            if(!empty($data['sign'])) $updateSignData['sign'] = $data['sign'];
        }
        if(in_array($channelId ,[58])){
            if(!empty($data['shop_id'])) $updateSignData['shop_id'] = $data['shop_id'];
        }

        //开启事务
        $this->startTrans();
        try{

            // 删除码商的收款账号
            $merchantsAccountsBool = model('MerchantsAccounts')->update($updateData,['id'=>$data['id']]);

            if(!empty($updateSignData)){
                $bool = $this->update(['sign_data'=>json_encode($updateSignData)],['account_id'=>$data['id']]);
            }else{
                $bool = true;
            }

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
