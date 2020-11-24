<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:61:"/data/aapay/public/../application/admin/view/stats/index.html";i:1566626124;s:47:"./../application/admin/view/common/default.html";i:1573086298;}*/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta content="AA支付,老牛支付,<858887906@qq.com>" name="Keywords">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <title>统计信息</title>
    
    <link href="/static/common/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="/static/admin/css/base_cwn.css" type="text/css" rel="stylesheet">
    <!--element css-->
    <link rel="stylesheet" href="/static/common/element/index.css">
    <!--element css-->
    
<script src="/static/admin/js/echarts.min.js"></script>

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



<style>

        .order{
            padding: 30px;
            margin: 30px;
            background: #fff;

        }
        .order .title{
            font-size: 24px;
            color: #000;
            margin-bottom: 20px;
        }
        .order section{
            display: flex;
        }
        .order section>div{
            flex:1;
            border: 1px solid #E4EAED;
            padding: 30px;
            background: #FBFDFF;
        }
        .order section>div:nth-of-type(2n+2){
            background: #fff;
            border-right:  none;
            border-left:  none;
        }
        .order section p{
            font-size: 24px;
            margin-bottom: 30px;
        }
        .order section>div div{
            font-size: 20px;
            display: flex;
            line-height: 24px;
            color: #666666;
            margin-bottom: 20px;
        }
        .order section i{
            font-style: normal;
            width: 110px;
        }
        .order section>div span{
            font-size: 24px;
            color: #000;
            font-weight: bold;
        }
        .order section>div .num{
            font-weight: normal;
            color: #0091FF;
        }
        .info{
            margin: 0 30px;
        }
        .sumary{
            margin: 30px;
            height: 120px;
            display: flex;
            justify-content: space-between;
        }
        .sumary .item{
            background: #fff;
            display: flex;
            flex:1;
            margin-right: 30px;
        }
        .sumary .item:nth-of-type(2){
            margin-right: 0;
        }
        .sumary .item p {
            font-size: 16px;
            padding-top: 20px;
        }
        .sumary .item .logo{
            background: #2ECC71;
            width: 120px;
            height: 120px;
            margin-right: 20px;
        }
        .sumary .item:nth-of-type(2) .logo{
            background: #5A9EF7;
        }

        .sumary .item .money{
            font-size: 36px;
        }
        .circle{
            margin: 0 30px;
            display: flex;
            justify-content: space-between
        }
        .circle .left{
            background: #fff;
            flex: 1;
            padding: 30px;
        }
        .circle .left .title{
            font-size: 24px;
        }
        .circle .left:nth-of-type(1){
            margin-right: 30px;
        }
        .circle table td{
            border: 1px solid #E0E6ED;
            width: 120px;
            height: 46px;
            text-align: center;
        }
        .circle  main{
            display: flex;
        }
        .tableMain{
            padding-top: 74px;
            height: 200px;
        }
        .tableTitle{
            background: #ddd;
        }
        .lineBar{
            padding: 30px;
            margin: 30px;
            background: #fff;
        }
    </style>
<div class="contentbox">
        <section>
            <div class="sumary">
                <div class="item">
                    <div class="logo">
                        <img src="/static/admin/images/wx.png" alt="">
                    </div>
                    <div>
                        <p>微信总收款</p>
                        <div class="money">
                            <span>￥</span> <?php echo $data['wechatMoney']; ?> / <?php echo $data['wechatNumber']; ?>笔
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="logo">
                        <img src="/static/admin/images/zfb.png" alt="">
                    </div>
                    <div>
                        <p>支付宝总收款</p>
                        <div class="money">
                            <span>￥</span> <?php echo $data['alipayMoney']; ?> / <?php echo $data['alipayNumber']; ?>笔
                        </div>
                    </div>
                </div>
            </div>
            <div class="order">
                <div class="title">订单概况</div>
                <section>
                    <?php if(is_array($sevenOrderInfo) || $sevenOrderInfo instanceof \think\Collection || $sevenOrderInfo instanceof \think\Paginator): $i = 0; $__LIST__ = $sevenOrderInfo;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                    <div>
                        <p><?php echo $vo['title']; ?></p>
                        <div><i>订单金额</i><span><?php echo $vo['money']; ?></span></div>
                        <div><i>优惠金额</i><span><?php echo $vo['feeMoney']; ?></span></div>
                        <div><i>订单数量</i><span><?php echo $vo['orderCount']; ?></span></div>
                        <div><i>补 单 数</i><span><?php echo $vo['repairOrder']; ?></span></div>
                        <div><i>平台盈利</i><span><?php echo $vo['platformGain']; ?></span></div>
                    </div>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                    <!--<div>
                        <p>昨日订单</p>
                        <div><i>订单金额</i><span>666</span></div>
                        <div><i>优惠金额</i><span>7</span></div>
                        <div><i>订单数量</i><span>6</span></div>
                        <div><i>补 单 数</i><span>5</span></div>
                        <div><i>平台盈利</i><span>3</span></div>
                    </div>
                    <div>
                        <p>7天订单</p>
                        <div><i>订单金额</i><span>777</span></div>
                        <div><i>优惠金额</i><span>7</span></div>
                        <div><i>订单数量</i><span>7</span></div>
                        <div><i>补 单 数</i><span>7</span></div>
                        <div><i>平台盈利</i><span>7</span></div>
                    </div>-->
                </section>
            </div>
            <div class="circle">
                <div class="left">
                    <div class="title">
                        平台收款分布
                    </div>
                    <main>
                        <div id="main" style="width: 300px;height:300px;"></div>
                        <div class="tableMain">
                            <table>
                                <tr class="tableTitle">
                                    <td>渠道</td>
                                    <td>使用量</td>
                                    <td>百分比％</td>
                                </tr>
                                <tr>
                                    <td>支付宝</td>
                                    <td><?php echo $data['alipayNumber']; ?></td>
                                    <td><?php echo $data['alipayProportion']; ?></td>
                                </tr>
                                <tr>
                                    <td>微信</td>
                                    <td><?php echo $data['wechatNumber']; ?></td>
                                    <td><?php echo $data['wechatProportion']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </main>
                </div>
                <div class="left">
                    <div class="title">
                        7天订单概况
                    </div>
                    <div id="bar" style="width: 500px;height:500px;"></div>
                </div>
            </div>
            <script type="text/javascript">

                var senveData = <?php echo json_encode($senveData['senveTime']); ?>; // 七天日期
                var wechat = <?php echo json_encode($senveData['wechat']); ?>; // 微信7天数据
                var alipay = <?php echo json_encode($senveData['alipay']); ?>; // 支付宝7天数据
                var statisticsWechat = "<?php echo $data['wechatMoney']; ?>";
                var statisticsAlipay = "<?php echo $data['alipayMoney']; ?>";
                console.log(senveData);

                // 基于准备好的dom，初始化echarts实例
                var barChart = echarts.init(document.getElementById('bar'));
                var myChart = echarts.init(document.getElementById('main'));

                // 指定图表的配置项和数据
                var option,charOptin;
                option  = {
                    tooltip: {
                        trigger: 'item',
                        formatter: "{a} <br/>{b}: {c} ({d}%)"
                    },
                    legend: {
                        orient: 'vertical',
                        x: 'left',
                        data:['支付宝','微信']
                    },
                    color:['#00CE93','#5A9EF7'],
                    series: [
                        {
                            name:'平台',
                            type:'pie',
                            radius: ['50%', '70%'],
                            avoidLabelOverlap: false,
                            label: {
                                normal: {
                                    show: false,
                                    position: 'center'
                                },
                                emphasis: {
                                    show: true,
                                    textStyle: {
                                        fontSize: '30',
                                        fontWeight: 'bold'
                                    }
                                }
                            },
                            labelLine: {
                                normal: {
                                    show: false
                                }
                            },
                            data:[
                                {value:statisticsAlipay, name:'支付宝'},
                                {value:statisticsWechat, name:'微信'},
                            ]
                        }
                    ]
                };
                charOptin = {
                    tooltip : {
                        trigger: 'axis'
                    },
                    toolbox: {
                        show : true,
                    },
                    xAxis : [
                        {
                            type : 'category',
                            //data : ['4.21','4.22','4.23','4.24','4.25','4.26','4.27']
                            data : senveData
                        }
                    ],
                    yAxis : [
                        {
                            type : 'value'
                        }
                    ],
                    series : [
                        {
                            name:'微信',
                            type:'bar',
                            itemStyle: {
                                normal: {
                                    color:['#5A9EF7'],
                                },
                            },
                            //data:[100, 49, 70, 23, 25, 77, 136],
                            data: wechat,
                            markPoint : {
                                data : [
                                    {type : 'max', name: '最大值'},
                                    {type : 'min', name: '最小值'}
                                ]
                            },
                        },
                        {
                            name:'支付宝',
                            type:'bar',
                            //data:[101, 49, 70, 23, 25, 77, 136],
                            data: alipay,
                            itemStyle: {
                                normal: {
                                    color:['#00CE93'],
                                },
                            },
                            markPoint : {
                                data : [
                                    {type : 'max', name: '最大值'},
                                    {type : 'min', name: '最小值'}
                                ]
                            },
                        },

                    ]
                };

                myChart.setOption(option);
                barChart.setOption(charOptin);
            </script>
           <!--<div class="lineBar">
               <div id="line" style="width:80%;height:400px"></div>
           </div>-->
           <script>
            var lineBar = echarts.init(document.getElementById('line'));

          var  lineOption = {
                title: {
                    text: '4月份订单金额统计',
                },
                tooltip: {
                    trigger: 'axis'
                },
                legend: {
                    data:['最高','最低']
                },
                xAxis:  {
                    type: 'category',
                    boundaryGap: false,
                    data: ['4.1','4.2','4.3','4.4','4.5','4.6','4.7']
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        formatter: '{value} k'
                    }
                },
                series: [
                    {
                        name:'最高',
                        type:'line',
                        data:[11, 11, 15, 13, 12, 13, 10],
                        itemStyle: {
                                normal: {
                                    color:['#5A9EF7'],
                                },
                            },
                        markPoint: {
                            data: [
                                {type: 'max', name: '最大值'},
                                {type: 'min', name: '最小值'}
                            ]
                        },
                    },
                    {
                        name:'最低',
                        type:'line',
                        data:[1, 10, 2, 5, 3, 2, 8],
                        itemStyle: {
                                normal: {
                                    color:['#00CE93'],
                                },
                            },
                        markPoint: {
                            data: [
                                {type: 'max', name: '最大值'},
                                {type: 'min', name: '最小值'}
                            ]
                        },
                    }
                ]
            };
            lineBar.setOption(lineOption);

           </script>
        </section>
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




<script src="/static/common/js/jquery.cookie.js"></script>

</body>

</html>