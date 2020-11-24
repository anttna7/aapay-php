<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:62:"/data/aapay/public/../application/user/view/bank/bankList.html";i:1566626006;s:46:"./../application/user/view/common/default.html";i:1573086614;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<title>银行卡管理</title>
	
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

		<div class="contentbox">
			<DIV class=" p20">
				<div class="bgf p30">
					<h4 class="f18 pb10">银行卡管理</h4>
					<p class="f16 clearfix">
						<span class="fl pt5">共有 <span class="red"><?php echo $accountList->total(); ?></span> 条数据</span>
						<span class="fr">
							<a href="#" class="btn btn-primary" data-toggle="modal" data-target="#myModal1">+添加银行卡</a>

						</span>
					</p>
					<table class="table table01 table-striped">
						<tr>
							<th>ID</th>
							<th>到账类型</th>
							<th>到账账号</th>
							<th>银行卡信息</th>
							<th>到账用户</th>
							<th>操作</th>
						</tr>
						<?php if(is_array($accountList) || $accountList instanceof \think\Collection || $accountList instanceof \think\Paginator): $i = 0; $__LIST__ = $accountList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;?>
						<tr>
							<td><?php echo $list['id']; ?></td>
							<td><?php echo $list['bank_type_str']; ?></td>
							<td><?php echo $list['account_number']; ?></td>
							<td><?php echo $list['banks']['name']; if($list['branch']): ?>-<?php echo $list['branch']; endif; ?></td>
							<td><?php echo $list['account_name']; ?></td>
							<td>
								<a href="#" class="qdbtn qdbtn1 ml10 del-account" account-id="<?php echo $list['id']; ?>" data-toggle="modal" data-target="#myModal2">删除</a>
							</td>
						</tr>
						<?php endforeach; endif; else: echo "" ;endif; ?>

					</table>
					<nav aria-label="Page navigation" class="t_r">
						<?php echo $accountList->render(); ?>
					</nav>
				</div>
			</DIV>
		</div>
		<!-- 模态框（Modal）添加 -->
		<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header modal-header1 pt20">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title f16 pl30 " id="myModalLabel">添加支付宝账号</h4>
					</div>
					<div class="modal-body">
						<div class="pl10 pr10">
							<table width="100%" class="table01">
								<tr>
									<td width="120" class="t_r ">到账类型</td>
									<td>
										<select id="account_type" onchange="account_type()" class="form-control form-control01">
											<option value="0">选择账号类型</option>
											<?php if(is_array($bankTypeList) || $bankTypeList instanceof \think\Collection || $bankTypeList instanceof \think\Paginator): $k = 0; $__LIST__ = $bankTypeList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
											<option value="<?php echo $k; ?>"><?php echo $vo; ?></option>
											<?php endforeach; endif; else: echo "" ;endif; ?>
										</select>
									</td>
								</tr>
								<tr>
									<td class="t_r">账号</td>
									<td>
										<input type="text" id="account_number" class="form-control form-control01" placeholder="请输入账号">
									</td>
								</tr>
								<tr class="d_n" id="bank-type">
									<td class="t_r">银行</td>
									<td>
										<select name="bank_id" id="bank_id" class="form-control form-control01">
											<option value="0">请选择银行</option>
											<?php if(is_array($bankList) || $bankList instanceof \think\Collection || $bankList instanceof \think\Paginator): $i = 0; $__LIST__ = $bankList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
											<option value="<?php echo $vo['id']; ?>"><?php echo $vo['name']; ?></option>
											<?php endforeach; endif; else: echo "" ;endif; ?>
										</select>
									</td>
								</tr>
								<tr class="d_n" id="bank-branch">
									<td class="t_r">开户支行</td>
									<td>
										<input type="text" id="branch" class="form-control form-control01" placeholder="请输入开户支行">
									</td>
								</tr>
								<tr>
									<td class="t_r">到账用户</td>
									<td>
										<input type="text" id="account_name" class="form-control form-control01" placeholder="请输入用户名">
									</td>
								</tr>
							</table>
						</div>
					</div>
					<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
						<button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
						<button type="button" id="add-user-account" class="btn btn-danger pl20 pr20 fr">保存</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal -->
		</div>


		<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog01">
				<div class="modal-content">
					<div class="modal-body">
						<div class=" pt20 pl30 pr30">
							<div class="media">
								<div class="media-left">
									<i class="glyphicon glyphicon-exclamation-sign f36 orange"></i>
								</div>
								<div class="media-body">
									<h4 class="media-heading f18">温馨提示</h4>
									<div class="c_6">此操作将永久删除该记录, 是否继续?</div>
								</div>
							</div>
						</div>
					</div>
					<input id="del-id" value="0" type="hidden">
					<div class="modal-footer modal-footer1 clearfix">
						<button type="button" class="btn btn-default fl pl20 pr20" data-dismiss="modal">取消</button>
						<span class="fr">
							<button type="button" id="del-user-account" class="btn btn-danger pl20 pr20">删除</button>
						</span>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal -->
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
	    //点击添加收款账号
		$('#add-user-account').click(function(){
            addAccount();
		});


        $('#del-user-account').click(function(){
            var del_id = $('#del-id').val();
            delAccount(del_id);
        });

        $('.del-account').click(function(){
            var edit_id = $(this).attr('account-id');
            $('#del-id').val(edit_id);
        });

	});

    /**
	 * 添加账户
     * @returns {boolean}
     */
	function addAccount(){
        var account_type = $('#account_type').val(),
            account_number = $('#account_number').val(),
			bank_id = $('#bank_id').val(),
			account_name = $('#account_name').val(),
			branch = $('#branch').val();

        if(account_type=='0' || account_type==null){
            message('请选择选择账号类型',2);
            $('#account_type').focus();return false;
        }
        if(account_number=='' || account_number==null){
            message('请输入收款账号',2);
            $('#account_number').focus();return false;
        }else{
            //验证账号唯一
            is_one_account_number(account_number,account_type);
		}
        if(account_type=='2') {
            if (bank_id == '0' || bank_id == null) {
                message('请选择收款账号所属银行',2);
                $('#bank_id').focus();return false;
            }
        }
        if(account_name=='' || account_name==null){
            message('收款人姓名不能为空',2);
            $('#account_name').focus();return false;
        }

        $.ajax({
            type: "POST",
            url: '<?php echo url("user/Bank/addAcount"); ?>',
            data: {account_type:account_type,account_number:account_number,bank_id:bank_id,account_name:account_name, branch: branch},
            dataType: "json",
            success: function(res){
            	if (res.code == 1) {
					message(res.msg,1,'reload');
				} else {
					message(res.msg, 2);
				}

            },
            error:function(data){
                console.log('系统异常');
            }
        });
	}

	/**
	 * 验证收款账号唯一
	 * */
	function is_one_account_number(account_number,account_type){
        $.ajax({
            type: "POST",
            url: '<?php echo url("user/Bank/isAccountNumber"); ?>',
            data: {account_number:account_number,account_type:account_type},
            dataType: "json",
            success: function(res){
                if(res.code!=1){
                    message(res.msg,2);
                    return false;
				}
                console.log(res.code);
            },
            error:function(data){
                console.log('系统异常');
            }
        });
	}

    /**显示银行列表
	 * account_type
     */
	function account_type(){
        var account_type = $('#account_type').val();
        var account_type_edit = $('#account_type-edit').val();
	    if(account_type == '2'){
            $('#bank-type').removeClass('d_n');
            $('#bank-branch').removeClass('d_n');
		}else{
            $('#bank-type').addClass('d_n');
            $('#bank-branch').addClass('d_n');
		}
		if(account_type_edit == '2'){
            $('#bank-type-edit').removeClass('d_n');
            $('#bank-branch-edit').removeClass('d_n');
		}else{
            $('#bank-type-edit').addClass('d_n');
            $('#bank-branch-edit').addClass('d_n');
		}
	}



	function delAccount(id){
	   // alert(id);return false;
        $.ajax({
            type: "GET",
            url: '<?php echo url("user/Bank/delAcount"); ?>',
            data: {id:id},
            dataType: "json",
            success: function(res){
                message(res.msg);
                console.log(res.code);
                if(res.code == '1'){
                    window.location.reload();
                }
            },
            error:function(data){
                console.log('系统异常');
            }
        });
	}
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</html>
