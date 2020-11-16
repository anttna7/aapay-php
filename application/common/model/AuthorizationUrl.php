<?php
/**
 * @User Mr.zhou  2019/1/9 0009 17:26
 * @Note    授权域名列表
 */

namespace app\common\model;

use traits\model\SoftDelete;

class AuthorizationUrl extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

}