<?php

namespace lib\jys;

class Jys {
    private $taobaoKey = 'SignQswl20190809-xxpxxp';
    private $taobaoCKey = 'key=cfepay123456';

    static function getSign($secret, $data)
    {

        // 去空
        //$data = array_filter($data);

        //签名步骤一：按字典序排序参数
        ksort($data);
        $string_a = http_build_query($data);

        $string_a = urldecode($string_a);

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = hash('sha256',$string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }

    //HZHkerPay
    static function getSignMd552($secret, $data)
    {

        // 去空
        $data = array_filter($data);

        //签名步骤一：按字典序排序参数
        ksort($data);
        $string_a = http_build_query($data);

        $string_a = urldecode($string_a);

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }


    static function getSignMd576($secret, $data)
    {

        // 去空
        $data = array_filter($data);

        //签名步骤一：按字典序排序参数
        ksort($data);
        $string_a = http_build_query($data);

        $string_a = urldecode($string_a);

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . '&key='.$secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }


    static function getSignMd5($secret, $data)
    {

        $string_a = $data['channel'].$data['optional'].$data['title'].$data['total_fee'];

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }

    static function getSignMd5Callback($secret, $data)
    {

        $string_a = $data['order_no'].$data['optional'];

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }

    static function post($url,$params){
        $curl = curl_init();

        $query_string = is_array($params) ? http_build_query($params) : $params;

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $query_string,
            CURLOPT_HTTPHEADER => array(
                "Cache-Control: no-cache",
                "Content-Type: application/x-www-form-urlencoded",
                "Postman-Token: bdd827e1-bccd-4e90-bdb4-abc05d0a501b",
                "x-requested-with: XMLHttpRequest"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return "cURL Error #:" . $err;
        } else {
            return ['code'=>1,'data'=>$response];
        }
    }

    /**
     * 加密字符串
     * @param string $strContent 待加密的字符串   内容
     * @param $key 加密key
     * @param $iv 加密向量
     * @return string 返回加密后的字符串，失败返回false
     */
    public static function aesEncrypt($strContent,$key='xiangdingwlA2019',$iv='2019xiangdingwlA'){
        $strEncrypted = openssl_encrypt($strContent, "AES-128-CBC", $key, OPENSSL_RAW_DATA, $iv);
        return bin2hex($strEncrypted);
    }

    /**
     * 解密字符串
     * @param string $strEncryptCode加密后的字符串
     * @param $key 加密key
     * @param $iv 加密向量
     * @return string 返回解密后的字符串，失败返回false
     */
    public static function aesDecrypt($strEncryptCode,$key='xiangdingwlA2019',$iv='2019xiangdingwlA')
    {
        $strEncrypted = pack("H*",$strEncryptCode);
        return openssl_decrypt($strEncrypted, "AES-128-CBC", $key, OPENSSL_RAW_DATA, $iv);
    }

    public function buildRequestForm($url,$para_temp) {
        $sHtml = "<form id='mengsubmit' name='mengsubmit' action='".$url."' method='POST'>";
        foreach($para_temp as $key=>$val){
            if (false === $this->checkEmpty($val)) {
                $val = str_replace("'","&apos;",$val);
                $sHtml.= "<input type='hidden' name='".$key."' value='".$val."'/>";
            }
        }
        //submit按钮控件请不要含有name属性
        $sHtml = $sHtml."<input type='submit' value='ok' style='display:none;''></form>";
        $sHtml = $sHtml."<script>document.forms['mengsubmit'].submit();</script>";

        return $sHtml;
    }

    protected function checkEmpty($value) {
        if (!isset($value))
            return true;
        if ($value === null)
            return true;
        if (trim($value) === "")
            return true;
        return false;
    }


    /** 淘宝代付验签
     * @author xi 2019/8/24 16:18
     * @Note
     * @param $data
     * @return bool
     */
    public final function checkSign($data)
    {
        if (!isset($data['sign']) || empty($data['sign'])) {
            $this->error("sign非法传值");
        }
        $sign = $data['sign'];
        unset($data['sign']);
        ksort($data);
        serialize($data);
        $signCkeck = "";
        array_walk($data, function ($io, $item) use (&$signCkeck) {
            $signCkeck .= md5(base64_encode($io . $this->taobaoKey) . $item);
        });

        $signCkeck = md5($signCkeck . $this->taobaoKey . $signCkeck);

        if ($sign != $signCkeck) {
            $this->error("sign非法传值");
        }
        return true;
    }

    /**淘宝代付生成签名
     * @author xi 2019/8/24 16:19
     * @Note
     * @param $req
     * @return string
     */
    public function taobaoSign($data){
        ksort($data);
        serialize($data);
        $signCkeck = "";
        array_walk($data, function ($io, $item) use (&$signCkeck) {
            $signCkeck .= md5(base64_encode($io . $this->taobaoKey) . $item);
        });

        $signCkeck = md5($signCkeck . $this->taobaoKey . $signCkeck);
        return $signCkeck;
    }

    /**淘宝代付回调生成签名
     * @author xi 2019/8/24 16:19
     * @Note
     * @param $data
     * @return string
     */
    public function taobaoCallbackSign($data){
        unset($data['sign']);
        ksort($data);

        $md5str = "";
        foreach ($data as $key => $val) {
            $md5str = $md5str . $key . "=" . $val . "&";
        }
        $sign = strtoupper(md5($md5str . $this->taobaoCKey));
        return $sign;
    }

    static function getSign825($secret, $data,$type=1)
    {
        if($type==1){
            $string_a = $data['mchid'].$data['outorderno'].$data['amount'].$data['type'].$data['mode'].$data['notifyurl'].$data['attach'];
        }else{
            $string_a = $data['mchid'].$data['orderno'].$data['outorderno'].$data['amount'].$data['attach'];
        }

        //签名步骤二：在string后加入mch_key
        $string_sign_temp = $string_a . $secret;
        //echo $string_sign_temp;
        //签名步骤三：MD5加密
        $sign = md5($string_sign_temp);

        // 签名步骤四：所有字符转为小写
        $result = strtolower($sign);

        return $result;
    }

    /** ksYiBaoPay 签名算法
     * @author xi 2019/9/30 15:38
     * @Note
     * @param $secret
     * @param $data
     * @param $type
     * @return string
     */
    static function ksYiBaoPay($secret, $data,$type=1){
        //回调签名
        if($type == 2){
            $hmacstr = $data['shddh'] . $data['money'] . $secret . $data['shh'];
        }else{
            $hmacstr = $data['shddh'] . $data['amount'] . $secret . $data['shh'];
        }
        $sign = md5($hmacstr);

        // 签名步骤四：所有字符转为大写
        $result = strtoupper($sign);

        return $result;
    }


    static function callbackSign74($key,$param){
        unset($param['sign']);
        //开始生成签名
        //排序
        ksort($param);
        //参数值拼接
        $keys = implode('&', $param);
        //最终拼接签名串且md5
        $sign = md5("{$keys}&".implode('&', $param).$key."&{$keys}");
        return $sign;
    }


}
