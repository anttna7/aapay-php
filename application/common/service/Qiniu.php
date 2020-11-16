<?php
/**
 * @Author xi  2019/1/18 下午5:17
 * @Note   七牛云上传接口
 */

/**
 * 调用此接口必须引入七牛云sdk
 * 路径  /vendor/qiniu/sdk文件
 * config 配置
 *
    //七牛云配置
    'qiniuConfig'   => [
    'AccessKey' => 'p1pOgKi4qrFEa00hyMVkLNdLMMHikw', //AccessKey
    'SecretKey' => 'R-zCdD6Fc-cMT1ugtW5n3lvKB0UXe', //SecretKey
    'Backet'    => 'aapay',     // Backet（存蓄空间名称）
    'Host'      => 'http://pz5g1.bkt.clouddn.com', //七牛云存空间的访问域名
    ],
 */
namespace app\common\service;

use think\Model;
use Qiniu\Auth;
use Qiniu\Storage\UploadManager;

class Qiniu extends Model
{
    /**
     * @author xi 2019/10/10 18:49
     * @Note
     * @param $filePath
     * @param $model
     * @param $user
     * @return \think\response\Json
     * @throws \Exception
     */
    public function QiniuUpload($filePath,$model,$user){

        //获取系统配置
        $uploadTpye = config('qiniuConfig');
        if(!$uploadTpye){
            return ['code' => 0, 'msg' => '七牛云-系统配置错误'];
        }

        require_once APP_PATH . '/../vendor/qiniu/autoload.php'; //引入七牛配置

        $auth = new Auth($uploadTpye['AccessKey'], $uploadTpye['SecretKey']);

        // 构造上传的文件名称
        $key = $model.'_'.$user['id'].'_'.date('YmdHis',time());

        $policy = [
            'fsizeMin'      => 1024,
            'mimeLimit'     => 'image/*', //只允许上传图片
            'fsizeLimit'    => 1024 * 1024 * 2,
        ];


        $token = $auth->uploadToken($uploadTpye['Backet'],$key,3600,$policy);
        $uploadMgr = new UploadManager();


        //----------------------------------------upload demo2 ----------------------------------------
        // 上传文件到七牛

        list($ret, $err) = $uploadMgr->putFile($token, $key, $filePath);

        if ($err !== null) {
            //p($err);
           return ['code'=>0,'msg'=>'上传失败','data'=>$err];
        } else {
           // p($ret);
            $name = $uploadTpye['Host'].'/'.$ret['key'];
            return ['code'=>1,'msg'=>'上传成功','data'=>$name];
        }
    }



}
