<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:61:"/data/aapay/public/../application/admin/view/login/index.html";i:1572918410;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
	<head>
		<meta charset="UTF-8" />
		<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
		<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
		<title><?php echo $setting['title']; ?>-管理后台</title>
		<link href="/static/admin/css/bootstrap.min.css" type="text/css" rel="stylesheet">
		<link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
		<style>
			html, body {
               height: 100%;
               width: 100%;
               min-width: 100%;
               position: relative;
            }
			@media screen  and (max-width: 750px){
				.f30{
					font-size: 4vw;
				}
				.f18{
					font-size: 3.7333vw;
				}
				.loginbox .btn{
					height: 10.6667vw;
				}
			}
		</style>
	</head>

	<body class="bgimg">
		<div class="loginbox clearfix">
			<div class="lo_left fl">
				<h4 class="f30"><img src="/static/admin/images/ln.svg"> <?php echo $setting['title']; ?></h4>
			</div>
			<div class="lo_right fr">
				<h2 class="f30 ">管理后台</h2>
				<h3 class="f18">请登录您的账号</h3>
				<div class="login_form">
					<div class="media p15 bb">
						<div class="media-left media-middle">
							<img class="media-object" src="/static/admin/images/lo_u.svg" alt="...">
						</div>
						<div class="media-body media-middle pl10">
							<h4 class="zh_t">管理账号 <span id="usernameDes" class="red"></span></h4>
							<input type="text" name="name" class="form_lo" placeholder="用户名">
						</div>
					</div>
					<div class="media p15 bb">
						<div class="media-left media-middle">
							<img class="media-object" src="/static/admin/images/lo_pas.svg" alt="...">
						</div>
						<div class="media-body media-middle pl10">
							<h4 class="zh_t">登录密码 <span id="passwdDes" class="red"></span></h4>
							<input type="password" name="passwd" class="form_lo" placeholder="密码">
						</div>
					</div>
					<div class="media p15 google_token" hidden>
						<div class="media-left media-middle">
							<img class="media-object" src="/static/admin/images/lo_pas.svg" alt="...">
						</div>
						<div class="media-body media-middle pl10">
							<h4 class="zh_t">谷歌口令 <span id="googleCodeDes" class="red"></span></h4>
							<input type="text" name="googleCode" class="form_lo" placeholder="谷歌口令">
						</div>
					</div>
				</div>
				<!--<p class="t_r pt20"><a href="#" class="blue1">忘记密码</a></p>-->
				<div class="pt20">
					<input type="button" id="submitForm" value="登录" class="btn btn_lo f16 btn-block">
				</div>
				<input type="hidden" id="token" name="__token__" value="<?php echo \think\Request::instance()->token(); ?>" />
			</div>
		</div>
	</body>
</html>

<script src="/static/common/js/jquery.min.js"></script>
<script>
	$(function () {
		// 登录按钮
		$('#submitForm').click(function () {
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
			var name = $("input[name='name']").val(), // 账号
				passwd = $("input[name='passwd']").val(), // 密码
				googleCode = $("input[name='googleCode']").val(), // 口令
				specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符
			//校验用户名
			if ($.trim(name).length < 1) {
				$('#usernameDes').text('请输入用户名');
				return false;
			} else if (specialStr.exec(name)) {
				$('#usernameDes').text('账号不能输入特殊字符`~!@#$%^&*+<>{}\\/\'[\\]');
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
							$('#usernameDes').html(res.msg);
						} else if (res.type == 'passwd') {
							$('#passwdDes').text(res.msg);
						} else if (res.type == 'googleCode') {
							$('#googleCodeDes').text(res.msg);
						}
						return false;
					} else if (res.code == -1) {
						$('.google_token').show();
					} else {
						window.location.href = res.data;
					}

				},
				error: function () {
					alert('网络错误');
				}
			})
		}
	});

</script>
