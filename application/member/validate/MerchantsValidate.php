<?php
/**
 * author LvGang
 * Date: 2019/1/3 0003
 * Time: 16:59
 */

namespace app\member\validate;

use think\Validate;

class MerchantsValidate extends Validate
{
    protected $rule = [
        'name'      =>  'require|token|max:30|chsAlphaNum', //chsAlphaNum 只能是汉字、字母和数字  token
        'passwd'    =>  'min:6|max:20|alphaDash', // alphaDash 是否为字母和数字，下划线_及破折号-
        'phone'     =>  'number|length:11',
        'mch_key'   =>  'max:32',
        'code_expiration' => 'number|between:1,65000',
    ];

    protected $message = [
        'name.chsAlphaNum'  => '用户名只能是汉字、字母和数字',
        'passwd.alphaDash'  => '密码只能是字母和数字，下划线_及破折号-',
    ];

    protected $scene = [
        'add'   =>  ['name', 'passwd'],
        'editMerchantConfig'  =>  ['passwd']
    ];

    //复杂的正则校验
    protected $regex = [
        'specialStr'    => '/[^\/|\~|\!|\@|\#|\$|\%|\^|\&|\*|_|\+|\:|\<|\>|\?|\]|\,|\.|\/|\;|\’|`|-|\=|\s+]/', //过滤特殊字符
    ];
}