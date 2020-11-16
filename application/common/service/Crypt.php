<?php
/**
 * @Author zhou  2019/1/18 下午5:17
 * @Note   老牛云配置
 */

namespace app\common\service;

use app\common\controller\Base;

class Crypt extends Base
{
    private  $key = '1118e878e31e2658'; //密钥，16个字节
    private  $iv = 'd8222257f444403g'; //加密向量，16个字节

    /**
     * 加密字符串
     * @param string $strContent 待加密的字符串   内容
     * @return string 返回加密后的字符串，失败返回false
     */
    public function encrypt($strContent){
        $strEncrypted = openssl_encrypt($strContent, "AES-128-CBC", $this->key, OPENSSL_RAW_DATA, $this->iv);
        return base64_encode($strEncrypted);
    }

    /**
     * 解密字符串
     * @param string $strEncryptCode加密后的字符串
     * @return string 返回解密后的字符串，失败返回false
     */
    public function decrypt($strEncryptCode)
    {
        $strEncrypted = base64_decode($strEncryptCode);
        return openssl_decrypt($strEncrypted, "AES-128-CBC", $this->key, OPENSSL_RAW_DATA, $this->iv);
    }



}