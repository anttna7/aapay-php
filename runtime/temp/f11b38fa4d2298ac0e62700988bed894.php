<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:63:"/data/aapay/public/../application/admin/view/notices/index.html";i:1574199812;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>系统公告</title>
    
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
	<DIV class=" p20">
		<div class="bgf">
			<div class="pl20 pr20">
				<form action="" method="post">
					<label><input type="text" name="title"  class="form-control" value="<?php echo input('title'); ?>" placeholder="请输入关键词"></label>

					<label>展示端口
						<label width="150">
							<select class="form-control" name="crowd">
								<option value="">全部</option>
								<option value="1" <?php if(input('crowd') == 1): ?>selected<?php endif; ?>>码商</option>
								<option value="2" <?php if(input('crowd') == 2): ?>selected<?php endif; ?>>盘口</option>
								<option value="3" <?php if(input('crowd') == 3): ?>selected<?php endif; ?>>所有</option>

							</select>
						</label>
					</label>
					<label>是否显示
						<label width="150">
							<select class="form-control" name="switch">
								<option value="">全部</option>
								<option value="1" <?php if(input('switch') == 1): ?>selected<?php endif; ?>>显示</option>
								<option value="2" <?php if(input('switch') == 2): ?>selected<?php endif; ?>>不显示</option>
							</select>
						</label>
					</label>
					<label>	是否弹窗置顶
						<label width="150">
							<select class="form-control" name="is_stick">
								<option value="">全部</option>
								<option value="1" <?php if(input('is_stick') == 1): ?>selected<?php endif; ?>>是</option>
								<option value="2" <?php if(input('is_stick') == 2): ?>selected<?php endif; ?>>否</option>
							</select>
						</label>
					</label>

					<label><input  type="submit" value="筛选" class="btn btn-primary" id="searchData"></label>

				</form>
			</div>
		<div class="bgf p30">
			<p class="clearfix">
				<span class="fl f16 pt5">公告列表</span>
				<a href="#" class="btn btn-primary fr" data-toggle="modal" data-target="#myModal">+添加公告</a>
			</p>
			<table class="table table01 table-striped f12">
				<tr>
					<th>公告标题</th>
					<th>展示端口</th>
					<th>公告排序</th>
					<th>是否显示</th>
					<th>是否弹窗置顶</th>
					<th>发布时间</th>
					<th>操作</th>
				</tr>
				<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				<tr>
					<td><?php echo $vo['SubstrTitle']; ?></td>
					<td><?php echo $vo['CrowdShow']; ?></td>
					<td><?php echo $vo['order']; ?></td>
					<td><span class="qdbtn qdbtn<?php echo $vo['switch']; ?> mr10"><?php echo $vo['SwitchShow']; ?></span></td>
					<td><span class="qdbtn qdbtn<?php echo $vo['is_stick']; ?> mr10"><?php echo $vo['StickShow']; ?></span></td>
					<td><?php echo $vo['create_time']; ?></td>
					<td>
						<a href="javascript:" class="qdbtn qdbtn2 mr10" onclick="clickEdit('<?php echo $vo['id']; ?>')" data-toggle="modal" data-target="#myModal<?php echo $vo['id']; ?>">修改</a>
						<a href="javascript:" class="qdbtn qdbtn1 mr10" onclick="delData('<?php echo $vo['id']; ?>')">删除</a>
					</td>
				</tr>
				<?php endforeach; endif; else: echo "" ;endif; ?>
			</table>

		</div>
		<div style="text-align:center"><?php echo $page; ?></div>
	</DIV>
</div>
<!-- 模态框（Modal） -->

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18" id="myModalLabel">添加公告</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">公告标题</td>
							<td>
								<input type="text" class="form-control form-control01" name="titleName">
							</td>
						</tr>
						<tr>
							<td class="t_r">展示位置</td>
							<td>
								<label><input type="radio" value="1" name="crowd" checked> 码商</label>
								<label><input type="radio" value="2" name="crowd"> 盘口</label>
								<label><input type="radio" value="3" name="crowd"> 所有</label>
							</td>
						</tr>
						<tr>
							<td class="t_r v_t">公告内容</td>
							<td>
								<textarea class="form-control form-control01" rows="5" name="content" id="textContent"></textarea>

							</td>
						</tr>
						<tr>
							<td class="t_r">公告排序</td>
							<td>
								<input type="number" name="order" class="form-control form-control01">
							</td>
						</tr>

						<tr>
							<td class="t_r">是否弹窗置顶</td>
							<td>
								<label><input type="radio" name="is_stick" value="1"> 是</label>
								<label><input type="radio" name="is_stick" value="2" checked> 否</label>
							</td>
						</tr>
						<tr>
							<td class="t_r">是否显示</td>
							<td>
								<label><input type="radio" name="switch" value="1" checked> 是</label>
								<label><input type="radio" name="switch" value="2"> 否</label>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<!--<button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>-->
				<button type="button" class="btn btn-primary pl20 pr20 fr" id="submitForm" data-dismiss="modal">保存</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>

<!--修改弹窗--------------------------s-------------------------------->
<?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
<div class="modal fade" id="myModal<?php echo $vo['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header modal-header1 pt20">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title f18">编辑公告</h4>
			</div>
			<div class="modal-body">
				<div class="pl10 pr10">
					<table width="100%" class="table01">
						<tr>
							<td width="120" class="t_r ">公告标题</td>
							<td>
								<input type="text" class="form-control form-control01" name="title<?php echo $vo['id']; ?>" value="<?php echo $vo['title']; ?>">
							</td>
						</tr>
						<tr>
							<td class="t_r">展示位置</td>
							<td>
								<label><input type="radio" value="1" name="crowd<?php echo $vo['id']; ?>" <?php if($vo['crowd'] == 1): ?>checked<?php endif; ?>> 码商</label>
								<label><input type="radio" value="2" name="crowd<?php echo $vo['id']; ?>" <?php if($vo['crowd'] == 2): ?>checked<?php endif; ?>> 盘口</label>
								<label><input type="radio" value="3" name="crowd<?php echo $vo['id']; ?>" <?php if($vo['crowd'] == 3): ?>checked<?php endif; ?>> 所有</label>
							</td>
						</tr>
						<tr>
							<td class="t_r v_t">公告内容</td>
							<td>
								<textarea class="form-control form-control01" rows="5" name="content" id="textContent<?php echo $vo['id']; ?>">
									<?php echo $vo['content']; ?>
								</textarea>
							</td>
						</tr>
						<tr>
							<td class="t_r">公告排序</td>
							<td>
								<input type="number" name="order<?php echo $vo['id']; ?>" value="<?php echo $vo['order']; ?>" class="form-control form-control01">
							</td>
						</tr>
						<tr>
							<td class="t_r">是否弹窗置顶</td>
							<td>
								<label><input type="radio" name="is_stick<?php echo $vo['id']; ?>" value="1" <?php if($vo['is_stick'] == 1): ?>checked<?php endif; ?>> 是</label>
								<label><input type="radio" name="is_stick<?php echo $vo['id']; ?>" value="2" <?php if($vo['is_stick'] == 2): ?>checked<?php endif; ?>> 否</label>
							</td>
						</tr>
						<tr>
							<td class="t_r">是否显示</td>
							<td>
								<label><input type="radio" name="switch<?php echo $vo['id']; ?>" value="1" <?php if($vo['switch'] == 1): ?>checked<?php endif; ?>> 是</label>
								<label><input type="radio" name="switch<?php echo $vo['id']; ?>" value="2" <?php if($vo['switch'] == 2): ?>checked<?php endif; ?>> 否</label>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
				<!--<button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>-->
				<button type="button" class="btn btn-primary pl20 pr20 fr" data-dismiss="modal" onclick="submitEdit('<?php echo $vo['id']; ?>')">保存</button>
			</div>
			<input type="hidden" name="id" value="" />
		</div><!-- /.modal-content -->
	</div><!-- /.modal -->
</div>
<?php endforeach; endif; else: echo "" ;endif; ?>
<!--修改弹窗--------------------------e-------------------------------->

<div class="modal fade" id="alertTip" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog01">
		<div class="modal-content">
			<div class="modal-body">
				<div class=" pt10 pl30 pr30">
					<div class="media">
						<div class="media-left">
							<i class="glyphicon glyphicon-exclamation-sign f36 orange"></i>
						</div>
						<div class="media-body">
							<h4 class="media-heading f18">请注意！</h4>
							<div class="c_6">确定离开此界面所填写的信息不会保留！</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer t_r" style="border:none;">
				<button type="button" class="btn btn-primary pl20 pr20">删除</button>
				<button type="button" class="btn btn-default pl20 pr20" data-dismiss="modal">取消</button>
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



	<script src="/static/common/element/index.js"></script>

<script>
	$(function(){

		var datas = {};
		$('#myModal1').on('hidden.bs.modal', function (e) {
			//$("#myModal2").modal('show');
			$("input[name='id']").val('');

		});

		$('#submitForm').click(function(){
			datas.title = $("input[name='titleName']").val();
			datas.order = $("input[name='order']").val();
			datas.content = $('#textContent').val();
			//datas.content = ue.getContent();
			datas.crowd = $("input[name='crowd']:checked").val();
			datas.is_stick = $("input[name='is_stick']:checked").val();
			datas.switch = $("input[name='switch']:checked").val();
			//console.log(datas); return false;

			$.ajax({
				url: "<?php echo url('add'); ?>",
				type: 'post',
				data: datas,
				success: function (res) {
					message(res.msg);
					if (res.code == 1) {
						window.location.reload();
					}

				},
				error: function () {
					message('网络错误');
				}
			});

		});



	});

	// 点击修改按钮触发的事件
	function clickEdit(id) {
		$("input[name='id']").val(id);
	}

	// 编辑提交
	function submitEdit(id) {
		var datas = {};
		var contentId = 'textContent' + id;
		datas.id = $("input[name='id']").val();
		datas.title = $("input[name='title" + id + "']").val();
		datas.order = $("input[name='order" + id + "']").val();
		datas.content = $("#" + contentId).val();
		datas.crowd = $("input[name='crowd" + id + "']:checked").val();
		datas.is_stick = $("input[name='is_stick" + id + "']:checked").val();
		datas.switch = $("input[name='switch" + id + "']:checked").val();
		//console.log(datas);
		$.ajax({
			url: "<?php echo url('edit'); ?>",
			type: 'post',
			data: datas,
			success: function (res) {
				message(res.msg);
				if (res.code == 1) {
					window.location.reload();
				}
			},
			error: function () {
				message('网络错误');
			}
		});
	}

	// 删除
	function delData(id) {
		$.ajax({
			url: "<?php echo url('del'); ?>",
			type: 'post',
			data: {"id": id},
			success: function (res) {
				if (res) {
					message('删除成功');
					window.location.reload();
				}
			},
			error: function () {
				message('网络错误');
			}
		});
	}

</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>