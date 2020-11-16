<?php
namespace app\common\model;
use think\Model;

class BaseModel extends Model
{
    public $config;
    protected $autoWriteTimestamp = true;


    public function initialize()
    {
        parent::initialize();
        $this->config = config('dictionary');
    }



    /**
     * 根据指定id 查询数据
     * @author 小西
     */
    public function scopeId($query, $id)
    {
        //创建条件 执行查询
        if ($id) {
            return $query->where('id', $id);
        }
        return $query;
    }

    // 平台筛选
    public function scopeUnitId($query, $id)
    {
        //创建条件 执行查询
        if ($id) {
            return $query->where('unit_id', $id);
        }
        return $query;
    }

    // 平台名称输出
    public function getUnitNameAttr($key, $value)
    {
        return $value['unit_id'] == -1 ? '主平台' : model('Admin')->where('id', $value['unit_id'])->value('platform_name');
    }

    /**
     * @author LvGang
     * @Note   查询数据集
     * @param array $where      查询条件
     * @param int $num          每页数量
     * @param array $config     配置参数
     * @param bool $order       排序规格
     * @return array
     */
    public function getList($where = [], $num = 10, $config = [], $order = true)
    {
        $datas = $this->where($where)->order($order)->paginate($num, false, $config);
        return [
            'list'  => $datas->all(),   // 数据集
            'total' => $datas->total(), // 数据总数
            'page'  => $datas->render() // 分页样式
        ];
    }

    /**
     * @author LvGang
     * @Note    新增/更新数据
     * @param array $data       数据集
     * @param bool $isUpdate    是否更新 true更新  false新增
     * @return array
     */
    public function addEditData(array $data, $isUpdate = true)
    {
        $res = $this->isUpdate($isUpdate)->save($data);
        if (!$res) {
           return ['code' => 0, 'msg' => '操作失败'];
        }

        return ['code' => 1, 'msg' => '操作成功', 'data' => $this->id];
    }


}
