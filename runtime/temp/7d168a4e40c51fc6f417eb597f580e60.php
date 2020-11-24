<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:69:"/data/aapay/public/../application/admin/view/order/nomatch_admin.html";i:1566626006;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>交易管理-无匹配订单</title>
    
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
								<td class="blue1 t_r" width="100">平台名称</td>
								<td width="150"><input type="text" class="form-control unit_id" value="<?php echo input('unit_id',''); ?>"  placeholder="请输入"></td>

								<td class="blue1 t_r" width="150">网站 名称/手机号</td>
								<td width="200"><input type="text" class="form-control user_name" value="<?php echo input('user_name',''); ?>"  placeholder="请输入"></td>
								<td class="blue1 t_r" width="150">码商 名称/手机号</td>
								<td width="200"><input type="text" class="form-control merchant_name"  value="<?php echo input('merchant_name',''); ?>"  placeholder="请输入"></td>
								<td class="blue1 t_r" width="80">通道</td>
								<td width="200">
									<select class="form-control channel_id">
										<option value="">全部</option>
										<?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): if( count($channels)==0 ) : echo "" ;else: foreach($channels as $k=>$vo): ?>
										<option value="<?php echo $k; ?>" <?php if($k == input('channel_id')): ?>selected <?php endif; ?> ><?php echo $vo['name']; ?></option>
										<?php endforeach; endif; else: echo "" ;endif; ?>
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
						<span class="fl f16 pt5">无匹配订单</span>
						<span class="fr export">
							<a  class="btn btn-primary"><i class="glyphicon glyphicon-open"></i> 导出列表</a>
						</span>
					</p>
					<table class="table table01 table-striped f12">
						<tr>
							<th>系统订单号/银行卡卡号</th>
							<th>通道名称</th>
							<th>实付</th>
							<th>支付时间</th>
							<th>备注</th>
							<th>回调ip</th>
							<th>回调来源</th>
							<th>操作</th>
						</tr>
						<?php if(is_array($order) || $order instanceof \think\Collection || $order instanceof \think\Paginator): $i = 0; $__LIST__ = $order;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
						<tr>
							<td><?php echo $vo['order_no']; ?></td>
							<td><?php echo $vo['channel_id']; ?></td>
							<td> <span class="red"><?php echo $vo['money']; ?></span></td>
							<td><?php echo $vo['create_time']; ?></td>
							<td><?php echo $vo['mark']; ?></td>
							<td><?php echo $vo['callback_ip']; ?></td>
							<td><?php echo $vo['callback_source']; ?></td>
							<td>
								<?php if($vo['callback_status'] == '1'): ?>
								<a href="javascript:void(0)" order-no=<?php echo $vo['order_no']; ?>  class="qdbtn opt-order">补单</a>
								<?php else: ?>
								<a >已处理</a>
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
            var user_name = $(".user_name").val();
            var merchant_name = $(".merchant_name").val();
            var channel_id = $(".channel_id").val();

            window.location.href="<?php echo url('order/nomatch'); ?>"+"?user_name="+user_name+"&merchant_name="+merchant_name+"&channel_id="+channel_id + "&unit_id=" + unit_id;
        });

        //筛选条件清除
        $(".clear-search").click(function(){
            window.location.href="<?php echo url('order/nomatch'); ?>";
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
                        window.location.href="<?php echo url('order/exportNomatch'); ?>";
                    }).catch(() => {
                        this.$message({
                            type: 'info',
                            message: '已取消'
                        });
                    });
                }
            });

        });

        //补单
        $('.opt-order').click(function () {
            var order_no = $(this).attr('order-no');
            new Vue({
                created:function(){
                    this.$confirm('你确定要处理吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        $.ajax({
                            type : "post",
                            url : "<?php echo url('order/suppleNomatchOrder'); ?>",
                            data:{order_no:order_no},
                            dataType : "json",
                            success : function(res){
                                message(res.msg, 1, 'reload');
                            },
                            error : function (res) {
                            	message(res.msg, 2);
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