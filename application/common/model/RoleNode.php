<?php
/**
 * @User LvGang  2019/1/23 0023 11:03
 * @Note 权限控制
 */

namespace app\common\model;

class RoleNode extends BaseModel
{

    /**
     * 获取某个用户的权限数据
     * @author LvGang 2019/2/17 0017 15:23 AA支付 <858887906@qq.com>
     * @param $id 用户id
     * @return array|bool|mixed
     */
    public function getCacheNodeData($id, $enforce=true)
    {

        $node = handleCache('getCacheNodeData_' . $id);
        if (!$node || $enforce) {
            // 1. 组装权限数据
            $roleMdl = $this->order('sort, id')->column('id, name, pid, controller, action, is_left, icon, null as list, 1 as checked', 'id');
            $node = collection($roleMdl)->toArray();
            foreach ($node as $k => $v) {
                if ($v['pid'] != 0) {
                    $node[$v['pid']]['list'][] = $v;
                    unset($node[$k]);
                }
            }

            // 2. 判断用户拥有哪些权限（总账号拥有所有权限）
            if ($id != -1) {
                $role_node_id = model('Admin')->where('id', $id)->value('role_node_id');
                $role_node_id = explode(',', $role_node_id);
                foreach ($node as $k => $v) {
                    $node[$k]['checked'] = 0;
                    if (!empty($v['list'])) {
                        foreach ($v['list'] as $kk => $vv) {
                            $node[$k]['list'][$kk]['checked'] = 0;
                            if (in_array($vv['id'], $role_node_id)) {
                                $node[$k]['checked'] = 1;
                                $node[$k]['list'][$kk]['checked'] = 1;
                            }
                        }
                    }

                }
            }

            handleCache('getCacheNodeData_' . $id, 'set', $node);
        }

        return $node;
    }



}