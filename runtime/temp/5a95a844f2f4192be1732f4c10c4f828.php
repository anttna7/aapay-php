<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:64:"/data/aapay/public/../application/admin/view/rbac/read_role.html";i:1566626006;}*/ ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-body">
            <div class="row">
                <h3 class="m-t-none m-b">
                    <button class="btn btn-primary all" type="submit">全选权限</button>
                    <button class="btn btn-primary submitForm" type="submit">保存</button>
                </h3>
                <div class="checkbox i-checks">
                    <?php if(is_array($role) || $role instanceof \think\Collection || $role instanceof \think\Paginator): $i = 0; $__LIST__ = $role;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                    <div class="row">
                        <div class="col-xs-10">
                            <label>
                                <!--<input type="checkbox" value="<?php echo $vo['id']; ?>" <?php if($vo['checked'] == 1): ?>checked<?php endif; ?>>-->
                                <strong><?php echo $vo['name']; ?></strong>
                            </label>
                        </div>
                        <div class="col-xs-12">
                            <?php if(is_array($vo['list']) || $vo['list'] instanceof \think\Collection || $vo['list'] instanceof \think\Paginator): $i = 0; $__LIST__ = $vo['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                            <label>
                                <input class="checkedBox" type="checkbox" value="<?php echo $item['id']; ?>" <?php if($item['checked'] == 1): ?>checked<?php endif; ?>><?php echo $item['name']; ?>
                            </label>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                    </div>
                    <hr/>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    $(function(){
        // 全选权限
        $(".all").click(function(){
            //$("#modals-form .checkbox input").parent().parent().find(".icheckbox_square-green").addClass("checked");
            $("#modals-form .checkbox input").prop("checked",true);
            //check();
        });

        // 保存
        $(".submitForm").click(function(){
            check();
        });

        //获取选中权限并提交请求
        function check(){
            var id = "<?php echo $id; ?>";
            var idlist = new Array();

            $.each($('#modals-form input:checkbox:checked'),function(){
                idlist.push($(this).val());
            });
            //console.log(idlist);
            //ajax修改用户权限
            $.ajax({
                type:'post',
                url: "<?php echo url('Rbac/handleChecked'); ?>",
                data:{'adminId': id, 'nodeId': idlist},
                dataType:'json',
                success:function(data){
                    if (data.code == 1) {
                        message(data.msg);
                    } else {
                        message(data.msg, 2);
                    }

                }
            })
        }

    })

</script>