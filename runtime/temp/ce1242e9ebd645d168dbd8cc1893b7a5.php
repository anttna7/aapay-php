<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:62:"/data/aapay/public/../application/gateway/view/index/demo.html";i:1574386292;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <title><?php echo config('base.app_name'); ?></title>
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <meta content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=0" name="viewport">
    <meta content="yes" name="apple-mobile-web-app-capable">
    <meta content="black" name="apple-mobile-web-app-status-bar-style">
    <meta content="telephone=no" name="format-detection">
    <link href="/static/common/demo/style.css" rel="stylesheet" type="text/css">
    <script src="/static/common/js/jquery.min.js"></script>
</head>
<body>
<section class="aui-flexView">
    <header class="aui-navBar aui-navBar-fixed">
        <a href="" class="aui-navBar-item">
            <i class="icon icon-return"></i>
        </a>
        <div class="aui-center">
            <span class="aui-center-title"><?php echo config('base.app_name'); ?></span>
        </div>
        <a href="javascript:;" class="aui-navBar-item">
            <i class="icon icon-sys"></i>
        </a>
    </header>
    <section class="aui-scrollView">

        <div class="aui-flex-member-list">
            <h2>土豪充值</h2>
            <ul class="aui-cho-box">
                <li class="aui-flex on">
                    <div class="aui-flex-box">
                        <h3>
                            小额测试

                            <em class="aui-flex-box-tj">
                                <img src="/static/common/demo/icon-tj.png" alt="">
                            </em>
                        </h3>
                        <p>小额测试(可测试唤醒等基础操作行为)</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">0.5</i>
                </li>
                <li class="aui-flex">
                    <div class="aui-flex-box">
                        <h3>真实测试</h3>
                        <p>可真实测试支付流程，唤醒、支付等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">1</i>
                    <div class="aui-original-pic">￥10
                    </div>
                </li>
                <li class="aui-flex">
                    <div class="aui-flex-box">
                        <h3>平常测试</h3>
                        <p>可真实测试支付流程，唤醒、支付等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">100</i>
                    <div class="aui-original-pic">￥150
                    </div>
                </li>
                <li class="aui-flex">
                    <div class="aui-flex-box">
                        <h3>中额测试</h3>
                        <p>可真实测试支付流程，唤醒、支付等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">500</i>
                    <div class="aui-original-pic">￥550
                    </div>
                </li>
                <li class="aui-flex">
                    <div class="aui-flex-box">
                        <h3>千元测试</h3>
                        <p>可真实测试支付流程，唤醒、支付、风控等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">1900</i>
                    <div class="aui-original-pic">￥4500
                    </div>
                <li class="aui-flex">
                    <div class="aui-flex-box">
                        <h3>大额测试</h3>
                        <p>可真实测试支付流程，唤醒、支付、风控等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">5000</i>
                    <div class="aui-original-pic">￥8000
                    </div>
                </li>
                <li class="aui-flex ">
                    <div class="aui-flex-box">
                        <h3>顶额测试</h3>
                        <p>可真实测试支付流程，唤醒、支付、风控等全过程</p>
                    </div>
                    <div class="aui-original-thj">
                        <i></i>
                    </div>
                    <i class="aui-price">10000</i>
                    <div class="aui-original-pic">￥15000
                    </div>
                </li>
            </ul>
            <div style="display:none">
                <input name="" type="text" value="1" class="auiSks">
            </div>
            <p class="aui-total b-line">
                需要支付： <span>0.5</span>
                元
            </p>
            <div class="chi">

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝活动收款
                        </h4>
                        <p>h5、截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AlipayActivitiesReceivables"  checked="checked">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>云闪付

                        </h4>
                        <p>安卓h5、截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="CloudFlashover">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝转银行卡
                        </h4>
                        <p>飞行模式</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="bank">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>微信手机号转账
                        </h4>
                        <p>复制粘贴（300以上）</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="wechatMobileTransfer" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>现金红包</h4>
                        <p>截图扫码、H5(此模式只支持500)</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="WangXin">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>AA分销支付宝
                        </h4>
                        <p>截图扫码(100以上)</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AAAlipayDistribution" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝个人转账（可修改金额）
                            <!--<em class="aui-flex-box-tj">-->
                            <!--<img src="/static/common/demo/icon-tj.png" alt="" >-->
                            <!--</em>-->
                        </h4>
                        <p>h5</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipayVariableTransfer"   >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝跑分固码
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipaySolidCode" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt=""  >
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝个人转账
                        </h4>
                        <p>扫条形码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipay_tra">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>复制卡号转卡(傻瓜操作)
                        </h4>
                        <p>支持微信、支付宝、网银转卡</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="CopyToBank">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>



                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>AA分销微信
                        </h4>
                        <p>截图扫码(100以上)</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AAWechatDistribution" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>AA分销商家码
                        </h4>
                        <p>截图扫码(100以上)</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AABusinessDistribution" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>AA分销银行卡
                        </h4>
                        <p>截图扫码(100以上)</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AABankDistribution" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝数字口令红包
                        </h4>
                        <p>测试</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="digitalPasswordRed">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝主动收款
                        </h4>
                        <p>复制链接</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipay_rec" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>支付宝红包-->
                <!--</h4>-->
                <!--<p>复制链接</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="alipay_red">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>淘宝代付
                        </h4>
                        <p>h5</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="AATaobao">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>农信易扫支付宝</h4>
                        <p>h5、截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="RuralCreditAlipay">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-yl.jpg" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>快捷中国建设银行-->
                <!--<em class="aui-flex-box-tj">-->
                <!--<img src="/static/common/demo/icon-tj.png" alt="" >-->
                <!--</em>-->
                <!--</h4>-->
                <!--<p>卡转宝</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="FastConstruction">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->


                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>卡转支付宝</h4>-->
                <!--<p>测试</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="AlipayGateway">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->
                <!---->
                <!---->


                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>有赞-->
                <!--</h4>-->
                <!--<p>截图扫码（要签约）</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="Praise" >-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝当面付
                        </h4>
                        <p>官方原生通道！支持h5</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="F2FPay">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝手机网站
                        </h4>
                        <p>官方原生通道！支持h5</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipayWap">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>银行卡转银行卡</h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="BankCardTransferBankCard" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>钉钉群收款-->

                <!--</h4>-->
                <!--<p>复制链接</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="NailGroupCollection" >-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码银行卡短信（聚合码）
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="ZheJiangNongxin">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码支付宝短信（聚合码）
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="bankCodeAlipay">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码微信短信（聚合码）
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="bankCodeWechat">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>




                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>极简支付</h4>-->
                <!--<p>复制粘贴就是干！</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="MinimalistPayment" >-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->


                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码支付宝企业码
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="ThreeAlipayEnterpriseCode">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>


                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码银行卡
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="bankCode">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码微信
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="ThreeWechatCode">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>三方固码支付宝
                        </h4>
                        <p>截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="ThreeAlipayCode">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>


                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝红包
                        </h4>
                        <p>复制链接</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipay_red">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>支付宝主动收款-->

                <!--</h4>-->
                <!--<p>复制链接</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="alipay_rec" >-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->








                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="" >-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>支付宝吱口令转账-->
                <!--</h4>-->
                <!--<p>PC扫码！复制口令，不支持h5</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="alipaySqueak"  >-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->







                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box aui-flex-box-clear">
                        <h4>
                            微信跑分固码
                        </h4>
                        <p>亿万用户的选择，更快更安全</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="solidCode" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box aui-flex-box-clear">
                        <h4>
                            微信通用码固码
                        </h4>
                        <p>亿万用户的选择，更快更安全</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="wechatSolidCode" >
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box aui-flex-box-clear">
                        <h4>
                            微信扫码支付(时时码)
                        </h4>
                        <p>亿万用户的选择，更快更安全</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="wechat">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>



                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝扫码支付(时时码)</h4>
                        <p>亿万用户的选择，更快更安全</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="alipay">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>


                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-wx.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>农信易扫微信</h4>
                        <p>微信截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="RuralCreditWechat">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>



                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>农信易扫云闪付</h4>
                        <p>云闪付截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="RuralCreditCloudFlashover">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>

                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-yl.jpg" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h4>农信易扫银联</h4>
                        <p>银联截图扫码</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="RuralCreditBank">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>







                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>飞聊-->
                <!--</h4>-->
                <!--<p>复制链接,苹果支持h5</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="FlyChat">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->

                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>微聊红包-->

                <!--</h4>-->
                <!--<p>单笔最大200笔,可唤起H5</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="MicroChatRed">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->








                <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                <!--<div class="aui-flex-wx">-->
                <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                <!--</div>-->
                <!--<div class="aui-flex-box">-->
                <!--<h4>聊天宝红包</h4>-->
                <!--<p>支持H5</p>-->
                <!--</div>-->
                <!--<div class="aui-payment-method">-->
                <!--<label class="cell-right">-->
                <!--<input type="radio" name="radio" value="ZiDanDuanXin">-->
                <!--<i class="cell-radio-icon"></i>-->
                <!--</label>-->
                <!--</div>-->
                <!--</div>-->
                <div class="aui-flex b-line" style="padding:15px 0">
                    <div class="aui-flex-wx">
                        <img src="/static/common/demo/icon-zfb.png" alt=""  >
                    </div>
                    <div class="aui-flex-box">
                        <h4>支付宝个人转账

                        </h4>
                        <p>官方</p>
                    </div>
                    <div class="aui-payment-method">
                        <label class="cell-right">
                            <input type="radio" name="radio" value="PersonalZhuanz">
                            <i class="cell-radio-icon"></i>
                        </label>
                    </div>
                </div>



                <div class="chi">






                    <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                    <!--<div class="aui-flex-wx">-->
                    <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                    <!--</div>-->
                    <!--<div class="aui-flex-box">-->
                    <!--<h4>点点虫</h4>-->
                    <!--<p>测试</p>-->
                    <!--</div>-->
                    <!--<div class="aui-payment-method">-->
                    <!--<label class="cell-right">-->
                    <!--<input type="radio" name="radio" value="DianDianChong"  >-->
                    <!--<i class="cell-radio-icon"></i>-->
                    <!--</label>-->
                    <!--</div>-->
                    <!--</div>-->
                    <!--<div class="aui-flex b-line" style="padding:15px 0">-->
                    <!--<div class="aui-flex-wx">-->
                    <!--<img src="/static/common/demo/icon-zfb.png" alt="">-->
                    <!--</div>-->
                    <!--<div class="aui-flex-box">-->
                    <!--<h4>钉钉红包</h4>-->
                    <!--<p>测试</p>-->
                    <!--</div>-->
                    <!--<div class="aui-payment-method">-->
                    <!--<label class="cell-right">-->
                    <!--<input type="radio" name="radio" value="DingDing"  >-->
                    <!--<i class="cell-radio-icon"></i>-->
                    <!--</label>-->
                    <!--</div>-->
                    <!--</div>-->
                </div>
            </div>
    </section>
    <footer class="aui-tabBar aui-tabBar-fixed">
        <button class="aui-tabBar-btn">确认充值</button>
    </footer>

</section>
<script type="text/javascript">
    $(document).ready(function (e) {
        $(".aui-cho-box li").click(function () {

            $(this).addClass("on").siblings().removeClass("on");
            tola();
        });

    });

    function tola() {
        var $li = $(".aui-cho-box").children("li.on");
        var money = $li.children("i").text();
        var count = $(".auiSks").val();
        $(".aui-total span").text(money * count);
    }

    var pay_url = '<?php echo url("gateway/index/payOrder"); ?>';

    $('.aui-tabBar-btn').click(function () {
        var $li = $(".aui-cho-box").children("li.on");
        var pay_type =
            $('input:radio[name="radio"]:checked').val();
        var money = $li.children("i").text();

        location.href = pay_url + "?pay_type=" + pay_type + '&amount=' + money
    })


</script>


</body>
</html>