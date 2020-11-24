<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:62:"/data/aapay/public/../application/member/view/login/index.html";i:1572804884;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
	<meta charset="UTF-8" />
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title><?php echo $setting['title']; ?>-码商登录</title>
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/member/css/base_cwn.css" type="text/css" rel="stylesheet">
	<script src="/static/common/js/jquery.min.js"></script>
	<script src="/static/common/js/bootstrap.min.js"></script>
	<!--<script src="/static/common/js/common.js"></script>-->
	<style>
		@media screen and (max-width: 750px) {

			html,
			body {
				min-width: inherit;
			}

			.loginbox {
				width: 94.6667vw;
				box-sizing: border-box;
				background: #fff;
				border-radius: 5px;
				position: inherit;
				left: inherit;
				top: inherit;
				margin-left: inherit;
				margin-top: inherit;
				padding: 30px 40px;
			}
			.loginbox .form-control{
				border:none;
			}
			.bgimg {
				display: flex;
				align-items: center;
				justify-content: center;
			}
		}
	</style>
</head>

<body class="bgimg">
	<div class="loginbox">
		<h3 class="f20 t_c"><?php echo $setting['title']; ?>-登录</h3>
		<div class="login_txt">
			<input type="text" name="name" id="name" class="form-control" placeholder="用户名">
			<span id="usernameDes">*账号错误</span>
		</div>
		<div class="login_txt">
			<input type="password" name="passwd" id="passwd" class="form-control" placeholder="密码">
			<span id="passwdDes">*密码错误</span>
		</div>
		<div class="login_txt" hidden id="googleCodeDiv">
			<input type="text" name="googleCode" id="googleCode" class="form-control" placeholder="google口令">
			<span id="googleCodeDes">*口令错误</span>
		</div>
		<div class="pt30">
			<input type="button" id="submitForm" value="登 录" class="btn btn-primary f16 btn-block">
		</div>
		<input type="hidden" id="token" name="__token__" value="<?php echo \think\Request::instance()->token(); ?>" />
		<!--<p class="t_c pt30"><a href="#">忘记密码</a></p>-->
	</div>
</body>

<script type="text/javascript">
	$(function () {
		// 登录按钮
		$('#submitForm').click(function () {
			submitForm();
		});

		// 绑定回车事件
		document.onkeyup = function (e) {
			e = e || window.event;
			if (e.keyCode == 13) {
				submitForm();
			}
		};

		// 提交
		function submitForm() {

			var name = $('#name').val(), // 账号
				passwd = $('#passwd').val(), // 密码
				googleCode = $('#googleCode').val(), // 口令
				specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符

			//校验用户名
			if ($.trim(name).length < 1) {
				$('#usernameDes').text('请输入用户名');
				$('#name').parent().addClass('on');
				return false;
			} else if (specialStr.exec(name)) {
				$('#usernameDes').text('账号不能输入特殊字符`~!@#$%^&*+<>{}\\/\'[\\]');
				$('#name').parent().addClass('on');
				return false
			} else {
				$('#name').parent().removeClass('on');
			}

			//校验密码
			if (passwd.length < 6 || passwd.length > 20) {
				$('#passwdDes').text('请输入6到20位的密码');
				$('#passwd').parent().addClass('on');
				return false;
			} else if (specialStr.exec(passwd)) {
				$('#passwdDes').text('密码不能输入特殊字符`~!@#$%^&*+<>{}\\/\'[\\]');
				$('#passwd').parent().addClass('on');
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
						if (res.type == 'name') {
							$('#usernameDes').text(res.msg);
							$('#name').parent().addClass('on');
						} else if (res.type == 'passwd') {
							$('#passwdDes').text(res.msg);
							$('#passwd').parent().addClass('on');
						} else if (res.type == 'googleCode') {
							$('#googleCodeDes').text(res.msg);
							$('#googleCode').parent().addClass('on');
						}
						return false;
					} else if (res.code == -1) {
						$('#name').attr("readonly", "readonly");
						$('#passwd').attr("readonly", "readonly");
						$('#googleCodeDiv').show();
						return false;
						//window.location.href = '/member/index/index';
					}
					window.location.href = res.data;
				},
				error: function () {
					alert('网络错误');
				}
			})
		}
	});
</script>
<script>
		try {
		  // 禁用双击缩放
		  document.addEventListener("touchstart", function (event) {
			if (event.touches.length > 1) {
			  event.preventDefault();
			}
		  });
		  var lastTouchEnd = 0;
		  document.addEventListener(
			"touchend",
			function (event) {
			  var now = new Date().getTime();
			  if (now - lastTouchEnd <= 300) {
				event.preventDefault();
			  }
			  lastTouchEnd = now;
			},
			false
		  );
		  // 禁用双指手势操作
		  document.addEventListener("gesturestart", function (event) {
			event.preventDefault();
		  });
		} catch (error) { }
	  </script>
</html>