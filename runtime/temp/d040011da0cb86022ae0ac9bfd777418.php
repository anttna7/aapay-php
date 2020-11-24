<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:63:"/data/aapay/public/../application/admin/view/variable/data.html";i:1566626124;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>系统配置-数据管理</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">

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
		<!--<p class="mbx">首页 > 商户配置 </p>-->
		<div class="bgf p30">
			<p class="f18 pb10">系统配置</p>
			<div class="bgcolor  pb15">
				<p class="f18 blue1 pl15 pt15">数据管理</p>
				<form id="formVariable" action="" method="post">
				<table class="table01" width="585">

					<div id="app-select-date">
						<template>
							<div class="block">
								<span class="demonstration">删除数据时间节点（此操作删除数据不可恢复，请谨慎操作）：</span>
								<el-date-picker
										v-model="value"
										align="right"
										type="date"
										placeholder="选择日期"
										:picker-options="pickerOptions">
								</el-date-picker>
							</div>
						</template>
					</div>

					<tr>
						<td class="t_r"></td>
						<td>
							<input type="button" id="submitForm" value="删除" class="btn btn-danger">
						</td>
					</tr>

				</table>
				</form>
			</div>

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
	$(function () {
		// 时间选择器
		new Vue({
			created:function() {
				var MainDateSelect = {
					data() {
						return {
							pickerOptions: {
								disabledDate(time) {
									return time.getTime() > Date.now();
								},
								shortcuts: [{
									text: '一周前',
									onClick(picker) {
										const date = new Date();
										date.setTime(date.getTime() - 3600 * 1000 * 24 * 7);
										picker.$emit('pick', date);
									}
								}, {
									text: '一月前',
									onClick(picker) {
										const date = new Date();
										date.setTime(date.getTime() - 3600 * 1000 * 24 * 30);
										picker.$emit('pick', date);
									}
								}, {
									text: '三月前',
									onClick(picker) {
										const date = new Date();
										date.setTime(date.getTime() - 3600 * 1000 * 24 * 90);
										picker.$emit('pick', date);
									}
								}]
							},
							//value5: ["<?php echo input('start_time'); ?>", "<?php echo input('end_time'); ?>"],
							value: '',
						};
					}
				};
				var Ctor = Vue.extend(MainDateSelect);
				new Ctor().$mount('#app-select-date');
			}
		});

		// 保存
		$('#submitForm').click(function () {
			var time = $(".el-input__inner").val();

			new Vue({
				created:function(){
					this.$confirm('该时间之前的数据会被清空掉，请谨慎操作', '提示', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						type: 'info'
					}).then(() => {
						$.ajax({
							url: "<?php echo url('data'); ?>",
							type: 'post',
							data: {time : time},
							success: function (res) {
								if (res.code == 1) {
									message(res.msg);
								} else {
									message(res.msg, 3);
								}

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