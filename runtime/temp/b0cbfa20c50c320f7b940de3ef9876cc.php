<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:60:"/data/aapay/public/../application/admin/view/rbac/index.html";i:1566626006;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>权限管理</title>
    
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
				<span class="fl f16 pt5">管理员列表</span>
				<a href="#" class="btn btn-primary fr addAdmin" data-toggle="modal" data-target="#addAdmin">添加管理员</a>
			</p>
			<table class="table table01 table-striped f12">
				<tbody>
				<tr>
					<th>编号</th>
					<th>平台名字</th>
					<th>账号名称</th>
					<th>手机号码</th>
					<th>是否启用</th>
					<th>上次登录IP</th>
					<th>上次登录时间</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td><?php echo $vo['platform_name']; ?></td>
					<td><?php echo $vo['name']; ?></td>
					<td><?php echo $vo['phone']; ?></td>
					<td><?php echo $vo['SwitchShow']; ?></td>
					<td><?php echo $vo['login_ip']; ?></td>
					<td><?php if($vo['login_time']): ?> <?php echo date('Y-m-d H:i:s', $vo['login_time']); endif; ?></td>
					<td>
						<!--<a href="#" class="qdbtn mr10" data-toggle="modal" data-target="#modals-form">查看权限</a>-->
						<a href="javascript:" data-id="<?php echo $vo['id']; ?>" class="qdbtn mr10 editAdmin">编辑</a>
						<a href="javascript:" data-id="<?php echo $vo['id']; ?>" class="qdbtn mr10 readRole">管理权限</a>
						<a href="javascript:void(0);" class="qdbtn qdbtn1 mr10 del-click" id-dei="<?php echo $vo['id']; ?>">删除</a>
					</td>

				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
				</tbody>
			</table>
			<!--分页==========================s-->
			<nav aria-label="Page navigation" class="t_r">
				<?php echo $page; ?>
			</nav>
			<!--分页==========================e-->
	</div>
	</DIV>

	<div id="modals-form" class="modal fade" aria-hidden="true">
		<!--查看用户权限-->
	</div>

	<div class="modal fade" id="addAdmin" aria-hidden="true">
		<!--新增/编辑管理员-->
	</div>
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
	// 查看用户权限
	$('.readRole').click(function() {
		//$("#modals-form").modal('show');
		var datas = {};
		datas.id = $(this).data('id');
		$.ajax({
			url: "<?php echo url('readRole'); ?>",
			type: 'POST',
			data: datas,
			success: function(res) {
				$('#modals-form').empty();
				$('#modals-form').append(res);
				$("#modals-form").modal('show');
			}
		});
	});

	// 新增管理员页面
	$('.addAdmin').click(function() {
		addEditAdmin(0, "<?php echo url('rbac/addAdmin'); ?>");
	});

	// 编辑管理员页面
	$('.editAdmin').click(function() {
		var adminId = $(this).data('id');
		addEditAdmin(adminId, "<?php echo url('rbac/editAdmin'); ?>");
	});

	// 请求获取用户信息
	function addEditAdmin(adminId, url) {
		$.ajax({
			url: url,
			type: 'GET',
			data: {"adminId" : adminId},
			success: function(res) {
				if (res.code == 1) {
					$('#addAdmin').empty();
					$('#addAdmin').append(res.data);
					$("#addAdmin").modal('show');
					return false;
				}
				message(res.msg, 2);
			}
		});
	}

	// 删除
	$(".del-click").click(function(){
		var id = $(this).attr('id-dei');
		new Vue({
			created:function(){
				this.$confirm('确实要删除吗？', '提示', {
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
						url : "<?php echo url('rbac/del'); ?>",
						data:{id:id},
						dataType : "json",
						success : function(res){
							//console.log(res);
							if( res.code != 1 ){
								message(res.msg,2);
							} else {
								message(res.msg, 1, 'reload');
							}
						},
						error : function (data) {
							message('操作异常！请重新操作!',2);
							history.go(0);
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

	});
})
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>