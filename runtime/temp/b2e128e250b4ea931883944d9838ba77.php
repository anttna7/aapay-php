<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:66:"/data/aapay/public/../application/admin/view/variable/setting.html";i:1572057608;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>系统配置-<?php echo $ch_name; ?></title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
<style>
	.avatar-uploader .el-upload {
		border: 1px dashed #d9d9d9;
		border-radius: 6px;
		cursor: pointer;
		position: relative;
		overflow: hidden;
	}
	.avatar-uploader .el-upload:hover {
		border-color: #409EFF;
	}
	.avatar-uploader-icon {
		font-size: 28px;
		color: #8c939d;
		width: 178px;
		height: 178px;
		line-height: 178px;
		text-align: center;
	}
	.avatar {
		width: 178px;
		height: 178px;
		display: block;
	}
	input[type=file] {
		display: none
	}
	.x-table tr{border-top:1px solid #eeeeee;}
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
		<!--<p class="mbx">首页 > 商户配置 </p>-->
		<div class="bgf p30">
			<p class="f18 pb10">系统配置<span class="red">修改系统设置之后，请点击右上角【清理缓存】</span></p>
			<div class="bgcolor  pb15">
				<p class="f18 blue1 pl15 pt15"><?php echo $ch_name; ?></p>
				<form id="formVariable" action="" method="post">
				<table class="table01 x-table" width="600">
					<tr>
						<td width="100">网站标题 <span class="red">*</span></td>
						<td><input type="text" name="title" class="form-control" value="<?php echo $data['title']; ?>" ></td>
					</tr>
					<tr>
						<td width="100">网站LOGO<span class="red">*</span></td>
						<td>
							<div id="app">
								<el-upload class="avatar-uploader" action="<?php echo url('/admin/Ajax/uploadImgs'); ?>" :show-file-list="false" :on-success="handleAvatarSuccess" :before-upload="beforeAvatarUpload">
									<img v-if="imageUrl" :src="imageUrl" class="avatar">
									<i v-else class="el-icon-plus avatar-uploader-icon"></i>
								</el-upload>
							</div>
							<input type="hidden" name="logo" value="<?php echo $data['logo']; ?>">
						</td>
					</tr>

					<tr>
						<td class="v_t">
							<div class="pt10">网站描述 </div>
						</td>
						<td>
							<input type="text" name="desc" class="form-control" value="<?php echo $data['desc']; ?>" >
						</td>
					</tr>

					<tr>
						<td class="v_t">轮询设置<span class="red">*</span></td>
						<td>

							<label>
								<input type="radio" name="algorithm" value="queue" checked> 顺序
							</label>

						</td>
					</tr>
					<tr>
						<td width="120">订单有效时间</td>
						<td>
							<div class="input-group">
								<input type="text" class="form-control" value="<?php echo $code_expiration; ?>" name="code_expiration">
								<span class="input-group-addon bod" id="basic-addon2">秒</span>
							</div>
						</td>
					</tr>
					<tr>
						<td width="120">开启/关闭码商抢单</td>
						<td>
							<label>
								<input type="radio" name="memberGrabSheet" value="1" <?php if($memberGrabSheet == '1'): ?>checked<?php endif; ?>> 开启
							</label>
							<label>
								<input type="radio" name="memberGrabSheet" value="0" <?php if($memberGrabSheet == '0'): ?>checked<?php endif; ?>> 关闭
							</label>
						</td>
					</tr>
					<tr>
						<td width="120">开启/关闭金额区间</td>
						<td>
							<label>
								<input type="radio" name="isAmount" value="1" <?php if($isAmount == '1'): ?>checked<?php endif; ?>> 开启
							</label>
							<label>
								<input type="radio" name="isAmount" value="0" <?php if($isAmount == '0'): ?>checked<?php endif; ?>> 关闭
							</label>
						</td>
					</tr>
					<tr>
						<td width="120">默认测试商户（盘口）</td>
						<td>
							<div class="input-group">
								<input type="text" class="form-control" value="<?php echo $mUser; ?>" name="mUser">
								<span class="input-group-addon bod" id="basic-addon-muser">编号</span>
							</div>
						</td>
					</tr>

					<tr>
						<td width="120">盘口提现手续费</td>
						<td>
							<div class="input-group">
								<input type="text" class="form-control" value="<?php echo $userFee; ?>" name="userFee">
								<span class="input-group-addon bod">元</span>
							</div>
						</td>
					</tr>
					<hr/>
					<tr>
						<td width="120">强制开启google口令</td>
						<td>
							<label>
								<input type="radio" name="mustGoogleAuth" value="1" <?php if($mustGoogleAuth == '1'): ?>checked<?php endif; ?>> 开启
							</label>
							<label>
								<input type="radio" name="mustGoogleAuth" value="0" <?php if($mustGoogleAuth == '0'): ?>checked<?php endif; ?>> 关闭
							</label>
						</td>
					</tr>

					<tr>
						<td width="120">补单验证google口令</td>
						<td>
							<label>
								<input type="radio" name="orderGoogleAuth" value="1" <?php if($orderGoogleAuth == '1'): ?>checked<?php endif; ?>> 开启
							</label>
							<label>
								<input type="radio" name="orderGoogleAuth" value="0" <?php if($orderGoogleAuth == '0'): ?>checked<?php endif; ?>> 关闭
							</label>
						</td>
					</tr>

					<tr>
						<td width="120">上传接口调用</td>
						<td>
							<label>
								<input type="radio" class="config-uploadTpye" name="uploadTpye" value="0" <?php if($uploadTpye == '0'): ?>checked<?php endif; ?>> 默认上传
							</label>
							<label>
								<input type="radio" class="config-uploadTpye" name="uploadTpye" value="1" <?php if($uploadTpye == '1'): ?>checked<?php endif; ?>> 七牛云（建议使用）
							</label>
							<label>
								<input type="radio" class="config-uploadTpye" name="uploadTpye" value="2" <?php if($uploadTpye == '2'): ?>checked<?php endif; ?>> 阿里云OSS
							</label>
						</td>
					</tr>


					<!--<tr>-->
						<!--<td class="v_t">-->
							<!--<div class="pt10">老牛云通行证书 </div>-->
						<!--</td>-->
						<!--<td>-->
							<!--<input type="text" name="proxyUser" class="form-control" value="<?php echo $proxyUser; ?>" >-->
						<!--</td>-->
					<!--</tr>-->

					<!--<tr>-->
						<!--<td class="v_t">-->
							<!--<div class="pt10">老牛云通行秘钥 </div>-->
						<!--</td>-->
						<!--<td>-->
							<!--<input type="text" name="proxyPass" class="form-control" value="<?php echo $proxyPass; ?>" >-->
						<!--</td>-->
					<!--</tr>-->

					<tr>
						<td class="t_r"></td>
						<td>
							<input type="button" id="submitForm" value="保存" class="btn btn-danger">
						</td>
					</tr>
					<input type="hidden" value="<?php echo $act; ?>" name="act">
					<input type="hidden" value="<?php echo $ch_name; ?>" name="ch_name">
				</table>
				</form>

				<hr>
				<br>
				<br>
				<p class="f18 blue1 pl15 pt15">授权域名设置 <input type="button" value="切换授权域名"  id="switch-list" class="btn btn-primary"> </p>
				<table class="table01" width="585">
					<tr>
						<td width="100">当前使用授权域名 <span class="red">*</span></td>
						<td><input type="text" name="title" class="form-control" value="<?php echo $url; ?>" disabled></td>
					</tr>
					<tr>
						<td width="100"></td>
						<td><a class="blue" target="_blank" href="http://note.youdao.com/noteshare?id=58e9196e27982e2572fc6a03ff22efc9&sub=70D3EF1E1849438EA2DB60C291D0C8C5">支付宝授权域名教程（点击查看教程）</a></td>
					</tr>
				</table>

				<hr>
				<br>
				<p class="red">警告：该操作只在停止跑量30分钟以上，才可以操作，否则造成损失后果自负。请勿在不了解作用的情况下操作</p>
				<p class="f18 blue1 pl15 pt15">清除重要数据缓存 <input type="button" value="清除重要数据缓存"  id="flushdb" class="btn btn-danger"> </p>
				<!--<br>-->
				<!--<p class="f18 blue1 pl15 pt15">记录支付宝拦截授权域名配置</p>-->
				<!--<form id="formVariableTwo" action="" method="post">-->
					<!--<table class="table01" width="585">-->
						<!--<tr>-->
							<!--<td width="100">拦截次数上限 <span class="red">*</span></td>-->
							<!--<td><input type="text" name="menber" class="form-control" value="<?php echo $urlDate['menber']; ?>" ></td>-->
						<!--</tr>-->
						<!--<tr>-->
							<!--<td class="v_t">-->
								<!--<div class="pt10">白域名<span class="red">*</span></div>-->
							<!--</td>-->
							<!--<td>-->
								<!--<input type="text" name="white_url" class="form-control" value="<?php echo $urlDate['white_url']; ?>" >-->
							<!--</td>-->
						<!--</tr>-->
						<!--<tr>-->
						<!--<td class="t_r"></td>-->
						<!--<td>-->
							<!--<input type="button" id="submitFormTwo" value="保存" class="btn btn-danger">-->
						<!--</td>-->
						<!--</tr>-->
					<!--</table>-->
				<!--</form>-->
			</div>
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
	$(function () {

        // 清除缓存数据
        $('#flushdb').click(function(){
            new Vue({
                created:function(){
                    this.$confirm('确实要清除缓存操作吗（请认真了解此操作的作用和后果）？', '提示', {
                        confirmButtonText: '确认风险操作',
                        cancelButtonText: '取消操作',
                        type: 'info'
                    }).then(() => {
                        $.ajax({
                            type : "post",
                            url : "<?php echo url('Variable/flushdb'); ?>",
                            data:{},
                            dataType : "json",
                            success : function(res){
								message(res.msg, 2);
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


		// 保存
		$('#submitFormTwo').click(function () {
			var data = $("#formVariableTwo").serialize();
			$.ajax({
				url: "<?php echo url('addUrlRecords'); ?>",
				type: 'post',
				data: data,
				success: function (res) {
					message(res.msg);
				}
			});
		});

		// 保存
		$('#submitForm').click(function () {
			var data = $("#formVariable").serialize();
			$.ajax({
				url: "<?php echo url('addEditValue'); ?>",
				type: 'post',
				data: data,
				success: function (res) {
					message(res.msg);
				}
			});
		});

		// 上传图片
		var imageUrl = "<?php echo $data['logo']; ?>";
		var Main = {
			data() {
				return {
					imageUrl: imageUrl
				};
			},
			methods: {
				handleAvatarSuccess(res, file) {
					console.log(res);
					if (res.code != 1) {
						this.$message.error(res.msg);
						return false;
					}
					message(res.msg);
					this.imageUrl = URL.createObjectURL(file.raw);
					$("input[name='logo']").val(res.data.path);

				},
				beforeAvatarUpload(file) {
					const isLt2M = file.size / 1024 / 1024 < 2;
					if (!isLt2M) {
						this.$message.error('上传头像图片大小不能超过 2MB!');
					}
					//return isLt2M;
				}
			}
		};
		var Ctor = Vue.extend(Main);
		new Ctor().$mount('#app');

		// 列表
		$('#switch-list').click(function () {
			layer.open({
				type: 2,
				title: '域名授权列表',
				shadeClose: true,
				shade: false,
				maxmin: true, //开启最大化最小化按钮
				area: ['80%', '90%'],
				content: "<?php echo url('variable/authorizationUrlList'); ?>"
			});
		});
	})


</script>

<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>