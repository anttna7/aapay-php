<?php
/**
 * @Author zhou  2019/1/18 下午5:17
 * @Note   老牛云配置
 */

namespace app\common\service;

use app\common\controller\Base;


class LaoNiuYun extends Base
{

    /** 支付宝网关下单
     * @author zhou 2019/6/3 15:09
     * @Note
     * @param $orderNo
     */
    public function alipayGatewayOrder($order_no,$amount,$type,$cookie,$setting=array()){
        header("Content-type:text/html;charset=UTF-8");

        // 下单的金额
        $money = $amount;
        // 银行卡类型
        $channelToken = $type;
        $url = 'https://shenghuo.alipay.com/transfer/deposit/depositPreprocessGw.htm?bizIdentity=pdeposit10001';

        // 第一步
        $headers = array();
        $result = $this->curlRequest($url, [], $headers, $cookie);
        // echo iconv('GB2312', 'UTF-8', $result);

        // 拿订单号 方法一
        $preg1 = "<input .*? value=[\'\"](.*?)[\'\"].*?/>";
        preg_match_all($preg1, $result, $res1);
        $orderId2 = $res1[1][0];

        // 拿订单号 方法二
        $preg = '/orderId=[\s\S]*?&/i';
        preg_match_all($preg, $result, $res);
        if (empty($res[0])) {
            return ['code' => 0, 'msg' => 'APP信息已失效！请检查'];
        }
        $str = $res[0][0];
        $str = str_replace('orderId=', '', $str);
        $orderId1 = str_replace('&', '', $str);

        if ( strlen($orderId2) > 36){
            $orderId = $orderId1;
        } else {
            $orderId = $orderId2;
        }

        // 第二步
        $url2 = 'https://cashiergtj.alipay.com:443/standard/deposit/depositCardForm.htm';
        $data = ['orderId' => $orderId, 'channelToken' => $channelToken];
        $result2 = $this->curlRequest($url2, $data, $headers, $cookie);
        // echo iconv('GB2312', 'UTF-8', $result);

        // 获取第三步的参数
        $preg2 = "<input .*? value=[\'\"](.*?)[\'\"].*?/>";
        preg_match_all($preg2, $result2, $res2);

        // 拼装
        $data3['_form_token'] = $res2[1][0];
        $data3['orderId'] = $orderId;
        $data3['securityId'] = $res2[1][2];
        $data3['depositType'] = 'newAmount';
//        $data3['depositType'] = $res2[1][3];
//        $data3['channelType'] = $res2[1][4];
        $data3['channelType'] = 'B2C_EBANK';

        $data3['depositAmount'] = $money;

        // 第三步
        $url3 = 'https://cashiergtj.alipay.com/standard/gateway/ebankDeposit.json';

        $result3 = $this->switchIp($url3,$cookie,$data3,$setting);

        // $result3 = $this->curlRequest($url3, $data3, $headers, $cookie);

        $sanDataObj =  json_decode(iconv('GB2312', 'UTF-8', $result3), true);

        if( empty($sanDataObj) || !isset($sanDataObj['url']) ){
            return ['code' => 0, 'msg' => '参数错误！'];
        }

        // 判断是否成功
        if(strpos($sanDataObj['url'],'error') !== false){
            // echo '包含';
            return ['code' => 0, 'msg' => 'IP过于频繁'];
        } else {
            $url4 = $sanDataObj['url'];
        }

        // 获取官方订单号
        $outBizNo = $this->getUrlKeyValue($url4);
        $no = $outBizNo['outBizNo'];

        model('PayOrders')->where(['order_no' => $order_no])->update(['pay_trade_no'=>$no]);

        // 第四步 get请求
        $html = $this->curlRequest($url4, [], $headers, $cookie,1);
        echo iconv('GB2312', 'UTF-8', $html);


    }

    /**
     * @brief 正则取 url 参数
     * @param $url
     * @return
     */
    protected function getUrlKeyValue($url)
    {
        $result = array();
        $mr     = preg_match_all('/(\?|&)(.+?)=([^&?]*)/i', $url, $matchs);
        if ($mr !== false) {
            for ($i = 0; $i < $mr; $i++) {
                $result[$matchs[2][$i]] = $matchs[3][$i];
            }
        }
        return $result;
    }

    /**
     * 切换ip
     */
    private function switchIp($url,$cookie = '',$data,$setting)
    {

        // 要访问的目标页面
        $targetUrl = $url;

        // 代理服务器
        $proxyServer = "http://http-dyn.abuyun.com:9020";

        // 隧道身份信息
        $proxyUser   = config('laoniuyun_auto.proxyUser');
        $proxyPass   = config('laoniuyun_auto.proxyPass');

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch,CURLOPT_COOKIESESSION,true);//让本地支持session和cookie

        // 设置cookie
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);

        curl_setopt($ch,CURLOPT_HEADER,0); // 不让curl打印头部
        curl_setopt($ch,CURLOPT_FOLLOWLOCATION,1); // curl支持页面跳转

        curl_setopt($ch, CURLOPT_URL, $targetUrl);

        curl_setopt($ch, CURLOPT_HTTPPROXYTUNNEL, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // 设置代理服务器
        curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_HTTP);
        curl_setopt($ch, CURLOPT_PROXY, $proxyServer);

        // 设置隧道验证信息
        curl_setopt($ch, CURLOPT_PROXYAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, "{$proxyUser}:{$proxyPass}");

        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 2.0.50727;)");

        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);

        curl_close($ch);

        return $result;
    }


    /**
     * curl请求
     * @author LvGang 2019/6/13 0013 12:16 AA支付 <858887906@qq.com>
     * @param $url              请求地址
     * @param array $data       传输数据
     * @param string $headers   header头
     * @param string $cookie    cookie
     * @return bool|string
     */
    private function curlRequest($url, $data = array(), $headers = '', $cookie = '',$type='POST')
    {

        //使用crul模拟
        $ch = curl_init();
        //禁用https
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        //允许请求以文件流的形式返回
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        if ( $type == 'POST' ){
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }

        // 设置http头
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);


        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_DNS_CACHE_TIMEOUT, 30);

        curl_setopt($ch,CURLOPT_COOKIESESSION,true);//让本地支持session和cookie

        // 设置cookie
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);

        curl_setopt($ch,CURLOPT_HEADER,0); // 不让curl打印头部
        curl_setopt($ch,CURLOPT_FOLLOWLOCATION,1); // curl支持页面跳转
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch); //执行发送
        curl_close($ch);

        return $result;
    }


}