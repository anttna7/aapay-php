<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:61:"/data/aapay/public/../application/agent/view/index/index.html";i:1605549639;s:47:"./../application/agent/view/common/default.html";i:1572914448;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title><?php echo $setting['title']; ?>-代理</title>
	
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
			<DIV class=" pl30 pr30 pt10 pb20">
				<div class="clearfix bgf">
					<div class="fl ">
						<span class="jbico"></span>
						<span class="f30 pl10 pr10 v_m">可提现金额：</span>
						<b class="f40 v_m">¥ <?php echo $users['agents_balance']['balance']; ?></b>
						<span><a href="javascript:void(0)" class="showBalance blue" data-user_id="<?php echo session('agents.id'); ?>">余额明细</a></span>
					</div>
					<div class="fr pr20 pt20">
						<!--<a href="<?php echo url('user/order/userRecords'); ?>" class="blue f16"><i class="glyphicon glyphicon-list-alt"></i> 余额明细</a>-->
						<a href="javascript:void(0);" class=" btn btn-danger btn_tx ml10" data-toggle="modal" data-target="#users-withdrawal">提现</a>
					</div>
				</div>

				<div class="row ">
					<div class="col-lg-4 col-md-4 col-sm-6 pt30">
						<div class="home_box">
							<div class=" pb10 clearfix">
								<span class="fl f20">商户信息</span>
								<a href="<?php echo url('agent/index/userconfig'); ?>" class="fr btn btn-danger" >商户配置</a>
							</div>
							<table width="100%" class="table03 mt15">
								<tr>
									<td class="t_r">手机号码：</td>
									<td><?php echo $users['phone']; ?></td>
								</tr>
								<!--<tr>
									<td class="t_r">登录密码：</td>
									<td>12345678 <span class="blue pl10"><i class="glyphicon glyphicon-eye-close"></i> 不显示</span></td>
								</tr>-->
							</table>
						</div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 pt30">
						<div class="home_box">
							<div class=" pb10 clearfix">
								<span class="fl f20">系统公告</span>
							</div>
							<ul class="newslist mt15">
								<?php if(is_array($noticesList) || $noticesList instanceof \think\Collection || $noticesList instanceof \think\Paginator): $i = 0; $__LIST__ = $noticesList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
									<li>
										<a href="javascript:" data-toggle="modal" data-target="#myModal<?php echo $vo['id']; ?>">
											 <?php echo $vo['SubstrTitle']; ?>
										</a>
										<span style="float: right;"><?php echo $vo['create_time']; ?></span>
									</li>
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</ul>
						</div>
					</div>

					<?php if(is_array($noticesList) || $noticesList instanceof \think\Collection || $noticesList instanceof \think\Paginator): $i = 0; $__LIST__ = $noticesList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
					<div class="modal fade" id="myModal<?php echo $vo['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
						<div class="modal-dialog" style="width:60%">
							<div class="modal-content">
								<div class="modal-header modal-header1 pt30">
									<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
									<h4 class="modal-title f16 pl30 ">系统通知公告</h4>
								</div>
								<div class="modal-body">
									<div class="pl30 pr30 lh24">
										<?php echo htmlspecialchars_decode($vo['content']); ?>
									</div>
								</div>
								<div class="modal-footer modal-footer1 t_r pr30 pb30">
									<button type="button" class="btn btn-primary pl20 pr20" data-dismiss="modal">关闭</button>
								</div>
							</div><!-- /.modal-content -->
						</div><!-- /.modal -->
					</div>
					<?php endforeach; endif; else: echo "" ;endif; ?>

					<div class="col-lg-4 col-md-4 col-sm-6 pt30">
						<div class="home_box">
							<div class=" pb10 clearfix">
								<span class="fl f20">联系客服</span>
								<!--<a href="#" class="fr btn btn-danger" data-toggle="modal" data-target="#myModal" data-toggle="modal" data-target="#myModal">点击测试</a>-->
							</div>
							<dl class="kfdl">
								<dt class="blue f16"><img src="/static/agent/images/qq.svg"> <span class="v_m">QQ:<?php echo $service['qq_number']; ?></span></dt>
								<dd><?php echo $service['qq_desc']; ?></dd>
							</dl>
							<dl class="kfdl">
								<dt class="blue f16"><img src="/static/agent/images/tel.svg"> <span class="v_m">电话：<?php echo $service['phone']; ?></span></dt>
								<dd><?php echo $service['phone_desc']; ?></dd>
							</dl>
							<dl class="kfdl">
								<dt class="blue f16"><img src="/static/agent/images/email.svg"> <span class="v_m">邮箱：<?php echo $service['email']; ?></span></dt>
								<dd><?php echo $service['email_desc']; ?></dd>
							</dl>
						</div>
					</div>
					<!--<div class="col-lg-4 col-md-4 col-sm-6 pt30">-->
						<!--<div class="home_box">-->
							<!--<div class=" pb10 clearfix">-->
								<!--<span class="fl f20">接口：&lt;!&ndash;<?php echo $apiDomain; ?>&ndash;&gt;</span>-->
								<!--&lt;!&ndash;<a href="#" class="fr btn btn-danger">重置Token</a>&ndash;&gt;-->
							<!--</div>-->
							<!--<table width="100%" class="table03 mt15">-->
								<!--<tr>-->
									<!--<td class="t_r" width="100">接口文档：</td>-->
									<!--<td><a href="/apidemo.zip" class="btn btn-danger">点击下载</a></td>-->
								<!--</tr>-->
							<!--</table>-->
						<!--</div>-->
					<!--</div>-->
				</div>
			</DIV>
		</div>
		<!-- 模态框（Modal） -->
		<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header modal-header1">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title f16" id="myModalLabel">商户请求网关获得支付二维码Demo</h4>
					</div>
					<div class="modal-body">
						<div class="pl30 pr30">
							<table width="100%" class="table03">
								<tr>
									<td width="130" class="t_r">APPID：</td>
									<td>
										<input type="text" class="form-control" value="600104750">
									</td>
								</tr>
								<tr>
									<td class="v_t blue1 t_r">
										<div class="pt5">请求的接口地址：</div>
									</td>
									<td><input type="text" class="form-control" value="6425AEAB2C4E5EEFB9D5610B8CD23BDE">
									</td>
								</tr>
								<tr>
									<td class="blue1 t_r">商户S_KEY：</td>
									<td>
										<input type="text" class="form-control" value="6425AEAB2C4E5EEFB9D5610B8CD23BDE">
									</td>
								</tr>
								<tr>
									<td class="blue1 t_r">支付金额：</td>
									<td>
										<input type="text" class="form-control" value="1.00">
									</td>
								</tr>
								<tr>
									<td class="blue1 t_r v_t">
										<div class="pt10">支付方式：</div>
									</td>
									<td>
										<input type="text" class="form-control" value="1.00">
										<div class="f12 blue pt5">这个参数为服务版专用，公开版无需附带此参数</div>
									</td>
								</tr>
								<tr>
									<td class="blue1 t_r ">请求方式：</td>
									<td>
										<input type="text" class="form-control" value="扫码支付">
									</td>
								</tr>
								<tr>
									<td class="blue1 t_r">请求方式：</td>
									<td>
										<input type="text" class="form-control" value="服务版">
									</td>
								</tr>
							</table>
						</div>
					</div>
					<div class="modal-footer modal-footer1 clearfix">
						<button type="button" class="btn btn-default fl pl20 pr20" data-dismiss="modal">取消</button>
						<span class="fr">
							<button type="button" class="btn btn-danger pl20 pr20">发起支付</button>
						</span>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal -->
		</div>

<div class="modal fade" id="users-withdrawal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header modal-header1">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title f16" >余额提现</h4>
					</div>
					<div class="modal-body">
						<div class="pl30 pr30">
							<table width="100%" class="table01">
								<tr>
									<td class="v_t blue1 t_r">
										<div class="pt5 ">提现金额</div>
									</td>
									<td><input type="text" id="x-withdrawal-money" onchange="is_withdrawal()" name="withdrawal_money" class="form-control form-control01" placeholder="请输入金额">
										<div class="f12 pt5 yellow x-txt-return">输入金额</div>
									</td>
								</tr>
								<tr>
									<td class="v_t blue1 t_r">
										<div class="pt5 ">选择收款账户类型</div>
									</td>
									<td>
										<select class="form-control form-control01" name="bank_type" id="bank-type" onchange="user_bank()">
											<option value="0">请选择</option>
											<?php if(is_array($bankType) || $bankType instanceof \think\Collection || $bankType instanceof \think\Paginator): $k = 0; $__LIST__ = $bankType;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$bvo): $mod = ($k % 2 );++$k;?>
											<option value="<?php echo $k; ?>"><?php echo $bvo; ?></option>
											<?php endforeach; endif; else: echo "" ;endif; ?>
										</select>
									</td>
								</tr>
								<tr class="user-bank-list d_n">
								<td class="v_t blue1 t_r">
									<div class="pt5 ">选择收款账户</div>
								</td>
								<td id="td-bank-type">
									<select class="form-control form-control01" name="user-bank-type" id="user-bank-type">
										<option value="0">请选择</option>
									</select>
								</td>
								</tr>
								<?php if($users['is_use_google'] == 1): ?>
								<tr>
									<td class="v_t blue1 t_r">
										<div class="pt5 ">谷歌令牌</div>
									</td>
									<td><input type="text" id="googleCode" name="googleCode" class="form-control form-control01" placeholder="请输入谷歌令牌">
									</td>
								</tr>
								<?php endif; ?>

							</table>
						</div>
					</div>
					<div class="modal-footer modal-footer1 clearfix">
						<button type="button" class="btn btn-default fl pl20 pr20" data-dismiss="modal">取消</button>
						<span class="fr">
							<button type="button" id="users-withdrawal-yes" class="btn btn-primary pl20 pr20">确认提现</button>
						</span>
					</div>
				</div>
			</div>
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

<script>
$(function(){

    // 余额明细
    $('.showBalance').click(function () {
        var userId = $(this).data('user_id');
        layer.open({
            type: 2,
            title: '余额明细',
            shadeClose: true,
            shade: false,
            maxmin: true, //开启最大化最小化按钮
            area: ['80%', '90%'],
            content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?source=3&userId=" + userId
        });
    });

	$('#users-withdrawal-yes').click(function(){
        withdrawal_order();
	});

	// 公告弹出
	var isStick = "<?php echo $isStick; ?>";
	if (isStick == 1) {
		$("#myModal<?php echo $stickId; ?>").modal('show');
	}

	// 查看商户密钥
	$('.lookToken').click(function(){
		new Vue({
			created:function(){
				this.$prompt('请输入登录密码', '安全验证', {
					confirmButtonText: '确定',
					cancelButtonText: '取消',
				}).then(({ value }) => {
					$.ajax({
						url: "<?php echo url('Ajax/checkPasswd'); ?>",
						data: {"passwd": value},
						type: 'post',
						success: function (res) {
							if (res.code == 0) {
								message(res.msg, 2);
								return false;
							}
							$('.mch_key').text("<?php echo $users['mch_key']; ?>");
							$('.lookToken').remove();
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
	});

	$('.readBalance').click(function(){
		var userId = "<?php echo session('users.id'); ?>";
		layer.open({
			type: 2,
			title: '余额明细',
			shadeClose: true,
			shade: false,
			maxmin: true, //开启最大化最小化按钮
			area: ['80%', '90%'],
			content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?source=3&userId=" + userId
		});
	});

});

//校检用户提现金额
function is_withdrawal(){
    var money = $('#x-withdrawal-money').val(),
        apiurl = "<?php echo url('Withdrawal/isWithdrawal'); ?>";
    $.ajax({
        type: "GET",
        url: apiurl,
        data: {money:money},
        dataType: "json",
        success: function(res){
            $('.x-txt-return').html(res.msg);
            console.log(res.code);
        },
        error:function(data){
            console.log('系统异常');
        }
    });
}

//获取类型的账户
function user_bank(){
    var bank_type = $('#bank-type').val(),
        apiurl = "<?php echo url('Withdrawal/agentsBank'); ?>";
    $.ajax({
        type: "GET",
        url: apiurl,
        data: {bank_type:bank_type},
        dataType: "json",
        success: function(res){
            $('#user-bank-type').html(res.data);
            $('.user-bank-list').removeClass('d_n');
            console.log(res.code);
        },
        error:function(data){
            console.log('系统异常');
        }
    });
}

//确认提现
function withdrawal_order(){
    var money = $('#x-withdrawal-money').val(),
        user_bank_id = $('#user-bank-type').val(),
        bank_type = $('#bank-type').val(),
		googleCode = $('#googleCode').val(),
		is_use_google = "<?php echo $users['is_use_google']; ?>",
        apiurl = "<?php echo url('Withdrawal/withdrawalOrder'); ?>";
		//alert(bank_type);return;
    $.ajax({
        type: "GET",
        url: apiurl,
        data: {user_bank_id:user_bank_id,money:money,bank_type:bank_type, is_use_google:is_use_google, googleCode:googleCode},
        dataType: "json",
        success: function(res){
            if (res.code == 0) {
				message(res.msg, 2);
				return false;
			}
			$('#users-withdrawal').modal('hide');
            message(res.msg);
        },
        error:function(data){
            console.log('系统异常');
        }
    });
}
</script>

<script src="/static/common/js/jquery.cookie.js"></script>


</html>
