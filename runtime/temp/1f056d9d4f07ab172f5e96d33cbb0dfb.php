<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:64:"/data/aapay/public/../application/agent/view/merchant/index.html";i:1574722280;s:47:"./../application/agent/view/common/default.html";i:1572914448;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title>码商管理</title>
	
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
		<div class="bgf p15 mb20">

			<table width="100%" class="table03">
				<tbody>
				<tr>
					<td class="blue1 t_r" width="120">账号/手机号</td>
					<td><input type="text" class="form-control search-name" value="<?php echo input('name'); ?>" placeholder="请输入账号/手机号"></td>
					<td class="blue1 t_r" width="120">账户状态</td>
					<td>
						<select class="form-control search-status">
							<option value="">全部</option>
							<option value="1" <?php if('1' == input('status')): ?>selected <?php endif; ?> >正常</option>
							<option value="2" <?php if('2' == input('status')): ?>selected <?php endif; ?> >禁用</option>
						</select>
					</td>
					<td class="blue1 t_r" width="120">审核状态</td>
					<td>
						<select class="form-control search-audit-status">
							<option value="">全部</option>
							<option value="1" <?php if('1' == input('audit_status')): ?>selected <?php endif; ?> >已审核</option>
							<option value="2" <?php if('2' == input('addit_status')): ?>selected <?php endif; ?> >未审核</option>
						</select>
					</td>
					<td>
						<input type="button" value="筛选" class="btn btn-primary search">
						<input type="button" value="清除条件" class="btn btn-default clear-search">
					</td>

				</tr>
				</tbody>
			</table>
		</div>
		<div class="bgf tip p20 tip1" style="margin: 20px">
			<table width="100%" class="table03 f12">
				<tbody>
				<tr>
					<td><span class="c_6">总收款：<?php echo $merchantTotal['money']; ?></span> <span class="green"></span>/<span class="blue"><?php echo $merchantTotal['count']; ?>笔</span></td>
					<td><span class="c_6">今日总收款：<?php echo $merchantTotal['today_money']; ?></span> <span class="green"></span>/<span class="blue"><?php echo $merchantTotal['today_count']; ?>笔</span></td>
				</tr>
				</tbody>
			</table>
		</div>
		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5"><?php if(!empty($agent)): ?><b style="color:green"><?php echo $agent['name']; ?></b>-下级<?php endif; ?>码商账号列表</span>
				<a href="#" class="btn btn-primary fr" id="add-merchant" data-toggle="modal" data-target="#myModal1">添加码商</a>
			</p>
			<table class="table table01 table-striped f12">
				<tr>
					<th>编号</th>
					<th>登录账号</th>
					<th>收入</th>
					<th>最后登录时间</th>
					<th>账户余额</th>
					<th>账户权重</th>
					<th>账户状态</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($data) || $data instanceof \think\Collection || $data instanceof \think\Paginator): $i = 0; $__LIST__ = $data;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td>类型：<?php echo $vo['merchant_status']==1?'系统码商':'独立码商'; ?><br/>名称：<?php echo $vo['name']; ?><br/>手机：<?php echo $vo['phone']; ?></td>
					<td>今日收款：<span class="blue">¥ <?php echo $vo['today_money']; ?>/</span><?php echo $vo['today_num']; ?>笔<br/>
						昨日收款：<span class="green">¥ <?php echo $vo['yesterday_money']; ?>/</span><?php echo $vo['yesterday_num']; ?>笔<br/>
						全部收款：<span class="red">¥ <?php echo $vo['all_money']; ?>/</span><?php echo $vo['all_num']; ?>笔</td>
					<td>最后登录IP：<?php echo $vo['login_ip']; ?><br/>
						最后登录时间：<?php echo $vo['create_time']; ?></td>
					<td class="orange"><?php echo $vo['balance']; ?></td>
					<td><?php echo $vo['weight']; ?></td>
					<td >
						账户状态：
						<?php if($vo['switch'] == '1'): ?>
						<span class="green">正常</span>
						<?php else: ?>
						<span class="red">禁用</span>
						<?php endif; ?>
						<br/>审核状态：
						<?php if($vo['audit_status'] == '1'): ?>
						<span class="green">已审核</span>
						<?php else: ?>
						<span class="red">未审核</span>
						<?php endif; ?>

					</td>

					<td>
						<a class="qdbtn mr10 edit-merchant"  id="<?php echo $vo['id']; ?>">编辑</a>
						<?php if($agentInfo['id'] == $vo['tid']['id']): ?>
						<a class="qdbtn mr10 gift"  merchant-id="<?php echo $vo['id']; ?>">转赠余额</a>
						<?php endif; if($vo['switch'] == '1'): ?>
						<a class="qdbtn qdbtn1 mr10 toggle-status" merchant-id="<?php echo $vo['id']; ?>" >禁用</a>

						<?php else: ?>
						<a class="qdbtn  mr10 toggle-status" style="background:#999;color:#fff;" merchant-id="<?php echo $vo['id']; ?>" >开启</a>
						<?php endif; ?>


					</td>
				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
			</table>
			<nav aria-label="Page navigation" class="t_r">
				<?php echo $data->render(); ?>
			</nav>
		</div>
	</DIV>
</div>


<input type="hidden"  class="opt-id" value="" />
<input type="hidden"  class="opt-balance" value="" />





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

        //转赠
        $('.gift').click(function(){
            var id = $(this).attr('merchant-id');
            new Vue({
                created:function(){
                    this.$prompt('请输入需要转赠的金额', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        inputType: 'number',
                        inputValidator: function (value) {
                            return value <= 0 ? false : true;
                        },
                        inputErrorMessage: '请输入大于0的正整数!'

                    }).then(({ value }) => {
                        $.ajax({
                            url: "<?php echo url('Merchant/gift'); ?>",
                            data: {"id": id, "money": value},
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
        })


        //添加码商
        $('#add-merchant').click(function(){
            //iframe窗
            layer.open({
                type: 2,
                title: '添加码商',
                shadeClose: true,
                shade: false,
                maxmin: true, //开启最大化最小化按钮
                area: ['70%', '90%'],
                content: "<?php echo url('merchant/addMerchnatView'); ?>"
            });
        });
        //编辑码商
        $('.edit-merchant').click(function(){
            var merchant_id = $(this).attr('id');
            //iframe窗
            layer.open({
                type: 2,
                title: '编辑码商',
                shadeClose: true,
                shade: false,
                maxmin: true, //开启最大化最小化按钮
                area: ['70%', '90%'],
                content: "<?php echo url('merchant/editMerchnatView'); ?>?merchant_id="+merchant_id,
            });
        });


		//筛选
		$(".search").click(function(){
			var name = $(".search-name").val();
			var status = $(".search-status").val();
			var audit_status = $(".search-audit-status").val();

			window.location.href="<?php echo url('merchant/index'); ?>"+"?name="+name+"&status="+status+"&audit_status="+audit_status;
		});
		//筛选条件清除
		$(".clear-search").click(function(){
			window.location.href="<?php echo url('merchant/index'); ?>";
		});
		//跳转到金额日志变动
		$(".opt-record").click(function(){
			var id = $('.opt-id').val();
			window.location.href = "<?php echo url('merchant/record'); ?>" + "?id="+id;
		});

		//提交码商修改
		$(".opt-submit").click(function(){
			var btn_target = $(this);
			if(btn_target.hasClass("disabled")){
				alert("正在处理!!请不要重复提交");return;
			}
			var merchant_id = $('.opt-id').val();
			var opt = $('.opt-body').html();

			var money = $('.option-money').val();

			if(opt == '增加'){
				opt = 'increase';
			}else if(opt == '扣减'){
				opt = 'decrease';
			}

			btn_target.addClass("disabled");

			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/editBalance'); ?>",
				data:{operation:opt,merchant_id:merchant_id,money:money},
				dataType : "json",
				success : function(res){
					btn_target.removeClass("disabled");
					if( res.status == 1 ){
						message(res.msg,1,'reload');
						// window.location.href="<?php echo url('merchant/index'); ?>";
					}else {
						$('#opt-tips').html(res.msg);
					}
				},
				error : function (res) {
					btn_target.removeClass("disabled")
				}

			});
		});




		$(".add-cannel,.add-close").click(function () {
			$('#add-tips').html('');
		});

		//修改码商账户状态
		$('.toggle-status').click(function () {
			var merchant_id = $(this).attr('merchant-id');

			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/editSwitch'); ?>",
				data:{merchant_id:merchant_id},
				dataType : "json",
				success : function(res){
					if( res.status == 1 ){
						message(res.msg,1,'reload');
					}else {
						$('#edit-tips').html(res.msg);
					}
				},
				error : function (res) {
				}
			});

		});




		function add_validate(name,pwd,phone) {
			$msg = ''
			if ( name == '' ){
				$msg += "1:请填写账号昵称<br/>";
			}

			if ( pwd == '' ){
				$msg += "2:请填写密码<br/>";
			}else{
				if( pwd.length < 6 ){
					$msg += "2:密码最少为6位！<br/>";
				} else if( pwd.length > 30 ){
					$msg += "2:密码最多为30位！<br/>";
				}
			}

			if ( phone == '' ){
				$msg += "3:请填写手机号码<br/>";
			}else{
				if(phone.length != 11){
					$msg += "3:手机号码位数不对<br/>";
				}
			}


			if($msg == '') return true;
			return $msg;
		}
		function edit_validate(name,phone) {
			$msg = ''
			if ( name == '' ){
				$msg += "1:请填写账号昵称<br/>";
			}


			if ( phone == '' ){
				$msg += "3:请填写手机号码<br/>";
			}else{
				if(phone.length != 11){
					$msg += "3:手机号码位数不对<br/>";
				}
			}

			if($msg == '') return true;
			return $msg;
		}
		function isFloat(res){
			var reg = /^[1-9]\d*$|^[1-9]\d*\.\d\d?$|^0\.\d\d?$/;
			if (!reg.test(res)) {
				return '请输入合法的数字';
			}else{
				return 1;
			}
		}

		// 出入金记录
		$('.showBalance').click(function () {
			var userId = $(this).data('user_id');
			layer.open({
				type: 2,
				title: '余额明细',
				shadeClose: true,
				shade: false,
				maxmin: true, //开启最大化最小化按钮
				area: ['80%', '90%'],
				content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?source=1&userId=" + userId
			});
		});

	});
</script>

<script src="/static/common/js/jquery.cookie.js"></script>


</html>
