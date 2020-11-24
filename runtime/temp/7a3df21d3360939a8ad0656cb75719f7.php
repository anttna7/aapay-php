<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:65:"/data/aapay/public/../application/member/view/merchant/index.html";i:1566626124;s:48:"./../application/member/view/common/default.html";i:1574894982;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
	<meta charset="UTF-8" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
	<meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1" />
	<meta http-equiv="X-UA-Compatible" content="IE=9" />
	<title>子商户首页</title>
	
	<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
	<link href="/static/member/css/base_cwn.css" type="text/css" rel="stylesheet">
	<!--element css-->
	<link rel="stylesheet" href="/static/common/element/index.css">
	<!--element css-->
	
<style>
    .addDown {
        float: right;
    }
    .clearF {
        clear: both;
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
	

	
<div class="contentbox">
    <DIV class=" p20">
        <div class="bgf p20">

        </div>
        <div class="bgf p30 mt20">
            <p class="addDown">
                <input type="button" value="添加子商户"  id="add-button"  data-toggle="modal" data-target="#myModal1" class="btn btn-primary">
            </p>
            <div class="clearF"></div>
            <table class="table table01 table-striped">
                <tr>
                    <th>编号</th>
                    <th>登录账号</th>
                    <th>用户账号</th>
                    <th>最后登录IP</th>
                    <th>今日收款</th>
                    <th>昨日收入</th>
                    <th>全部收入</th>
                    <th>最后登录时间</th>
                    <th>账户余额</th>
                    <th>账户状态</th>
                    <th>审核状态</th>
                </tr>
                <?php foreach($data as $vo): ?>
                <tr>
                    <td><?php echo $vo['id']; ?></td>
                    <td><?php echo $vo['name']; ?></td>
                    <td><?php echo $vo['phone']; ?></td>
                    <td><?php echo $vo['login_ip']; ?></td>
                    <td><span class="blue">¥ <?php echo (isset($vo['countData']['today']['order_money_sum']) && ($vo['countData']['today']['order_money_sum'] !== '')?$vo['countData']['today']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['today']['order_sum']) && ($vo['countData']['today']['order_sum'] !== '')?$vo['countData']['today']['order_sum']:0); ?>笔</td>
                    <td><span class="green">¥ <?php echo (isset($vo['countData']['yesterday']['order_money_sum']) && ($vo['countData']['yesterday']['order_money_sum'] !== '')?$vo['countData']['yesterday']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['yesterday']['order_sum']) && ($vo['countData']['yesterday']['order_sum'] !== '')?$vo['countData']['yesterday']['order_sum']:0); ?>笔</td>
                    <td><span class="red">¥ <?php echo (isset($vo['countData']['all']['order_money_sum']) && ($vo['countData']['all']['order_money_sum'] !== '')?$vo['countData']['all']['order_money_sum']:0.00); ?>/</span> <?php echo (isset($vo['countData']['all']['order_sum']) && ($vo['countData']['all']['order_sum'] !== '')?$vo['countData']['all']['order_sum']:0); ?>笔</td>
                    <td><?php echo $vo['LoginTimeShow']; ?></td>
                    <td class="orange"><?php echo (isset($vo['users_balance']['balance']) && ($vo['users_balance']['balance'] !== '')?$vo['users_balance']['balance']:0); ?></td>
                    <td >
                        <?php if($vo['switch'] == '1'): ?>
                        <span class="green">正常</span>
                        <?php else: ?>
                        <span class="red">禁用</span>
                        <?php endif; ?>

                    </td>
                    <td class="green">
                        <?php if($vo['audit_status'] == '1'): ?>
                        <span class="green">已审核</span>
                        <?php else: ?>
                        <span class="red">未审核</span>
                        <?php endif; ?>
                    </td>

                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="10">
                        <div style="float: right">
                            <?php echo $data->render(); ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </DIV>
</div>

<!--添加账号-->
<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header1 pt30">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title f16 pl30 " id="myModalLabel2">添加用户</h4>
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
                                <label class="checkbox-inline">
                                    <input type="radio" id="inlineCheckbox3" name="add_status" class="alipay_account" checked value="1"> 正常
                                </label>
                                <label class="checkbox-inline">
                                    <input type="radio" id="inlineCheckbox4" name="add_status" class="alipay_account"  value="2"> 禁用
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td class="t_r">审核状态</td>
                            <td>
                                <label class="checkbox-inline">
                                    <input type="radio" id="inlineCheckbox1" name="add_auditStatus" class="alipay_account" checked value="1"> 已审核
                                </label>
                                <label class="checkbox-inline">
                                    <input type="radio" id="inlineCheckbox2" name="add_auditStatus" class="alipay_account"  value="2"> 未审核
                                </label>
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
                <button type="button"  class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary pl20 pr20 fr" id="addPreservation">保存</button>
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

	
<script src="/static/member/js/cwn.js"></script>
<script>
    $(function(){

        //添加用户
        $('#addPreservation').click(function () {
            loading();
            var datas = {};
            var channels = {};
            var specialStr = /[`~!@#$%^&*+<>{}\/'[\]]/im; // 判断特殊字符
            $("input[name^='add_channels_rate']").each(function(i, el) {
                channels[$(this).data('channels_id')] = el.value;
            });

            datas.name = $("input[name='add_name']").val();
            datas.phone = $("input[name='add_phone']").val();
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
                    message('网络错误');
                }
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