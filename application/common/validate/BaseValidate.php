<?php
/**
 * Created by PhpStorm.
 * User: wangqun
 */
namespace app\common\validate;

use think\Request;
use think\Validate;

class BaseValidate extends Validate
{
    public function goCheck($scene='')
    {
        $request = Request::instance();
        $params = $request->param();

        if(!$scene){
            if (!$this->batch()->check($params)) {
                $msg =is_array($this->error) ? implode(';', $this->error) : $this->error;
                return $msg;
            }
        }else{
            if (!$this->batch()->scene($scene)->check($params)) {
                $msg =is_array($this->error) ? implode(';', $this->error) : $this->error;
                return $msg;
            }
        }


        return true;
    }

    /**
     * 过滤客户端传过来的数据，返回给服务器
     */
    public function getDataByRule($arrays)
    {
        if (array_key_exists('uid',$arrays) || array_key_exists('user_id', $arrays)) {
            $msg = '参数中包含有非法的参数名uid和user_id';
            return $msg;
        }

        $newArray = [];
        foreach ($this->rule as $key=>$value) {
            $newArray[$key] = $arrays[$key];
        }

        return $newArray;
    }

    protected function isPositiveInteger($value, $rule='', $data='', $field='')
    {
        if (is_numeric($value) && is_int($value + 0) && ($value + 0) > 0) {
            return true;
        }
        return false;
    }

    protected function isNotEmpty($value, $rule='', $data='', $field='')
    {
        if (empty($value)) {
            return false;
        }

        return true;
    }

    protected function isMobile($value, $rule='', $data='', $field='')
    {
        $rule = '^1(3|4|5|6|7|8)[0-9]\d{8}$^';
        $result = preg_match($rule, $value);
        if ($result) {
            return true;
        }

        return false;
    }
}