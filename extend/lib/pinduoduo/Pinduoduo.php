<?php
/**
 * Created by PhpStorm.
 * User: jiehua
 * Date: 15/5/2
 * Time: 下午6:21
 */

namespace lib\pinduoduo;

class Pinduoduo {

    static function getSign($data,$key){
        //mchid + outorderno + amount + type + mode + notifyurl + attach + Key
        $signStr = $data['mchid'].$data['outorderno'].$data['amount'].$data['type'].$data['mode'].$data['notifyurl'].$data['attach'].$key;
        return md5($signStr);
    }

    static function getSignCallback($data,$key){
        //mchid + outorderno + amount + type + mode + notifyurl + attach + Key
        $signStr = $data['mchid'].$data['orderno'].$data['outorderno'].$data['amount'].$data['attach'].$key;
        return md5($signStr);
    }
}