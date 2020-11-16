<?php
namespace app\common\behavior;

class Order
{
    public function run(&$params,$data){

        $assistData = [
            'order_no'=>$data['order_no'],
            'callback_url'=>$data['callback_url'],
            'create_time'=>$data['create_time'],
            'return_type'=> empty($data['return_type']) ? 'pc' : $data['return_type']
        ];

        db('pay_order_assists')->insert($assistData);

    }


}