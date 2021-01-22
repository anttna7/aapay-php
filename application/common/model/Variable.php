<?php
/**
 * @User LvGang  2019/1/14 0014 11:54
 * @Note 系统变量
 */

namespace app\common\model;

class Variable extends BaseModel
{

    /**
     * @author LvGang
     * @Note  json 转 数组
     * @param $key
     * @param $value
     * @return mixed
     */
    public function getValueAttr($key, $value)
    {
        return json_decode($value['value']);
    }

    /**
     * @author LvGang
     * @Note  根据name查询value并返回数组
     * @param $name
     * @return mixed
     */
    public function getRow($name,$unitId, $flush = false)
    {
        // 从缓存中获取
        $value = handleCache('variable_' . $name.':'.$unitId);
        if (!$value || $flush) {
            $data['name'] = $name;
            $data['unit_id'] = $unitId;
            $value = $this->where($data)->value('value');
            if (!$value) {
                return $value;
            }

            // 写入缓存
            handleCache('variable_' . $name.':'.$unitId, 'set', $value, 3600);

        }

        return json_decode($value, 1);
    }

    /**
     * @author LvGang
     * @Note   保存配置
     * @param $name     name值
     * @param $row      数据集
     * @return array
     */
    public function addEditValue($name, $row)
    {

        $isset = $this->where(['name' => $name, 'unit_id' => session('admin.unit_id')])->count();
        if (!$isset) { // 新增;
            $result = $this->insertGetId([
                'name'      => $name,
                'value'     => json_encode($row),
                'unit_id'   =>  session('admin.unit_id')
            ]);
        } else { // 编辑
            $result = $this->where(['name' => $name, 'unit_id' => session('admin.unit_id')])->update(['value' => json_encode($row)]);
        }

        // 删除缓存文件目录
        deleteFile();

        // 写日志
        $result && addAdminLog('修改系统配置-' . $row['ch_name'], 'action');

        return ['code' => 1, 'msg' => '保存成功'];
    }

}