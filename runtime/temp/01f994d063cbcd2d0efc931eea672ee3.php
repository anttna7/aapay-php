<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:65:"/data/aapay/public/../application/admin/view/user/edit_users.html";i:1574894982;}*/ ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header modal-header1 pt20">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title f18">编辑用户</h4>
        </div>
        <div class="modal-body">
            <div class="pl10 pr10">
                <table width="100%" class="table01">
                    <tr>
                        <td width="120" class="t_r ">用户名称</td>
                        <td>
                            <input type="text" name="name<?php echo $id; ?>" value="<?php echo $data['name']; ?>" class="form-control form-control01" placeholder="请输入用户名称" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">手机号码</td>
                        <td>
                            <input type="number" name="phone<?php echo $id; ?>" value="<?php echo $data['phone']; ?>" class="form-control form-control01" placeholder="请输入账号" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">登录密码</td>
                        <td>
                            <input type="text" name="passwd<?php echo $id; ?>" value="" class="form-control form-control01" placeholder="请输入密码（字母、数字、下划线组成）">
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">账号状态</td>
                        <td>
                            <?php if(is_array($status) || $status instanceof \think\Collection || $status instanceof \think\Paginator): $k = 0; $__LIST__ = $status;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$row): $mod = ($k % 2 );++$k;?>
                            <label>
                                <input type="radio" name="status<?php echo $id; ?>" value="<?php echo $k; ?>" <?php if($k == $data['switch']): ?>checked<?php endif; ?>>
                                <?php echo $row; ?>
                            </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">审核状态</td>
                        <td>
                            <?php if(is_array($auditStatus) || $auditStatus instanceof \think\Collection || $auditStatus instanceof \think\Paginator): $auditStatusKey = 0; $__LIST__ = $auditStatus;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$row): $mod = ($auditStatusKey % 2 );++$auditStatusKey;?>
                            <label>
                                <input type="radio" name="audit_status<?php echo $id; ?>" value="<?php echo $auditStatusKey; ?>" <?php if($auditStatusKey == $data['audit_status']): ?>checked<?php endif; ?>>
                                <?php echo $row; ?>
                            </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">请求单笔最小金额</td>
                        <td>
                            <input type="number" name="min_money<?php echo $id; ?>" class="form-control form-control01" value="<?php echo $data['min_money']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">请求单笔最大金额</td>
                        <td>
                            <input type="number" name="max_money<?php echo $id; ?>" class="form-control form-control01" value="<?php echo $data['max_money']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td class="t_r">账户余额</td>
                        <td>
                            <span class="edit-banlance"><?php echo (isset($data['users_balance']['balance']) && ($data['users_balance']['balance'] !== '')?$data['users_balance']['balance']:0); ?></span>&nbsp;
                            <a href="#" data-toggle="modal" data-target="#balance" data-balance="<?php echo $data['users_balance']['balance']; ?>" data-act="add" data-user_id="<?php echo $data['id']; ?>" class="btn btn-xs btn-success">
                                增加
                            </a>
                            &nbsp;&nbsp;
                            <a href="#" data-toggle="modal" data-target="#balance" data-balance="<?php echo $data['users_balance']['balance']; ?>" data-act="reduce" data-user_id="<?php echo $data['id']; ?>" class="btn btn-xs btn-warning">
                                扣减
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="t_r">费率设置</td>
                        <td>
                            <?php if(is_array($channels) || $channels instanceof \think\Collection || $channels instanceof \think\Paginator): $i = 0; $__LIST__ = $channels;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$rates): $mod = ($i % 2 );++$i;?>
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <input type="button" class="form-control form-control01" value="<?php echo $rates['name']; ?>" disabled >
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <input type="text" name="edit_channels_rate<?php echo $id; ?>[]" value="<?php echo $rates['rate']; ?>" data-channel_id="<?php echo $rates['id']; ?>" class="form-control form-control01 add-rate" placeholder="请输入费率">
                                </div>
                            </div>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="modal-footer modal-footer1 t_r pr30 pb30 clearfix">
            <button type="button" class="btn btn-default pl20 pr20 fl" data-dismiss="modal">取消</button>
            <button type="button" class="btn btn-primary pl20 pr20 fr" onclick="editPreservation('<?php echo $id; ?>')">保存</button>
        </div>
    </div><!-- /.modal-content -->
</div><!-- /.modal -->