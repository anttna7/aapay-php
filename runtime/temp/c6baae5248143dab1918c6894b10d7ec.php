<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:72:"/data/aapay/public/../application/member/view/index/merchant_config.html";i:1566626006;s:48:"./../application/member/view/common/default.html";i:1574894982;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1" />
	<meta http-equiv="X-UA-Compatible" content="IE=9" />
	<title>码商后台管理</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/member/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
 <script src="http://apps.bdimg.com/libs/html5shiv/3.7/html5shiv.min.js"></script>
 <script src="http://apps.bdimg.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
	<style>
		.on ul {
			height: inherit !important;
		}
	</style>
</head>

<body>
	
	<div class="leftmenu">
		<a href="<?php echo url('index/index'); ?>">
			<div class="logo">
				<img src="<?php echo $setting['logo']; ?>"> <?php echo $setting['title']; ?>
			</div>
		</a>
		<ul id="x-nav">
			<li><a id="member_index_index" href="<?php echo url('member/index/index'); ?>"><i class="glyphicon glyphicon-home "></i>
					<span>首页</span></a></li>
			<li>
				<a href="#payOrder" class="nav-header collapsed" data-toggle="collapse">
					<i class="glyphicon glyphicon-list-alt"></i> <span>收款账号管理</span>
				</a>
				<ul id="payOrder" toggle="off" class="nav nav-list collapse secondmenu" >
					<li><a id="member_receivingaccount_signlist"
							href="<?php echo url('member/receivingAccount/signList'); ?>"><span>签约账号管理</span></a></li>
					<li><a id="member_receivingaccount_index"
							href="<?php echo url('member/receivingAccount/index'); ?>"><span>免签账号管理</span></a></li>
					<li><a id="member_receivingaccount_solidcode"
							href="<?php echo url('member/receivingAccount/solidCode'); ?>"><span>跑分固码管理</span></a></li>
				</ul>
			</li>
			<li>
				<a href="#order" class="nav-header collapsed" data-toggle="collapse">
					<i class="glyphicon glyphicon-usd collapsed"></i> 交易记录
				</a>
				<ul id="order" toggle="off" class="nav nav-list collapse secondmenu" >
					<li><a id="member_pay_order" href="<?php echo url('member/pay/order'); ?>"><span>历史订单</span></a></li>
					<li><a id="member_pay_nomatchorder" href="<?php echo url('member/pay/noMatchOrder'); ?>"><span>无匹配订单</span></a>
					</li>
				</ul>
			</li>
			<?php if(isset($setting['memberGrabSheet']) && $setting['memberGrabSheet'] == '1'): ?>
			<li>
				<a href="#member" class="nav-header collapsed" data-toggle="collapse">
					<i class="glyphicon glyphicon-open"></i> 抢单提现
				</a>
				<ul id="member" toggle="off" class="nav nav-list collapse secondmenu" >
					<li><a id="member_grabsheet_index" href="<?php echo url('member/GrabSheet/index'); ?>">抢单列表</a></li>
					<li><a id="member_grabsheet_mygraborder" href="<?php echo url('member/GrabSheet/myGrabOrder'); ?>">我的全额抢单</a>
					</li>
					<li><a id="member_grabsheet_mypartgraborder"
							href="<?php echo url('member/GrabSheet/myPartGrabOrder'); ?>">我的分发抢单</a></li>
				</ul>
			</li>
			<?php endif; ?>
			<li><a id="member_log_index" href="<?php echo url('member/Log/index'); ?>"><i class="glyphicon glyphicon-book"></i>
					<span>日志</span></a></li>
			<?php
					$status = 1;
					if( isset(session('merchants')['status']) ){
						$status = session('merchants')['status'];
					}
				if($status==2): ?>
			<li><a href="javascript:void(0)"><i class="glyphicon glyphicon-open"></i> <span>子商户</span></a>
				<ul class="d_n" toggle="off">
					<li><a id="member_merchant_index" href="<?php echo url('member/merchant/index'); ?>">子商户列表</a></li>
					<li><a id="member_merchant_record" href="<?php echo url('member/merchant/record'); ?>">交易流水</a></li>
				</ul>
			</li>
			<?php endif; ?>

			<li><a id="member_index_recharge" href="<?php echo url('member/index/recharge'); ?>"><i
						class="glyphicon glyphicon-list-alt "></i> <span>充值记录</span></a></li>

		</ul>
	</div>
	
	
	<div class="header">
		<div class="clearfix pl20 pr20">
			<div class="fr">
				<?php if(isset($setting['mustGoogleAuth']) && $setting['mustGoogleAuth'] == 1 &&
				session('merchants.noGoogleAuth')==1): ?><span class="red">请重新开启设置google口令，否则下次将无法登陆!!!</span><?php endif; ?>
				<a href="javascript:" id="clearCache">
					<i class="glyphicon glyphicon-refresh blue1" title="清除缓存"></i>
					清除缓存
				</a>
				<a href="<?php echo url('/member/index/merchantconfig'); ?>" class="pl10">
					<i class="glyphicon glyphicon-user"></i>
					<?php echo $member['name']; ?>
				</a>
				<a href="<?php echo url('/member/Login/logout'); ?>" class="blue pl10">退出登录</a>
			</div>
		</div>
	</div>
	

	
	<div class="contentbox">
		<DIV class=" p20">
			<p class="mbx">首页 > 商户配置 </p>
			<div class="bgf p30">
				<p class="f18 pb10">商户配置</p>
				<div class="bgcolor  pb15">
					<p class="f18 blue1 pl15 pt15">商户信息</p>
					<table class="table01" width="585">
						<tr>
							<td width="100">商户名字 <span class="red">*</span></td>
							<td><input type="text" class="form-control" value="<?php echo $name; ?>" name="mch_id" disabled></td>
						</tr>
						<tr>
							<td width="100">手机号 <span class="red">*</span></td>
							<td><input type="text" class="form-control" value="<?php echo $phone; ?>" name="mch_id" disabled></td>
						</tr>
						<!--<tr>
							<td width="100">APPID <span class="red">*</span></td>
							<td><input type="text" class="form-control" value="<?php echo $mch_id; ?>" name="mch_id" disabled></td>
						</tr>
						<tr>
							<td class="v_t">
								<div class="pt10">商户密钥 <span class="red">*</span></div>
							</td>
							<td>
								<input type="text" class="form-control" value="<?php echo $mch_key; ?>" name="mch_key" disabled>
								<a href="javascript:">
								<div class="f12 pt5 blue" id="rendStr" data-name="mch_key">·随机生成</div>
								</a>
							</td>
						</tr>-->
					</table>
				</div>
				<div class=" pb15">
					<p class="f18 blue1  pl15 pt15">接入配置</p>
					<table class="table01" width="585">
						<!--<tr>-->
							<!--<td width="120">条码过期时长</td>-->
							<!--<td>-->
								<!--<div class="input-group">-->
									<!--<input type="text" class="form-control" value="<?php echo $code_expiration; ?>" name="code_expiration">-->
									<!--<span class="input-group-addon bod" id="basic-addon2">秒</span>-->
								<!--</div>-->
							<!--</td>-->
						<!--</tr>-->
						<tr>
							<td>登录密码</td>
							<td>
								<input type="password" class="form-control" name="passwd">
							</td>
						</tr>
						<tr>
							<td class="t_r"></td>
							<td>
								<input type="button" id="submitForm" value="保存" class="btn btn-primary">
							</td>
						</tr>
					</table>
				</div>

				<div class=" pb15">
					<p class="f18 blue1  pl15 pt15">费率配置（1为100%）</p>
					<table class="table01" width="585">
						<?php if(is_array($rates) || $rates instanceof \think\Collection || $rates instanceof \think\Paginator): $i = 0; $__LIST__ = $rates;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
						<tr>
							<td width="120"><?php echo $vo['name']; ?></td>
							<td>
								<input type="text" class="form-control" value="<?php echo $vo['rate']; ?>" disabled style="width: 20%">
							</td>
						</tr>
						<?php endforeach; endif; else: echo "" ;endif; ?>
					</table>
				</div>

				<div class="bgcolor  pb15">
					<p class="f18 blue1 pl15 pt15">谷歌验证</p>
					<table class="table01" width="585">
						<tr>
							<td width="100">第一步：开启谷歌验证 <span class="red">*</span></td>
							<td>
								<label class="radio-inline">
									<input type="radio" name="is_use_google" value="option1" id="openGoogle" <?php if($is_use_google == 1): ?>checked<?php endif; ?>>
									开启
								</label>
								<label class="radio-inline">
									<input type="radio" name="is_use_google" value="option2" id="closeGoogle" <?php if($is_use_google == 2): ?>checked<?php endif; ?>>
									禁用
								</label>
							</td>
						</tr>
						<tr id="googleToken">
							<td class="v_t">
								<div class="pt10">第二步：设置GOOGLE动态口令 <span class="red">*</span></div>
							</td>
							<td>
								<input type="text" class="form-control" value="<?php echo $google_token; ?>" name="google_key" disabled>
								<div class="btn f12 pt5 blue" id="rendStr1" data-name="google_key">·生成秘钥</div>
							</td>
						</tr>
						<tr id="googleTokenSub">
							<td class="t_r"></td>
							<td>
								<input type="button" id="submitGoogle" value="保存秘钥" class="btn btn-primary">
							</td>
						</tr>

						<tr id="getCode">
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
	<script src="/static/common/js/common.js"></script>
	<!--element js-->
	<script src="/static/common/vue/vue.js"></script>
	<!--<script src="/static/common/vue/vue.js"></script>-->
	<script src="/static/common/element/index.js"></script>
	<!--element js-->
	<!--layer-->
	<script src="/static/common/layer/layer.js"></script>
	<!--layer-->

	<script>
		$(function () {
			setRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');
			selectRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');
		});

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
		})
	</script>

	
<script src="/static/common/js/jquery.qrcode.min.js"></script>
<script>
	$(function () {
		var datas = {};
		// 生成商户密钥
		$('#rendStr').click(function () {
			var name = $(this).data('name');
			new Vue({
				created:function(){
					this.$confirm('重新生成密钥会影响线上支付，你确定要修改吗', '提示', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						type: 'info'
					}).then(() => {
						$.ajax({
							url: "<?php echo url('/member/Ajax/randStr'); ?>",
							type: 'get',
							success: function (str) {
								message('密钥生成成功，保存就会生效');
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
		});

		// 商户配置保存提交
		$('#submitForm').click(function () {
			//datas.mch_id = $("input[name='mch_id']").val();
			datas.mch_key = $("input[name='mch_key']").val();
			//datas.code_expiration = $("input[name='code_expiration']").val();
			datas.passwd = $("input[name='passwd']").val();
			$.ajax({
				url: '',
				data: datas,
				type: 'post',
				success: function (res) {
					message(res.msg);
				}
			});
		});

		// 谷歌验证模块 js  =============================start
		var is_use_google = "<?php echo $is_use_google; ?>";
		googleShow(is_use_google);
		function googleShow(status){
			if (status == 1) { // 开启谷歌验证
				$('#googleToken').show();
				$('#googleTokenSub').show();
				$('#getCode').show();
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
			datas.table = 'merchants';
			datas.param = 'is_use_google';
			datas.idValue = "<?php echo $id; ?>";
			$.ajax({
				url: "<?php echo url('/member/Ajax/editTableParam'); ?>",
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
							url: "<?php echo url('index/closeGoogle'); ?>",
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
		$('#rendStr1').click(function () {
			var name = $(this).data('name');
			new Vue({
				created:function(){
					this.$confirm('重新生成密钥原来的口令将不可再使用，你确定要修改吗', '提示', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						type: 'info'
					}).then(() => {
						$.ajax({
							url: "<?php echo url('/member/Ajax/createGoogleSecret'); ?>",
							type: 'get',
							success: function (str) {
								message('动态口令生成成功，保存就会生效');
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
		});

		// 保存谷歌秘钥 submitGoogle
		$('#submitGoogle').click(function () {
			loading();
			datas.value = $("input[name='google_key']").val();
			datas.table = 'merchants';
			datas.param = 'google_token';
			datas.idValue = "<?php echo $id; ?>";

			$.ajax({
				url: "<?php echo url('/member/Ajax/editTableParam'); ?>",
				data: datas,
				type: 'post',
				success: function (res) {
					loading(0);
					if (res == 1) {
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
							data: {"scene": "merchants", "passwd": value},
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
<!-- <script>
	var url = location.href
	if(url.indexOf("noMatchOrder.do") >= 0 || url.indexOf("order.do") >= 0 ) {
		$('#pay').addClass('on')
		$('.on ul').removeClass('collapse')
		
	}
</script> -->

</html>