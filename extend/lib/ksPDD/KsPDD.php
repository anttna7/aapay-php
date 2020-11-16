<?php

namespace lib\ksPDD;

class KsPDD {

    /**
     * 签名
     * @param array $params
     * @param string $secret
     * @return string
     */
    static function sign($params = [], $secret = '')
    {
        unset($params['sign']);
        ksort($params);
        $str = '';
        foreach ($params as $k => $v) {

            $str = $str . $k . $v;
        }
        $str = $secret . $str . $secret;
        return strtoupper(md5($str));
    }

    /**
     * 返回13位时间戳
     */
 static function getMillisecond() {

        list($t1, $t2) = explode(' ', microtime());

        return (float)sprintf('%.0f',(floatval($t1)+floatval($t2))*1000);

    }

    /** 快闪客户-淘宝代付第三方接口
     * @author xi 2019/9/11 15:30
     * @Note
     * @param $key_id
     * @param $array
     * @return bool|string
     */
    public static function getSign($key_id, $array){

        if (is_null($key_id)) {
            return false;
        }
        unset($array['sign']);
        ksort($array);
        $buff = '';
        foreach ($array as $k => $v) {
            $buff .= ($k != 'sign' && $v != '' && !is_array($v)) ? $k.'='.$v.'&' : '';
        }
        $content = trim($buff, '&') .'&key=' . $key_id;
        $string = md5($content);
        return strtoupper($string);
    }


    /** 快闪客户-淘宝代付第三方接口
     * @author xi 2019/9/11 15:30
     * @Note
     * @param $key_id
     * @param $array
     * @return bool|string
     */
    public static function getSignKsdaifu($key_id, $array){
        if (is_null($key_id)) {
            return false;
        }
        unset($array['sign']);
        ksort($array);
        $md5str = "";
        foreach ($array as $key => $val) {
            $md5str = $md5str . $key . "=" . $val . "&";
        }
        //echo($md5str . "key=" . $Md5key);
        $sign = strtoupper(md5($md5str . "key=" . $key_id));
        return $sign;

    }




    /**
     * 建立请求，以表单HTML形式构造（默认）
     * @param $para_temp 请求参数数组
     * @return 提交表单HTML文本
     */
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

    /**
     * 校验$value是否非空
     *  if not set ,return true;
     *    if is null , return true;
     **/
    protected function checkEmpty($value) {
        if (!isset($value))
            return true;
        if ($value === null)
            return true;
        if (trim($value) === "")
            return true;
        return false;
    }

    /** 快闪  百香果支付
     * @author xi 2019/10/9 15:48
     * @Note
     * @param $key
     * @param $data
     * @param int $type
     * @return string
     */
    static function ksPassionFruitSign($key, $data,$type=1){
        if($type == 2){
            //md5(shopAccountId + user_id + trade_no +KEY+money+type)
            $string = $data['shopAccountId'] . $data['user_id'] . $data['trade_no']  . $key . $data['money'] . $data['type'];
        }else{
            //MD5(shopAccountId&shopUserId&amountInString&shopNo&payChannel &KEY);
            $string = $data['shopAccountId'] . $data['shopUserId'] . $data['amountInString'] . $data['shopNo'] . $data['payChannel'] . $key;
        }
        $return = md5($string);
        return $return;
    }

}
