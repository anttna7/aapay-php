<?php
/**
 * @User xi  2019/1/15 0008 20:23
 * @Note
 */

namespace app\user\validate;

use think\Validate;

class UserBanksValidate extends Validate
{
    protected $rule = [
        'account_type'     =>  'between:1,4', //chsAlphaNum 只能是汉字、字母和数字  token
        'account_number'   =>  'min:4|max:30',
        'account_name'     =>  'require',
        'branch'           =>  'require',
        'bank_id'          =>  'egt:1',
        'id'               =>  'egt:1',

    ];

    protected $message = [
        'account_type.between'        => '账号类型错误',
        'account_number.alphaDash'    => '账号只能是字母和数字，下划线_及破折号-',
        'account_name.require'        => '收款人姓名不能为空',
        'branch.require'              => '开户支行不能为空',
        'bank_id.egt'                 => '银行卡类型不能为空',
        'id.egt'                      => 'id必须为正整数',
    ];

    protected $scene = [
        'addAcount'         =>  ['account_type', 'account_number','account_name'],
        'addAcountBnak'     =>  ['account_type', 'account_number','bank_id','account_name', 'branch'],
        'id'                =>  ['id'],
    ];
}