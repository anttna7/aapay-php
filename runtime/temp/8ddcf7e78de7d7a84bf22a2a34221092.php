<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:61:"/data/aapay/public/../application/agent/view/order/index.html";i:1571333196;s:47:"./../application/agent/view/common/default.html";i:1572914448;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title>交易记录</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/agent/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
    <link href="/static/common/js/cxCalendar/css/jquery.cxcalendar.css" type="text/css" rel="stylesheet">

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
        <div class="bgf p15">
            <table width="100%" class="table03">
                <tr>
                    <td class="blue1 t_r" width="100">系统订单号</td>
                    <td><input type="text" class="form-control order_no" value="<?php echo input('order_no'); ?>" placeholder="请输入系统订单号"></td>
                    <td class="blue1 t_r" width="100">商户订单号</td>
                    <td><input type="text" class="form-control out_trade_no" value="<?php echo input('out_trade_no'); ?>" placeholder="请输入商户订单号"></td>

                    <!--<td class="blue1 t_r" width="100">账号</td>-->
                    <!--<td><input type="text" class="form-control name" value="<?php echo input('name'); ?>" placeholder="请输入码商\商户账号"></td>-->
                    <td class="blue1 t_r" width="100">实付金额</td>
                    <td><input type="text" class="form-control money" value="<?php echo input('money'); ?>"  placeholder="请输入实付金额"></td>
                </tr>
                <tr>
                    <td class="blue1 t_r">支付状态</td>
                    <td>
                        <select class="form-control status">
                            <option value="">全部</option>
                            <?php if(is_array($config) || $config instanceof \think\Collection || $config instanceof \think\Paginator): if( count($config)==0 ) : echo "" ;else: foreach($config as $k=>$vo): ?>
                            <option value="<?php echo $k; ?>" <?php if($k == input('status')): ?>selected <?php endif; ?> ><?php echo $vo; ?></option>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </select>
                    </td>
                    <td class="blue1 t_r">开始日期</td>
                    <td><input type="text" class="demo-input form-control" id="date_first" value="<?php echo input('start_time'); ?>"  /></td>
                    <td class="blue1 t_r">截止日期</td>
                    <td><input type="text" class="demo-input form-control" id="date_last" value="<?php echo input('end_time'); ?>"  /></td>

                    <td>
                        <input type="button" value="筛选" class="btn btn-primary search">
                        <input type="button" value="清除条件" class="btn btn-default clear-search">
                    </td>
                </tr>
            </table>
        </div>
        <div class="bgf p30 mt20">
            <h4 class="f18 pb10">历史订单</h4>
            <p class="f16 clearfix">
                <span class="fl pt5">共有 <span class="red"><?php echo $order->total(); ?></span> 条数据&nbsp;&nbsp;|&nbsp;&nbsp;</span><span class="fl pt5">总收入 <span class="red"></span> ￥<?php echo $totalMoney; ?></span>
                <span class="fr">
                    <a href="javascript:void(0)" class="btn btn-danger export" ><i
                            class="glyphicon glyphicon-open "></i>
                        导出列表</a>
                </span>
            </p>
            <table class="table table01 table-striped">
                <tr>
                    <th>系统订单号</th>
                    <th>商户订单号</th>
                    <!--<th>通道</th>-->
                    <th>应付/实付</th>
                    <th>条码金额</th>
                    <th>盘口用户</th>
                    <th>码商用户</th>
                    <th>盘口费率</th>
                    <th>码商费率</th>
                    <th>盈利</th>
                    <!--<th>创建时间</th>-->
                    <th>支付时间</th>
                    <!--<th>回调时间</th>-->
                    <!--<th>订单/回调状态</th>-->
                    <!--<th>回调内容</th>-->
                    <!--<th>重试次数</th>-->
                </tr>
                <?php if(is_array($order) || $order instanceof \think\Collection || $order instanceof \think\Paginator): $i = 0; $__LIST__ = $order;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <tr>
                    <td><?php echo $vo['order_no']; ?></td>
                    <td><?php echo $vo['out_trade_no']; ?></td>
                    <!--<td><?php echo $vo['channel_id']; ?></td>-->
                    <td><?php echo $vo['pricing']; ?>/<?php echo $vo['money']; ?></td>
                    <td><?php echo $vo['amount']; ?></td>
                    <td>
                        <?php if(!empty($vo['utid'])): ?>
                            <?php echo model('Users')->where('id',$vo['user_id'])->value('name');else: ?>
                            <span style="color: red">非下级用户</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if(!empty($vo['mtid'])): ?>
                            <?php echo model('Merchants')->where('id',$vo['merchant_id'])->value('name');else: ?>
                            <span style="color: red">非下级用户</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if(!empty($vo['utid'])): ?>
                            <?php echo $vo['user_rate']; endif; ?>
                    </td>
                    <td>
                        <?php if(!empty($vo['mtid'])): ?>
                            <?php echo $vo['mer_rate']; endif; ?>
                    </td>
                    <td><?php echo $vo['tidGain']; ?></td>
                    <!--<td>-->
                        <!--码商扣除：<?php echo $vo['amount']-$vo['merchant_gain']; ?><br/>-->
                        <!--商户获利：<?php echo $vo['amount']-$vo['fees']; ?><br/>-->
                        <!--获取利润：<?php echo $vo['tidGain']; ?>-->
                    <!--</td>-->
                    <!--<td><?php echo $vo['create_time']; ?></td>-->
                    <td><?php echo $vo['pay_time']; ?></td>
                    <!--<td><?php echo $vo['assists']['callback_time']; ?></td>-->
                    <!--<td>-->
                        <!--<span class="<?php echo $vo['status_color']; ?>" style=""><?php echo $vo['status_str']; ?></span>/-->
                        <!--<span class="<?php echo $vo['callback_color']; ?>"><?php echo $vo['callback_status_str']; ?></span>-->
                    <!--</td>-->
                    <!--<td><?php echo $vo['assists']['callback_content']; ?></td>-->
                    <!--<td><?php echo $vo['assists']['callback_count']; ?></td>-->
                </tr>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </table>
            <nav aria-label="Page navigation" class="t_r">
                <?php echo $order->render(); ?>
            </nav>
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

<script src="/static/common/js/cxCalendar/js/jquery.cxcalendar.min.js"></script>
<script>
    $(function(){
        //日期选择器
        var dateFirst = $('#date_first');
        var dateLast = $('#date_last');
        var dateFirstApi;
        var dateLastApi;

        dateFirst.cxCalendar({type:'datetime',format: 'YYYY-MM-DD HH:mm:ss'},function(api){
            dateFirstApi = api;
        });

        dateLast.cxCalendar({type:'datetime',format: 'YYYY-MM-DD HH:mm:ss'},function(api){
            dateLastApi = api;
        });

        dateFirst.on('change', function(){
            var firstTime = parseInt(dateFirstApi.getDate('TIME'), 10);
            var lastTime = parseInt(dateLastApi.getDate('TIME'), 10);

            if (lastTime < firstTime) {
                dateLastApi.clearDate();
            };

            dateLastApi.setOptions({
                startDate: firstTime
            });

            dateLastApi.gotoDate(firstTime);
            dateLastApi.show();
        });

        //筛选
        $(".search").click(function(){
            var order_no = $(".order_no").val();
            var out_trade_no = $(".out_trade_no").val();
            var money = $(".money").val();
            var status = $(".status").val();
            var start_time = $("#date_first").val();
            var end_time = $("#date_last").val();
            var name = $(".name").val();

            window.location.href="<?php echo url('order/index'); ?>"+"?order_no="+order_no+"&out_trade_no="+out_trade_no+"&money="+money+"&status="+status+"&start_time="+start_time+"&end_time="+end_time+"&name="+name;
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
                        var order_no = $(".order_no").val();
                        var out_trade_no = $(".out_trade_no").val();
                        var money = $(".money").val();
                        var status = $(".status").val();
                        var start_time = $("#date_first").val();
                        var end_time = $("#date_last").val();
                        window.location.href="<?php echo url('order/exportOrder'); ?>"+"?order_no="+order_no+"&out_trade_no="+out_trade_no+"&money="+money+"&status="+status+"&start_time="+start_time+"&end_time="+end_time;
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


</html>
