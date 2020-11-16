<?php
namespace app\member\controller;
use app\member\controller\MemberBase;
use think\Cache;

/**
 * 日志控制器
 * Class Journal
 * @package app\member\controller
 */
class Journal extends MemberBase
{
    public function _initialize()
    {
        // 检测session
//        if( is_array($_SESSION['user']) ){
//            print_r($_SESSION['user']);
//            //header('Location: '."{:url('member/login/index')}".'');
//        }

    }

    public function index()
    {

        $view_data=[
            'name'=>'member',
        ];
        return view('journal/journal',$view_data);
    }

}
