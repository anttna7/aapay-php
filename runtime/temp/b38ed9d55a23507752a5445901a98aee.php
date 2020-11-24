<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:66:"/data/aapay/public/../application/admin/view/user/index_admin.html";i:1572057608;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>盘口用户管理</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">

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
	<DIV class="p20">
		<div class="bgf p15 mb20">
			<table width="100%" class="table03">
				<tbody>
				<tr>
					<td class="blue1 t_r" width="120">平台账号</td>
					<td width="200"><input type="text" name="unit_id" class="form-control" value="<?php echo input('unit_id'); ?>" placeholder="请输入平台账号"></td>
					<td class="blue1 t_r" width="120">账号/手机号</td>
					<td width="200"><input type="text" name="name" class="form-control" value="<?php echo input('name'); ?>" placeholder="请输入账号/手机号"></td>
					<td class="blue1 t_r" width="120">账户状态</td>
					<td width="200">
						<select class="form-control" name="status" id="status">
							<option value="">全部</option>
							<?php if(is_array($status) || $status instanceof \think\Collection || $status instanceof \think\Paginator): $k = 0; $__LIST__ = $status;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
							<option value="<?php echo $k; ?>" <?php if(input('status') == $k): ?>selected<?php endif; ?>><?php echo $vo; ?></option>
							<?php endforeach; endif; else: echo "" ;endif; ?>
						</select>
					</td>
					<td class="blue1 t_r" width="120">审核状态</td>
					<td width="200">
						<select class="form-control" name="status" id="audit_status">
							<option value="">全部</option>
							<?php if(is_array($auditStatus) || $auditStatus instanceof \think\Collection || $auditStatus instanceof \think\Paginator): $k = 0; $__LIST__ = $auditStatus;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
							<option value="<?php echo $k; ?>" <?php if(input('audit_status') == $k): ?>selected<?php endif; ?>><?php echo $vo; ?></option>
							<?php endforeach; endif; else: echo "" ;endif; ?>
						</select>
					</td>
					<td><input type="button" value="筛选" class="btn btn-primary" id="searchData"></td>
				</tr>
				</tbody>
			</table>
		</div>
		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5">账号列表</span>
				<span class="fr">
							<a href="#" class="btn btn-primary" data-toggle="modal" data-target="#addUsers">+添加用户</a>
						</span>
			</p>
			<table class="table table01 table-striped f12">
				<tbody>
				<tr>
					<th>编号</th>
					<th>登录账号</th>
					<th>用户账号</th>
					<th>用户APPID</th>
					<th>最后登录IP</th>
					<th>收款统计</th>
					<th>账户余额</th>
					<th>所属平台</th>
					<th>账户状态</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td><?php echo $vo['name']; if($vo['agent_id'] > '0'): ?>
						<br/>父码商编号：<?php echo $vo['agent_id']; endif; ?></td>
					<td><?php echo $vo['phone']; ?></td>
					<td><?php echo $vo['mch_id']; ?></td>
					<td>IP：<?php echo $vo['login_ip']; ?><br/>时间：<?php echo $vo['LoginTimeShow']; ?></td>

					<td>今日收款：<span class="blue">¥ <?php echo (isset($vo['countData']['today']['order_money_sum']) && ($vo['countData']['today']['order_money_sum'] !== '')?$vo['countData']['today']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['today']['order_sum']) && ($vo['countData']['today']['order_sum'] !== '')?$vo['countData']['today']['order_sum']:0); ?>笔<br/>
						昨日收款：<span class="green">¥ <?php echo (isset($vo['countData']['yesterday']['order_money_sum']) && ($vo['countData']['yesterday']['order_money_sum'] !== '')?$vo['countData']['yesterday']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['yesterday']['order_sum']) && ($vo['countData']['yesterday']['order_sum'] !== '')?$vo['countData']['yesterday']['order_sum']:0); ?>笔<br/>
						七天收款：<span class="red">¥ <?php echo (isset($vo['countData']['all']['order_money_sum']) && ($vo['countData']['all']['order_money_sum'] !== '')?$vo['countData']['all']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['all']['order_sum']) && ($vo['countData']['all']['order_sum'] !== '')?$vo['countData']['all']['order_sum']:0); ?>笔</td>
					<td class="orange"><?php echo (isset($vo['users_balance']['balance']) && ($vo['users_balance']['balance'] !== '')?$vo['users_balance']['balance']:0); ?></td>
					<td><?php echo $vo['UnitName']; ?></td>
					<td >
						<?php if($vo['switch'] == '1'): ?>
						<span class="green">正常</span>
						<?php else: ?>
						<span class="red">禁用</span>
						<?php endif; ?>
						<br/>
						<?php if($vo['audit_status'] == '1'): ?>
						<span class="green">已审核</span>
						<?php else: ?>
						<span class="red">未审核</span>
						<?php endif; ?>
					</td>

					<td>
						<a href="#" class="qdbtn mr10 editUsers" data-id="<?php echo $vo['id']; ?>">编辑</a>

						<?php if($vo['switch'] == 1): ?>
							<a href="#" class="qdbtn qdbtn2 mr10" onclick="enableOperation('<?php echo $vo['id']; ?>', 2)">禁用</a>
						<?php else: ?>
							<a href="#" class="qdbtn qdbtn1 mr10" onclick="enableOperation('<?php echo $vo['id']; ?>', 1)">启用</a>
						<?php endif; ?>
						<a href="<?php echo url('/admin/order/index', ['user_name' => $vo['name']]); ?>" class="qdbtn qdbtn2 mr10">交易订单</a>
						<a href="javascript:" class="qdbtn qdbtn3 mr10 showBalance" data-user_id="<?php echo $vo['id']; ?>">出入金记录</a>
						<?php if($vo['is_use_google'] == 1): ?>
						<a href="#" class="qdbtn qdbtn2 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 2)">禁用口令</a>
						<?php else: ?>
						<a href="#" class="qdbtn qdbtn1 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 1)">启用口令</a>
						<?php endif; ?>
						<a href="javascript:void(0);" class="qdbtn qdbtn1 mr10 toggle-status del-click" id-dei="<?php echo $vo['id']; ?>">删除</a>
					</td>
					</td>
				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
				</tbody>
			</table>
			<!--分页==========================s-->
			<nav aria-label="Page navigation" class="t_r">
				<?php echo $page; ?>
			</nav>
			<!--分页==========================e-->
		</div>
	</DIV>
</div>
<!-- 模态框（Modal） -->

<div class="modal fade showEditUsers" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<!--编辑内容-->
</div>

<div class="modal fade" id="addUsers" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" id="myModalLabel">添加用户</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">用户名称</td>
							<td>
								<input type="text" name="add_name" class="form-control form-control01" placeholder="请输入用户名称">
							</td>
						</tr>
						<tr>
							<td class="t_r">手机号码</td>
							<td>
								<input type="number" name="add_phone" class="form-control form-control01" placeholder="请输入账号">
							</td>
						</tr>
						<tr>
							<td class="t_r">登录密码</td>
							<td>
								<input type="text" name="add_passwd" class="form-control form-control01" placeholder="请输入密码（字母、数字、下划线组成）">
							</td>
						</tr>
						<tr>
							<td class="t_r">账号状态</td>
							<td>
								<?php if(is_array($status) || $status instanceof \think\Collection || $status instanceof \think\Paginator): $addKey = 0; $__LIST__ = $status;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$addRow): $mod = ($addKey % 2 );++$addKey;?>
								<label>
									<input type="radio" name="add_status" value="<?php echo $addKey; ?>" <?php if($addKey == 1): ?>checked<?php endif; ?>>
									<?php echo $addRow; ?>
								</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</td>
						</tr>
						<tr>
							<td class="t_r">审核状态</td>
							<td>
								<?php if(is_array($auditStatus) || $auditStatus instanceof \think\Collection || $auditStatus instanceof \think\Paginator): $addKey = 0; $__LIST__ = $auditStatus;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$addRow): $mod = ($addKey % 2 );++$addKey;?>
								<label>
									<input type="radio" name="add_auditStatus" value="<?php echo $addKey; ?>" <?php if($addKey == 1): ?>checked<?php endif; ?>>
									<?php echo $addRow; ?>
								</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</td>
						</tr>
						<tr>
							<td class="t_r">请求单笔最小金额</td>
							<td>
								<input type="number" name="add_min_money" class="form-control form-control01" placeholder="请输入金额">
							</td>
						</tr>
						<tr>
							<td class="t_r">请求单笔最大金额</td>
							<td>
								<input type="number" name="add_max_money" class="form-control form-control01" placeholder="请输入金额">
							</td>
						</tr>
						<tr>
							<td class="t_r">费率设置</td>
							<td>
								<?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $i = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
								<div class="row" style="margin-bottom: 10px;">
									<div class="col-lg-6 col-md-6 col-sm-6">
										<input type="button" class="form-control form-control01" value="<?php echo $vo['name']; ?>" disabled >
									</div>
									<div class="col-lg-6 col-md-6 col-sm-6">
										<input type="text" name="add_channels_rate[]" value="<?php echo $vo['rate']; ?>" data-channels_id="<?php echo $vo['id']; ?>" class="form-control form-control01 add-rate" placeholder="请输入费率">
									</div>
								</div>
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</td>
						</tr>

					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr" id="addPreservation">保存</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="balance" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog01">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18">增加/扣减账户金额</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r">账户余额</td>
							<td>
								<span id="modalBalance"></span>
							</td>
						</tr>
						<tr>
							<td class="t_r ">增加/扣减</td>
							<td>
								<input type="number" name="editBalance" class="form-control form-control01" placeholder="请输入">
							</td>
						</tr>
						<tr>
							<td class="t_r opt-body" >操作说明</td>
							<td>
								<input type="text" name="ecitTxt" class="form-control form-control01" placeholder="请输入">
							</td>
						</tr>

						<input type="hidden" value="add" name="balanceAct">
						<input type="hidden" value="add" name="balanceUserId">
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr" id="operationBalance">保存</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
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
		// 搜索筛选
		$('#searchData').click(function () {
			var name = $("input[name='name']").val(),
				unit_id = $("input[name='unit_id']").val(),
				audit_status = $("#audit_status").val(),
			    status = $("#status option:selected").val(),
				url = "<?php echo url('admin/User/index'); ?>";

			window.location.href = url + '?name=' + name + '&audit_staus=' + audit_status + '&status=' + status + '&unit_id=' + unit_id;
		});

		//添加用户
		$('#addPreservation').click(function () {
			loading();
			var datas = {};
			var specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符
			var channels = {};
			$("input[name^='add_channels_rate']").each(function(i, el) {
				channels[$(this).data('channels_id')] = el.value;
			});

			datas.name = $("input[name='add_name']").val();
			datas.phone = $("input[name='add_phone']").val();
			datas.min_money = $("input[name='add_min_money']").val();
			datas.max_money = $("input[name='add_max_money']").val();
			datas.passwd = $("input[name='add_passwd']").val();
			datas.switch = $("input[name='add_status']:checked").val();
			datas.audit_status = $("input[name='add_auditStatus']:checked").val();
			datas.channels = channels;

			if (specialStr.exec(datas.passwd)) {
				message('密码不能输入特殊字符');
				return false;
			}

			$.ajax({
				url: "<?php echo url('addUsers'); ?>",
				type: 'post',
				data: datas,
				success: function (res) {
					loading(0);
					if (res.code == 0) {
						message(res.msg, 2);
						return false;
					}
					message(res.msg, 1, 'reload');
				},
				error: function () {
					message('网络错误', 2);
				}
			});
		});

		// 增加/减少余额操作
		$('#operationBalance').click(function () {
			var balanceData = {};
			balanceData.act = $("input[name='balanceAct']").val();
			balanceData.balance = $("input[name='editBalance']").val();
			balanceData.user_id = $("input[name='balanceUserId']").val();
            balanceData.txt = $("input[name='ecitTxt']").val();
			$.ajax({
				url: "<?php echo url('operationBalance'); ?>",
				type: 'post',
				data: balanceData,
				success: function (res) {
					//console.log(res);
					message(res.msg);
				}
			})
		});

		// 增加/减少余额弹出窗时的数据处理
		$('#balance').on('show.bs.modal', function (e) {
			var balance = $(e.relatedTarget).data('balance');
			var act = $(e.relatedTarget).data('act');
			var user_id = $(e.relatedTarget).data('user_id');
			$("input[name='balanceAct']").val(act);
			$("input[name='balanceUserId']").val(user_id);
			$('#modalBalance').text(balance);

		});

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
				content: "<?php echo url('index/CommonView/balanceRecords'); ?>"+"?source=2&userId=" + userId
			});
		});

		// 删除
		$(".del-click").click(function(){
			var id = $(this).attr('id-dei');
			new Vue({
				created:function(){
					this.$confirm('确实要删除吗？', '提示', {
						confirmButtonText: '确定',
						cancelButtonText: '取消',
						type: 'info'
					}).then(() => {
						if ( id == '' ){
							message('异常操作！！',2);
							return false;
						}
						$.ajax({
							type : "post",
							url : "<?php echo url('user/del'); ?>",
							data:{id:id},
							dataType : "json",
							success : function(res){
								//console.log(res);
								if( res.code != 1 ){
									message(res.msg, 2);
								}else {
									message(res.msg, 1, 'reload');
								}
							},
							error : function (data) {
								message('操作异常！请重新操作!',2);
								history.go(0);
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

		// 编辑用户
		$('.editUsers').click(function(){
			var id = $(this).data('id');
			$.ajax({
				url: "<?php echo url('User/editUsers'); ?>",
				data: {"id": id},
				success: function (res) {
					if (res.code == 0) {
						message(res.msg, 2);
						return false;
					}
					$('.showEditUsers').empty();
					$('.showEditUsers').append(res.msg);
					$('.showEditUsers').modal('show');

				}
			})
		});


	});

	/**
	 * 启用/禁用函数
	 * @param user_id	用户id
	 * @param status	状态 1启用 2禁用
	 */
	function enableOperation(user_id, status) {
		$.ajax({
			url: "<?php echo url('Ajax/editTableParam'); ?>",
			type: 'post',
			data: {
				"table": "users",
				"param": "switch",
				"value": status,
				"idValue": user_id
			},
			success: function (res) {
				if (res == 1) {
					message('操作成功', 1, 'reload');
				} else {
					message('操作失败', 2);
				}

			}

		})
	}

	/**
	 * 启用/禁用谷歌口令
	 * @param user_id	用户id
	 * @param status	状态 1启用 2禁用
	 */
	function enableGoogle(user_id, status) {
		$.ajax({
			url: "<?php echo url('Ajax/editTableParam'); ?>",
			type: 'post',
			data: {
				"table": "users",
				"param": "is_use_google",
				"value": status,
				"idValue": user_id
			},
			success: function (res) {
				if (res == 1) {
					message('操作成功', 1, 'reload');
				} else {
					message('操作失败', 2);
				}

			}

		})
	}

	// 编辑用户-提交资料
	function editPreservation(id) {
		loading();
		var datas = {};
		var specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符
		var channels = {};
		$("input[name^=edit_channels_rate" + id + "]").each(function(i, el) {
			channels[$(this).data('channel_id')] = el.value;
		});
		datas.id = id;
		datas.name = $("input[name=name" + id + "]").val();
		datas.phone = $("input[name=phone" + id + "]").val();
		datas.min_money = $("input[name=min_money" + id + "]").val();
		datas.max_money = $("input[name=max_money" + id + "]").val();
		datas.passwd = $("input[name=passwd" + id + "]").val();
		datas.switch = $("input[name=status" + id +"]:checked").val();
		datas.audit_status = $("input[name=audit_status" + id +"]:checked").val();
		datas.channels = channels;
		//console.log(datas); return false;

		if (specialStr.exec(datas.passwd)) {
			message('密码不能输入特殊字符', 2);
			return false;
		}

		$.ajax({
			url: "<?php echo url('editUsers'); ?>",
			type: 'post',
			data: datas,
			success: function (res) {
				loading(0);
				if (res.code == 1) {
					message(res.msg, 1, 'reload');
				} else {
					message(res.msg, 2);
				}
			},
			error: function () {
				message('网络错误', 2);
			}
		});
	};


</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>