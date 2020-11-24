<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:63:"/data/aapay/public/../application/agent/view/merchant/edit.html";i:1572057608;}*/ ?>
<link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
<link href="/static/agent/css/base_cwn.css" type="text/css" rel="stylesheet">
<script src="/static/common/js/jquery.min.js"></script>
<script src="/static/common/js/bootstrap.min.js"></script>
<script src="/static/common/js/common.js"></script>
<!--element js-->
<script src="/static/common/vue/vue.js"></script>
<script src="/static/common/element/index.js"></script>
<link rel="stylesheet" href="/static/common/element/index.css">
<!--element js-->
<style>
	html,body{min-width:500px;width:90%;}
.xbody{width:96%;margin-left:2%;}
</style>
<div class="xbody">
	<div class="content">
		<div class="con-body">
					<div class="pl10 pr10">
						<table width="100%" class="table01">
							<tr>
								<td width="120" class="t_r ">用户名称</td>
								<td>
									<input type="text" class="form-control form-control01 edit-name" value="<?php echo $merchnatData['name']; ?>" placeholder="请输入账号">
								</td>
							</tr>
							<!--<tr>
								<td width="120" class="t_r ">密码</td>
								<td>
									<input type="text" class="form-control form-control01 edit-pwd" value="" placeholder="为空则不修改">
								</td>
							</tr>-->
							<tr>
								<td class="t_r">手机号码</td>
								<td>
									<input type="text" class="form-control form-control01 edit-phone" value="<?php echo $merchnatData['phone']; ?>" placeholder="请输入账号">
								</td>
							</tr>
							<tr>
								<td class="t_r">权重</td>
								<td>
									<input type="text" class="form-control form-control01 edit-weight" value="<?php echo $merchnatData['weight']; ?>" placeholder="请输入权重">
								</td>
							</tr>
							<tr>
								<td class="t_r" style="color:red;">费率设置说明：</td>
								<td>
									<div class="row" style="margin-bottom: 10px;color:red;">

										<div >
											<div class="input-group">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button" >基础费率</button>
											</span>
												<span class="input-group-btn">
												<button class="btn btn-default" type="button" >-</button>
											</span>
												<input type="text" class="form-control form-control01"  value="设置的该码商的额外费率（不能大于基础费率）" placeholder="请输入费率" disabled>
											</div><!-- /input-group -->
										</div><!-- /.col-lg-6 -->
									</div>
								</td>
							</tr>
							<tr>
								<td class="t_r">费率设置</td>
								<td>
									<?php if(is_array($myRate) || $myRate instanceof \think\Collection || $myRate instanceof \think\Paginator): $kr = 0; $__LIST__ = $myRate;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vor): $mod = ($kr % 2 );++$kr;?>
									<div class="row" style="margin-bottom: 10px;">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<input type="button" class="form-control form-control01" value="<?php echo $vor['name']; ?>" disabled >
										</div>

										<div class="col-lg-6 col-md-6 col-sm-6">
											<div class="input-group">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button"><?php echo $vor['rate']; ?></button>
											</span>
												<span class="input-group-btn">
												<button class="btn btn-default" type="button">-</button>
											</span>
												<input type="text" class="form-control form-control01 edit-rate" m-rate="<?php echo $vor['rate']; ?>" channel-id="<?php echo $vor['id']; ?>" value="<?php echo $vor['rate_c']; ?>" placeholder="请输入费率">
												<span class="input-group-btn">
												<button class="btn btn-default" type="button">%</button>
											</span>
											</div><!-- /input-group -->
										</div><!-- /.col-lg-6 -->
									</div>
									<?php endforeach; endif; else: echo "" ;endif; ?>
								</td>
							</tr>
							<tr>
								<td class="t_r">最低余额限制</td>
								<td>
									<input type="text" class="form-control form-control01 edit-min-balance" value="<?php echo $merchnatData['min_balance']; ?>" placeholder="最低余额限制:请输入数字">
								</td>
							</tr>
							<tr>
								<td class="t_r">账号状态</td>
								<td>
									<label><input type="radio" name="edit-switch" value="1" <?php if($merchnatData['switch'] == 1): ?>checked<?php endif; ?>> 正常</label>
									<label class="pl20"><input type="radio" name="edit-switch" value="2" <?php if($merchnatData['switch'] == 2): ?>checked<?php endif; ?>> 禁用</label>
								</td>
							</tr>
							<tr>
								<td class="t_r">审核状态</td>
								<td>
									<label><input type="radio" name="edit-audit" value="1" <?php if($merchnatData['audit_status'] == 1): ?>checked<?php endif; ?>> 已审核</label>
									<label class="pl20"><input type="radio" name="edit-audit" value="2" <?php if($merchnatData['audit_status'] == 2): ?>checked<?php endif; ?>>未审核</label>
								</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix" style="width:230PX;margin-left:10%;">
					<button type="button" class="btn btn-default pl20 pr20 fl edit-cannel" data-dismiss="modal">取消</button>
					<button type="button" class="btn btn-primary pl20 pr20 fr submit-edit" >保存</button>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal -->
</div>

<SCRIPT>
$(function(){

    //提交码商修改
    $(".submit-edit").click(function(){
        var btn_target = $(this);
        if(btn_target.hasClass("disabled")){
            message("正在处理!!请不要重复提交");return;
        }
        var merchant_id = "<?php echo input('merchant_id'); ?>";
        var name = $('.edit-name').val();
        var pwd = $('.edit-pwd').val();
        var	phone = $('.edit-phone').val();
        var	weight = $('.edit-weight').val();
        var status = $('input:radio[name="edit-switch"]:checked').val();
        var audit_status = $('input:radio[name="edit-audit"]:checked').val();
        var min_balance = $('.edit-min-balance').val();

        var rate = '';
        $('.edit-rate').each(function(){
            rate += $(this).attr('channel-id')+'-'+(Number($(this).attr('m-rate')*1000)-Number($(this).val())*1000)/1000+',';
        });
		//alert(rate);return;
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

        $.ajax({
            type : "post",
            url : "<?php echo url('merchant/editMerchant'); ?>",
            data:postData,
            dataType : "json",
            success : function(res){
                btn_target.removeClass("disabled");
                if( res.status == 1 ){
                    message(res.msg,1,'reload');
                    setTimeout(function(){
                        var index = parent.layer.getFrameIndex(window.name);
                        parent.layer.close(index);
                        window.parent.location.reload();
                    },1500)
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
})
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
</SCRIPT>
