<?php
/**
 * Created by PhpStorm.
 * User: wangqun  2018/8/8
 */
namespace app\member\validate;

use app\common\validate\BaseValidate;

class AddReceivingAccountValidate extends BaseValidate
{
    protected $rule = [
        'channel_id'=>'require|isPositiveInteger',
        'id'=>'require|isPositiveInteger',
        'name'=>'require|chsDash',
        'receipt_name'=>'require',
        // 'receipt_name'=>'require|unique:merchants_accounts',
        'passwd'=>'requireWith:account|length:6,30',
        'max_money'=>'requireWith:account|between:1,100000000',
        'is_alipay_account'=>'isPositiveInteger|in:1,2',
    ];

    protected $message = [
        'id'=>'id必须是正整数',
        'channel_id'=>'通道id必须是正整数',
        'name'=>'昵称只能是汉字、字母、数字和下划线_及破折号-',
        'receipt_name'=>'此账号已存在',
        'passwd'=>'密码只能是6到30位',
        'max_money'=>'限额只能是1~100000000',
        'is_alipay_account'=>'是否转账类型必须是正整数',
    ];

    protected $scene = [
        'add'   =>  ['channel_id', 'name','receipt_name','passwd','max_money','is_alipay_account'],
        'editNoPass'  =>  ['id', 'name', 'max_money'],
        'editYesPass'  =>  ['id', 'name','passwd', 'max_money'],
    ];
}