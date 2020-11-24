<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:60:"/data/aapay/public/../application/user/view/index/index.html";i:1571333196;s:46:"./../application/user/view/common/default.html";i:1573086614;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title><?php echo $setting['title']; ?>-盘口</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/user/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<style>
		.leftmenu>ul ul li a:hover{
			color: brown;
			background: none;
		}
	</style>
	<!--element css-->
	
</head>

<body>
<!--左边菜单栏-->

<div class="leftmenu">
	<a href="<?php echo url('user/index/index'); ?>">
		<div class="logo">
			<!--<img src="/static/user/images/ln.svg"> 老牛支付-->
			<img src="<?php echo $setting['logo']; ?>"> <?php echo $setting['title']; ?>
		</div>
	</a>
	<ul id="x-nav">
		<li><a id="user_index_index" href="<?php echo url('user/index/index'); ?>"><i class="glyphicon glyphicon-home "></i> <span>首页</span></a></li>
		<li><a id="user_bank_index" href="<?php echo url('user/Bank/index'); ?>"><img src="/static/user/images/card.svg"><span>银行卡管理</span></a></li>
		<li><a id="user_order_index" href="<?php echo url('user/order/index'); ?>"><i class="glyphicon glyphicon-usd"></i> <span>交易记录</span></a></li>
		<!-- <li><a  href="javascript:void(0)"><i class="glyphicon glyphicon-open"></i> <span>提现管理</span></a>
			<ul class="d_n" toggle="off">
				<li><a id="user_withdrawal_index" href="<?php echo url('user/withdrawal/index'); ?>"><span>全额抢单列表</span></a></li>
				<li><a id="user_withdrawal_indexsplit" href="<?php echo url('user/withdrawal/indexSplit'); ?>"><span>分发抢单列表</span></a></li>
			</ul>
		</li> -->
		<li>
			<a href="#member" class="nav-header collapsed" data-toggle="collapse">
				<i class="glyphicon glyphicon-open"></i> <span>提现管理</span>
			</a>
			<ul id="member" toggle="off" class="nav nav-list collapse secondmenu" >
				<li><a id="user_withdrawal_index" href="<?php echo url('user/withdrawal/index'); ?>"><span>全额抢单列表</span></a></li>
				<li><a id="user_withdrawal_indexsplit" href="<?php echo url('user/withdrawal/indexSplit'); ?>"><span>分发抢单列表</span></a></li>
			</ul>
		</li>
		<li><a id="user_log_index" href="<?php echo url('user/log/index'); ?>"><i class="glyphicon glyphicon-book"></i> <span>日志</span></a></li>
	</ul>
</div>


<!--网站头部-->

<div class="header">
	<div class="clearfix pl20 pr20">
		<div class="fr">
			<?php if(isset($setting['mustGoogleAuth']) && $setting['mustGoogleAuth'] == 1  && session('users.noGoogleAuth')==1): ?><span class="red">请重新开启设置google口令，否则下次将无法登陆!!!</span><?php endif; ?>
			<a href="javascript:" id="clearCache">
				<i class="glyphicon glyphicon-refresh blue1" title="清除缓存"></i>
				清除缓存
			</a>
			<a href="<?php echo url('/user/index/userconfig'); ?>" class="pl10">
				<i class="glyphicon glyphicon-user red"></i>
				<?php echo session('users.name'); ?>
			</a>
			<a href="<?php echo url('/user/Login/logout'); ?>" class="red pl10">退出登录</a>
		</div>
	</div>
	<audio src="/static/common/video/msg2.mp3" id="myaudio"></audio>
</div>


<!--网站主体-->

<style>
	.order{
		padding: 30px;
		margin: 30px;
		background: #fff;

	}
	.order .title{
		font-size: 24px;
		color: #000;
		margin-bottom: 20px;
	}
	.order section{
		display: flex;
	}
	.order section>div{
		flex:1;
		border: 1px solid #E4EAED;
		padding: 30px;
		background: #FBFDFF;
	}
	.order section>div:nth-of-type(2n+2){
		background: #fff;
		border-right:  none;
		border-left:  none;
	}
	.order section p{
		font-size: 24px;
		margin-bottom: 30px;
	}
	.order section>div div{
		font-size: 20px;
		display: flex;
		line-height: 24px;
		color: #666666;
		margin-bottom: 20px;
	}
	.order section i{
		font-style: normal;
		width: 110px;
	}
	.order section>div span{
		font-size: 24px;
		color: #000;
		font-weight: bold;
	}
	.order section>div .num{
		font-weight: normal;
		color: #0091FF;
	}
	.info{
		margin: 0 30px;
	}
</style>

	<div class="contentbox">
			<DIV class=" pl30 pr30 pt10 pb20">
				<div class="clearfix bgf">
					<div class="fl ">
						<span class="jbico"></span>
						<span class="f30 pl10 pr10 v_m">可提现金额：</span>
						<b class="f40 v_m">¥ <?php echo $users['users_balance']['balance']; ?></b>
					</div>
					<div class="fr pr20 pt20">
						<!--<a href="<?php echo url('user/order/userRecords'); ?>" class="blue f16"><i class="glyphicon glyphicon-list-alt"></i> 余额明细</a>-->&nbsp;
						<a href="javascript:" class="blue f16 readBalance"><i class="glyphicon glyphicon-list-alt"></i> 余额明细</a>
						<a href="javascript:void(0);" class=" btn btn-danger btn_tx ml10" data-toggle="modal" data-target="#users-withdrawal">提现</a>
					</div>
				</div>
			</DIV>
			<div class="order">
				<div class="title">交易订单</div>
				<section>
					<div>
						<p>今日收入</p>
						<div><i>收入金额</i><span><?php echo $money['today_money']; ?></span></div>
						<div><i>手续费</i><span><?php echo $money['today_fees']; ?></span></div>
						<div><i>订单数量</i><span><?php echo $money['today_num']; ?></span></div>
					</div>
					<div>
						<p>昨日订单</p>
						<div><i>收入金额</i><span><?php echo $money['yesterday_money']; ?></span></div>
						<div><i>手续费</i><span><?php echo $money['yesterday_fees']; ?></span></div>
						<div><i>订单数量</i><span><?php echo $money['yesterday_num']; ?></span></div>
					</div>
					<div>
						<p>全部收入</p>
						<div><i>收入金额</i><span><?php echo $money['all_money']; ?></span></div>
						<div><i>手续费</i><span><?php echo $money['all_fees']; ?></span></div>
						<div><i>订单数量</i><span><?php echo $money['all_num']; ?></span></div>
					</div>
				</section>
			</div>
			<div class="order d_n">
				<div class="title">流水统计</div>
				<section>
					<div>
						<div><i>今日入金总额</i><span><?php echo $cashRecord['today_gold_entry']; ?></span></div>
						<div><i>今日出金总额</i><span><?php echo $cashRecord['today_gold_yield']; ?></span></div>
					</div>
					<div>
						<div><i>昨日入金总额</i><span><?php echo $cashRecord['yesterday_gold_entry']; ?></span></div>
						<div><i>昨日出金总额</i><span><?php echo $cashRecord['yesterday_gold_yield']; ?></span></div>
					</div>
					<div>
						<div><i>全部入金总额</i><span><?php echo $cashRecord['gold_entry']; ?></span></div>
						<div><i>全部出金总额</i><span><?php echo $cashRecord['gold_yield']; ?></span></div>
					</div>
					<div>
						<div><i>提现成功</i><span><?php echo $cashRecord['grab_sheet_ok']; ?></span> / <span class="num"><?php echo $cashRecord['grab_sheet_ok_number']; ?>笔</span></div>
						<div><i>提现处理中</i><span><?php echo $cashRecord['grab_sheet_no']; ?></span> / <span class="num"><?php echo $cashRecord['grab_sheet_no_number']; ?>笔</span></div>
					</div>
				</section>
			</div>
			<DIV class="info">
				<div class="row ">
					<div class="col-lg-4 col-md-4 col-sm-6 pt30">
						<div class="home_box">
							<div class=" pb10 clearfix">
								<span class="fl f20">商户信息</span>
								<a href="<?php echo url('user/index/userconfig'); ?>" class="fr btn btn-danger" >商户配置</a>
							</div>
							<table width="100%" class="table03 mt15">
								<tr>
									<td class="t_r" width="100">APPID：</td>
									<td><?php echo $users['mch_id']; ?></td>
								</tr>
								<tr>
									<td class="t_r">商户密钥：</td>
									<td><span class="mch_key">********************************</span><span class="btn blue pl10 lookToken"><i class=" glyphicon glyphicon-eye-open" title="查看"></i>显示</span></td>
								</tr>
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
								<dt class="blue f16"><img src="/static/user/images/qq.svg"> <span class="v_m">QQ:<?php echo $service['qq_number']; ?></span></dt>
								<dd><?php echo $service['qq_desc']; ?></dd>
							</dl>
							<dl class="kfdl">
								<dt class="blue f16"><img src="/static/user/images/tel.svg"> <span class="v_m">电话：<?php echo $service['phone']; ?></span></dt>
								<dd><?php echo $service['phone_desc']; ?></dd>
							</dl>
							<dl class="kfdl">
								<dt class="blue f16"><img src="/static/user/images/email.svg"> <span class="v_m">邮箱：<?php echo $service['email']; ?></span></dt>
								<dd><?php echo $service['email_desc']; ?></dd>
							</dl>
						</div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 pt30">
						<div class="home_box">
							<div class=" pb10 clearfix">
								<span class="fl f20">接口：<!--<?php echo $apiDomain; ?>--></span>
								<!--<a href="#" class="fr btn btn-danger">重置Token</a>-->
							</div>
							<table width="100%" class="table03 mt15">
								<tr>
									<td class="t_r" width="100">接口文档：</td>
									<td><a href="/apidemo.zip" class="btn btn-danger">点击下载</a></td>
								</tr>
							</table>
						</div>
					</div>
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
							<table width="100%" class="table01" id="appTable">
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
										<div class="pt5 ">是否允许分开抢单</div>
									</td>
									<td>
										<label>
											<input type="radio" name="is_split" value="1">是
										</label>
										<label>
											<input type="radio" name="is_split" value="0" checked>否
										</label>
										<div class="f12 pt5 yellow">金额太大建议选择‘是’</div>
									</td>
								</tr>
								<tr>
									<td class="v_t blue1 t_r">
										<div class="pt5 ">选择收款账户类型</div>
									</td>
									<td>
										<select class="form-control form-control01" name="bank_type" id="bank-type" @change="checkType">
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
									<div>
										<template>
											<el-select v-model="inputValue" filterable placeholder="请选择">
												<el-option
														v-for="item in options"
														:key="item.value"
														:label="item.label"
														:value="item.value">
												</el-option>
											</el-select>
										</template>
									</div>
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
							<?php if($showIp == 1): ?>
							<button type="button" class="btn btn-primary pl20 pr20" onclick="writeIp()">提现白名单申请</button>&nbsp;&nbsp;&nbsp;&nbsp;
							<?php endif; ?>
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
	var myAuto = document.getElementById('myaudio');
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
		});


		<?php if(session('users.id')>0): ?>
		withdrawalData();
		setInterval(withdrawalData,20000);
		<?php endif; ?>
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

<script>
$(function(){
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
			content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?source=2&userId=" + userId
		});
	});

});

//校检用户提现金额
function is_withdrawal(){
    var money = $('#x-withdrawal-money').val(),
        apiurl = "<?php echo url('user/Withdrawal/isWithdrawal'); ?>";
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

//确认提现
function withdrawal_order(){
    var money = $('#x-withdrawal-money').val(),
		is_split =	$(':radio[name="is_split"]:checked').val(),
        //user_bank_id = $('#user-bank-type').val(),
		user_bank_id = appTable.inputValue,
        bank_type = $('#bank-type').val(),
		googleCode = $('#googleCode').val(),
		is_use_google = "<?php echo $users['is_use_google']; ?>",
        apiurl = "<?php echo url('user/Withdrawal/withdrawalOrder'); ?>";
    $.ajax({
        type: "GET",
        url: apiurl,
        data: {user_bank_id:user_bank_id,money:money,bank_type:bank_type, is_use_google:is_use_google, googleCode:googleCode, is_split: is_split},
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

function writeIp(){
    //询问框
	var ip = "<?php echo getIp(); ?>";
    layer.confirm('提现需要在已绑定白名单的IP电脑上进行操作，否则无法进行提现。提现前请确认本机是否已绑定白名单。您当前的IP：<b>'+ip+'</b>', {
        title:'提现需要设置白名单，管理员审核',
        btn: ['确定申请','取消申请'] //按钮
    }, function(){
        $.ajax({
            type: "POST",
            url: "<?php echo url('Withdrawal/withdrawalIp'); ?>",
            data: {ip:ip},
            dataType: "json",
            success: function(res){
                message(res.msg);
                layer.closeAll();
            },
            error:function(data){
                console.log('系统异常');
            }
        });
    }, function(){
        layer.closeAll();
    });
}

// 账号列表
var appTable = new Vue({
	el: '#appTable',
	data: {
		options: [],
		inputValue: ''
	},
	methods: {
		checkType: function() {
			$('.user-bank-list').removeClass('d_n');
			var bank_type = $('#bank-type').val();
			var datas = <?php echo $userBankList; ?>;
			//console.log(datas[bank_type]);
			this.options = datas[bank_type];
			this.inputValue = '';
		}
	}
})

</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</html>
