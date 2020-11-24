<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:64:"/data/aapay/public/../application/admin/view/platform/index.html";i:1571333196;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>平台管理</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<style>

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
        <div class="bgf p20">
            <p class=" clearfix">
                <span class="fl f16 pt5">平台列表</span>
                <a href="#" class="btn btn-primary fr addAdmin" data-toggle="modal" data-target="#myModal2">添加平台账号</a>
            </p>
            <table class="table table01 table-striped f12">
                <tbody>
                <tr>
                    <th>编号</th>
                    <th>平台名字</th>
                    <th>费率设置</th>
                    <th>账号名称</th>
                    <th>手机号码</th>
                    <th>是否启用</th>
                    <th>上次登录IP</th>
                    <th>上次登录时间</th>
                    <th>操作</th>
                </tr>
                <?php if(is_array($result) || $result instanceof \think\Collection || $result instanceof \think\Paginator): $i = 0; $__LIST__ = $result;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <tr>
                    <td><?php echo $vo['id']; ?></td>
                    <td><?php echo $vo['platform_name']; ?></td>
                    <td>
                        <?php if(is_array($vo['platform_rates']) || $vo['platform_rates'] instanceof \think\Collection || $vo['platform_rates'] instanceof \think\Paginator): $i = 0; $__LIST__ = $vo['platform_rates'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$row): $mod = ($i % 2 );++$i;?>
                        <span><?php echo get_channels_name($row['channel_id']);?></span><?php echo $row['rate']; ?><br/>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </td>
                    <td><?php echo $vo['name']; ?></td>
                    <td><?php echo $vo['phone']; ?></td>
                    <td>
                        <?php echo $vo['SwitchShow']; ?>
                    </td>
                    <td><?php echo $vo['login_ip']; ?></td>
                    <td><?php if($vo['login_time']): ?> <?php echo date('Y-m-d H:i:s', $vo['login_time']); endif; ?></td>
                    <td>
                        <a href="#" class="qdbtn mr10 edit-merchant"  id="<?php echo $vo['id']; ?>">编辑</a>
                        <?php if($vo['is_use_google'] == 1): ?>
                        <a href="javascript:void(0)" class="qdbtn qdbtn2 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 2)">禁用口令</a>
                        <?php else: ?>
                        <a href="javascript:void(0)" class="qdbtn qdbtn1 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 1)">启用口令</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; endif; else: echo "" ;endif; ?>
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

<!--修改平台账号-->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header1 pt20">
                <button type="button" class="close edit-close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title f18" >编辑码商</h4>
            </div>
            <div class="modal-body">
                <div class="pl10 pr10">
                    <table width="100%" class="table01">
                        <tr>
                            <td width="120" class="t_r ">用户名称</td>
                            <td>
                                <input type="text" class="form-control form-control01 edit-name" placeholder="请输入账号">
                            </td>
                        </tr>
                        <tr>
                            <td width="120" class="t_r ">密码</td>
                            <td>
                                <input type="text" class="form-control form-control01 edit-pwd" placeholder="请输入密码">
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">手机号码</td>
                            <td>
                                <input type="text" class="form-control form-control01 edit-phone" placeholder="请输入账号">
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">费率设置</td>
                            <td>
                                <?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $k = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
                                <div class="row" style="margin-bottom: 10px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="button" class="form-control form-control01" value="<?php echo $vo['name']; ?>" disabled >

                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="text" class="form-control form-control01 edit-rate" channel-id="<?php echo $vo['id']; ?>" value="<?php echo $vo['rate']; ?>" placeholder="请输入费率">
                                    </div>
                                </div>
                                <?php endforeach; endif; else: echo "" ;endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">账号状态</td>
                            <td>
                                <label><input type="radio" name="edit-switch" value="1" > 正常</label>
                                <label class="pl20"><input type="radio" name="edit-switch" value="2" > 禁用</label>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center">
                                <p style="color:red;font-size: 16px;" id="edit-tips"></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
                <button type="button" class="btn btn-default pl20 pr20 fl edit-cannel" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary pl20 pr20 fr submit-edit" >保存</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal -->
</div>

<!--添加平台账号-->
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header1 pt30">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title f16 pl30 " id="myModalLabel">添加平台账号</h4>
            </div>
            <div class="modal-body">
                <div class="pl30 pr30">
                    <table width="100%" class="table01">
                        <tr>
                            <td width="120" class="t_r ">平台名</td>
                            <td>
                                <input type="text" name="name" id="plat" value="" class="form-control form-control01" placeholder="请输入平台名">
                            </td>
                        </tr>
                        <tr>
                            <td width="120" class="t_r ">平台账号</td>
                            <td>
                                <input type="text" name="name" id="name" value="" class="form-control form-control01" placeholder="请输入平台账号">
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">手机号码</td>
                            <td>
                                <input type="number" name="phone" id="phone" value="" class="form-control form-control01" placeholder="请输入手机号码" <?php if(!empty($data['phone'])): ?>readonly<?php endif; ?>>
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">登录密码</td>
                            <td>
                                <input type="text" name="passwd" id="passwd" value="" class="form-control form-control01" placeholder="请输入密码（字母、数字、下划线组成）">
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">费率设置</td>
                            <td>
                                <?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $k = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
                                <div class="row" style="margin-bottom: 10px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="button" class="form-control form-control01" value="<?php echo $vo['name']; ?>" disabled >

                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="text" class="form-control form-control01 add-rate" channel-id="<?php echo $vo['id']; ?>" value="<?php echo $vo['rate']; ?>" placeholder="请输入费率">
                                    </div>
                                </div>
                                <?php endforeach; endif; else: echo "" ;endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center">
                                <p style="color:red;font-size: 16px;" id="add-tips"></p>
                            </td>
                        </tr>

                    </table>
                </div>
            </div>
            <div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
                <button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
                <button type="button" id="edit-click" class="btn btn-primary btn-add pl20 pr20 fr">保存</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal -->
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
    /**
     * 启用/禁用谷歌口令
     * @param user_id	用户id
     * @param status	状态 1启用 2禁用
     */
    function enableGoogle(user_id, status) {
        $.ajax({
            url: "<?php echo url('Ajax/editTableParam'); ?>",
            type: 'post',
            data: {
                "table": "admin",
                "param": "is_use_google",
                "value": status,
                "idValue": user_id
            },
            success: function (res) {
                if (res == 1) {
                    message('操作成功', 1, 'reload');
                } else {
                    message('操作失败', 2);
                }

            }

        })
    }
    $(function(){



        // 添加平台
        $('.btn-add').click(function() {
            var btn_target = $(this);
            if(btn_target.hasClass("disabled")){
                message("正在处理!!请不要重复提交");return;
            }
            //$("#modals-form").modal('show');
            var datas = {};
            datas.platform_name = $('#plat').val();
            datas.name = $('#name').val();
            datas.phone = $('#phone').val();
            datas.passwd = $('#passwd').val();
            datas.rate = '';
            $('.add-rate').each(function(){
                datas.rate += $(this).attr('channel-id')+'-'+$(this).val()+',';
            });
            btn_target.addClass("disabled");

            $.ajax({
                url: "<?php echo url('add'); ?>",
                type: 'POST',
                data: datas,
                success : function(res){
                    btn_target.removeClass("disabled");
                    if( res.code == 1 ){
                        message(res.msg);
                        timeOut();
                    }else {
                        $('#add-tips').html(res.msg);
                    }
                },
                error : function (res) {
                    btn_target.removeClass("disabled")
                }
            });
        });

        //修改码商页面
        $('.edit-merchant').click(function () {
            var merchant_id = $(this).attr('id');

            $.ajax({
                type : "post",
                url : "<?php echo url('platform/getOneMerchant'); ?>",
                data:{merchant_id:merchant_id},
                dataType : "json",
                success : function(res){
                    $('.edit-name').val(res.data.name);
                    $('.edit-phone').val(res.data.phone);
                    $("input:radio[name=edit-switch][value="+res.data.switch+"]").prop("checked",true);
                    $('.opt-id').val(res.data.id);

                    var rate = res.data.rate;
                    $('.edit-rate').each(function(){
                        var id = $(this).attr('channel-id');
                        $(this).val(rate[id]);
                    });
                },
                error : function (res) {
                }
            });

            $('#myModal').modal('show');

        });

        //提交码商修改
        $(".submit-edit").click(function(){
            var btn_target = $(this);
            if(btn_target.hasClass("disabled")){
                message("正在处理!!请不要重复提交");return;
            }
            var merchant_id = $('.opt-id').val();
            var name = $('.edit-name').val();
            var pwd = $('.edit-pwd').val();
            var	phone = $('.edit-phone').val();
            var status = $('input:radio[name="edit-switch"]:checked').val();
            var rate = '';
            $('.edit-rate').each(function(){
                rate += $(this).attr('channel-id')+'-'+$(this).val()+',';
            });

            var msg = edit_validate(name,phone);
            if(msg != true){
                $('#add-tips').html(msg);return;
            }

            btn_target.addClass("disabled");

            var postData = {
                merchant_id:merchant_id,
                name:name,
                passwd:pwd,
                phone:phone,
                switch:status,
                rate:rate
            };

            $.ajax({
                type : "post",
                url : "<?php echo url('platform/editPlat'); ?>",
                data:postData,
                dataType : "json",
                success : function(res){
                    btn_target.removeClass("disabled");
                    if( res.status == 1 ){
                        message(res.msg,1,'reload');
                    }else {
                        $('#edit-tips').html(res.msg);
                    }
                },
                error : function (res) {
                    btn_target.removeClass("disabled")
                }

            });
        });

        function edit_validate(name,phone) {
            $msg = ''
            if ( name == '' ){
                $msg += "1:请填写账号昵称<br/>";
            }


            if ( phone == '' ){
                $msg += "3:请填写手机号码<br/>";
            }else{
                if(phone.length != 11){
                    $msg += "3:手机号码位数不对<br/>";
                }
            }

            if($msg == '') return true;
            return $msg;
        }
    })
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>