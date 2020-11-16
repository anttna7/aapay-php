<?php

namespace lib\mengpay;

class MengPay {

    static function getSign($data,$key){
        ksort($data);
        $md5str = "";
        foreach ($data as $k => $v) {
            $md5str = $md5str . $k . "=" . $v . "&";
        }
        //echo($md5str . "key=" . $Md5key);
        $sign = strtoupper(md5($md5str . "key=" . $key));
        return $sign;
    }

    static function getSignCallback($data,$key){
        //mchid + outorderno + amount + type + mode + notifyurl + attach + Key
        $signStr = $data['mchid'].$data['orderno'].$data['outorderno'].$data['amount'].$data['attach'].$key;
        return md5($signStr);
    }

    /**
     * 建立请求，以表单HTML形式构造（默认）
     * @param $para_temp 请求参数数组
     * @return 提交表单HTML文本
     */
    public function buildRequestForm($para_temp) {
        $sHtml = "<form id='mengsubmit' name='mengsubmit' action='http://www.ConvesPay.com/Pay_Openapi.html' method='POST'>";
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

}