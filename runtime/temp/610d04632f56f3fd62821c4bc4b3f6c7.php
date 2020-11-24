<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:65:"/data/aapay/public/../application/admin/view/rbac/edit_admin.html";i:1566626006;}*/ ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header modal-header1 pt20">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title f18" id="myModalLabel"><?php echo $type; ?>用户</h4>
        </div>
        <div class="modal-body">
            <div class="pl10 pr10">
                <table width="100%" class="table01">
                    <tr>
                        <td width="120" class="t_r ">用户名称</td>
                        <td>
                            <input type="text" name="name" id="name" value="<?php echo $data['name']; ?>" class="form-control form-control01" placeholder="请输入用户名称">
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">手机号码</td>
                        <td>
                            <input type="number" name="phone" id="phone" value="<?php echo $data['phone']; ?>" class="form-control form-control01" placeholder="请输入手机号码" <?php if(!empty($data['phone'])): ?>readonly<?php endif; ?>>
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">登录密码</td>
                        <td>
                            <input type="text" name="passwd" id="passwd" value="" class="form-control form-control01" placeholder="请输入密码（字母、数字、下划线组成）">
                        </td>
                    </tr>
                    <tr>
                        <td class="v_t">
                            <div class="pt10">商户密钥 <span class="red">*</span></div>
                        </td>
                        <td>
                            <input type="text" class="form-control" value="<?php echo $data['mch_key']; ?>" id="mch_key" name="mch_key" disabled>
                            <a href="javascript:">
                                <div class="f12 pt5 blue" id="rendStr" data-name="mch_key">·随机生成</div>
                            </a>
                        </td>
                    </tr>


                    <tr>
                        <td class="t_r">是否启用</td>
                        <td>
                            <label>
                                <input type="radio" name="switch" value="1" checked>
                                启用
                            </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <label>
                                <input type="radio" name="switch" value="2" <?php if($data['switch'] == 2): ?>checked<?php endif; ?>>
                                禁用
                            </label>
                        </td>
                    </tr>


                </table>
            </div>
        </div>
        <div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
            <input type="hidden" name="act" id="act" value="<?php echo $act; ?>"/>
            <button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
            <button type="button" class="btn btn-primary pl20 pr20 fr" id="addPreservation">保存</button>
        </div>
    </div>
</div>

<script>
    $(function(){

        var datas = {};
        // 生成商户密钥
        $('#rendStr').click(function () {
            var name = $(this).data('name');
            new Vue({
                created:function(){
                    this.$confirm('重新生成密钥会影响线上支付，你确定要修改吗', '提示', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消',
                        type: 'info'
                    }).then(() => {
                        $.ajax({
                            url: "<?php echo url('AjaxCommon/randStr'); ?>",
                            type: 'get',
                            success: function (str) {
                                message('密钥生成成功，保存就会生效');
                                $("input[name=" + name + "]").val(str);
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


        $('#addPreservation').click(function(){
            var data = {};
            var act = $('#act').val(); // 操作类型
            var url = '';
            data.id = <?php echo $adminId; ?>;
            data.name = $('#name').val();
            data.passwd = $('#passwd').val();
            data.phone = $('#phone').val();
            data.mch_key = $('#mch_key').val();
            data.switch = $("input[name='switch']:checked").val();

            //console.log(data);
            if (act == 'add' && data.passwd == '') {
                message('请输入密码', 2);
                return false;
            }
            if (act == 'add') {
                url = "<?php echo url('rbac/addAdmin'); ?>";
            } else {
                url = "<?php echo url('rbac/editAdmin'); ?>";
            }
            $.ajax({
                url: url,
                type: 'POST',
                data: data,
                success: function(res) {
                    if (res.code == 1) {
                        message(res.msg, 1, 'reload');
                        $("#addAdmin").modal('hide');
                        return false;
                    }
                    message(res.msg, 2);
                }
            });

        });
    })

    function setRate(){
        $('#setrate').show();
    }
    function setRateHide(){
        $('#setrate').hide();
    }
</script>