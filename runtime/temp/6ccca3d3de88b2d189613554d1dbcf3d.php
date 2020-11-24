<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:61:"/data/aapay/public/../application/admin/view/rbac/google.html";i:1566626006;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>码商后台管理</title>
    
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
		<DIV class=" p20">
			<p class="mbx">首页 > 商户配置 </p>
			<div class="bgf p30">
				<p class="f18 pb10">商户配置</p>

				<div class="bgcolor  pb15">
					<p class="f18 blue1 pl15 pt15">谷歌验证</p>
					<table class="table01" width="585">
						<tr>
							<td width="100">第一步：开启谷歌验证 <span class="red">*</span></td>
							<td>
								<label class="radio-inline">
									<input type="radio" name="is_use_google" value="option1" id="openGoogle" <?php if($data['is_use_google'] == 1): ?>checked<?php endif; ?>>
									开启
								</label>
								<label class="radio-inline">
									<input type="radio" name="is_use_google" value="option2" id="closeGoogle" <?php if($data['is_use_google'] == 2): ?>checked<?php endif; ?>>
									禁用
								</label>
							</td>
						</tr>
						<tr id="googleToken">
							<td class="v_t">
								<div class="pt10">第二步：设置GOOGLE动态口令 <span class="red">*</span></div>
							</td>
							<td>
								<input type="text" class="form-control" value="<?php echo $data['google_token']; ?>" name="google_key" disabled>
								<div class="btn f12 pt5 blue" id="rendStr1" data-name="google_key">·生成秘钥</div>
							</td>
						</tr>
						<tr id="googleTokenSub">
							<td class="t_r"></td>
							<td>
								<input type="button" id="submitGoogle" value="保存秘钥" class="btn btn-primary">
							</td>
						</tr>

						<tr id="getCode" hidden>
							<td class="v_t">
								<div class="pt10">第三步：扫描二维码绑定GOOGLE口令用户 <span class="red">*</span></div>
							</td>
							<td>
								<div class="f12 pt5">1. 在手机应用里面搜索 Google Authenticator 下载安装</div>
								<div class="f12 pt5">2. 打开Google动态口令验证器APP扫码录入
									<!--<a href="javascript:" class="blue" id="getQrcode">点击获取二维码</a>-->
									<div id="getQrcode">
										<template>
											<el-button type="radio" @click="open3">点击获取二维码</el-button>
										</template>
									</div>
								</div>
								<div id="code"></div>
							</td>
						</tr>

					</table>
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


<script src="/static/common/js/jquery.qrcode.min.js"></script>
<script>
	$(function () {
		var datas = {};

		// 谷歌验证模块 js  =============================start
		var is_use_google = "<?php echo $data['is_use_google']; ?>";
		var isset = "<?php echo $data['google_token']; ?>";
		googleShow(is_use_google);
		function googleShow(status){
			if (status == 1) { // 开启谷歌验证
				$('#googleToken').show();
				$('#googleTokenSub').show();
				//$('#getCode').show();
			} else { // 关闭谷歌验证
				$('#googleToken').hide();
				$('#googleTokenSub').hide();
				$('#getCode').hide();
			}
		}

		// 点击开启谷歌验证
		$('#openGoogle').click(function () {
			loading();
			datas.value = 1;
			datas.table = 'admin';
			datas.param = 'is_use_google';
			datas.idValue = "<?php echo $data['id']; ?>";
			$.ajax({
				url: "<?php echo url('Ajax/editTableParam'); ?>",
				data: datas,
				type: 'post',
				success: function (res) {
					console.log(res);
					if (res == 1) {
						loading(0);
						googleShow(1);
					}
				}
			});

		});

		// 点击关闭谷歌验证
		$('#closeGoogle').click(function () {
			// 已经是禁用状态阻止请求
			if(is_use_google == 2)
				return false;
			new Vue({
				created:function(){
					this.$prompt('请输入登录密码', '安全验证', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						//inputPattern: /[\w!#$%&'*+/=?^_`{|}~-]+(?:\.[\w!#$%&'*+/=?^_`{|}~-]+)*@(?:[\w](?:[\w-]*[\w])?\.)+[\w](?:[\w-]*[\w])?/,
						//inputErrorMessage: '邮箱格式不正确'
					}).then(({ value }) => {
						$.ajax({
							url: "<?php echo url('Rbac/google'); ?>",
							data: {"passwd": value},
							type: 'post',
							success: function (res) {
								if (res.code == 0) {
									message(res.msg, 2);
									$("input:radio[name=is_use_google][value=option1]").prop("checked",true);
									return false;
								}
								googleShow(2);
							}
						});
					}).catch(() => {
						$("input:radio[name=is_use_google][value=option1]").prop("checked",true);
						this.$message({
							type: 'info',
							message: '取消输入'
						});
					});
				}
			});
		});

		// 生成谷歌密钥 createGoogleSecret
		// 如果第一次生成，可直接生成。如果已经生成过了，则需要验证口令
		$('#rendStr1').click(function () {
			var name = $(this).data('name');
			if (isset != '') {
				new Vue({
					created:function(){
						this.$prompt('重新生成密钥原来的将作废，你确定要重新生成吗', '安全验证-请输入口令', {
							confirmButtonText: '确定',
							cancelButtonText: '取消',
							//inputPattern: /[\w!#$%&'*+/=?^_`{|}~-]+(?:\.[\w!#$%&'*+/=?^_`{|}~-]+)*@(?:[\w](?:[\w-]*[\w])?\.)+[\w](?:[\w-]*[\w])?/,
							//inputErrorMessage: '邮箱格式不正确'
						}).then(({ value }) => {
							$.ajax({
								url: "<?php echo url('Ajax/checkGoogleAuth'); ?>",
								data: {"googleCode": value},
								type: 'post',
								success: function (res) {
									if (res.code == 0) {
										message(res.msg, 2);
									} else {
										message(res.msg);
										$("input[name=" + name + "]").val(res.data);
									}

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
			} else {
				new Vue({
					created:function(){
						this.$confirm('生成密钥后要记得保存！！！', '提示', {
							confirmButtonText: '确定',
							cancelButtonText: '取消',
							type: 'info'
						}).then(() => {
							$.ajax({
								url: "<?php echo url('Ajax/createGoogleSecret'); ?>",
								type: 'get',
								success: function (str) {
									message('动态口令生成成功');
									$("input[name=" + name + "]").val(str);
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
			}
		});

		// 保存谷歌秘钥 submitGoogle
		$('#submitGoogle').click(function () {
			loading();
			datas.value = $("input[name='google_key']").val();
			datas.table = 'admin';
			datas.param = 'google_token';
			datas.idValue = "<?php echo $data['id']; ?>";

			$.ajax({
				url: "<?php echo url('Ajax/editTableParam'); ?>",
				data: datas,
				type: 'post',
				success: function (res) {
					loading(0);
					if (res == 1) {
						$('#getCode').show();
						message('保存成功');
					} else {
						message('重新生成口令才能保存', 3);
					}
				}
			});
		});

		// 点击获取二维码
		var Main = {
			methods: {
				open3() {
					this.$prompt('请输入登录密码', '安全验证', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						//inputPattern: /[\w!#$%&'*+/=?^_`{|}~-]+(?:\.[\w!#$%&'*+/=?^_`{|}~-]+)*@(?:[\w](?:[\w-]*[\w])?\.)+[\w](?:[\w-]*[\w])?/,
						//inputErrorMessage: '邮箱格式不正确'
					}).then(({ value }) => {
						$.ajax({
							url: "<?php echo url('Ajax/getQRCodeGoogleUrl'); ?>",
							data: {"scene": "admin", "passwd": value},
							type: 'post',
							success: function (res) {
								if (res.code == 0) {
									message(res.msg, 2);
									return false;
								}
								message('二维码获取成功');
								$("#code").qrcode({
									render: "canvas",
									width: 300,
									height:300,
									text: decodeURIComponent(res.data)
								});
								$('#getQrcode').remove();
							}
						});
					}).catch(() => {
						this.$message({
							type: 'info',
							message: '取消输入'
						});
					});
				}
			}
		};
		var Ctor = Vue.extend(Main);
		new Ctor().$mount('#getQrcode');
		// 谷歌验证模块 js  =============================end

	});
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>