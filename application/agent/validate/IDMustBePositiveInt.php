<?php
/**
 * Created by PhpStorm.
 * User: wangqun  2018/8/8
 */
namespace app\agent\validate;

use app\common\validate\BaseValidate;

class IDMustBePositiveInt extends BaseValidate
{
    protected $rule = [
        'id'=>'require|isPositiveInteger',
    ];

    protected $message = [
        'id'=>'id必须是正整数'
    ];
}