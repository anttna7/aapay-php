<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:67:"/data/aapay/public/../application/admin/view/withdrawal/userip.html";i:1566626124;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>抢单管理-提现抢单</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<style>
	input.form-control{display:inline-block;width:auto;}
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
	label span{display:inline-block;width:18%;padding-right:2%;text-align:right;font-weight:500;}
	span.demonstration{width:10%;}
	.el-date-editor--datetimerange.el-input__inner{width:86%;}
	.el-input__inner{background-color:rgba(242,244,246,1);}
	.el-input__inner input.el-range-input{background-color:rgba(242,244,246,1);color:#555;}
</style>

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
				<div class="bgf">
					<div class="pl20 pr20">

				</div>
				</div>


				<div class="bgf p30">
					<p class=" pb10">
						<span class="f16">提现IP审核</span>
					</p>
					<table class="table table01 table-striped f12">
						<tr>
							<th>商户编号</th>
							<th>商户名称</th>
							<th>提现IP</th>
							<th>提交时间</th>
							<th>操作</th>
						</tr>

						<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
						<tr>
							<td><?php echo $vo['user']['id']; ?></td>
							<td><?php echo $vo['user']['name']; ?></td>
							<td><?php echo $vo['ip']; ?></td>
							<td><?php echo $vo['create_time']; ?></td>
							<td>
								<?php if($vo['status'] == '0'): ?>
								<a href="javascript:void(0)" order-id="<?php echo $vo['id']; ?>" class="qdbtn mr10 " onclick="user_withdrawal_ip('<?php echo $vo['user']['id']; ?>','<?php echo $vo['ip']; ?>')">审核IP</a>
								<?php else: ?>
								<a href="javascript:void(0)" order-id="<?php echo $vo['id']; ?>" class="green">已审核</a>
								<?php endif; ?>

							</td>
						</tr>
						<?php endforeach; endif; else: echo "" ;endif; ?>
					</table>
					<nav aria-label="Page navigation" class="t_r">
						<?php echo $list->render(); ?>
					</nav>
				</div>
			</DIV>
		</div>

<input type="hidden" id="set-order-id" value="0">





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
$(function() {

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
	//----------------------------------------------------

    //查看订单详情
    $(".get-this-order-info").click(function () {
        var order_id = $(this).attr('order-id');
        thisOrderInfo(order_id);
    });

    //关闭modal框
    $("#order-but-close").click(function () {
        $("#get-order-info").modal('hide');
    });

    //取消码商抢单
	$('.order-but-cancel').click(function(){
        var order_id = $(this).attr('order-id');
        new Vue({
            created:function(){
                this.$confirm('点击确认，取消码商抢单, 是否继续?', '提示', {
                    confirmButtonText: '确定',
                    cancelButtonText: '取消',
                    type: 'warning'
                }).then(() => {
                    cancleWithdrawalOrder(order_id);
                }).catch(() => {
                    this.$message({
                        type: 'info',
                        message: '已取消操作'
                    });
                });
            }
        });

	});

    //平台直接确认提现
    $('.adminqueren').click(function(){
        var order_id = $(this).attr('order-id');
        var callback = $(this).attr('callback-url');
        new Vue({
            created:function(){
                this.$confirm('点击确认，由平台直接下发提现?', '提示', {
                    confirmButtonText: '确定',
                    cancelButtonText: '取消',
                    type: 'warning'
                }).then(() => {
                    adminWithdrawalOrder(order_id,callback);
                }).catch(() => {
                    this.$message({
                        type: 'info',
                        message: '已取消操作'
                    });
                });
            }
        });
    });

    //驳回
    $('.adminbohui').click(function(){
        var order_id = $(this).attr('order-id');
        var callback = $(this).attr('callback-url');
        new Vue({
            created:function(){
                this.$confirm('点击确认，驳回此提现订单（驳回会删除提现订单）?', '提示', {
                    confirmButtonText: '确定',
                    cancelButtonText: '取消',
                    type: 'warning'
                }).then(() => {
                    adminWithdrawalOrderbh(order_id,callback);
                }).catch(() => {
                    this.$message({
                        type: 'info',
                        message: '已取消操作'
                    });
                });
            }
        });
    });

	$('.x-review').click(function(){
        var order_id = $(this).attr('order-id');
        new Vue({
            created:function(){
                this.$confirm('确定已打款，通过订单打款审核', '审核操作', {
                    confirmButtonText: '确定',
                    cancelButtonText: '取消',
                    type: 'warning'
                }).then(() => {
                    review(order_id);
                }).catch(() => {
                    this.$message({
                        type: 'info',
                        message: '已取消操作'
                    });
                });
            }

        });

	});




})

/** 取消码商抢单
 * author xi
 * @param order_id
 */
	function cancleWithdrawalOrder(order_id){
		var merchant_id = $('#merchant-'+order_id).val(),
			 user_id = $('#user-'+order_id).val();

        $.ajax({
            type: "POST",
            url: "<?php echo url('Withdraw/cancleWithdrawalOrder'); ?>",
            data: {id: order_id,merchant_id:merchant_id,user_id:user_id},
            dataType: "json",
            success: function (res) {
                var type = 2;
                if (res.code == 1) {
                    type = 1;
                    $("#get-order-info").modal('hide');
                }
                message(res.msg,type);
            },
            error: function (data) {
                console.log('cancleWithdrawalOrder->系统异常');
            }
        })
	}

/** 平台直接确认提现订单
 * author xi
 * @param order_id
 */
function adminWithdrawalOrder(order_id,callback){
    $.ajax({
        type: "POST",
        url: "<?php echo url('Withdraw/adminWithdrawalOrder'); ?>",
        data: {id: order_id,callback:callback},
        dataType: "json",
        success: function (res) {
            var type = 2;
            if (res.code == 1) {
                type = 1;
                $("#get-order-info").modal('hide');
            }
            message(res.msg,type,'reload');
        },
        error: function (data) {
            console.log('adminWithdrawalOrder->系统异常');
        }
    })
}

/** 平台直接驳回提现订单
 * author xi
 * @param order_id
 */
function adminWithdrawalOrderbh(order_id,callback){
    $.ajax({
        type: "POST",
        url: "<?php echo url('Withdraw/adminWithdrawalOrderbh'); ?>",
        data: {id: order_id,callback:callback},
        dataType: "json",
        success: function (res) {
            var type = 2;
            if (res.code == 1) {
                type = 1;
                $("#get-order-info").modal('hide');
            }
            message(res.msg,type,'reload');
        },
        error: function (data) {
            console.log('adminWithdrawalOrder->系统异常');
        }
    })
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
        content: "<?php echo url('Withdraw/getOrderInfo'); ?>"+"?id="+order_id
    });
}


	function review(order_id){
        $.ajax({
            type: "POST",
            url: "<?php echo url('Withdraw/orderReview'); ?>",
            data: {id: order_id},
            dataType: "json",
            success: function (res) {
				if (res.code == 1) {
					message(res.msg, 1, 'reload');
					return false;
				}
				message(res.msg, 2);
            },
            error: function (data) {
                console.log('orderInfo->系统异常');
            }
        })
	}

//审核Ip
function user_withdrawal_ip(user_id,ip){
    new Vue({
        created:function(){
            this.$confirm('确实要允许'+ip+',进行提现操作吗？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'info'
            }).then(() => {
                if ( user_id == '' ){
                    message('异常操作！！',2);
                    return false;
                }
                $.ajax({
                    type : "post",
                    url : "<?php echo url('admin/Withdraw/userWithdrawalIp'); ?>",
                    data:{user_id:user_id,ip:ip},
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
}

</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>