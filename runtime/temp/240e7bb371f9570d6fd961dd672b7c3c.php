<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:67:"/data/aapay/public/../application/admin/view/order/index_admin.html";i:1574894982;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>交易管理-历史订单</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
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
				<div class="bgf p15 mb20">
					<table width="100%" class="table03">
						<tbody>
							<tr>
								<td colspan="4">
								<label style="margin-left: 1%">
									<div id="app-select-date">
										<template>
											<div class="block">
												<span class="demonstration">选择时间</span>
												<el-date-picker v-model="value5" name="startTime" type="datetimerange" :picker-options="pickerOptions2" range-separator="至" start-placeholder="开始日期" end-placeholder="结束日期" align="right" :editable="false" >
												</el-date-picker>
											</div>
										</template>
									</div>
								</label>
								</td>
								<label>
<!--									<td class="blue1 t_r" width="100">交易订单号</td>-->
									<td class="blue1 t_r"></td>
									<td><input type="text" class="form-control pay_trade_no" value="<?php echo input('pay_trade_no'); ?>"  placeholder="交易订单号"></td>
								</label>
								<label>
<!--								<td class="blue1 t_r" width="80">平台账号</td>-->
									<td></td>
									<td><input type="text" class="form-control unit_id" value="<?php echo input('unit_id'); ?>"  placeholder="平台账号"></td>
								</label>
								<label>
<!--									<td class="blue1 t_r" width="80">收款账号</td>-->

									<td width="130"><input type="text" class="form-control account" value="<?php echo input('account'); ?>"  placeholder="收款账号"></td>
								</label>
								<td>
									<select class="form-control order_status">
										<option value="">支付状态</option>
										<?php if(is_array($config['order_status']) || $config['order_status'] instanceof \think\Collection || $config['order_status'] instanceof \think\Paginator): if( count($config['order_status'])==0 ) : echo "" ;else: foreach($config['order_status'] as $k=>$vo): ?>
										<option value="<?php echo $k; ?>" <?php if($k == input('order_status')): ?>selected <?php endif; ?> ><?php echo $vo; ?></option>
										<?php endforeach; endif; else: echo "" ;endif; ?>
									</select>
								</td>
								<td>
									<select class="form-control callback_status" style="width:100px;min-width:20px">
										<option value="">回调状态</option>
										<?php if(is_array($config['callback_status']) || $config['callback_status'] instanceof \think\Collection || $config['callback_status'] instanceof \think\Paginator): if( count($config['callback_status'])==0 ) : echo "" ;else: foreach($config['callback_status'] as $k=>$vo): ?>
										<option value="<?php echo $k; ?>" <?php if($k == input('callback_status')): ?>selected <?php endif; ?> ><?php echo $vo; ?></option>
										<?php endforeach; endif; else: echo "" ;endif; ?>
									</select>
								</td>

								</tr>
								<tr>
									<td class="blue1 t_r" width="100">系统订单号</td>
								<td width="200"><input type="text" class="form-control order_no" value="<?php echo input('order_no'); ?>"  placeholder="请输入"></td>
								<td class="blue1 t_r" width="100">商户订单号</td>
								<td width="200"><input type="text" class="form-control out_trade_no" value="<?php echo input('out_trade_no'); ?>"  placeholder="请输入"></td>
								<td class="blue1 t_r" width="50">盘口</td>
								<td width="150"><input type="text" class="form-control user_name" value="<?php echo input('user_name'); ?>"  placeholder="请输入 名称/手机号"></td>
								<td class="blue1 t_r" width="50">码商</td>
								<td width="150"><input type="text" class="form-control merchant_name"  value="<?php echo input('merchant_name'); ?>"  placeholder="请输入 名称/手机号"></td>
								<td class="blue1 t_r" width="50">通道</td>
								<td width="100">
									<select class="form-control channel_id">
										<option value="">全部</option>
										<?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): if( count($channels)==0 ) : echo "" ;else: foreach($channels as $k=>$vo): ?>
										<option value="<?php echo $k; ?>" <?php if($k == input('channel_id')): ?>selected <?php endif; ?> ><?php echo $vo['name']; ?></option>
										<?php endforeach; endif; else: echo "" ;endif; ?>
									</select>
								</td>

								<td>
									<input type="button" value="筛选" class="btn btn-primary search">
									<input type="button" value="清除" class="btn btn-default clear-search">
								</td>

					</tr>
				</tbody>
			</table>
		</div>

		<div class="bgf p15 mb20">
			<table width="100%" class="table03 f12">
				<tbody>
				<tr>
					<td><span class="c_6">今日订单：</span>
						订单应付金额 <span class="green"><?php echo $money['today_amount']; ?></span> /
						订单实付金额 <span class="green"><?php echo $money['today_money']; ?></span> /
						优惠金额 <span class="green"><?php echo number_format($money['today_amount']-$money['today_money'],3,'.','');?></span> /
						订单数量 <span class="blue"><?php echo $money['today_num']; ?></span> /
						补单数 <span class="blue"><?php echo $cashRecord['today_complement_odd_number']; ?></span> /
						平台盈利 <span class="green"><?php echo $money['today_platform_gain']; ?></span>
					</td>
					<td><span class="c_6">昨日订单：</span>
						订单应付金额 <span class="green"><?php echo $money['yesterday_amount']; ?></span> /
						订单实付金额 <span class="green"><?php echo $money['yesterday_money']; ?></span> /
						优惠金额 <span class="green"><?php echo number_format($money['yesterday_amount']-$money['yesterday_money'],3,'.','');?></span> /
						订单数量 <span class="blue"><?php echo $money['yesterday_num']; ?></span> /
						补单数 <span class="blue"><?php echo $cashRecord['merchant_complement_odd_number']; ?></span> /
						平台盈利 <span class="green"><?php echo $money['yesterday_platform_gain']; ?></span>
					</td>
					<td><span class="c_6">一周订单：</span>
						订单应付金额 <span class="green"><?php echo $money['all_amount']; ?></span> /
						订单实付金额 <span class="green"><?php echo $money['all_money']; ?></span> /
						优惠金额 <span class="green"><?php echo number_format($money['all_amount']-$money['all_money'],3,'.','');?></span> /
						订单数量 <span class="blue"><?php echo $money['all_num']; ?> </span>/
						补单数 <span class="blue"><?php echo $cashRecord['all_complement_odd_number']; ?></span> /
						平台盈利 <span class="green"><?php echo $money['all_platform_gain']; ?></span>
					</td>
				</tr>
				<tr>
					<td><span class="c_6">15分钟成功率：</span>
						<span class="blue"><?php echo $orderSuccessOne['successOrder']; ?></span> /
						关闭 <span class="blue"><?php echo $orderSuccessOne['failOrder']; ?></span> /
						订单总数 <span class="blue"><?php echo $orderSuccessOne['successOrder']+$orderSuccessOne['failOrder']; ?></span> /
						成功率 <span class="blue"><?php echo $orderSuccessOne['successRate']; ?></span>%
					</td>
					<td><span class="c_6">30分钟成功率：</span>
						<span class="blue"><?php echo $orderSuccessTwo['successOrder']; ?></span> /
						关闭 <span class="blue"><?php echo $orderSuccessTwo['failOrder']; ?></span> /
						订单总数 <span class="blue"><?php echo $orderSuccessTwo['successOrder']+$orderSuccessTwo['failOrder']; ?></span> /
						成功率 <span class="blue"><?php echo $orderSuccessTwo['successRate']; ?></span>%
					</td>
					<td><span class="c_6">60分钟成功率：</span>
						<span class="blue"><?php echo $orderSuccessThree['successOrder']; ?></span> /
						关闭 <span class="blue"><?php echo $orderSuccessThree['failOrder']; ?></span> /
						订单总数 <span class="blue"><?php echo $orderSuccessThree['successOrder']+$orderSuccessThree['failOrder']; ?></span> /
						成功率 <span class="blue"><?php echo $orderSuccessThree['successRate']; ?></span>%
					</td>
				</tr>

				<tr>
					<td>
						盘口今日入金：<span class="green"><?php echo $cashRecord['user_today_gold_entry']; ?></span> /
						昨日入金 <span class="green"><?php echo $cashRecord['user_yesterday_gold_entry']; ?></span> /
						总入金 <span class="green"><?php echo $cashRecord['user_gold_entry']; ?></span>
					</td>
					<td>
						盘口今日出金：<span class="green"><?php echo $cashRecord['user_gold_yield']; ?></span> /
						昨日出金 <span class="green"><?php echo $cashRecord['user_yesterday_gold_yield']; ?></span> /
						总出金 <span class="green"><?php echo $cashRecord['user_gold_yield']; ?></span>
					</td>
					<td>提现统计 <span class="green"><?php echo $cashRecord['grab_sheet_ok']; ?></span>/ 笔数 <span class="blue"><?php echo $cashRecord['grab_sheet_ok_number']; ?></span></td>

				</tr>
				<tr>
					<td>
						码商今日入金：<span class="green"><?php echo $cashRecord['merchant_today_gold_entry']; ?></span> /
						昨日入金 <span class="green"><?php echo $cashRecord['merchant_yesterday_gold_entry']; ?></span> /
						总入金 <span class="green"><?php echo $cashRecord['merchant_gold_entry']; ?></span>
					</td>
					<td>
						码商今日出金：<span class="green"><?php echo $cashRecord['merchant_today_gold_yield']; ?></span> /
						昨日出金 <span class="green"><?php echo $cashRecord['merchant_yesterday_gold_yield']; ?></span> /
						总出金 <span class="green"><?php echo $cashRecord['merchant_gold_yield']; ?></span>
					</td>

				</tr>

				<tr>
					<td>
						码商总余额：<span class="green"><?php echo $merchantBalance; ?></span>
					</td>
					<td>
						码商预充值余额：<span class="green"><?php echo $rechargeBalance; ?></span>
					</td>
					<td>
						盘口总余额：<span class="green"><?php echo $userBalance; ?></span>
					</td>
				</tr>

				</tbody>
			</table>
		</div>

		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5">历史订单</span>
				<span class="fr export">
							<a class="btn btn-primary"><i class="glyphicon glyphicon-open"></i> 导出列表</a>
						</span>
			</p>
			<table class="table table01 table-striped f12">
				<tr>
					<th>订单号</th>
					<th>账户信息</th>
					<th>收款信息</th>
					<th>应付/实付</th>
					<th>费用</th>
					<th>时间</th>
					<th>授权状态</th>
					<th>回调信息</th>
					<th>支付状态/回调状态</th>
					<th>手机类型</th>
					<th>用户提交信息</th>
					<!--<th>收款步骤</th>-->
					<th>重试次数</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($order) || $order instanceof \think\Collection || $order instanceof \think\Paginator): $i = 0; $__LIST__ = $order;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td>
						系统订单号：<br/><?php echo $vo['order_no']; ?> <br/>
						商户订单号：<br/><?php echo $vo['out_trade_no']; if(!empty($vo['pay_trade_no'])): ?>
						<br/>
						官方订单号：<br/><?php echo $vo['pay_trade_no']; endif; ?>
					</td>
					<td>
						盘口账号：
						<?php if($vo['order_status']==1): ?>
						测试订单
						<?php else: ?>
						<a href="<?php echo url('order/index',['user_name'=>$vo['users']['name']]); ?>"  style="cursor:pointer; color: blue" ><?php echo $vo['users']['name']; ?></a>
						<?php endif; ?>
						<br/>
						码商账号：
						<a href="<?php echo url('order/index',['merchant_name'=>$vo['merchants']['name']]); ?>"  style="cursor:pointer; color: blue" >
							<?php echo $vo['merchants']['name']; ?>
						</a>
					</td>
					<td>
						通道昵称：<?php echo $vo['accounts']['name']; ?>
						<br>
						<a href="<?php echo url('account/index',['seach_name'=>$vo['accounts']['receipt_name']]); ?>" style="cursor:pointer; color: blue">
							收款账号：<?php echo $vo['accounts']['receipt_name']; ?>
						</a>
						<br />
						收款通道：<?php echo get_channels_name($vo['channel_id']); ?>
					</td>
					<td><?php echo $vo['amount']; ?> <br/> <span class="red"><?php echo $vo['assists']['supple_money']!=0?$vo['assists']['supple_money'] : $vo['money']; ?></span></td>
					<td>
						盘口手续费：<?php echo $vo['fees']; ?>（<?php echo $vo['user_rate']; ?>）<br/>
						码商扣除：<?php echo $vo['merchant_gain']; ?>（<?php echo $vo['mer_rate']; ?>）<br/>
						平台盈利：<?php echo $vo['platform_gain']; ?>
					</td>
					<td>
						创建时间：<?php echo $vo['create_time']; ?><br/>
						支付时间：<?php echo $vo['pay_time']; ?><br/>
						回调时间：<?php echo $vo['assists']['callback_time']; ?>
					</td>
					<td>
						<?php if($vo['channel_id'] == '5'): 
								if( strlen($vo['obtain_dot_worm_result_number']) == 1 ){
						echo '<span style="color: green">成功</span>';
						} else {
						echo '<span style="color: red">失败</span>';
						}
						else: if($vo['channel_id'] == '7'): 
									if( strlen($vo['DingDingJson']) > 5 ){
						echo '<span style="color: green">成功</span>';
						} else {
						echo '<span style="color: red">失败</span>';
						}
						else: ?>
						<span style="color: green">成功</span>
						<?php endif; endif; ?>
					</td>
					<td>
						创建订单IP：<?php echo $vo['create_source']; ?> 	<br />
						回调IP：<?php echo $vo['callback_ip']; ?>		<br />
						回调来源：
						<?php if($vo['callback_status'] == '2'): ?>
						<?php echo $vo['callback_source']; endif; ?>
						<br />
						回调内容：<span style="color: #0bb20c" title="<?php echo $vo['assists']['callback_content']; ?>"><?php echo mb_substr($vo['assists']['callback_content'],0,15); ?></span>
					</td>
					<td>
						<span class="<?php echo $vo['status_color']; ?>" style="">
							<?php echo $vo['status_str']; if($vo['status_str'] == '订单创建失败'): ?>
								<b style="color: red">  <?php echo $vo['err_msg']; ?></b>
							<?php endif; ?>
						</span><br/>
						<span class="<?php echo $vo['callback_color']; ?>"><?php echo $vo['callback_status_str']; ?></span>
					</td>
					<td>
						<span ><?php echo get_order_phone_type($vo['order_no']); ?></span>
						<!--<?php if($vo['channel_id']==13 || $vo['channel_id']==6): ?>-->
						<!--<?php endif; ?>-->
					</td>
					<!--<td>-->
						<!--<?php if($vo['channel_id']==13 || $vo['channel_id']==6): ?>-->
						<!--<span ><?php echo get_step($vo['order_no']); ?></span>-->
						<!--<?php endif; ?>-->
					<!--</td>-->
					<td><?php echo $vo['assists']['abnormal_content']; ?></td>
					<td><?php echo $vo['assists']['callback_count']; ?></td>
					<td>
						<?php if($vo['callback_status'] == '1'): ?>
						<a href="javascript:void(0)" order-no=<?php echo $vo['order_no']; ?> order-money="<?php echo $vo['amount']; ?>" class="qdbtn opt-order">手动补单</a>
						<?php endif; if($vo['callback_status'] == '2' and $vo['status'] == 4): ?>
						<a href="javascript:void(0)" order-id=<?php echo $vo['id']; ?> class="qdbtn qdbtn2 notify-order">补发通知</a>
						<?php endif; if($vo['assists']['balance_count'] >= 3  and $vo['is_balance'] == 0): ?>
						<a href="javascript:void(0)" order-id=<?php echo $vo['id']; ?> class="qdbtn opt-order-balance">手动结算</a>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
			</table>
			<nav aria-label="Page navigation" class="t_r">
				<?php if($order): ?>
				<?php echo $order->render(); endif; ?>
			</nav>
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


<script>

    $(function(){
        //筛选
        $(".search").click(function(){
			var unit_id = $(".unit_id").val();
			var account = $(".account").val();
            var user_name = $(".user_name").val();
            var merchant_name = $(".merchant_name").val();
            var order_status = $(".order_status").val();
            var callback_status = $(".callback_status").val();
            var channel_id = $(".channel_id").val();
            var order_no = $(".order_no").val();
            var out_trade_no = $(".out_trade_no").val();
            var pay_trade_no = $(".pay_trade_no").val();
            var start_time = $("input[name='s']").val();
            var end_time = $("input[name='t']").val();

            window.location.href = "<?php echo url('order/index'); ?>"+"?user_name=" + user_name + "&merchant_name=" + merchant_name +
					"&channel_id=" + channel_id + '&order_no=' + order_no + '&out_trade_no=' + out_trade_no +
					'&pay_trade_no=' + pay_trade_no + '&start_time=' + start_time + '&end_time=' + end_time +
					'&unit_id=' + unit_id + '&account=' + account + '&callback_status=' + callback_status + '&order_status=' + order_status;

        });

		//筛选条件清除
		$(".clear-search").click(function(){
			window.location.href="<?php echo url('order/index'); ?>";
		});

        //导出订单
        $(".export").click(function(){
            new Vue({
                created:function(){
                    this.$confirm('你确定要导出订单吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
						var user_name = $(".user_name").val();
						var merchant_name = $(".merchant_name").val();
						var channel_id = $(".channel_id").val();
						var order_status = $(".order_status").val();
						var callback_status = $(".callback_status").val();
						var order_no = $(".order_no").val();
						var out_trade_no = $(".out_trade_no").val();
						var start_time = $("input[name='s']").val();
                        var end_time = $("input[name='t']").val();
                        var unit_id = $(".unit_id").val();
                        var account = $(".account").val();
                    	var url = "<?php echo url('order/exportOrder'); ?>"+"?user_name="+user_name+"&merchant_name="+merchant_name+"&channel_id="+channel_id +
								'&order_no=' + order_no + '&out_trade_no=' + out_trade_no + '&start_time=' + start_time + '&end_time=' + end_time +
								'&unit_id=' + unit_id + '&account=' + account + '&callback_status=' + callback_status + '&order_status=' + order_status;
                        //alert(url);return;
                        window.location.href = url;
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '已取消'
                        });
                    });
                }
            });
        });

        function budan(orderno,money,google_auth){
            new Vue({
                created:function(){
                    this.$prompt('填入用户实际支付金额', '注意：如果填入的金额和订单应付或者实付金额不同，订单将以此填写金额结算', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        inputValue: money,
                        inputType: 'number',
                    }).then(({ value }) => {
                        $.ajax({
                            url : "<?php echo url('order/suppleOrder'); ?>",
                            data: {order_no: orderno, money: value,google_auth:google_auth},
                            type: 'post',
                            success: function (res) {
                                if (res.code == 0) {
                                    message(res.msg, 2);
                                    return false;
                                }
                                message(res.msg, 1, 'reload');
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
        }


		//补单
		$('.opt-order').click(function () {
			var order_no = $(this).attr('order-no');
			var money = $(this).attr('order-money');
			if(<?php echo $orderGoogleAuth; ?> == '1'){
                new Vue({
                    created:function(){
                        this.$prompt('你确定要手工补单吗?请输入google口令', '安全验证', {
                            confirmButtonText: '确定',
                            cancelButtonText: '取消',
							inputType: 'number',
                        }).then(({ value }) => {
                            budan(order_no,money,value)
                        }).catch(() => {
                            this.$message({
                                type: 'info',
                                message: '取消输入'
                            });
                        });
                    }
                });
			}else{
                new Vue({
                    /*created:function(){
                        this.$confirm('你确定要手工补单吗', '提示', {
                            confirmButtonText: '确定',
                            cancelButtonText: '取消',
                            type: 'info'
                        }).then(() => {
                            $.ajax({
                                type : "post",
                                url : "<?php echo url('order/suppleOrder'); ?>",
                                data:{order_no: order_no},
                                dataType : "json",
                                success : function(res){
                                    if (res.code == 0) {
                                        message(res.msg, 2);
                                        return false;
                                    }
                                    message(res.msg, 1, 'reload');
                                },
                                error : function (res) {
                                }
                            });
                        }).catch(() => {
                            this.$message({
                                type: 'info',
                                message: '已取消'
                            });
                        });
                    }*/

					created:function(){
						this.$prompt('填入用户实际支付金额', '注意：如果填入的金额和订单应付或者实付金额不同，订单将以此填写金额结算', {
							confirmButtonText: '确定',
							cancelButtonText: '取消',
							inputValue: money,
							inputType: 'number',
						}).then(({ value }) => {
							$.ajax({
								url : "<?php echo url('order/suppleOrder'); ?>",
								data: {order_no: order_no, money: value},
								type: 'post',
								success: function (res) {
									if (res.code == 0) {
										message(res.msg, 2);
										return false;
									}
									message(res.msg, 1, 'reload');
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
			}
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
							value5: ["<?php echo input('start_time'); ?>", "<?php echo input('end_time'); ?>"],
						};
					}
				};
				var Ctor = Vue.extend(MainDateSelect)
				new Ctor().$mount('#app-select-date')
			}
		});
		//----------------------------------------------------

        // 补发通知
        $('.notify-order').click(function () {
            var order_id = $(this).attr('order-id');
            new Vue({
                created:function(){
                    this.$confirm('你确定要补发通知吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        $.ajax({
                            type : "post",
                            url : "<?php echo url('order/notifyOrder'); ?>",
                            data:{order_id:order_id},
                            dataType : "json",
                            success : function(res){
                                if (res.code == 0) {
                                    message(res.msg, 2);
                                    return false;
                                }
                                message(res.msg, 1, 'reload');
                            },
                            error : function (res) {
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


	});
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>