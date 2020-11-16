<?php
/**
 * @author xi 2019/1/5 18:17
 * @Note
 */
namespace app\member\validate;

use app\common\validate\BaseValidate;

class GrabSheetValidate extends BaseValidate
{

    protected $rule = [
        'id'                =>  'egt:1',
        'merchant_id'       =>  'egt:1',
        'user_id'           =>  'egt:1',
        'remark'            =>  'require|min:5',
        //'__token__'         =>  'require|max:32|token',
    ];

    protected $message = [
        'id.egt'            => 'id必须为正整数',
        'merchant_id.egt'   => 'merchant_id必须为正整数',
        'user_id.egt'       => 'user_id必须为正整数',
        'remark'            =>'备注必须大于5字符串',
    ];

    protected $scene = [
        'id'                =>  ['id'],
        'ids'               =>  ['id,merchant_id,user_id'],
        'user_id'           =>  ['id,user_id'],
    ];
}