<?php
namespace app\common\controller;
use think\Controller;
//use think\Controller;

class Base extends Controller
{
    public function __construct()
    {
        parent::__construct();
        //设置时区
        date_default_timezone_set('Asia/Shanghai');//'Asia/Shanghai' 亚洲/上海

    }


	/*生成密码函数
	 *$date['salt'] 密码秘钥/密码盐
	 *$date['pass'] 密码
	*/
    public static function getPass($data)
    {
		return md5(md5($data['pass']).md5($data['salt']));
    }




}
