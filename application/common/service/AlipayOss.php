<?php
/**
 * @Author zhou  2019/1/18 下午5:17
 * @Note   阿里云上传接口
 */

/**
 * 调用此接口必须引入 阿里云sdk
 * 路径  /vendor/AlipayOss/sdk文件
 * config 配置
 *
//阿里云OSS配置
'aliyun_oss' => [
'KeyId'      => '2222',  //您的Access Key ID
'KeySecret'  => '111',  //您的Access Key Secret
'Endpoint'   => 'oss-cn-hongkong.aliyuncs.com',  //oss endpoint
'Bucket'     => 'xxx'   //Bucket名称

],
 */
namespace app\common\service;

use think\Model;
use OSS\OssClient;
use OSS\Core\OssException;

class AlipayOss  extends Model
{

    /**
     * OSS图片上传
     *
     * @author zhou 2019/10/10 18:49
     * @Note
     * @param $filePath   array  文件数组
     * @param $model      string  登录用户
     * @param $user       array   用户信息数组
     * @return \think\response\Json
     * @throws \Exception
     */
    public function oss_uploadImage($filePath,$model,$user)
    {
        if (is_file(APP_PATH . '/../vendor/aliyunOss/autoload.php')) {
            require_once APP_PATH . '/../vendor/aliyunOss/autoload.php';
        }
        if (is_file(APP_PATH . '/../vendor/aliyunOss/autoload.php')) {
            require_once APP_PATH . '/../vendor/aliyunOss/autoload.php';
        }

        if ( is_array($filePath) ) {
            $name = $filePath['name'];
            $format = strrchr($name, '.');//截取文件后缀名如 (.jpg)
            /*判断图片格式*/
            $allow_type = ['.jpg', '.jpeg', '.gif', '.png','.JPG','.JPEG','.GIF','.PNG'];
            if (!in_array($format, $allow_type)) {
                return ['code'=>0,'msg'=>'文件格式不在允许范围内哦'];
            }
            // 尝试执行
            try {
                $config = config('aliyun_oss');
                //实例化对象 将配置传入
                $ossClient = new OssClient($config['KeyId'], $config['KeySecret'], $config['Endpoint']);
                //这里是有sha1加密 生成文件名 之后连接上后缀
                $fileName = 'uplaod/image/' .'_'.$user['id'].'_'. date("Ymd") . '/' . sha1(date('YmdHis', time()) . uniqid()) .'_'. $model. $format;
                //执行阿里云上传
                $result = $ossClient->uploadFile($config['Bucket'], $fileName, $filePath['tmp_name']);
                /*组合返回数据*/
                $arr = [
                    'oss_url' => $result['info']['url'],  //上传资源地址
                    'relative_path' => $fileName     //数据库保存名称(相对路径)
                ];
            } catch (OssException $e) {
                return $e->getMessage();
            }
            //将结果返回
            return ['code'=>1,'msg'=>'成功上传到oss','data'=>$arr['oss_url']];
        }
        return ['code'=>0,'msg'=>'文件不存在'];
    }
}