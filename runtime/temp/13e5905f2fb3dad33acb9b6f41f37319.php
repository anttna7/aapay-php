<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:71:"/data/aapay/public/../application/agent/view/withdrawal/withdrawal.html";i:1566626006;s:47:"./../application/agent/view/common/default.html";i:1572914448;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title>提现订单列表</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/agent/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
<style>
	.modal-body-info{height:500px;overflow-y:auto;}
	.action-list{width:92%;margin:0 auto;}
	.action-list table th{background:#eeeeee;}
	.action-list table td{border-top:1px dashed #eeeeee;}
	.width25{width:24.5%;}
	.width20{width:20%;}
	.width80{width:78%;}
	.width50{width:50%;}
	.width25 input.form-control,.width80 input.form-control{width:78%;}
	.form-control{width:100%;font-weight:500;}
	label span{display:inline-block;width:20%;text-align:right;font-weight:500;}
	span.demonstration{width:10%;}
	.el-date-editor--datetimerange.el-input__inner{width:87%;}
</style>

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
	<DIV class="p20">
		<div class="bgf p30">
			<form action="<?php echo url('user/Withdrawal/index'); ?>" method="post">
				<label class="width25"><span>订单状态</span>
					<label class="width80">
						<select class="form-control type" name="type" >
							<option value="">全部</option>
							<?php if(is_array($withdrawOrderStatus) || $withdrawOrderStatus instanceof \think\Collection || $withdrawOrderStatus instanceof \think\Paginator): $k = 0; $__LIST__ = $withdrawOrderStatus;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
							<option value="<?php echo $k; ?>" <?php if(input('type') == $k): ?>selected<?php endif; ?>><?php echo $vo; ?></option>
							<?php endforeach; endif; else: echo "" ;endif; ?>
						</select>
					</label>
				</label>
				<label class="width50">
					<div id="app-select-date">
						<template>
							<div class="block">
								<span class="demonstration">选择时间 </span>
								<el-date-picker v-model="value5" name="startTime" type="datetimerange" :picker-options="pickerOptions2" range-separator="至" start-placeholder="开始日期" end-placeholder="结束日期" align="right" :editable="false">
								</el-date-picker>
							</div>
						</template>
					</div>
				</label>
				<label class="width20"><input  type="submit" value=" 确认筛选 " class="btn btn-info" id="searchData"></label>
			</form>
			<h4 class="f18 pb10 ">提现列表</h4>
			<p class="f16 clearfix">
				<span class="fl pt5">共有 <span class="red"><?php echo $withdrawalList->total(); ?></span> 条数据</span>
				<span class="fr">
					<a href="javascript:void(0)" class="btn btn-danger withdrawal-export" data-toggle="modal" data-target="#myModal2"><i class="glyphicon glyphicon-download-alt"></i>
						导出列表
					</a>
				</span>
			</p>

			<table class="table table01 mt15 table-striped">
				<tr>
					<th>提现金额</th>
					<th>收款信息</th>

					<th>提交时间</th>
					<th>打款信息</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($withdrawalList) || $withdrawalList instanceof \think\Collection || $withdrawalList instanceof \think\Paginator): $i = 0; $__LIST__ = $withdrawalList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $list['amount']; ?></td>
					<td><?php echo $list['account_info']; ?></td>
					<td><?php echo $list['create_time']; ?></td>
					<td><?php echo $withdrawOrderStatus[$list['status']]; ?></td>
					<td>
						<?php if($list['status'] == '0'): ?>
							<a order-id="<?php echo $list['id']; ?>" class="qdbtn on mode-order-action"  href="javascript:void(0)">取消提现</a>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
			</table>

			<nav aria-label="Page navigation" class="t_r">
				<?php echo $withdrawalList->render(); ?>
			</nav>
		</div>
	</DIV>
</div>

<!--查看详情-->
<div class="modal fade" id="get-order-info" tabindex="-1" role="dialog" aria-labelledby="get-order-info" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f16" id="myModalLabe2">提现抢单详情</h4>
			</div>
			<div class="modal-body-info">
				<div width="100%" class="table03" id="show-this-order-info">
					没有找到订单信息
				</div>
				<div class="hr-line-dashed"></div>

			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>

<!--取消提现弹窗-->
<div class="modal fade" id="mode-order-action" tabindex="-1" role="dialog" aria-labelledby="mode-order-action" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f16" id="myModalLabel">&nbsp;取消提现订单处理<span style="margin-left:15px;color:#999;font-size:12px;">可点击空白关闭</span></h4>
			</div>
			<div class="modal-body">
				<div class="pl30 pr30">
					<div id="action_txt_red" style="color:red;"></div>
					<input id="action-order-id" name="action_order_id" type="hidden" />
					<table width="100%" class="table01">
						<tr>
							<td class="v_t blue1">
								<div class="pt5">取消订单备注</div>
							</td>
							<td width="75%">
								<div class="form-group">
									<textarea class="form-control" id="action-txt" name="action_txt" rows="4"></textarea>
								</div>
							</td>
						</tr>
					</table>
					<div style="text-align:center;">
						<button type="button" id="grab-orders-danger" style="width:30%;" class="btn btn-danger">确认取消订单</button>
					</div>
				</div>
			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>
<!--第二层警告弹窗-->
<div class="modal fade" id="grab-orders-return" tabindex="-5" role="dialog" aria-labelledby="grab-orders-tatus" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f16" >操作通知</h4>
			</div>
			<div class="modal-body">
				<div class="pl30 pr30 x-txt-return">

				</div>
			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>

<!--提现弹窗--------------s-->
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
<!--提现弹窗--------------e-->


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
        //导出订单
        $(".withdrawal-export").click(function(){
            //var url = "<?php echo url('user/Withdrawal/exportOrder',['type'=>input('type'),'s'=>input('s'),'t'=>input('t')]); ?>";
			var type = $(".type").val();
			var s = $("input[name='s']").val();
			var t = $("input[name='t']").val();
			var url = "<?php echo url('agent/Withdrawal/exportOrder'); ?>" + '?type=' + type + '&start=' + s + '&end=' + t;
            new Vue({
                created:function(){
                    this.$confirm('你确定要导出订单吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        window.location.href=url;
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '已取消'
                        });
                    });
                }
            });

        });

//-----时间选择器--------------------------------
        new Vue({
            created:function() {
                var MainDateSelect = {
                    data() {
                        return {
                            pickerOptions2: {
                                shortcuts: [{
                                    text: '最近一周',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 7);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }, {
                                    text: '最近一个月',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 30);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }, {
                                    text: '最近三个月',
                                    onClick(picker) {
                                        const end = new Date();
                                        const start = new Date();
                                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 90);
                                        picker.$emit('pick', [start, end]);
                                    }
                                }]
                            },
                            value5: ["<?php echo input('s'); ?>", "<?php echo input('t'); ?>"],
                        };
                    }
                };
                var Ctor = Vue.extend(MainDateSelect)
                new Ctor().$mount('#app-select-date')
            }
        });


        //查看订单详情
        $(".get-this-order-info").click(function () {
            var order_id = $(this).attr('order-id');
            var order_status = $(this).attr('order-status');

            thisOrderInfo(order_id);
        });

	    //取消订单警告弹窗
	    $('.mode-order-action').click(function(){
	        var order_id = $(this).attr('order-id');
            $('#action-order-id').val(order_id);
	        $('#mode-order-action').modal('show');
		});

	    //确认取消订单
	    $('#grab-orders-danger').click(function(){
			var order_id = $('#action-order-id').val();
			var order_txt = $('#action-txt').val();
            grabOrderAction(order_id,order_txt);
		});

        //条件筛选处理
        $('#x-select-a a').click(function(){
            var type = $(this).attr('rel');
            //alert(type);return false;
            window.location.href='<?php echo url("user/withdrawal/index"); ?>?type='+type;
        });

        $('#grab-orders-return').on('hide.bs.modal', function () {
            // 执行一些动作...
            window.location.reload();
        });



	});

    /**
     * @author xi
     * @param order_id 操作数据id ， order_txt 备注，  action_type 操作类型
     */
    function  grabOrderAction(order_id,order_txt){
        //取消订单
        var apiurl="<?php echo url('withdrawal/cancelOrder'); ?>";

        $.ajax({
            type: "POST",
            url: apiurl,
            data: {order_id:order_id,order_txt:order_txt},
            dataType: "json",
            success: function(res){
                $('.x-txt-return').html(res.msg);
                $('#mode-order-action').modal('hide');
                $('#grab-orders-return').modal('show');
                console.log(res.code);
            },
            error:function(data){
                console.log('系统异常');
            }
        });
    }

    /**
     * 获取订单信息
     * @param order_id
     */
    function thisOrderInfo(order_id){
        //iframe窗
        layer.open({
            type: 2,
            title: '提现抢单详情',
            shadeClose: true,
            shade: false,
            maxmin: true, //开启最大化最小化按钮
            area: ['893px', '600px'],
            content: "<?php echo url('Withdrawal/getOrderInfo'); ?>"+"?id="+order_id
        });
    }

	//获取类型的账户
	function user_bank(){
		var bank_type = $('#bank-type').val(),
				apiurl = "<?php echo url('user/Withdrawal/userBank'); ?>";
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
</script>

<script src="/static/common/js/jquery.cookie.js"></script>


</html>
