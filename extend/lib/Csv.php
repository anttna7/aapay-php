<?php
/**
 * @Author Quincy  2019/1/5 下午6:21
 * @Note 操作csv文件类
 */
namespace lib;

class Csv
{

    /**
     * @Author Quincy  2019/1/5 下午6:22
     * @Note 导出并下载csv文件  先设置csv相关的Header头, 然后打开 PHP output流, 渐进式的往output流中写入数据, 写到一定量后将系统缓冲冲刷到响应中
     * @param $query object 模型构造对象
     * @param $coulumnName  array  列名
     * @param $fieldName  array 字段名
     * @param $csvName string 文件名
     */
    public static function downCsv($query, $coulumnName, $fieldName,$csvName,$extraData=array())
    {
        set_time_limit(0);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$csvName);
        header('Cache-Control: max-age=0');

        $fp = fopen('php://output', 'a');       //打开output流
        mb_convert_variables('GBK', 'UTF-8', $coulumnName);
        fputcsv($fp, $coulumnName);                            //将数据格式化为CSV格式并写入到output流中


        $query->chunk(1000,function($data) use($fp,$fieldName,$extraData){
            $fieldNameCount = count($fieldName);
            foreach($data as $row){
                $rowData = [];
                for($i=0; $i<$fieldNameCount; $i++){
                    if(substr_count($fieldName[$i],'@') >=1){
                        $arr = explode('@',$fieldName[$i]);
                        $name = $arr[0];
                        $relation = $arr[1];
                        $str = $row[$relation][$name];
                    }else if(substr_count($fieldName[$i],'extra_') >=1){
                        $str = $extraData[$fieldName[$i]];
                    }else{
                        $str = $row[$fieldName[$i]]?$row[$fieldName[$i]]: '';
                    }

                    $rowData[] =  $str;
                }
                mb_convert_variables('GBK', 'UTF-8', $rowData);

                fputcsv($fp, $rowData);
            }

            //释放变量的内存
            $data = null;

            //刷新输出缓冲到浏览器  必须同时使用 ob_flush() 和flush() 函数来刷新输出缓冲。
            ob_flush();
            flush();
        });
        //释放变量内存
        $rowData = null;
        fclose($fp);exit();
    }

    public static function simpleCsv( $coulumnName, $fieldName,$csvName,$data)
    {
        set_time_limit(0);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$csvName);
        header('Cache-Control: max-age=0');

        $fp = fopen('php://output', 'a');       //打开output流
//        mb_convert_variables('GBK', 'UTF-8', $coulumnName);
        fputcsv($fp, $coulumnName);                            //将数据格式化为CSV格式并写入到output流中

        foreach($data as $row){
            $rowData = [];
            for($i=0; $i<count($fieldName); $i++){
                $rowData[] =  $row[$fieldName[$i]];
            }
//            mb_convert_variables('GBK', 'UTF-8', $rowData);
            fputcsv($fp, $rowData);
        }

        //释放变量的内存
        unset($data);

        //刷新输出缓冲到浏览器  必须同时使用 ob_flush() 和flush() 函数来刷新输出缓冲。
        ob_flush();
        flush();

        fclose($fp);exit();
    }

    /**
     * @Note: xlsx导出
     * @User: LvGang <920078259@qq.com>
     * @Data: 2019/10/25 15:30
     * @param $data     订单数据集
     * @param $csvName  导出名称
     */
    public static function downExcel($data, $csvName)
    {

        if (count($data) > 2000) {
            exit('数据量过大');
        }

        set_time_limit(0);
        header("Content-type:application/vnd.ms-excel");
        header("Content-Disposition:filename=" . $csvName . ".xlsx");
        header('Cache-Control: max-age=0');

        $table = '<table border="1">
        <tr style="font-weight: bold; text-align:center; boeder:3px">
            <td>系统订单号</td>
            <td>商户订单号</td>
            <td>通道</td>
            <td>应付</td>
            <td>实付</td>
            <td>费率</td>
            <td>接口手续费</td>
            <td>订单状态/回调状态</td>
            <td>回调内容</td>
            <td>创建时间</td>
            <td>支付时间</td>
            <td>回调时间</td>
        </tr>';
        foreach($data as $value){
            $table .= "<tr>";
            $table .= "<td>".$value['order_no']."</td>";
            $table .= "<td>". "'" . $value['out_trade_no']."</td>";
            $table .= "<td>".$value['ChannelIdStr']."</td>";
            $table .= "<td>".$value['amount']."</td>";
            $table .= "<td>".$value['money']."</td>";
            $table .= "<td>".$value['user_rate']."</td>";
            $table .= "<td>".$value['fees']."</td>";
            $table .= "<td>".$value['status_str'] . "/" . $value['callback_status_str'] . "</td>";
            $table .= "<td>".$value['assists']['callback_content']."</td>";
            $table .= "<td>".$value['create_time']."</td>";
            $table .= "<td>".$value['pay_time']."</td>";
            $table .= "<td>".$value['assists']['callback_time']."</td>";
            $table .= "</tr>";
        }
        $table .= '</table>';
        echo $table;
        exit();
    }


}