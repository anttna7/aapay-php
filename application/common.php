<?php
// +----------------------------------------------------------------------
// | v2.0
// +----------------------------------------------------------------------
use think\Config;
use think\Session;
use think\Url;

// 应用公共文件
session_start();

error_reporting(E_ERROR | E_WARNING | E_PARSE);

/**
 * Url生成
 * @param string        $url 路由地址
 * @param string|array  $vars 变量
 * @param bool|string   $suffix 生成的URL后缀
 * @param bool|string   $domain 域名
 * @return string
 */
function url($url = '', $vars = '', $suffix = true, $domain = false)
{
    // Url::build下无法准确获取泛域名。
    // if (!$domain) {
    //     $domain = request()->domain();
    // }
    $retUrl = Url::build($url, $vars, $suffix, $domain);
    // 存在泛域名通配符
    if (strpos($retUrl, '*')) {
        // 请求的域名
        $host = request() -> host();
        $hostArray = explode('.', $host);
        $hostLevel = count($hostArray);
        // 返回的新域名
        $retHost = substr($retUrl, strpos($retUrl, '//') + 2);
        $retHost = substr($retHost, 0, strpos($retHost, '/'));
        $retHostArray = explode('.', $retHost);
        if (count($hostArray) > 3) {
            // 多级域名的格式是 *.l1.host.com 替换后变成了 *.l2.l1.host.com。正确的格式应该是 *.l2.host.com
            // 替换原先的二级域名
            if (count($retHostArray) > count($hostArray)) {
                $retUrl = str_replace($hostArray[1].'.'.$hostArray[2], $hostArray[2], $retUrl);
            }
        }
        $retUrl = str_replace('*', $hostArray[0], $retUrl);
    }
    return $retUrl;
}

function curl_post_form($url, array $params = array())
{
    $postData = http_build_query($params);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Opera/9.80 (Windows NT 6.2; Win64; x64) Presto/2.12.388 Version/12.15');
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // stop verifying certificate
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
    curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($curl);
    curl_close($curl);

    return $data;
}

function curl_post_raw($url, $rawData)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $rawData);
    curl_setopt(
        $ch, CURLOPT_HTTPHEADER,
        array(
            'Content-Type: text',
        )
    );
    $data = curl_exec($ch);
    curl_close($ch);

    return ($data);
}

/**
 * @param string $url get请求地址
 * @param int $httpCode 返回状态码
 *
 * @return mixed
 */
function curl_get($url, &$httpCode = 0)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //不做证书校验,部署在linux环境下请改为true
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    $file_contents = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $file_contents;
}


/**
 * 生成随机字符串
 *
 * @param $length
 *
 * @return null|string
 */
function get_rand_char($length)
{
    $str = null;
    $strPol = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz";
    $max = strlen($strPol) - 1;
    for ($i = 0;
         $i < $length;
         $i++) {
        $str .= $strPol[rand(0, $max)];
    }

    return $str;
}

/**
 * 生成唯一订单号
 */
function make_order_no()
{
    $yCode = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J');
    do {
        $orderSn =
            '19' . date(
                'd') . substr(time(), -5) . substr(microtime(), 2, 5) . sprintf(
                '%02d', rand(0, 99)) . $yCode[intval(date('Y')) - 2017] . strtoupper(dechex(date('m')));
        $bool = model('PayOrders')->where(['order_no' => $orderSn])->value('id');
    } while ($bool);
    return $orderSn;
}

/**
 * 生成唯一订单号
 */
function make_order_no_two()
{
    $yCode = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J');

    do {
        $orderSn =
            $yCode[intval(date('Y')) - 2017] . strtoupper(dechex(date('m'))) . substr(microtime(), 2, 5) . sprintf(
                '%02d', rand(0, 99));
        $bool = model('PayOrders')->where(['order_no' => $orderSn])->value('id');
    } while ($bool);

    return $orderSn;
}

/**
 * @param        $key          缓存key
 * @param string $act 操作类型
 * @param null $value key的值
 * @param int $expire 缓存时间
 *
 * @return bool|mixed
 * @author LvGang
 * @Note   操作缓存
 *
 */
function handleCache($key, $act = 'get', $value = null, $expire = 0)
{
    switch ($act) {
        case 'get':
            $data = \think\Cache::get($key);
            break;
        case 'set':
            $data = \think\Cache::set($key, $value, $expire);
            break;
        case 'del':
            $data = \think\Cache::rm($key);
            break;

    }

    return $data;
}

/**
 * @Author Quincy  2019/1/9 上午11:02
 * @Note   object数据转array
 *
 * @param $data object对象
 *
 * @return array
 */
function obj2arr($data)
{
    return collection($data)->toArray();
}

function deal_time($num)
{
    $num = intval($num);
    $currentTime = strtotime(date('Y-m-d 00:00:00'));
    $dealTime = $currentTime - 86400 * $num;

    $arr = [$dealTime, $currentTime];
    if ($num <= 0) {
        $arr = [$currentTime, time()];
    }

    return $arr;
}

/**
 * @param $info     操作内容
 * @param $type     类型 操作类型（login登录，action操作）
 * @param $extra    额外信息
 * @author LvGang
 * @Note   增加日志记录
 *
 */
function addAdminLog($info, $type = 'action', $extra = [])
{
    model('AdminLog')->addData($info, $type, $extra);
}

/**
 * @param string $name
 *
 * @return array
 * @author LvGang
 * @Note   获取系统变量
 *
 */
function getVariable($name = '', $unitId = -1, $flush = false)
{
    return model('Variable')->getRow($name, $unitId, $flush);
}

/**
 * @Author Quincy  2019/1/14 上午11:27
 * @Note   判断是否手机号码
 */
function is_phone($phone)
{
    if (!$phone || !preg_match('/^1[0-9]{10}$/', $phone)) {
        return false;
    }

    return true;
}

function get_key()
{
    return md5(uniqid(md5(microtime(true)), true));
}

/**
 * @Author Quincy  2019/1/15 下午3:37
 * @Note   获取通道类型
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_channels()
{
    $channels = model('Channels')->where(['switch' => 1])->field('id,name,rate,is_float')->select();
    if (!$channels) return [];

    $data = [];

    foreach ($channels as $row) {
        $name = $row['name'];
        $rate = $row['rate'] ? $row['rate'] : 0.000;
        $data[$row['id']] = ['id' => $row['id'], 'name' => $name, 'rate' => $rate, 'float' => $row['is_float']];
    }

    return $data;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取通道类型名字
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_channels_name($id)
{
    $channels = model('Channels')->where(['id' => $id])->value('name');

    $colorArr = ['cc00cc', 'c9302c', '69cc00', 'FFAB2B', '728CA4', 'fe4d97', 'A2CC8F', '728CA4', 'FFAB2B', 'FF8163', 'cc00cc'];

    if (strlen($id) == 1) {
        if ($id < 1) {
            $data = "<span style='color: #" . $colorArr[0] . "'>" . $channels . "</span>";
        } else {
            $data = "<span style='color: #" . $colorArr[$id - 1] . "'>" . $channels . "</span>";
        }
    } else if (strlen($id) == 2) {
        $aa = $id % 10;
        $data = "<span style='color: #" . $colorArr[$aa] . "'>" . $channels . "</span>";
    } else if (strlen($id) == 3) {
        //$bb = $id%100;
        $bb = (int)substr($id, -1);
        $data = "<span style='color: #" . $colorArr[$bb] . "'>" . $channels . "</span>";
    } else {
        $data = "<span style='color: red'>未知</span>";
    }

    return $data;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取通道名字
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_account_name($id)
{
    $name = model('MerchantsAccounts')->where(['id' => $id])->value('name');
    return $name;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取通道类型
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_channels_type($id)
{
    $channels = model('Channels')->where(['id' => $id])->value('code_name');
    if (in_array($id, [21])) {
        $channelType = explode('|', $channels);
        return $channelType[array_rand($channelType)];
    }
    return $channels;

}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取订单的手机机型
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_order_phone_type($order_no)
{
    $data = model('MobileModel')->where(['order_no' => $order_no])->field('pay_type,type,model,client_ip,update_time')->find();

    if (empty($data)) {
        return '无';
        //return '唤起支付失败';
    }
    $title = "支付类型:" . $data['pay_type'] . 
        '<br>类型:' . $data['type'] . 
        '<br>系统:' . $data['model'].
        '<br>IP:'.$data['client_ip'].
        '<br>'.$data['update_time'];
    return $title;
}


/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取订单的手机机型
 * @return array|false|PDOStatement|string|\think\Collection
 */
function get_step($order_no)
{
    $data = model('PayOrders')->where(['order_no' => $order_no])->value('rec_step');

    // 类型
    switch ($data) {
        case '1':
            $title = '生成订单';
            break;
        case '2':
            $title = '跳到落地页';
            break;
        case '3':
            $title = '跳到支付页';
            break;
        case '4':
            $title = '跳到获取生活号链接';
            break;
        case '5':
            $title = '唤起支付';
            break;
        case '6':
            $title = '支付成功';
            break;
        default:
            $title = 'alipay';
            break;
    }
    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   中文库
 * @return array|false|PDOStatement|string|\think\Collection
 */
function getChineseLibrary($order_no)
{
    $arr = ['零', '壹', '贰', '叁', '肆', '伍', '陆', '柒', '捌', '玖', '拾'];
    $orderArr = str_split($order_no);

    $title = '';

    foreach ($orderArr as $v) {
        if ($v == 'C') {
            $title = '牛';
        } else {
            $title .= $arr[$v];
        }
    }
    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   转义中文库
 * @return array|false|PDOStatement|string|\think\Collection
 */
function transferredMeaningChineseLibrary($order_no)
{
    $arr = ['零', '壹', '贰', '叁', '肆', '伍', '陆', '柒', '捌', '玖', '拾'];
    $orderArr = str_split($order_no, 3);

    $title = '';

    foreach ($orderArr as $v) {
        if ($v == '牛') {
            $title = 'C';
        } else {
            $title .= array_search($v, $arr);
        }
    }
    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取店员通对应的昵称
 * @return array|false|PDOStatement|string|\think\Collection
 */
function shop_assistant($number)
{
    if (!$number) {
        return '<span style="color: red">请先绑定店员通!</span>';
    }
    $data = model('ShopAssistant')->where(['id' => $number])->field('type,nick,bind_id')->find();

    if (empty($data)) {
        return '绑定店员通出错！请联系管理员';
    }

    if ($data['type'] == 1) {
        $oneData = model('ShopAssistant')->where(['id' => $data['bind_id']])->field('nick')->find();

        $title = '绑定店员:<span style="color: blue">' . $oneData['nick'] . '</span><br>当前店长:<span style="color: #cc00cc">' . $data['nick'] . '</span>';
    } else {
        $title = '类型:<span style="color: #cc00cc">店员</span><br>昵称:' . $data['nick'];
    }

    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取店员通绑定对应的通道
 * @return array|false|PDOStatement|string|\think\Collection
 */
function bing_shop_assistant_account($number)
{
    if (!$number) {
        return '绑定店员通出错！请联系管理员';
    }

    $data = model('MerchantsAccounts')->where(['shop_assistant_id' => $number])->field('channel_id,receipt_name,id')->find();

    if (empty($data)) {
        return '暂未绑定通道';
    }

    $dataCCC = model('ShopAssistant')->where(['id' => $number])->field('bind_id,type')->find();
    if (empty($dataCCC['bind_id'])) {
        if ($dataCCC['type'] == 1) {
            $title = "编号: " . $data['id'] . "<br>渠道: " . get_channels_name($data['channel_id']) . "<br> 设备keyID: " . $data['receipt_name'] . '<br><span style="color: red">暂未绑定店员</span>';
        } else {
            $title = "编号: " . $data['id'] . "<br>渠道: " . get_channels_name($data['channel_id']) . "<br> 设备keyID: " . $data['receipt_name'];
        }
    } else {
        $dataAAA = model('ShopAssistant')->where(['id' => $dataCCC['bind_id']])->field('type,nick,id')->find();
        $title = "编号: " . $data['id'] . "<br>渠道: " . get_channels_name($data['channel_id']) . "<br> 设备keyID: " . $data['receipt_name'] . '<br>绑定店员: <span style="color: #0bb20c;">' . $dataAAA['nick'] . '</span>';
    }

    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   获取店员通对应的昵称
 * @return array|false|PDOStatement|string|\think\Collection
 */
function order_shop_assistant($number)
{
    $accountsData = model('MerchantsAccounts')->where(['id' => $number])->field('name,shop_assistant_id')->find();

    $nick = model('ShopAssistant')->where(['id' => $accountsData['shop_assistant_id']])->value('nick');

    $title = '别名:<span style="color: #cc00cc">' . $accountsData['name'] . '</span><br>昵称:<span style="color: blue">' . $nick . '</span>';

    return $title;
}

/**
 * @Author Mr.zhou  2019/1/22 下午2:37
 * @Note   判断是否店员通
 * @return array|false|PDOStatement|string|\think\Collection
 */
function is_shop_assistant($number)
{
    if (empty($number)) {
        return 0;
    }

    $data = model('ShopAssistant')->where(['id' => $number])->field('type')->find();

    if (empty($data)) {
        return 0;
    }
    return $data['type'];
}

/**
 * @param $class 要查询的类
 *
 * @return array
 * @author LvGang
 * @Note   获取指定类的方法，不要父类的
 *
 */
function getClassMethods($class)
{
    $array1 = get_class_methods($class);
    if ($parent_class = get_parent_class($class)) {
        $array2 = get_class_methods($parent_class);
        $array3 = array_diff($array1, $array2);
    } else {
        $array3 = $array1;
    }

    return $array3;
}

/**
 * @param string $path
 *
 * @return array
 * @author LvGang
 * @Note   获取指定目录下的文件名,去掉后缀
 *
 */
function getScandir($path = '')
{
    $fileArr = scandir($path);
    $data = [];
    foreach ($fileArr as $v) {
        if ($v != '.' && $v != '..' && strstr($v, '.php') && !strstr($v, 'Base')) {
            $data[] = explode('.', $v)[0];
        }
    }

    return $data;
}

/**
 * @param        $url              请求地址
 * @param string $method 请求类型 GET|POST
 * @param array $data 请求参数
 * @return bool|false|string
 * @author LvGang
 * @Note   curl获取请求文本内容
 */
function https_request($url, $method = 'GET', $data = array())
{
    if ($method == 'POST') {
        //使用crul模拟
        $ch = curl_init();
        //禁用https
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        //允许请求以文件流的形式返回
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_DNS_CACHE_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch); //执行发送
        curl_close($ch);
    } else {
        if (ini_get('allow_fopen_url') == '1') {
            $result = file_get_contents($url);
        } else {
            //使用crul模拟
            $ch = curl_init();
            //允许请求以文件流的形式返回
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            //禁用https
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_URL, $url);
            $result = curl_exec($ch); //执行发送
            curl_close($ch);
        }
    }

    return $result;
}

function get_algorithm()
{
//    $row = db('variable')->where(['name' => 'algorithm'])->field('value')->find();
//
//     if ($row && $row['value']) {
//         $data = json_decode($row['value'], true);
//
//         return $data['algorithm'];
//     }
//
//    return 'random';
    return 'queue';
}

/**
 * @param        $files                文件流
 * @param string $move_path 上传的路径
 *
 * @return array
 * @author LvGang
 * @Note   图片上传
 *
 */
function uploadImgs($files, $move_path = '')
{

    if (empty($move_path))
        $move_path = '/uploads/' . date('Ym') . '/' . date('d') . '/';
    //创建文件夹
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $move_path))
        mkdir($_SERVER['DOCUMENT_ROOT'] . $move_path, 0755, true);
    $path = array();
    foreach ($files as $k => $v) {
        $suffix = strtolower(pathinfo($v['name'], PATHINFO_EXTENSION));
        $suffix = $suffix && preg_match("/^[a-zA-Z0-9]+$/", $suffix) ? $suffix : 'file';

        $type = array('image/jpg', 'image/gif', 'image/png', 'image/jpeg');
        //if (!in_array($v['type'], $type)) return array('code' => 0, 'msg' => '只能上传后缀为jpg,png,gif的图片');
        //禁止上传PHP和HTML文件
        if (!in_array($v['type'], $type) || in_array($suffix, ['php', 'html', 'htm'])) {
            return array('code' => 0, 'msg' => '只能上传后缀为jpg,png,gif的图片');
        }
        $img_name = time() . rand(1000000, 9999999) . '.jpg';
        if (move_uploaded_file($v['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $move_path . $img_name) === true) {
            $path['name'] = $k;
            $path['path'] = $move_path . $img_name;
        } else {
            return array('code' => 0, 'msg' => $v['tmp_name'] . '上传失败');
        }
    }

    return array('code' => 1, 'msg' => '上传成功', 'data' => $path);
}

//定义url根物理路径
//$http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
// 获取当前访问的域名
//define('URL_ROOT', str_replace("\\", "", $http_type . trim( $_SERVER['HTTP_HOST'] .  dirname($_SERVER['SCRIPT_NAME']),"/")));

function encrypt($txt)
{
    $key = config('base.auth_key');
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-=+";
    $nh = rand(0, 64);
    $ch = $chars[$nh];
    $mdKey = md5($key . $ch);
    $mdKey = substr($mdKey, $nh % 8, $nh % 8 + 7);
    $txt = base64_encode($txt);
    $tmp = '';
    $i = 0;
    $j = 0;
    $k = 0;
    for ($i = 0; $i < strlen($txt); $i++) {
        $k = $k == strlen($mdKey) ? 0 : $k;
        $j = ($nh + strpos($chars, $txt[$i]) + ord($mdKey[$k++])) % 64;
        $tmp .= $chars[$j];
    }

    return urlencode($ch . $tmp);
}


function decrypt($txt)
{
    $key = config('base.auth_key');
    $txt = urldecode($txt);
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-=+";
    $ch = $txt[0];
    $nh = strpos($chars, $ch);
    $mdKey = md5($key . $ch);
    $mdKey = substr($mdKey, $nh % 8, $nh % 8 + 7);
    $txt = substr($txt, 1);
    $tmp = '';
    $i = 0;
    $j = 0;
    $k = 0;
    for ($i = 0; $i < strlen($txt); $i++) {
        $k = $k == strlen($mdKey) ? 0 : $k;
        $j = strpos($chars, $txt[$i]) - $nh - ord($mdKey[$k++]);
        while ($j < 0) $j += 64;
        $tmp .= $chars[$j];
    }

    return base64_decode($tmp);
}

/**
 * @param  $dirName 删除文件路径
 *
 * @return bool
 * @author LvGang
 * @Note   清空删除文件
 *
 */
function deleteFile($dirName = CACHE_PATH)
{
    if (!file_exists($dirName)) return false;
    $dh = opendir($dirName);
    //循环读取文件
    while (($file = readdir($dh)) == TRUE) {
        if ($file != '.' && $file != '..') {
            $fullpath = $dirName . '/' . $file;
            //判断是否为目录
            if (!is_dir($fullpath)) {
                //如果不是,删除该文件
                if (!unlink($fullpath)) {
                    return false;
                    break;
                }
            } else {
                //如果是目录,递归本身删除下级目录
                deleteFile($fullpath);
            }
        }
    }
    //关闭目录
    closedir($dh);
    //删除目录
    if($dirName != CACHE_PATH) {
        @rmdir($dirName);
    }

    return true;
}

/**
 * @return bool
 * @author mr.zhou
 * @Note   判断请求头的类型 http https
 */
function requestHeaderType()
{

    $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';

    return $http_type;
}

/**
 * @return bool
 * @author mr.zhou
 * @Note   判断是否在支付宝客户端打开
 */
function isInAlipayClient()
{
    if (strpos($_SERVER['HTTP_USER_AGENT'], 'AlipayClient') !== false) {
        return true;
    }

    return false;
}

/** 区分收款金额限制
 * @return array
 * @author xi 2019/5/6 15:26
 * @Note
 */
function amountSection()
{
    return [
        '0' => '无限制',
        '1' => '0.01-200.00',
        '30' => '0.01-1000.00',
        '31' => '0.01-2000.00',
        '32' => '0.01-5000.00',
        '33' => '0.01-10000.00',
        '7' => '10.00-100.00',
        '11' => '50.00-99.00',
        '16' => '50.00-500.00',
        '2' => '200.00-500.00',
        '14' => '300.00-5000.00',
        '20' => '300.00-10000.00',
        '21' => '300.00-50000.00',
        '15' => '400.00-5000.00',
        '3' => '500.00-1000.00',
        '17' => '501.00-9999.00',
        '12' => '500.00-5000.00',
        '30' => '100.00-9999.00',
        '4' => '1000.00-2000.00',
        '27' => '1000.00-10000.00',
        '26' => '1000.00-50000.00',
        '5' => '2000.00-5000.00',
        '8' => '10.00-10000.00',
        '9' => '1.00-20000.00',
        '35' => '99.00-500.00',
        '34' => '100.00-1000.00',
        '10' => '100.00-5000.00',
        '19' => '10000.00-30000.00',
        '22' => '10000.00-50000.00',
        '18' => '15001.00-30000.00',
        '25' => '100.00以上',
        '24' => '300.00以上',
        '13' => '500.00以上',
        '6' => '1000.00以上',
        '28' => '2000.00以上',
        '29' => '5000.00以上',
        '23' => '10000.00以上',
    ];
}

/** 获取副通道（微聊群收款的）
 * @return array
 * @author xi 2019/5/6 15:26
 * @Note
 */
function getMicroChat($number)
{
    if (empty($number)) {
        return;
    }

    $data = model('MerchantsAccounts')->where(['id' => $number])->field('receipt_name')->find();

    if (empty($data)) {
        return;
    }
    return '<br>绑定的副通道:<span style="color: red">' . $data['receipt_name'] . '</span>';
}

/** 获取通道对应的群ID（钉钉群收款的）
 * @return array
 * @author xi 2019/5/6 15:26
 * @Note
 */
function getNailGroupCollection($number)
{
    if (empty($number)) {
        return;
    }

    $nailType = model('MerchantsAccounts')->where(['id' => $number, 'channel_id' => 12])->value('nail_type');

    $data = model('MerchantsAccountsData')->where(['merchant_account_id' => $number])->field('dingdingqun_cid,now_data,dingding_number')->find();

    if (empty($data) || empty($nailType)) {
        return;
    }

    if ($nailType == 1) {
        if (date('Ymd', time()) == $data['now_data']) {
            $num = 30 - $data['dingding_number'];
            return '<br>当前所在群ID是:<span style="color: red">' . $data['dingdingqun_cid'] . '</span><br>剩余拉取码次数:<span style="color: green">' . $num . '</span>';
        } else {
            return '<br>当前所在群ID是:<span style="color: red">' . $data['dingdingqun_cid'] . '</span><br>剩余拉取码次数:<span style="color: green">30</span>';
        }
    } else {
        return '<br>当前所在群ID是:<span style="color: red">' . $data['dingdingqun_cid'] . '</span>';
    }

}


/** 获取授权域名配置
 * @return array
 * @author xi 2019/5/6 15:26
 * @Note
 */
function getAuthorizationUrl()
{

    $data = model('AuthorizationUrl')->where(['status' => 1])->field('app_id,url,app_key')->find();

    if (empty($data)) {
        return ['code' => -1];
    }
    return ['code' => 1, 'app_id' => $data['app_id'], 'url' => $data['url'], 'app_key' => $data['app_key']];
}

/** 虎丘客户端ip
 * @author xi 2019/5/23 12:44
 * @Note
 */
function getIp()
{
    //strcasecmp 比较两个字符，不区分大小写。返回0，>0，<0。
    if (getenv('HTTP_CLIENT_IP') && strcasecmp(getenv('HTTP_CLIENT_IP'), 'unknown')) {
        $ip = getenv('HTTP_CLIENT_IP');
    } elseif (getenv('HTTP_X_FORWARDED_FOR') && strcasecmp(getenv('HTTP_X_FORWARDED_FOR'), 'unknown')) {
        $ip = getenv('HTTP_X_FORWARDED_FOR');
    } elseif (getenv('REMOTE_ADDR') && strcasecmp(getenv('REMOTE_ADDR'), 'unknown')) {
        $ip = getenv('REMOTE_ADDR');
    } elseif (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'], 'unknown')) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    $res = preg_match('/[\d\.]{7,15}/', $ip, $matches) ? $matches [0] : '';
    return $res;
    //dump(phpinfo());//所有PHP配置信息
}

/**
 * 生成唯一授权码
 */
function make_authorization()
{
    do {
        $bool = 0;
        $orderSn = substr(microtime(), 2, 6) . sprintf(
                '%02d', rand(0, 99));

        $sign = 10;

        $bool = model('MerchantsAccountsData')->where('authorization', $orderSn)->field('status')->find();

        if ($bool) {
            $sign = -1;
        }

    } while ($sign < 1);

    return $orderSn;
}

/**
 * 生成唯一uid
 */
function make_uid()
{
    do {
        $bool = 0;
        $orderSn = substr(microtime(), 2, 6) . sprintf(
                '%02d', rand(0, 99));

        $sign = 10;

        $bool = model('MerchantsAccountsData')->where('int_uid', $orderSn)->value('id');

        if ($bool) {
            $sign = -1;
        }

    } while ($sign < 1);

    return $orderSn;
}

// 是否使用生活号跳转
function is_life_code()
{
    $data['code'] = -1;
    return $data;
}

/**
 * @Author xi
 * @Note   获取全部通道信息,写入缓存。
 *  $id 传入此参数时，返回单条数据（一维数组），否则返回所有通道（二维数组）
 * @return array
 */
function channlesList($id = 0)
{
    $list = model('Channels')->cache('sqlChannelsList', 72000)->select();
    $list = collection($list)->toArray();

    if ($id >= 1) {
        foreach ($list as $k => $v) {
            if ($v['id'] == $id) {
                return $v;
            }
        }
    }

    return $list;
}

/**
 * @Author xi
 * @Note   获取全部通道信息,写入缓存。
 *  $sign 传入此参数时返回通道（二维数组）
 * @return array
 */
function channlesListSign($sign)
{
    $dataList = channlesList();
    $list = [];
    foreach ($dataList as $k => $v) {
        if ($v['sign'] == $sign && $v['switch'] == 1) {
            $list[$k] = $v;
        }
    }
    return $list;
}

/**
 * 卡转支付宝配置
 */
function cardTreasure($type = 1)
{

    $arr['CCB'] = 'CCBccb103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 建设
    $arr['ICBC'] = 'ICBCicbc105_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 工商
    $arr['BOC'] = 'BOCboc102_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 中国银行
    $arr['CMB'] = 'CMBcmb103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 招商
    $arr['PSBC'] = 'PSBCpsbcnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 邮政
    $arr['CIB'] = 'CIBcib102_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 兴业
    $arr['GDB'] = 'GDBgdbnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 广发
    $arr['CITIC'] = 'CITICciticnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 中信
    $arr['SPDB'] = 'SPDBspdbnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 浦发
    $arr['CEB'] = 'CEBcebnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 光大银行
    $arr['ABC'] = 'ABCabc101_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 农行
    $arr['SPABANK'] = 'SPABANKspabanknucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 平安
    $arr['COMM'] = 'COMMcommnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 交通
    $arr['CMBC'] = 'CMBCcmbcnucc103_DEPOSIT_DEBIT_EBANK_XBOX_MODEL'; // 民生

    if ($type == 1) {
        return $arr;
    } else {
        return $arr[$type];
    }

}

/** v1.1 pay_type
 * @return array
 */
function payTypeV1_1()
{
    return [1 => 'alipay', 2 => 'wechat', 3 => 'unionpay', 4 => 'bank', 5 => 'activity'];
}

/**
 * 银行卡转银行卡
 */
function bankCardTreasure($sign = 1)
{

    $arr['中国工商'] = 'ICBC';
    $arr['中国建设'] = 'CCB';
    $arr['中国银行'] = 'BOC';
    $arr['招商银行'] = 'CMB';
    $arr['邮政银行'] = 'PSBC';
    $arr['兴业银行'] = 'CIB';
    $arr['广发银行'] = 'GDB';
    $arr['中信银行'] = 'CITIC';
    $arr['浦发银行'] = 'SPDB';
    $arr['光大银行'] = 'CEB';
    $arr['农业银行'] = 'ABC';
    $arr['平安银行'] = 'SPABANK';
    $arr['民生银行'] = 'CMBC';

    if ($sign == 1) {
        return $arr;
    } else {
        $title = '中国工商';
        foreach ($arr as $k => $v) {
            if ($v == $sign) {
                $title = $k;
            }
        }

        return $title;
    }

}

/**
 * @Note: 根据二维数组的某个字段拆分成数组，
 * @User: LvGang <920078259@qq.com>
 * @Data: 2019/10/16 15:32
 * @param $array
 * @param $param
 * @return array
 */
function splitArray($array, $param)
{
    if (empty($array)) {
        return $array;
    }

    $data = [];
    foreach ($array as $k => $v){
        $data[$v[$param]][] = $v;
    }

    return $data;
}

/**
 * 判断是否三方固码支付宝企业码模式
 *
 * zhou
 *
 * @param $id
 * @return int
 */
function isThreeAlipayEnterpriseCode($id){
    $channelId = model('MerchantsAccounts')->where('id',$id)->value('channel_id');

    if ( $channelId == 78 ){
        return 1;
    } else {
        return 2;
    }
}
