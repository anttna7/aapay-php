<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:71:"/data/aapay/public/../application/admin/view/recharge/account_list.html";i:1605541083;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>收款账号管理</title>
    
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
				<tr style="display:none">
					<td class="blue1 t_r" width="120">码商账号/手机号</td>
					<td width="200"><input type="text" name="merchant_name" class="form-control" value="<?php echo input('merchant_name'); ?>" placeholder="码商账号/手机号"></td>
					<td><input type="button" value="筛选" class="btn btn-primary" id="searchData"></td>
				</tr>
				</tbody>
			</table>
		</div>


		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5">账号列表</span>
				<a href="#" class="btn btn-primary fr" data-toggle="modal" data-target="#myModal1">添加收款账户</a>

			</p>
			<table class="table table01 table-striped f12">
				<tbody>
				<tr>
					<th>编号</th>
					<th>姓名</th>
					<th>收款账号</th>
					<th>账号类型</th>
					<th>银行</th>
					<th>统计收款</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td><?php echo $vo['name']; ?></td>
					<td>
						<?php if($vo['type'] == '3'): ?>
						<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $vo['account']; ?>"/><br/>
						<?php endif; ?>
						<?php echo $vo['account']; ?>
					</td>
					<td >
						<?php if($vo['type'] == '1'): ?>
							支付宝
						<?php endif; if($vo['type'] == '2'): ?>
						银行卡
						<?php endif; if($vo['type'] == '3'): ?>
						USDT-ERC20
						<?php endif; ?>

					</td>
					<td class="green">
						<?php if(is_array($bankList) || $bankList instanceof \think\Collection || $bankList instanceof \think\Paginator): $i = 0; $__LIST__ = $bankList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo2): $mod = ($i % 2 );++$i;if($vo['bank_id'] == $vo2['id']): ?>
							<?php echo $vo2['name']; endif; endforeach; endif; else: echo "" ;endif; ?>
					</td>
					<td><?php echo $vo['account_count_money']; ?></td>
					<td>
						<a href="javascript:void(0);" class="qdbtn qdbtn1 mr10 toggle-status del-click" id-dei="<?php echo $vo['id']; ?>">删除</a>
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


<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close add-close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" id="myModalLabel">添加收款账号</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">收款姓名</td>
							<td>
								<input type="text" class="form-control form-control01 " id="add-name" placeholder="收款真实姓名">
							</td>
						</tr>
						<tr>
							<td width="120" class="t_r ">收款账号</td>
							<td>
								<input type="text" class="form-control form-control01" id="add-account" placeholder="收款账号">
							</td>
						</tr>

						<tr>
							<td width="120" class="t_r ">收款类型</td>
							<td>
								<select id="add-type" class="form-control search-status">
									<option value="1"  >支付宝</option>
									<option value="2"  >银行卡</option>
									<option value="3"  >USDT-ERC20</option>
								</select>
							</td>
						</tr>


						<tr style="display:none" id="tr-add-bank">
							<td class="t_r">选择银行</td>
							<td>
								<select id="add-bank"  class="form-control search-status">
									<?php if(is_array($bankList) || $bankList instanceof \think\Collection || $bankList instanceof \think\Paginator): $i = 0; $__LIST__ = $bankList;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
									<option value="<?php echo $vo['id']; ?>"  ><?php echo $vo['name']; ?></option>
									<?php endforeach; endif; else: echo "" ;endif; ?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="t_r">备注</td>
							<td>
								<textarea class="form-control" rows="3" id="add-txt"></textarea>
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



		$('#add-type').change(function(){
            var type = $('#add-type option:selected').val();
            if(type == '2'){
                $('#tr-add-bank').show();
			}else{
                $('#tr-add-bank').hide();
			}
		});

		//添加
		$('.add-merchant').click(function(){
            var name = $('#add-name').val();
            var account = $('#add-account').val();
            var type = $('#add-type option:selected').val();
            var bank = $('#add-bank option:selected').val();
            var txt = $('#add-txt').val();

            if(type == '1'){
                bank = 0;
			}
            $.ajax({
                type : "post",
                url : "<?php echo url('Recharge/addAccount'); ?>",
                data:{name:name,account:account,type:type,bank:bank,txt:txt},
                dataType : "json",
                success : function(res){
                    if( res.code == 1 ){
                        message(res.msg);
                        window.location.href="<?php echo url('Recharge/account'); ?>";
                    }else {
                        $('#add-tips').html(res.msg);
                    }
                }

            });
		});

		//删除
        $('.del-click').click(function(){
            var id = $(this).attr('id-dei');
            layer.confirm('<h5><b>确认删除收款账号信息吗？</b></h5>', {
                title:'删除操作',
                area: ['420px', 'auto'],
                btn: ['确认删除','取消操作'] //按钮
            }, function() {
                $.ajax({
                    type: "post",
                    url: "<?php echo url('Recharge/delAccount'); ?>",
                    data: {id: id},
                    dataType: "json",
                    success: function (res) {
                        layer.closeAll();
                        if (res.code == 1) {
                            message(res.msg);
                        }
                        window.location.href = "<?php echo url('Recharge/account'); ?>";
                    }

                })
            })
        });
	});

    /**
     * 获取订单信息
     * @param order_id
     */
    function setMerchant(id){

        //iframe窗
        layer.open({
            type: 2,
            title: '指定码商通道',
            shadeClose: true,
            shade: false,
            maxmin: true, //开启最大化最小化按钮
            area: ['893px', '600px'],
            content: "<?php echo url('Designation/setMerchant'); ?>"+"?id="+id
        });
    }


    function getMerchant(id){

        //iframe窗
        layer.open({
            type: 2,
            title: '已指定的码商通道',
            shadeClose: true,
            shade: false,
            maxmin: true, //开启最大化最小化按钮
            area: ['893px', '600px'],
            content: "<?php echo url('Designation/getMerchant'); ?>"+"?id="+id
        });
    }

</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>