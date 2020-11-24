<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:64:"/data/aapay/public/../application/admin/view/platform/order.html";i:1566626006;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>平台流水</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<style>
    input.form-control{display:inline-block;width:auto;}
    .modal-body-info{height:500px;overflow-y:auto;}
    .action-list{width:92%;margin:0 auto;}
    .action-list table th{background:#eeeeee;}
    .action-list table td{border-top:1px dashed #eeeeee;}
    .width25{width:24.5%;}
    .width20{width:20%;}
    .width80{width:78%;}
    .width50{width:50%;}
    .width25 input.form-control,.width80 input.form-control{width:78%;}
    .form-control{width:100%;font-weight:500;}
    label span{display:inline-block;width:18%;padding-right:2%;text-align:right;font-weight:500;}
    span.demonstration{width:10%;}
    .el-date-editor--datetimerange.el-input__inner{width:86%;}
    .el-input__inner{background-color:rgba(242,244,246,1);}
    .el-input__inner input.el-range-input{background-color:rgba(242,244,246,1);color:#555;}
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
    <DIV class="p20">
        <div class="bgf p15 mb20">
            <table width="100%" class="table03">
                <tbody>
                <tr>
                    <td>
                        <form action="<?php echo url('platform/order'); ?>" method="post">
                            <label class="width50">
                                <div id="app-select-date">
                                    <template>
                                        <div class="block">
                                            <span class="demonstration">选择时间</span>
                                            <el-date-picker v-model="value5" name="startTime" type="datetimerange" :picker-options="pickerOptions2" range-separator="至" start-placeholder="开始日期" end-placeholder="结束日期" align="right" :editable="false" >
                                            </el-date-picker>
                                        </div>
                                    </template>
                                </div>
                            </label>
                            <input type="submit" value="筛选" class="btn btn-primary search">
                            <input type="button" value="清除条件" class="btn btn-default clear-search">
                        </form>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="bgf p20">
            <p class=" clearfix">
                <span class="fl f16 pt5">平台流水</span>
                <span class="fr export">
                    <a class="btn btn-primary"><i class="glyphicon glyphicon-open"></i> 导出列表</a>
                </span>
            </p>
            <table class="table table01 table-striped f12">
                <tbody>
                <?php if(is_array($result) || $result instanceof \think\Collection || $result instanceof \think\Paginator): $i = 0; $__LIST__ = $result;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <tr style="border-top:10px">
                    <td>  <b style="color: red;font-size: 2.2em"> <b style="color: black">平台名字:</b><?php echo $vo['platform_name']; ?> </b> </td>
                </tr>
                    <?php if(is_array($vo['rates']) || $vo['rates'] instanceof \think\Collection || $vo['rates'] instanceof \think\Paginator): $i = 0; $__LIST__ = $vo['rates'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$row): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td> 渠道: <?php echo get_channels_name($row['channel_id']); ?></td>
                            <td> 费率: <?php echo $row['rate']; ?></td>
                            <td> 支付成功：<?php echo $row['sueecssMoney']; ?></td>
                            <td> 回调成功：<?php echo $row['callbackSueecssMoney']; ?></td>
                        </tr>
                    <?php endforeach; endif; else: echo "" ;endif; endforeach; endif; else: echo "" ;endif; ?>

                </tbody>
            </table>
            <!--分页==========================s-->
            <nav aria-label="Page navigation" class="t_r">
                <?php echo $result->render(); ?>
            </nav>
            <!--分页==========================e-->
        </div>
    </DIV>

    <input type="hidden"  class="opt-id" value="" />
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
        //-----时间选择器--------------------------------
        new Vue({
            created:function() {
                var MainDateSelect = {
                    data() {
                        return {
                            pickerOptions2: {
                                shortcuts: [{
                                    text: '最近一周',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 7);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }, {
                                    text: '最近一个月',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 30);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }, {
                                    text: '最近三个月',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 90);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }]
                            },
                            value5: ["<?php echo input('s'); ?>", "<?php echo input('t'); ?>"],
                        };
                    }
                };
                var Ctor = Vue.extend(MainDateSelect)
                new Ctor().$mount('#app-select-date')
            }
        });
        //----------------------------------------------------

        //导出订单
        $(".export").click(function(){
            new Vue({
                created:function(){
                    this.$confirm('你确定要导出订单吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        var start_time = $("input[name='s']").val();
                        var end_time = $("input[name='t']").val();
                        var url = "<?php echo url('platform/exportOrder'); ?>"+"?start_time=" + start_time + '&end_time=' + end_time;
                        window.location.href = url;
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '已取消'
                        });
                    });
                }
            });
        });
    })
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>