<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:60:"/data/aapay/public/../application/user/view/login/index.html";i:1573085698;s:51:"./../application/user/view/common/phoneDefault.html";i:1572917926;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
	<meta charset="UTF-8" />
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title><?php echo $setting['title']; ?>-商户登录</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/user/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<style>
		.phoneContent {
			display: none;
		}

		.submitForm {
			width: 100%;
			height: 44px;
			background: linear-gradient(to right, #f14a5b, #ca2b3f);
			color: #fff;
			border-radius: 0;
		}

		@media screen and (max-width: 750px) {

			html,
			body {
				min-width: inherit;
			}

			.pc {
				display: none;
			}

			.phoneContent {
				position: fixed;
				left: 0;
				top: 0;
				display: flex;
				width: 100%;
				height: 100%;
				align-items: center;
				justify-content: center;
			}

			.phone {
				background: #fff;
				padding: 20px;
				border-radius: 5px;
				width: 93.3333vw;
			}

			.loginbox {
				width: 66.6667vw;
				position: inherit;
				left: inherit;
				top: inherit;
				margin-left: inherit;
				margin-top: inherit;
			}


		}
	</style>
	<!--element css-->
	
<link href="/static/user/css/login.css" type="text/css" rel="stylesheet">
<style>
	.loginbox .form-control {
		border-right: none;
		border-left: none;
		border-top: none
	}
</style>

</head>

<body class="bgimg">
<!--网站主体-->

<div class="loginbox clearfix">
	<div class="lo_left fl">
		<h4 class="f30"><img src="<?php echo $setting['logo']; ?>" style="width: 100px"> <?php echo $setting['title']; ?></h4>
		<ul>
			<li>免签约</li>
			<li>微信收款</li>
			<li>支付宝收款</li>
		</ul>
		<!--<p>咨询QQ： <?php echo $qq; ?></p>-->
	</div>
	<div class="lo_right fr pc">
		<h2 class="f30 ">账号登录/注册</h2>
		<div class="f12 c_9 pt30 user-name-txt">账号/手机号</div>
		<div class="login_txt">
			<input type="text" name="userName" class="form-control" placeholder="用户名">
		</div>
		<div class="user-pass">
			<div class="f12 c_9 pt30 user-pass-txt">密码</div>
			<div class="login_txt">
				<input type="password" name="password" class="form-control" placeholder="密码">
				<!--<span class="eye"></span>-->
			</div>
			<div class="google_token" hidden>
				<div class="f12 c_9 pt30 user-pass-txt">谷歌口令</div>
				<div class="login_txt">
					<input type="number" name="googleCo" class="form-control" placeholder="请输入口令">
				</div>
			</div>
			<div class="pt30 mt15">
				<input type="button" class="submitForm" value="登录/注册" class="btn btn_lo f16 btn-block">
			</div>
		</div>
		<p class="pt30 login-action">
			<!--<a href="#" class="blue">忘记密码</a>-->
		</p>
	</div>
	<div class="phoneContent">
		<div class="phone">
			<h2 class="f15 ">账号登录/注册</h2>
			<div class="login_txt">
				<input type="text" name="name" class="form-control" placeholder="用户名">
			</div>
			<div class="user-pass">
				<div class="login_txt">
					<input type="password" name="passwd" class="form-control" placeholder="密码">
					<!--<span class="eye"></span>-->
				</div>
				<div class="google_token" hidden>
					<div class="f12 c_9 pt15 user-pass-txt">谷歌口令</div>
					<div class="login_txt">
						<input type="number" name="googleCode" class="form-control" placeholder="请输入口令">
					</div>
				</div>
				<div class="pt15 mt15">
					<input type="button" class="submitForm" value="登录/注册" class="btn btn_lo f14 btn-block">
				</div>
			</div>
			<p class="pt0 login-action">
				<!--<a href="#" class="blue">忘记密码</a>-->
			</p>
		</div>
	</div>
	<input type="hidden" id="token" name="__token__" value="<?php echo \think\Request::instance()->token(); ?>" />
</div>

<!--网站主体-->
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
	var myAuto = document.getElementById('myaudio');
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


		{ if session('users.id') > 0}
		withdrawalData();
		setInterval(withdrawalData, 20000);
		{
			/if}
		});

	function withdrawalData() {
		$.ajax({
			url: "<?php echo url('index/getWithdrawal'); ?>",
			success: function (e) {
				if (e.code == 1) {
					myAuto.play();
					notice(e.msg);
				} else {
					myAuto.pause();
				}
			}
		});
	}

</script>
<!--js-->
<script >
	$(function () {
		// 登录按钮
		$('.submitForm').click(function () {
			submitForm();
		});

		// 绑定回车事件
		document.onkeyup = function(e){
			e = e || window.event;
			if(e.keyCode == 13){
				submitForm();
			}
		};

		// 提交
		function submitForm () {
			var name = $("input[name='name']").val()|| $("input[name='userName']").val(), // 账号
					passwd = $("input[name='passwd']").val()|| $("input[name='password']").val(), // 密码
					googleCode = $("input[name='googleCode']").val()|| $("input[name='googleCo']").val(), // 口令
					specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符
			//校验用户名
			if ($.trim(name).length < 1) {
				message('请输入用户名', 2);
				return false;
			} else if (specialStr.exec(name)) {
				message('账号不能输入特殊字符', 2);
				return false
			} else {
				$('#name').parent().removeClass('on');
			}

			//校验密码
			if (passwd.length < 6 || passwd.length > 20) {
				message('请输入6到20位的密码', 2);
				return false;
			} else if (specialStr.exec(passwd)) {
				message('密码不能输入特殊字符', 2);
				return false
			} else {
				$('#passwd').parent().removeClass('on');
			}

			var datas = {};
			datas.name = name;
			datas.passwd = passwd;
			if (googleCode) {
				datas.googleCode = googleCode;
			}
			datas.__token__ = $('#token').val();
			$.ajax({
				url: "<?php echo url('userLogin'); ?>",
				type: 'post',
				data: datas,
				success: function (res) {
					$('#token').val(res.data);
					if (res.code == 0) {
						message(res.msg, 2);
						return false;
					} else if (res.code == -1) {
						$('.google_token').show();
					} else {
						message('登录成功');
						window.location.href = res.data;
					}

				},
				error: function () {
					message('网络错误');
				}
			})
		}
	});
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</html>