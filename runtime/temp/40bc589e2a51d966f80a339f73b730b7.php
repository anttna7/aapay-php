<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:70:"/data/aapay/public/../application/admin/view/merchant/index_admin.html";i:1574894982;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>码商管理</title>
    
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
					<td class="blue1 t_r" width="120">平台账号</td>
					<td><input type="text" class="form-control search-unit_id" value="<?php echo input('unit_id'); ?>" placeholder="请输入平台账号"></td>
					<td class="blue1 t_r" width="120">编号/账号/手机号</td>
					<td><input type="text" class="form-control search-name" value="<?php echo input('name'); ?>" placeholder="请输入编号/账号/手机号"></td>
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
		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5">码商账号列表</span>
				<a href="#" class="btn btn-primary fr" data-toggle="modal" data-target="#myModal1">添加码商</a>
			</p>
			<table class="table table01 table-striped f12">
				<tr>
					<th>编号</th>
					<th>登录账号</th>
					<th>手机号</th>
					<th>最后登录信息</th>
					<th>收款统计</th>
					<th>账户余额</th>
					<th>所属平台</th>
					<th>所属代理</th>
					<th>账户权重</th>
					<th>账户状态</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($data) || $data instanceof \think\Collection || $data instanceof \think\Paginator): $i = 0; $__LIST__ = $data;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td><?php echo $vo['merchant_status']==1?'系统码商':'独立码商'; ?><br/><?php echo $vo['name']; ?></td>
					<td><?php echo $vo['phone']; ?></td>
					<td>
						IP: <?php echo $vo['login_ip']; ?>  <br/>
						时间: <?php echo $vo['LoginTimeStr']; ?>
					</td>
					<td>今日收款：<span class="blue">¥ <?php echo $vo['today_money']; ?>/</span><?php echo $vo['today_num']; ?>笔<br/>
						昨日收款：<span class="green">¥ <?php echo $vo['yesterday_money']; ?>/</span><?php echo $vo['yesterday_num']; ?>笔<br/>
						一周收款：<span class="red">¥ <?php echo $vo['all_money']; ?>/</span><?php echo $vo['all_num']; ?>笔</td>
					<td class="orange"><?php echo $vo['balance']; ?></td>
					<td><?php echo $vo['UnitName']; ?></td>
					<td><?php if($vo['tid']): ?><span class="blue">名称：<?php echo $vo['tid']['name']; ?><br/>编号:<?php echo $vo['tid']['id']; ?></span><?php else: ?><span class="green">系统</span><?php endif; ?></td>
					<td><?php echo $vo['weight']; ?></td>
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
						<a href="javascript:void(0)" class="qdbtn mr10 edit-merchant"  id="<?php echo $vo['id']; ?>">编辑</a>
						<a  href="javascript:void(0)" class="qdbtn mr10 merchant-channel"  merchant-id="<?php echo $vo['id']; ?>">通道开关</a>
						<a  href="javascript:void(0)" class="qdbtn mr10 off-channel"  merchant-id="<?php echo $vo['id']; ?>">下线所有通道</a>

						<?php if($vo['switch'] == '1'): ?>
						<a href="javascript:void(0)" class="qdbtn qdbtn1 mr10 toggle-status" merchant-id="<?php echo $vo['id']; ?>" >禁用</a>
						<?php else: ?>
						<a href="javascript:void(0)" class="qdbtn  mr10 toggle-status" style="background:#999;color:#fff;" merchant-id="<?php echo $vo['id']; ?>" >开启</a>
						<?php endif; ?>

						<a href="<?php echo url('order/index',['merchant_name'=>$vo['name']]); ?>" class="qdbtn qdbtn2 mr10">交易订单</a>
						<a href="javascript:" class="qdbtn qdbtn1 mr10 showBalance" data-user_id="<?php echo $vo['id']; ?>">出入金记录</a>
						<?php if($vo['is_use_google'] == 1): ?>
						<a href="javascript:void(0)" class="qdbtn qdbtn2 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 2)">禁用口令</a>
						<?php else: ?>
						<a href="javascript:void(0)" class="qdbtn qdbtn1 mr10" onclick="enableGoogle('<?php echo $vo['id']; ?>', 1)">启用口令</a>
						<?php endif; ?>
						<a href="javascript:void(0);" class="qdbtn qdbtn1 mr10 toggle-status del-click" id-dei="<?php echo $vo['id']; ?>">删除</a>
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



<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close add-close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" id="myModalLabel">添加码商</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">码商类型</td>
							<td>
								<select id="merchant_status" class="form-control search-status">
									<option value="1"  >系统码商</option>
									<option value="2"  >独立码商（子商户权限）</option>
								</select>
							</td>
						</tr>
						<tr>
							<td width="120" class="t_r ">用户名称</td>
							<td>
								<input type="text" class="form-control form-control01 add-name" placeholder="请输入用户名称">
							</td>
						</tr>
						<tr>
							<td width="120" class="t_r ">密码</td>
							<td>
								<input type="text" class="form-control form-control01 add-pwd" placeholder="请输入密码">
							</td>
						</tr>
						<tr>
							<td class="t_r">手机号码</td>
							<td>
								<input type="text" class="form-control form-control01 add-phone" placeholder="请输入手机号">
							</td>
						</tr>
						<tr>
							<td class="t_r">最低余额限制</td>
							<td>
								<input type="text" class="form-control form-control01 add-min-balance" placeholder="最低余额限制:请输入数字">
							</td>
						</tr>

						<tr>
							<td class="t_r">账号状态</td>
							<td>
								<label><input type="radio" name="add-switch"  value="1" checked> 正常</label>
								<label class="pl20"><input type="radio"  name="add-switch" value="2"> 禁用</label>
							</td>
						</tr>
						<tr>
							<td class="t_r">费率设置</td>
							<td>
								<?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $k = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
								<div class="row" style="margin-bottom: 10px;">
									<div class="col-lg-6 col-md-6 col-sm-6">
										<input type="button" class="form-control form-control01" value="<?php echo $vo['name']; ?>" disabled >

									</div>
									<div class="col-lg-6 col-md-6 col-sm-6">
										<input type="text" class="form-control form-control01 add-rate" channel-id="<?php echo $vo['id']; ?>" value="<?php echo $vo['rate']; ?>" placeholder="请输入费率">
									</div>
								</div>
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</td>
						</tr>
						<tr>
							<td class="t_r">审核状态</td>
							<td>
								<label><input type="radio" name="add-audit-status" value="1" checked> 已审核</label>
								<label class="pl20"><input type="radio" name="add-audit-status" value="2"> 未审核</label>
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
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<button type="button" class="btn btn-default pl20 pr20 fl add-cannel" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr add-merchant">保存</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close edit-close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" >编辑码商</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">用户名称</td>
							<td>
								<input type="text" class="form-control form-control01 edit-name" placeholder="请输入账号">
							</td>
						</tr>
						<tr>
							<td width="120" class="t_r ">密码</td>
							<td>
								<input type="text" class="form-control form-control01 edit-pwd" placeholder="请输入密码">
							</td>
						</tr>
						<tr>
							<td class="t_r">手机号码</td>
							<td>
								<input type="text" class="form-control form-control01 edit-phone" placeholder="请输入账号">
							</td>
						</tr>
						<tr>
							<td class="t_r">最低余额限制</td>
							<td>
								<input type="text" class="form-control form-control01 edit-min-balance" placeholder="最低余额限制:请输入数字">
							</td>
						</tr>
						<tr>
							<td class="t_r">权重</td>
							<td>
								<input type="text" class="form-control form-control01 edit-weight" placeholder="请输入权重">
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
										<input type="text" class="form-control form-control01 edit-rate" channel-id="<?php echo $vo['id']; ?>" value="<?php echo $vo['rate']; ?>" placeholder="请输入费率">
									</div>
								</div>
								<?php endforeach; endif; else: echo "" ;endif; ?>
							</td>
						</tr>
						<tr>
							<td class="t_r">账号状态</td>
							<td>
								<label><input type="radio" name="edit-switch" value="1" > 正常</label>
								<label class="pl20"><input type="radio" name="edit-switch" value="2" > 禁用</label>
							</td>
						</tr>
						<tr>
							<td class="t_r">审核状态</td>
							<td>
								<label><input type="radio" name="edit-audit" value="1" > 已审核</label>
								<label class="pl20"><input type="radio" name="edit-audit" value="2" >未审核</label>
							</td>
						</tr>
						<tr>
							<td class="t_r">账户余额</td>
							<td>
								<span class="edit-balance"></span>
								<a  class="btn btn-xs btn-success opt-money" opt-name="add" >增加</a>
								<a class="btn btn-xs btn-warning opt-money" opt-name="del">扣减</a>
								<!--<a class="btn btn-xs btn-info opt-record" >余额变动列表</a>-->

							</td>
						</tr>
						<tr>
							<td colspan="2" style="text-align: center">
								<p style="color:red;font-size: 16px;" id="edit-tips"></p>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<button type="button" class="btn btn-default pl20 pr20 fl edit-cannel" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr submit-edit" >保存</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog01">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close opt-close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" ><span class="opt-title"></span>账户金额</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r">账户余额</td>
							<td class="opt-balance" >

							</td>
						</tr>
						<tr>
							<td class="t_r opt-body" ></td>
							<td>
								<input type="text" class="form-control form-control01 option-money" placeholder="请输入">
							</td>
						</tr>
						<tr>
							<td class="t_r " >操作说明</td>
							<td>
								<input type="text" class="form-control form-control01 option-txt" placeholder="请输入">
							</td>
						</tr>
						<tr>
							<td colspan="2" style="text-align: center">
								<p style="color:red;font-size: 16px;" id="opt-tips"></p>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<button type="button" class="btn btn-default pl20 pr20 fl opt-cancel" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr opt-submit">保存</button>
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
		//筛选
		$(".search").click(function(){
			var unit_id = $(".search-unit_id").val();
			var name = $(".search-name").val();
			var status = $(".search-status").val();
			var audit_status = $(".search-audit-status").val();

			window.location.href="<?php echo url('merchant/index'); ?>"+"?name="+name+"&status="+status+"&audit_status="+audit_status + "&unit_id=" + unit_id;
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

		//操作金额
		$('.opt-money').click(function () {
			var opt = $(this).attr('opt-name');
			var balance = $('.edit-balance').text();
			var name = '增加';
			if(opt == 'del') {
				name = '扣减';
			}
			$('.opt-title').html(name);
			$('.opt-body').html(name);
			$('.opt-balance').html(balance);

			$('#myModal2').modal('show');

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
            var txt = $('.option-txt').val();

			if(opt == '增加'){
				opt = 'increase';
			}else if(opt == '扣减'){
				opt = 'decrease';
			}


			btn_target.addClass("disabled");


			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/editBalance'); ?>",
				data:{operation:opt,merchant_id:merchant_id,money:money,txt:txt},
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

		//修改码商页面
		$('.edit-merchant').click(function () {
			var merchant_id = $(this).attr('id');

			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/getOneMerchant'); ?>",
				data:{merchant_id:merchant_id},
				dataType : "json",
				success : function(res){
					$('.edit-name').val(res.data.name);
					$('.edit-phone').val(res.data.phone);
					$('.edit-balance').text(res.data.balance);
					$('.edit-weight').val(res.data.weight);
					$('.edit-min-balance').val(res.data.min_balance);
					$("input:radio[name=edit-switch][value="+res.data.switch+"]").prop("checked",true);
					$("input:radio[name=edit-audit][value="+res.data.audit_status+"]").prop("checked",true);
					$('.opt-id').val(res.data.id);
					$('.opt-balance').val(res.data.balance);

					var rate = res.data.rate;
					$('.edit-rate').each(function(){
						var id = $(this).attr('channel-id');
						$(this).val(rate[id]);
					});


				},
				error : function (res) {
				}
			});

			$('#myModal').modal('show');

		});
		$(".edit-cannel,.edit-close").click(function () {
			$('.edit-name').val('');
			$('.edit-phone').val('');
			$('.edit-balance').text('');
			$('.edit-weight').text('');
			$("input[name=edit-switch]").prop("checked",false);
			$("input[name=edit-audit]").prop("checked",false);
			$('.opt-id').val('');
			$('.opt-balance').val('');
			$('#edit-tips').html('');
		});

		//提交码商修改
		$(".submit-edit").click(function(){
			var btn_target = $(this);
			if(btn_target.hasClass("disabled")){
				message("正在处理!!请不要重复提交");return;
			}
			var merchant_id = $('.opt-id').val();
			var name = $('.edit-name').val();
			var pwd = $('.edit-pwd').val();
			var	phone = $('.edit-phone').val();
			var	weight = $('.edit-weight').val();
			var status = $('input:radio[name="edit-switch"]:checked').val();
            var audit_status = $('input:radio[name="edit-audit"]:checked').val();
            var min_balance = $('.edit-min-balance').val();

			var rate = '';
			$('.edit-rate').each(function(){
				rate += $(this).attr('channel-id')+'-'+$(this).val()+',';
			});

			var msg = edit_validate(name,phone);
			if(msg != true){
				$('#add-tips').html(msg);return;
			}

			btn_target.addClass("disabled");

			var postData = {
				merchant_id:merchant_id,
				name:name,
				passwd:pwd,
				phone:phone,
				weight:weight,
				switch:status,
				audit_status:audit_status,
                min_balance:min_balance,

				rate:rate
			};
			//console.log(postData); return false;
			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/editMerchant'); ?>",
				data:postData,
				dataType : "json",
				success : function(res){
					btn_target.removeClass("disabled");
					if( res.status == 1 ){
						message(res.msg,1,'reload');
						//window.location.href="<?php echo url('merchant/index'); ?>";
					}else {
						$('#edit-tips').html(res.msg);
					}
				},
				error : function (res) {
					btn_target.removeClass("disabled")
				}

			});
		});

		//添加码商
		$(".add-merchant").click(function(){
			var btn_target = $(this);
			if(btn_target.hasClass("disabled")){
				message("正在处理!!请不要重复提交");return;
			}

			var name = $('.add-name').val();
			var pwd = $('.add-pwd').val();
			var	phone = $('.add-phone').val();
			var status = $('input:radio[name="add-switch"]:checked').val();
			var audit_status = $('input:radio[name="add-audit-status"]:checked').val();
			var merchant_status = $('#merchant_status option:selected').val();
            var min_balance = $('.add-min-balance').val();
			var rate = '';
			$('.add-rate').each(function(){
				rate += $(this).attr('channel-id')+'-'+$(this).val()+',';
			});

			var msg = add_validate(name,pwd,phone);
			if(msg != true){
				$('#add-tips').html(msg);return;
			}

			btn_target.addClass("disabled");

			var postData = {
				name:name,
				passwd:pwd,
				phone:phone,
				switch:status,
				audit_status:audit_status,
				merchant_status:merchant_status,
                min_balance:min_balance,
				rate:rate
			};

			$.ajax({
				type : "post",
				url : "<?php echo url('merchant/addMerchant'); ?>",
				data:postData,
				dataType : "json",
				success : function(res){
					btn_target.removeClass("disabled");
					if( res.status == 1 ){
						message(res.msg);
						window.location.href="<?php echo url('merchant/index'); ?>";
					}else {
						$('#add-tips').html(res.msg);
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
						message(res.msg);
						window.location.href="<?php echo url('merchant/index'); ?>";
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

        // 通道开关
        $('.merchant-channel').click(function () {
            var merchant_id = $(this).attr('merchant-id');
            layer.open({
                type: 2,
                title: '类型通道开关',
                shadeClose: true,
                shade: false,
                maxmin: true, //开启最大化最小化按钮
                area: ['80%', '90%'],
                content: "<?php echo url('Merchant/channelList'); ?>"+"?merchant_id=" + merchant_id
            });
        });

        // 下线该码商所有通道
        $('.off-channel').click(function(){
            var id = $(this).attr('merchant-id');
            new Vue({
                created:function(){
                    this.$confirm('确实要下线该码商的所有通道吗？（该操作会把该码商的所有收款账号关闭网关）', '提示', {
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
                            url : "<?php echo url('merchant/offChannels'); ?>",
                            data:{id:id},
                            dataType : "json",
                            success : function(res){
                                if( res.code != 1 ){
                                    message(res.msg, 2);
                                }else {
                                    message(res.msg, 1, 'reload');
                                }
                            },
                            error : function (data) {
                                message('操作异常！请重新操作!',2);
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
		})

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
							url : "<?php echo url('merchant/del'); ?>",
							data:{id:id},
							dataType : "json",
							success : function(res){
								if( res.code != 1 ){
									message(res.msg, 2);
								}else {
									message(res.msg, 1, 'reload');
								}
							},
							error : function (data) {
								message('操作异常！请重新操作!',2);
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
				"table": "merchants",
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
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>