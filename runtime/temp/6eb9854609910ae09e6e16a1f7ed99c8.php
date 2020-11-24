<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:62:"/data/aapay/public/../application/agent/view/merchant/add.html";i:1572057608;}*/ ?>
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
							<td class="t_r">审核状态</td>
							<td>
								<label><input type="radio" name="add-audit-status" value="1" checked> 已审核</label>
								<label class="pl20"><input type="radio" name="add-audit-status" value="2"> 未审核</label>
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
								<?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $k = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($k % 2 );++$k;?>
								<div class="row" style="margin-bottom: 10px;">
									<div class="col-lg-6 col-md-6 col-sm-6">
										<input type="button" class="form-control form-control01" value="<?php echo $vo['name']; ?>" disabled >
									</div>

									<div class="col-lg-6 col-md-6 col-sm-6">
										<div class="input-group">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button"><?php echo $vo['rate']; ?></button>
											</span>
											<span class="input-group-btn">
												<button class="btn btn-default" type="button">-</button>
											</span>
											<input type="text" class="form-control form-control01 add-rate" m-rate="<?php echo $vo['rate']; ?>" channel-id="<?php echo $vo['id']; ?>" value="0.01" placeholder="请输入费率">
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
							<td colspan="2" style="text-align: center">
								<p style="color:red;font-size: 16px;" id="add-tips"></p>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix" style="width:230PX;margin-left:10%;">
				<button type="button" class="btn btn-default pl20 pr20 fl add-cannel" data-dismiss="modal">取消</button>
				<button type="button" class="btn btn-primary pl20 pr20 fr add-merchant">保存</button>
			</div>

		</div>
</div>

<SCRIPT>
$(function(){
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
            rate += $(this).attr('channel-id')+'-'+(Number($(this).attr('m-rate')*1000)-Number($(this).val())*1000)/1000+',';
        });
        //alert(rate);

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
                    setTimeout(function(){
                        var index = parent.layer.getFrameIndex(window.name);
                        parent.layer.close(index);
                        window.parent.location.reload();
					},1500)

                   // window.location.href="<?php echo url('merchant/index'); ?>";
                }else {
                    $('#add-tips').html(res.msg);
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
