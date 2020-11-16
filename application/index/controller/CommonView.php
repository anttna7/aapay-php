<?php
/**
 * 公共请求页面
 * @User LvGang  2019/3/1 0001 12:47 AA支付 <858887906@qq.com>
 */

namespace app\index\controller;

use lib\Csv;


class CommonView
{

    /**
     * 码商、盘口出入金记录
     * @author LvGang 2019/3/1 0001 15:24 AA支付 <858887906@qq.com>
     * @return \think\response\View
     */
    public function balanceRecords()
    {

        $source = input('source', 1); // 1MerchantsBalanceRecords 2UserBalancesRecords
        $type = input('type'); // 类型 1充值 2扣除
        $scene = input('scene'); // 场景 1交易订单 2管理员操作 3盘口提现 4 转赠
        $userId = input('userId'); // 码商或者盘口id
        $start_time = input('start_time');
        $end_time = input('end_time');

        $table = $this->checkLogin($source);
        //$table = $source == 1 ? 'MerchantsBalanceRecords' : 'UserBalancesRecords';

        $datas = model($table)
            ->Type($type)
            ->Scene($scene)
            ->UserId($userId)
            ->Time($start_time, $end_time)
            ->order('id desc')
            ->paginate(20, false, ['query' => request()->param()]);

        if($source==3){
            return view('balance_records2', [
                'type'      => config('dictionary.user_record_type'),   // 类型
                'scene'     => config('dictionary.user_record_scene'),   // 场景
                'list'      => $datas->all(),   // 数据集
                'total'     => $datas->total(), // 数据总数
                'page'      => $datas->render() // 分页样式
            ]);
        }

        return view('', [
            'type'      => config('dictionary.user_record_type'),   // 类型
            'scene'     => config('dictionary.user_record_scene'),   // 场景
            'list'      => $datas->all(),   // 数据集
            'total'     => $datas->total(), // 数据总数
            'page'      => $datas->render() // 分页样式
        ]);
    }

    /**
     * @Note: 验证登录
     * @User: LvGang <920078259@qq.com>
     * @Data: 2019/10/25 19:44
     * @param $source
     * @return string
     */
    private function checkLogin($source)
    {
        switch($source){
            case 2:
                /*if (!session('?users')) {
                    header('Location: ' . url('user/Login/index'));
                    exit;
                }*/
                $table = 'UserBalancesRecords';
                break;
            case 3:
                /*if (!session('?agents')) {
                    header('Location: ' . url('agent/Login/index'));
                    exit;
                }*/
                $table = 'AgentsBalancesRecords';
                break;
            default:
                /*if (!session('?merchants')) {
                    header('Location: ' . url('member/Login/index'));
                    exit;
                }*/
                $table = 'MerchantsBalanceRecords';
                break;
        }

        return $table;
    }

    public function exportExcel()
    {
        $source = input('source', 1); // 1MerchantsBalanceRecords 2UserBalancesRecords
        $type = input('type'); // 类型 1充值 2扣除
        $scene = input('scene'); // 场景 1交易订单 2管理员操作 3盘口提现 4 转赠
        $userId = input('userId'); // 码商或者盘口id
        $start_time = input('start_time');
        $end_time = input('end_time');

        $table = $this->checkLogin($source);
        //$table = $source == 1 ? 'MerchantsBalanceRecords' : 'UserBalancesRecords';

        $data = model($table)
            ->Type($type)
            ->Scene($scene)
            ->UserId($userId)
            ->Time($start_time, $end_time)
            ->order('id desc')
            ->select();

        //Csv::downExcel($datas, '流水记录' . date('Y-m-d'));
        if (count($data) > 2000) {
            exit('数据量过大');
        }

        set_time_limit(0);
        header("Content-type:application/vnd.ms-excel");
        header("Content-Disposition:filename=" . '流水记录' . date('Y-m-d') . ".xlsx");
        header('Cache-Control: max-age=0');
        $table = '<table border="1">
        <tr style="font-weight: bold; text-align:center; boeder:3px">
            <td>编号</td>
            <td>类型</td>
            <td>场景</td>
            <td>变动前金额</td>
            <td>变动金额</td>
            <td>变动后金额</td>
            <td>说明</td>
            <td>创建时间</td>
          
        </tr>';
        foreach($data as $value){
            $table .= "<tr>";
            $table .= "<td>".$value['id']."</td>";
            $table .= "<td>" . $value['TypeStr']."</td>";
            $table .= "<td>".$value['SceneStr']."</td>";
            $table .= "<td>".$value['before_money']."</td>";
            $table .= "<td>".$value['money']."</td>";
            $table .= "<td>".$value['after_money']."</td>";
            $table .= "<td>".$value['descript']."</td>";
            $table .= "<td>".$value['create_time']."</td>";
            $table .= "</tr>";
        }
        $table .= '</table>';
        echo $table;
        exit();

    }

}
