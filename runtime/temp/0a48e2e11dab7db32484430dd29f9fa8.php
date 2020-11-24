<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:66:"/data/aapay/public/../application/admin/view/account/channels.html";i:1573253202;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>收款账号管理</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<link href="/static/admin/css/bootstrap.min.css" type="text/css" rel="stylesheet">
<link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
<style>
    .qdbtn1 {
        background: rgba(46,204,113,0.2);
        color: #1ABC9C;
    }
    .qdbtn2 {
        background: rgba(231,76,60,0.2);
        color: #E74C3C;
    }
</style>

    <style>
        .test-5::-webkit-scrollbar {
            width: 10px;
            /*对垂直流动条有效*/
            height: 10px;
            /*对水平流动条有效*/
        }

        /*定义滚动条的轨道颜色、内阴影及圆角*/
        .test-5::-webkit-scrollbar-track {
            -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, .3);
            background-color: rosybrown;
            border-radius: 3px;
        }


        /*定义滑块颜色、内阴影及圆角*/
        .test-5::-webkit-scrollbar-thumb {
            border-radius: 7px;
            -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, .3);
            background-color: #E8E8E8;
        }

        /*定义两端按钮的样式*/
        .test-5::-webkit-scrollbar-button {
            background-color: #1b1b1b;
        }

        /*定义右下角汇合处的样式*/
        .test-5::-webkit-scrollbar-corner {
            background: #1b1b1b;
        }

        .on ul {
            height: inherit !important;
        }
        .leftmenu>ul ul li a:hover{
            background: none;
            color: #3363FC;
        }
    </style>
</head>

<body>

<div class="leftmenu">
    <a href="<?php echo url('stats/index'); ?>">
        <div class="logo">
            <img src="<?php echo $setting['logo']; ?>"> <?php echo $setting['title']; ?>
        </div>
    </a>
    <ul id="x-nav" class="test-5">
        <?php if(is_array($roleNode) || $roleNode instanceof \think\Collection || $roleNode instanceof \think\Paginator): $i = 0; $__LIST__ = $roleNode;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;if($vo['checked'] == 1 && $vo['is_left'] == 1): ?>
        <li>
            <a href="#payOrder_<?php echo $vo['icon']; ?>" class="nav-header collapsed" data-toggle="collapse">
                <i class="glyphicon glyphicon-<?php echo $vo['icon']; ?>"></i><span> <?php echo $vo['name']; ?></span>
            </a>
            <ul id="payOrder_<?php echo $vo['icon']; ?>" toggle="off" class="nav nav-list collapse secondmenu">
                <?php if(is_array($vo['list']) || $vo['list'] instanceof \think\Collection || $vo['list'] instanceof \think\Paginator): $i = 0; $__LIST__ = $vo['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$oo): $mod = ($i % 2 );++$i;if($oo['checked'] == 1 && $oo['is_left'] == 1): ?>
                <li>
                    <a id="admin_<?php echo $oo['controller'] . '_' . $oo['action']; ?>"
                       href="<?php echo url($oo['controller'] . '/' . $oo['action']); ?>"><i></i>
                        <?php echo $oo['name']; ?>
                    </a>
                </li>
                <?php endif; endforeach; endif; else: echo "" ;endif; ?>
            </ul>
        </li>
        <?php endif; endforeach; endif; else: echo "" ;endif; ?>

    </ul>
</div>




<div class="header">
    <div class="clearfix pl20 pr20">
        <div class="fr">
            <?php if(isset($setting['mustGoogleAuth']) && $setting['mustGoogleAuth'] == 1 &&
            session('admin.noGoogleAuth')==1): ?><span class="red">请重新开启设置google口令，否则下次将无法登陆!!!</span><?php endif; ?>
            <a href="javascript:" id="clearCache">
                <i class="glyphicon glyphicon-refresh blue1" title="清除缓存"></i>
                清除缓存
            </a>
            <a href="<?php echo url('admin/stats/index'); ?>" class="pl10">
                <i class="glyphicon glyphicon-user blue1"></i>
                <?php echo session('admin.name'); ?>
            </a>
            <a href="<?php echo url('/admin/login/logout'); ?>" class="blue pl10">退出登录</a>
        </div>
    </div>
</div>




<div class="contentbox">
    <DIV class=" p20">

        <div class="bgf p30 mt20">
            <p class="clearfix">
                <span class="fl f16 pt5">账号列表（总记录：<?php echo $total; ?>）</span>
            </p>

            <table class="table table01 table-striped">
                <tr>
                    <th>编号</th>
                    <th>名称</th>
                    <th>代号名字（接口标识）</th>
                    <th>基础费率</th>
                    <th>是否启用</th>
                    <th>最小支付金额</th>
                    <th>最大支付金额</th>
                    <th>订单过期时间</th>
                    <th>多少笔未支付下线通道</th>
                    <th>浮动开关</th>
                </tr>
                <?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <tr>
                    <td><?php echo $vo['id']; ?></td>
                    <td><?php echo $vo['name']; ?></td>
                    <td><?php echo $vo['code_name']; ?></td>
                    <td><?php echo $vo['rate']; ?></td>
                    <td>
                        <a href="javascript:" class="qdbtn qdbtn<?php echo $vo['switch']; ?> editSwitch" data-switch_value="<?php echo $vo['switch']; ?>" data-id="<?php echo $vo['id']; ?>"><?php echo $vo['SwitchStr']; ?></a>
                    </td>
                    <td><?php echo $vo['min_amount']; ?></td>
                    <td><?php echo $vo['max_amount']; ?></td>
                    <td><a class="update-order-time" channel-id="<?php echo $vo['id']; ?>" href="javascript:void(0)" style="color:dodgerblue;"><?php echo $vo['order_time']; ?>【点击修改】</a></td>
                    <td><a class="update-order-number" channel-id="<?php echo $vo['id']; ?>" href="javascript:void(0)" style="color:dodgerblue;"><?php echo $vo['order_number']; ?>【点击修改】</a></td>
                    <td>
                        <a class="update-order-float" channel-id="<?php echo $vo['id']; ?>" status="<?php echo $vo['is_float']; ?>"  href="javascript:void(0)" style="color:dodgerblue;">
                            <?php if($vo['is_float'] == 1): ?>
                                <span class="red">浮动</span>
                            <?php else: ?>
                                <span>不浮动</span>
                            <?php endif; ?>
                        【点击修改】</a>
                    </td>
                </tr>
                <?php endforeach; endif; else: echo "" ;endif; ?>
                <tr>
                    <td colspan="11">
                        <div style="float: right">
                            <?php echo $page; ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </DIV>
</div>





<script src="/static/common/js/jquery.min.js"></script>
<script src="/static/common/js/bootstrap.min.js"></script>
<script src="/static/admin/js/echarts.min.js"></script>
<script src="/static/common/js/common.js"></script>
<!--element js-->
<script src="/static/common/vue/vue.js"></script>
<script src="/static/common/element/index.js"></script>
<!--element js-->
<!--layer-->
<script src="/static/common/layer/layer.js"></script>
<!--layer-->
<script>
    $(function () {
        setRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');
        selectRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');


        // 清除缓存
        $('#clearCache').click(function () {
            $.ajax({
                url: "<?php echo url('index/clearCache'); ?>",
                success: function (e) {
                    if (e.code == 1) {
                        message('清除缓存成功');
                    }
                }
            });
        });

        // setInterval(withdrawalData,5000);
        //
        // function withdrawalData() {
        //     $.get("<?php echo url('variable/addUrlRecords'); ?>", function (result) {
        //         console.log(result);
        //         if (result.code == 1) {
        //             message(result.msg,2);
        //         }
        //     }, 'json');
        // }
    });

    $("#x-nav").click(function () {
        var aa = document.getElementById("x-nav").clientHeight;
        var navHeight = $('.leftmenu').height();
        var logoHeight = $('.logo').height();
        // $("#x-nav").addClass('test-5');
        $("#x-nav").css('height', navHeight - logoHeight - 60 + 'px');
        $("#x-nav").css('overflow-y', 'auto');

        // console.log(aa);
    });
</script>


<script>
    $(function(){
        // 显示修改的信息
        $(".editSwitch").click(function(){
            var datas = {};
            datas.switch = $(this).data('switch_value');
            datas.id = $(this).data('id');
            $.ajax({
                url: "<?php echo url('Account/editChannelsSwitch'); ?>",
                data: datas,
                type: 'post',
                success: function (res) {
                    if (res.code == 1) {
                        message(res.msg, 1, 'reload');
                        return false;
                    }
                    message(res.msg, 2);
                }
            })

        });

        $('.update-order-float').click(function(){
            var id = $(this).attr('channel-id');
            var status = $(this).attr('status');
            layer.closeAll();
            new Vue({
                created:function(){
                    this.$confirm('确实要更改浮动状态吗？', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        if ( id == '' ){
                            message('异常操作！！',2);
                            return false;
                        }
                        $.ajax({
                            type : "post",
                            url : "<?php echo url('Account/floatStatus'); ?>",
                            data:{id:id,status:status},
                            dataType : "json",
                            success : function(res){
                                if( res.code != 1 ){
                                    message(res.msg,2);
                                }else {
                                    message('修改成功',1,'reload');
                                }
                                // history.go(0);
                            },
                            error : function (data) {
                                message('操作异常！请重新操作!',2);
                                //history.go(0);
                            }
                        });
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '已取消'
                        });
                    });
                }
            });
        })

        $('.update-order-time').click(function(){
            var id = $(this).attr('channel-id');
            new Vue({
                created:function(){
                    this.$prompt('请输入订单过期的时间', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        inputType: 'number',
                        inputValidator: function (value) {
                            return value < 0 ? false : true;
                        },
                        inputErrorMessage: '输入0或者大于0的正整数!'

                    }).then(({ value }) => {
                        $.ajax({
                            url: "<?php echo url('Account/updateOrderTime'); ?>",
                            data: {"id": id, "order_time": value},
                            type: 'post',
                            success: function (res) {
                                if (res.code == 0) {
                                    message(res.msg, 2);
                                    return false;
                                }
                                message(res.msg, 1, 'reload');
                            }
                        });
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '取消输入'
                        });
                    });
                }
            });
        })

        $('.update-order-number').click(function(){
            var id = $(this).attr('channel-id');
            new Vue({
                created:function(){
                    this.$prompt('请输入连续多少笔未支付关闭通道', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        inputType: 'number',
                        inputValidator: function (value) {
                            return value < 0 ? false : true;
                        },
                        inputErrorMessage: '输入0或者大于0的正整数!'

                    }).then(({ value }) => {
                        $.ajax({
                            url: "<?php echo url('Account/updateOrderNumber'); ?>",
                            data: {"id": id, "order_number": value},
                            type: 'post',
                            success: function (res) {
                                if (res.code == 0) {
                                    message(res.msg, 2);
                                    return false;
                                }
                                message(res.msg, 1, 'reload');
                            }
                        });
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '取消输入'
                        });
                    });
                }
            });
        })

    });
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>