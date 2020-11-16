<?php
/**
 * @User mr.zhou  2019/1/16 0016 17:17
 * @Note    记录URL的次数
 */

namespace app\common\model;

class UrlRecords extends BaseModel
{
    // 查询是否设置了
    public function findUrl(){
        return 'http://btc.hocan.cn';
        $url = $this->where('order_no',8888)->value('white_url');
        if ( empty($url) ){
            return 'http://btc.hocan.cn';
        }
        return $url;
    }

    // 是否达到上限
    public function isBool(){

        if (!session('?admin')) {
            return ['code' => 0, 'msg' => '666!大马猴'];
        }

        // 获取数据库的授权配置
        $authorizationUrlData = getAuthorizationUrl();

        if ( $authorizationUrlData['code'] < 0 ){
            $url = url('gateway/pay/openAlipay');
        } else {
            $url = $authorizationUrlData['url'].'/pay/openAlipay';
        }

        $menber = $this->where('order_no',8888)->value('menber');

        if ( !empty($menber) ){
            $aaa = $this->where(['url'=>$url,'now_date'=>date('ymd',time()),'status'=>1])->count('id');

            if ( $aaa > $menber ){
                return ['code' => 1, 'msg' => '当前授权域名：'.$url.'.已经拦截达到了上限！！次数：'.$aaa.'---请检查改域名是否风控了！'];
            }
        }

        return ['code' => 0, 'msg' => '666!大马猴'];
    }
}