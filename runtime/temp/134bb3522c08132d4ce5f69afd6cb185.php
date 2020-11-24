<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:62:"/data/aapay/public/../application/member/view/index/index.html";i:1574304882;s:48:"./../application/member/view/common/default.html";i:1574894982;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1" />
	<meta http-equiv="X-UA-Compatible" content="IE=9" />
	<title><?php echo $setting['title']; ?>-码商后台管理</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/member/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
<style>
	.fl {
		width: 50%;
	}
</style>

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
	

	
<link rel="stylesheet" href="/static/member/css/order.css">
<div class="contentbox">
	<DIV class=" pl30 pr30 pt10 pb20">
		<p class="mbx"><i class="glyphicon glyphicon-home"></i> 首页 </p>
		<div class="row walletTop">
				<div class="col-lg-9 col-md-9 col-sm-9 leftHow">
						<div class="fl">
							<p class="f24"><img src="/static/member/images/j_03.png"> <span class="v_m">账户余额：</span></p>
							<b class=" f40 v_m">¥ <?php echo $merchants['balance']; ?></b>
							<?php if($merchants['balance'] < 100): ?>
							<span class="tip">
								<i class="glyphicon glyphicon-exclamation-sign"></i> 温馨提示：账户余额偏低，负分系统将停机，停止你商户的收款功能
							</span>
							<?php endif; ?>
						</div>
						<div class="right">
							<a href="javascript:;" class="showBalance" data-user_id="<?php echo session('merchants.id'); ?>"><img src="/static/member/images/book.png" alt="">余额明细</a>

							<div class="button" data-toggle="modal" data-target="#myModal0367">充值</div>

						</div>
						<!-- <div class="fl">
							<p class="f24"><img src="/static/member/images/j_03.png"> <span class="v_m">可提现金额：</span></p>
							<b class=" f40 v_m">¥ <?php echo $merchants['withdrawal_money']; ?></b>
						</div> -->
						<!--<div class="fr t_r">-->
							<!--<div class="pb20 ">-->
								<!--<a href="<?php echo url('member/index/merchantRechargeDetails'); ?>" class="blue"><i class="glyphicon glyphicon-list-alt"></i> 充值明细</a>-->
							<!--</div>-->
							<!--<a href="#" id="recharge_del_data" class=" btn btn-success pl20 pr20" data-toggle="modal" data-target="#myModal0367">充值</a>-->
						<!--</div>-->
				</div>
				<div class="col-lg-3 col-md-3 col-sm-3">
					<div class="set"><a href="<?php echo url('index/MerchantConfig'); ?>">商户配置</a></div>
				</div>
			</div>

		<!-- 模态框（Modal） -->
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
	<div class="order">
		<div class="title">订单概况</div>
		<section>
			<div>
				<p>今日收款</p>
				<div><i>收款金额</i><span><?php echo $merchant['today_money']; ?></span></div>
				<div><i>手续费</i><span><?php echo $merchant['today_merchant_gain']; ?></span></div>
				<div><i>交易笔数</i><span><?php echo $merchant['today_num']; ?></span></div>
				<div><i>入金总额</i><span><?php echo $cashRecord['today_gold_entry']; ?></span></div>
				<div><i>出金总额</i><span><?php echo $cashRecord['today_gold_yield']; ?></span></div>
			</div>
			<div>
				<p>昨日收款</p>
				<div><i>收款金额</i><span><?php echo $merchant['yesterday_money']; ?></span></div>
				<div><i>手续费</i><span><?php echo $merchant['yesterday_merchant_gain']; ?></span></div>
				<div><i>交易笔数</i><span><?php echo $merchant['yesterday_num']; ?></span></div>
				<div><i>入金总额</i><span><?php echo $cashRecord['yesterday_gold_entry']; ?></span></div>
				<div><i>出金总额</i><span><?php echo $cashRecord['yesterday_gold_yield']; ?></span></div>
			</div>
			<div>
				<p>全部收款</p>
				<div><i>收款金额</i><span><?php echo $merchant['all_money']; ?></span></div>
				<div><i>手续费</i><span><?php echo $merchant['all_merchant_gain']; ?></span></div>
				<div><i>交易笔数</i><span><?php echo $merchant['all_num']; ?></span></div>
				<div><i>入金总额</i><span><?php echo $cashRecord['gold_entry']; ?></span></div>
				<div><i>出金总额</i><span><?php echo $cashRecord['gold_yield']; ?></span></div>
			</div>
		</section>
	</div>
		<div class="row ">
			<div class="col-lg-6 col-md-6 col-sm-6 pt30">
				<div class="home_box">
					<div class="f20 pb10">系统公告</div>
					<ul class="newslist">
						<?php if(is_array($noticesList) || $noticesList instanceof \think\Collection || $noticesList instanceof \think\Paginator): $i = 0; $__LIST__ = $noticesList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
						<li style="list-style:none;">
							<a href="#">
								<span class="" data-toggle="modal" data-target="#myModal<?php echo $vo['id']; ?>"><?php echo $vo['title']; ?></span>
								<span style="float: right;"><?php echo $vo['create_time']; ?></span>
							</a>
						</li>
						<?php endforeach; endif; else: echo "" ;endif; ?>
					</ul>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-sm-6 pt30">
				<div class="home_box">
					<div class="f20 pb10">联系客服</div>
					<dl class="kfdl">
						<dt>QQ:<?php echo $service['qq_number']; ?></dt>
						<dd><?php echo $service['qq_desc']; ?></dd>
					</dl>
					<dl class="kfdl">
						<dt>电话：<?php echo $service['phone']; ?></dt>
						<dd><?php echo $service['phone_desc']; ?></dd>
					</dl>
					<dl class="kfdl">
						<dt>邮箱：<?php echo $service['email']; ?></dt>
						<dd><?php echo $service['email_desc']; ?></dd>
					</dl>
				</div>
			</div>
		</div>
	</DIV>
</div>
<!-- 模态框（Modal） -->

<!--码商充值-->
<div class="modal fade" id="myModal0367" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f16" id="myModalLabel">商户充值 <span class="red">请联系客服获取转账账号</span></h4>
			</div>
			<div class="modal-body">
				<div class="pl30 pr30">
					<table width="100%" class="table01">
						<tr>
							<td width="90" class="t_r blue1">账号</td>
							<td>
								<?php echo $member['name']; ?>
							</td>
						</tr>
						<tr>
							<td class="v_t blue1 t_r">
								<div class="pt5">充值金额</div>
							</td>
							<td>
								<input type="number" id="money" class="form-control form-control01" placeholder="请输入金额" value="">
								<div class="f12 pt5 yellow">最低充值金额1000.00</div>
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
			<div class="modal-footer modal-footer1 clearfix">
				<!--<button type="button" class="btn btn-default fl pl20 pr20" data-dismiss="modal">取消</button>-->
				<span class="fr">
					<button type="button" id="click_recharge" class="btn btn-primary pl20 pr20">保存</button>
				</span>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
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

	
<script>
	$(function () {
		// 公告弹窗
		var isStick = "<?php echo $isStick; ?>";
		if (isStick == 1) {
			$("#myModal<?php echo $stickId; ?>").modal('show');
		}

		// 码商充值
		$("#click_recharge").click(function(){

			var money = $("#money").val();
			/*var type = $("#seach_type option:selected").val();
			var recharge_accounts_id = $('.showAccount').val();
			var account = $('.showAccount option:selected').text();*/

			if ( money < 1000 ){
				message('最低充值金额1000', 2);
				// $('#add-tips').html('请填写充值金额');
				return false;
			}

			$.ajax({
				type : "post",
				url : "<?php echo url('member/index/merchantRecharge'); ?>",
				data:{money : money},
				dataType : "json",
				success : function(res){
					console.log(res);
					if ( res.code != 1 ){
						$('#add-tips').html(res.msg);
						return false;
					}
					$('#add-tips').hide();

					$('#myModal0367').modal('hide');
					//window.open(res.url,"_blank");
					message(res.msg);
				},
				error : function (data) {
					console.log(data);
				}
			});
		});

		// 清除充值金额
		$('#recharge_del_data').click(function () {
			$("#money").val('');
			$('#add-tips').html('');
		});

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
				content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?&userId=" + userId
			});
		});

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