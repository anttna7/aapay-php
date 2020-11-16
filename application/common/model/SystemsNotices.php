<?php
/**
 * Created by PhpStorm.
 * author: LvGang
 * Date: 2019/1/4 0004
 * Time: 14:25
 */

namespace app\common\model;


class SystemsNotices extends BaseModel
{

    /**
     * @author LvGang
     * @Note   标题输出截取18个字符
     * @return string
     */
    public function getSubstrTitleAttr($key, $value)
    {
        return mb_substr($value['title'], 0, 18, "UTF-8");
    }

    /**
     * @author LvGang
     * @Note   是否置顶弹出
     * @return string
     */
    public function getStickShowAttr($key, $value)
    {
        return $value['is_stick'] == 1 ? '是' : '否';
    }

    /**
     * @author LvGang
     * @Note   是否展示
     * @return string
     */
    public function getSwitchShowAttr($key, $value)
    {
        return $value['switch'] == 1 ? '是' : '否';
    }

    /**
     * @author LvGang
     * @Note   展示端口
     * @return string
     */
    public function getCrowdShowAttr($key, $value)
    {
        switch ($value['crowd']) {
            case 1: $data = '码商'; break;
            case 2: $data = '盘口'; break;
            case 3: $data = '所有'; break;
        }

        return $data;
    }

    /**
     * @author LvGang
     * @Note   模糊搜索标题
     * @return mixed
     */
    public function scopeTitle($query, $title)
    {
        if ($title) {
            return $query->where(['title' => ['like', $title . '%']]);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   搜索端口
     * @return mixed
     */
    public function scopeCrowd($query, $crowd)
    {
        if ($crowd) {
            return $query->where('crowd', $crowd);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   搜索是否显示
     * @return mixed
     */
    public function scopeSwitch($query, $switch)
    {
        if ($switch) {
            return $query->where('switch', $switch);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   搜索是否置顶弹出
     * @return mixed
     */
    public function scopeIsStick($query, $is_stick)
    {
        if ($is_stick) {
            return $query->where('is_stick', $is_stick);
        }
        return $query;
    }

    /**
     * @author LvGang
     * @Note   模型事件
     */
    protected static function init()
    {

        // 新增前事件
        SystemsNotices::event('before_insert', function ($user) {
            if ($user->is_stick == 1) {
                $user->where('is_stick', 1)->update(['is_stick' => 2]);
            }
        });

        // 更新前事件
        SystemsNotices::event('before_update', function ($user) {
            if ($user->is_stick == 1) {
                $user->where('is_stick', 1)->update(['is_stick' => 2]);
            }
        });

    }





}