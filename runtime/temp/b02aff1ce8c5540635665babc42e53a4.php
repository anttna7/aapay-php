<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:66:"/data/aapay/public/../application/agent/view/user/user_config.html";i:1571333196;s:47:"./../application/agent/view/common/default.html";i:1572914448;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title>
商户配置
</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/agent/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
</head>

<body>
<!--左边菜单栏-->

<div class="leftmenu">
	<a href="<?php echo url('agent/index/index'); ?>">
	<div class="logo">
		<!--<img src="/static/agent/images/ln.svg"> 老牛支付-->
		<img src="<?php echo $setting['logo']; ?>"> <?php echo $setting['title']; ?>
	</div>
	</a>
	<ul>
		<li><a id="agent_index_index" href="<?php echo url('index/index'); ?>"><i class="glyphicon glyphicon-home "></i> <span>首页</span></a></li>
		<?php if($agentInfo['is_tid'] == '1'): ?>
		<li><a id="agent_agent_index" href="<?php echo url('agent/agent/index'); ?>"><img src="/static/agent/images/card.svg"><span>下级代理管理</span></a></li>
		<?php endif; ?>
		<li><a id="agent_merchant_index" href="<?php echo url('agent/merchant/index'); ?>"><img src="/static/agent/images/card.svg"><span>码商管理</span></a></li>
		<!--<li><a id="agent_user_index" href="<?php echo url('agent/users/index'); ?>"><img src="/static/agent/images/card.svg"><span>商户管理</span></a></li>-->
        <li><a id="agent_order_index" href="<?php echo url('agent/order/index'); ?>"><i class="glyphicon glyphicon-usd"></i> <span>交易记录</span></a></li>
		<li><a id="agent_bank_index" href="<?php echo url('bank/index'); ?>"><i class="glyphicon glyphicon-open"></i> <span>提现账号管理</span></a></li>
		<li><a id="agent_withdrawal_index" href="<?php echo url('withdrawal/index'); ?>"><i class="glyphicon glyphicon-open"></i> <span>提现管理</span></a></li>
		<!--<li><a id="agent_log_index" href="<?php echo url('log/index'); ?>"><i class="glyphicon glyphicon-book"></i> <span>日志</span></a></li>-->
	</ul>
</div>

<!--网站头部-->

<div class="header">
	<div class="clearfix pl20 pr20">
		<div class="fr">
			<?php if(isset($setting['mustGoogleAuth']) && $setting['mustGoogleAuth'] == 1  && session('agents.noGoogleAuth')==1): ?><span class="red">请重新开启设置google口令，否则下次将无法登陆!!!</span><?php endif; ?>
			<a href="javascript:" id="clearCache">
				<i class="glyphicon glyphicon-refresh blue1" title="清除缓存"></i>
				清除缓存
			</a>
			<a href="<?php echo url('/agent/index/userconfig'); ?>" class="pl10">
				<i class="glyphicon glyphicon-user red"></i>
				<?php echo session('agents.name'); ?>
			</a>
			<a href="<?php echo url('/agent/Login/logout'); ?>" class="red pl10">退出登录</a>
		</div>
	</div>
</div>

<!--网站主体-->

	<div class="contentbox">
		<DIV class=" p20">
			<p class="mbx">首页 > 商户配置 </p>
			<div class="bgf p30">
				<p class="f18 pb10">商户配置</p>
				<div class="bgcolor  pb15">
					<p class="f18 blue1 pl15 pt15">商户信息</p>
					<table class="table01" width="585">
						<!--<tr>
							<td width="100">APPID <span class="red">*</span></td>
							<td><input type="text" class="form-control" value="<?php echo $data['mch_id']; ?>" disabled></td>
						</tr>
						<tr>
							<td class="v_t">
								<div class="pt10">商户密钥 <span class="red">*</span></div>
							</td>
							<td>
								<input type="text" name="mch_key" id="mch_key" class="form-control" value="<?php echo $data['mch_key']; ?>" disabled>
								<div class="btn f12 pt5 blue" id="rendStr">·随机生成</div>
							</td>
						</tr>-->
						<tr>
							<td>登录密码</td>
							<td>
								<input type="password" name="passwd" class="form-control">
								<div class="f12 pt5 red">·不填表示不修改密码</div>
							</td>
						</tr>
						<tr>
							<td class="t_r"></td>
							<td>
								<input type="button" id="submitForm" value="保存" class="btn btn-danger">
							</td>
						</tr>
					</table>
				</div>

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



</body>


<script src="/static/common/js/jquery.min.js"></script>
<script src="/static/common/js/bootstrap.min.js"></script>
<script src="/static/common/js/common.js"></script>
<!--element js-->
<script src="/static/common/vue/vue.js"></script>
<script src="/static/common/element/index.js"></script>
<!--element js-->
<!--layer-->
<script src="/static/common/layer/layer.js"></script>
<!--layer-->
<script>
    $(function(){
        setRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');
        selectRel('<?php echo \think\Request::instance()->module(); ?>_<?php echo \think\Request::instance()->controller(); ?>_<?php echo \think\Request::instance()->action(); ?>');
		// 清除缓存
		$('#clearCache').click(function(){
			$.ajax({
				url: "<?php echo url('index/clearCache'); ?>",
				success: function (e) {
					if (e.code == 1) {
						message('清除缓存成功');
					}
				}
			});
		})
    });
</script>

<script src="/static/common/js/jquery.qrcode.min.js"></script>
<script>
	$(function () {
		var datas = {};
		// 生成商户密钥
		$('#rendStr').click(function () {
			new Vue({
				created:function(){
					this.$confirm('重新生成密钥会影响线上支付，你确定要修改吗', '提示', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						type: 'info'
					}).then(() => {
						$.ajax({
							url: "<?php echo url('Ajax/randStr'); ?>",
							type: 'get',
							success: function (str) {
								message('密钥生成成功，保存及时生效');
								$("input[name=mch_key]").val(str);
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
			//datas.mch_key = $("input[name='mch_key']").val();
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
		var is_use_google = "<?php echo $data['is_use_google']; ?>";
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
			datas.table = 'agents';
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
			var is_use_google ="<?php echo $data['is_use_google']; ?>";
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
							url: "<?php echo url('Ajax/createGoogleSecret'); ?>",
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
			datas.table = 'agents';
			datas.param = 'google_token';
			datas.idValue = "<?php echo $data['id']; ?>";

			$.ajax({
				url: "<?php echo url('Ajax/editTableParam'); ?>",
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
							data: {"scene": "agents", "passwd": value},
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


</html>
