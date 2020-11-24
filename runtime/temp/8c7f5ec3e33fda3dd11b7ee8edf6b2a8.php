<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:72:"/data/aapay/public/../application/admin/view/recharge/recharge_list.html";i:1573863890;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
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
				<tr>
					<td class="blue1 t_r" width="120">码商账号/手机号</td>
					<td width="200"><input type="text" name="merchnat_id" class="form-control" value="<?php echo input('merchnat_id'); ?>" placeholder="码商账号/手机号"></td>
					<td class="blue1 t_r" width="120">订单号</td>
					<td width="200"><input type="text" name="order_no" class="form-control" value="<?php echo input('order_no'); ?>" placeholder="订单号"></td>
					<td class="blue1 t_r" width="120">收款账号</td>
					<td width="200">
						<select id="recharge_accounts_id" class="form-control search-status">
							<option value="0"  >请选择</option>
							<?php if(is_array($accountlist) || $accountlist instanceof \think\Collection || $accountlist instanceof \think\Paginator): $i = 0; $__LIST__ = $accountlist;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
							<option value="<?php echo $vo['id']; ?>" <?php if(input('recharge_accounts_id') == $vo['id']): ?>selected<?php endif; ?>>【<?php echo $vo['account']; ?>】【<?php echo $vo['name']; ?>】<?php if($vo['bank_id']>0): ?>【<?php echo $vo['banks']['name']; ?>】<?php endif; ?></option>
							<?php endforeach; endif; else: echo "" ;endif; ?>
						</select>
					</td>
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
					<td><input type="button" value="筛选" class="btn btn-primary" id="searchData"></td>
				</tr>
				</tbody>
			</table>
		</div>

		<div class="bgf p15 mb20">
			<table width="100%" class="table03 f12">
				<tbody>
				<tr>
					<td>
						<span class="c_6">今日订单：</span>
						<span class="green"><?php echo $allLog['count(id)']; ?></span>
						<span class="c_6">今日申请金额：</span>
						<span class="green"><?php echo $allLog['sum(money)']; ?></span>
						<span class="c_6">今日下发金额：</span>
						<span class="green"><?php echo $allLog['sum(money_true)']; ?></span>
					</td>
					<?php if(!empty(input('merchnat_id'))): ?>
					<td>
						<span class="c_6">码商：</span>
						<span class="green"><?php echo $merchnatLog['m_name']; ?></span>
						<span class="c_6">今日订单：</span>
						<span class="green"><?php echo $merchnatLog['count(id)']; ?></span>
						<span class="c_6">今日申请金额：</span>
						<span class="green"><?php echo $merchnatLog['sum(money)']; ?></span>
						<span class="c_6">今日下发金额：</span>
						<span class="green"><?php echo $merchnatLog['sum(money_true)']; ?></span>
					<?php endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
		</div>

		<div class="bgf p20">
			<p class=" clearfix">
				<span class="fl f16 pt5">账号列表</span>
			</p>
			<table class="table table01 table-striped f12">
				<tbody>
				<tr>
					<th>编号</th>
					<th>码商申请信息</th>
					<th>充值信息</th>
					<th>充值金额/实际上分</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['id']; ?></td>
					<td>码商：<?php echo $vo['merchants']['name']; ?><br/>申请时间：<?php echo date($vo['create_time']); ?><br/>订单号：<?php echo $vo['order_no']; ?></td>
					<td>
						<?php if($vo['type'] == 0 && $vo['status'] == 0): ?>
						等待充值
						<?php endif; if($vo['type'] == 0 && $vo['status'] == 2): ?>
						已过期订单（未下发处理）
						<?php endif; if($vo['type'] == 1 && $vo['status']==1): ?>
							充值类型：
							<?php if($vo['type'] == '1'): ?>
							【支付宝】<?php endif; if($vo['type'] == '2'): ?>
							【银行卡】
							<?php endif; endif; ?>
						<br/><?php echo $vo['info']; ?></td>
					<td >
						充值金额：<span class="red"><?php echo $vo['money']; ?></span><br/>
						<?php if($vo['status']==1): ?>
						实际上分金额：<span style="color:green;"><?php echo $vo['money_true']; ?></span>
						<br/>
						处理时间：<span style="color:green;"><?php echo date($vo['update_time']); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<?php if($vo['status']==0): ?>
						<a href="javascript:void(0);" class="qdbtn qdbtn1 mr10 toggle-status del-click" id-dei="<?php echo $vo['id']; ?>" add-money="<?php echo $vo['money']; ?>">确认上分</a>
						<?php endif; if($vo['status']==1): ?>
						<span style="color:green;">已上分</span>
						<?php endif; if($vo['status']==2): ?>
						<span >已过期</span>
						<a href="#" class="qdbtn qdbtn1 mr10 delete" data-id="<?php echo $vo['id']; ?>">删除</a>
						<?php endif; ?>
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
        // 搜索筛选
        $('#searchData').click(function () {
            var m_id = $("input[name='merchnat_id']").val(),
                url = "<?php echo url('admin/Recharge/recharge'); ?>";
            var recharge_accounts_id = $('#recharge_accounts_id option:selected').val();
            var order_no = $("input[name='order_no']").val();
            var s_time = $("input[name='s']").val();
            var t_time = $("input[name='t']").val();

            window.location.href = url + '?merchnat_id=' + m_id +'&recharge_accounts_id='+recharge_accounts_id+'&order_no='+order_no+'&st='+s_time+'&tt='+t_time;
        });


        //点击下发充值账户
        $('.del-click').click(function(){
            var id = $(this).attr('id-dei');
            var money = $(this).attr('add-money');
            layer.confirm('<h5><b>确认充值上分？</b></h5>增加金额：<input id="add-money" value="'+money+'"  class="form-control form-control01"><br/><select id="con-type" class="form-control search-status" onchange="changes()"><option value="0">请选择</option><option value="1">支付宝</option><option value="2">银行卡</option></select><br/><div id="div-con" style="height:50px;"></div><select id="con-recharge_accounts_id" style="display:none;" class="form-control search-status"></select>', {
                title:'确认操作',
                area: ['480px', 'auto'],
                btn: ['确认充值','取消操作'] //按钮
            }, function() {
                //alert($('#add-money').val());
                var account_id = $('#con-recharge_accounts_id option:selected').val();
                var money_true = $('#add-money').val();
                $.ajax({
                    type: "post",
                    url: "<?php echo url('Recharge/accountLog'); ?>",
                    data: {id: id,account_id:account_id,money:money_true},
                    dataType: "json",
                    success: function (res) {
                        layer.closeAll();
                        if (res.code == 1) {
                            message(res.msg);
                            window.location.href = location.href;
                        }

                    }

                })
            })
        })


    })

    // 删除记录
    $(".delete").click(function(){
        var id = $(this).data('id');
        new Vue({
            created:function(){
                this.$confirm('确定要删除这条码商充值记录吗？', '提示', {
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
                        url : "<?php echo url('del'); ?>",
                        data:{id:id},
                        dataType : "json",
                        success : function(res){
                            if( res.code != 1 ){
                                message(res.msg, 2);
                            } else {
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

	function changes(a){
        var type = $('#con-type option:selected').val();
        var html_option = "";
        if(type > 0){
            if(type == 1){
                html_option ='<?php if(is_array($accountlist) || $accountlist instanceof \think\Collection || $accountlist instanceof \think\Paginator): $i = 0; $__LIST__ = $accountlist;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;if($vo['type'] == 1): ?><option value="<?php echo $vo['id']; ?>">【<?php echo $vo['account']; ?>】【<?php echo $vo['name']; ?>】</option><?php endif; endforeach; endif; else: echo "" ;endif; ?>';
            }
            if(type == 2){
                html_option ='<?php if(is_array($accountlist) || $accountlist instanceof \think\Collection || $accountlist instanceof \think\Paginator): $i = 0; $__LIST__ = $accountlist;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;if($vo['type'] == 2): ?><option value="<?php echo $vo['id']; ?>">【<?php echo $vo['account']; ?>】【<?php echo $vo['name']; ?>】【<?php echo $vo['banks']['name']; ?>】</option><?php endif; endforeach; endif; else: echo "" ;endif; ?>';
            }
            $('#con-recharge_accounts_id').html(html_option);
            $('#con-recharge_accounts_id').show();
            $('#div-con').hide();
        }else{
            $('#con-recharge_accounts_id').hide();
            $('#div-con').show();
        }
	}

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
                        value5: ["<?php echo input('st'); ?>", "<?php echo input('tt'); ?>"],
                    };
                }
            };
            var Ctor = Vue.extend(MainDateSelect)
            new Ctor().$mount('#app-select-date')
        }
    });
    //----------------------------------------------------
</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>