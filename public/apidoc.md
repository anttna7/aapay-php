[TOC]
#	Onepay API 对接文档
##	服务器网址
```
http://gateway.shunfengzhifu.net
```

每个 API 都有增强的调用次数管理，限定了调用次数。

##	签名算法
签名是验证数据请求正确性的重要手段。所有请求发起发都应进行数据签名，接受方都应验证数据签名。
签名步骤如下：
1.	将所有发送数据中，除 `sign` 外 的所有 **非空** 字段都应参与签名。
1.	签名字段按照字段名称的 ASCII 码从小到大排序
1.	签名串按照 URL queryString 键值对组合成`SignParams`。
	```
	key1=value1&key2=value2&key3=value3
	```
1.	参数和值都区分大小写。
1.	在 `SignParams` 的最后拼接 `商户秘钥` 得到签名串 `SignStr`
1.	对 `SignStr` 进行 MD5 运算，并将运算结果转为**大写**

##	接口列表
###	请求支付接口
向 Onepay 发起付款
**接口URL**
```
/index/unifiedorder
```
**请求方式**
```
POST
```
**获取JSON格式返回的方式**
```
/index/unifiedorder?format=json
```
**入参**
入参以 `application/x-www-form-urlencoded` 方式请求
| 参数名 | 类型 | 必选 | 备注 | 示例
| :---- | :---- | :---- | :---- | :----
| return_type | string | N | 请求支付的场景，APP，PC，MOBILE | APP
| appid | string | Y | 商户唯一标识，可在商户后台获取 | 20200442
| pay_type | string | Y | 支付类型，参见[pay_type] 说明 | alipay
| amount | string | Y | 交易金额，单位：元，精确到两位小数 | 24.00
| callback_url | string | Y | 回调通知地址 | http://abc.def.com/ghi
| success_url | string | Y | 支付成功后的跳转地址 | http://abc.def.com/ghi
| error_url | string | Y | 支付失败时自动跳转的地址 | http://abc.def.com/ghi
| out_uid | string | Y | 请求支付用户标识 | USR001234857
| out_trade_no | string | Y | 商户订单号 | ON202009234456782553
| version| string | Y | 当前请求版本号 | v1.1
| sign | string | Y | 签名结果，此字段不参与签名 | df2badfaec9244aba72d71b1108c6870
**注意**
Token 在安全上非常重要，只可安全的存放在服务器中，用于计算签名（sign）时使用。一定不要以任何形式可通过未经授权的方式获得，包括在可见的或隐藏的网页内容，通过其他手段渗透获取等。与此相关的，以下几点操作不可接受：
1.	利用客户端进行签名计算
1.	将 token 或拼接了token的字符串存放在网页的隐藏字段中
1.	为了调试在网页控制台中打印 token 或含有 token 的字符串
1.	为了调试在服务器端日志输出 token 或含有 token 的字符串
1.	将 token 存放在可通过网络方便获取的路径
**出参**
| 参数名 | 类型 | 备注
| :---- | :---- | :----
| qrcode | string | 支付二维码
| order_no | int | 系统订单号
**返回示例**
```json
{
	"code": 200,
	"msg": "success",
	"data": {
		"qrcode": "https://qr.alipay.com/f35a875bd00744399c00bb87c0b2b29d",
		"order_no": "f35a875bd00744399c00bb87c0b2b29d"
	},
	"url": "http://abc.def.com/ghi"
}
```
**错误码**
| 编码 | 类型 | 说明
| :--- | :--- | :---
| 10001 | 参数错误 | 传⼊的`return_type`参数错误，不是 `APP` 或 `PC`
| 10002 | 参数错误 | 通道类型错误，可能是 `version` 和 `pay_type` 参数不一致
| 10003 | 参数错误 | 不是有效的 `appid`
| 10004 | 参数错误 | 不是有效的 `pay_type` 值
| 10005 | 参数错误 | 不是有效的 `callback_url`
| 10006 | 参数错误 | 不是有效的 `out_trade_no`
| 10007 | 参数错误 | 不是有效的 `amount`
| 10008 | 参数错误 | 未传入签名
| 20001 | 用户错误 | ⽤户不存在
| 20002 | 用户错误 | ⽤户状态已禁⽌
| 20003 | 用户错误 | ⽤户状态未审核
| 20004 | 用户错误 | ⽤户费率不存在
| 20005 | 用户错误 | ⽤户费率不正确
| 20006 | 用户错误 | 码商⽤户费率不存在
| 20007 | 用户错误 | 码商⽤户费率不正确
| 30000 | 签名错误 | 签名验证失败
| 40001 | 用户错误 | 没有可⽤的通道
| 40002 | 用户错误 | ⽀付⽅式对应通道不存在
| 40003 | 用户错误 | 支付方式对应通道已关闭
| 40004 | 通道错误 | 收款账号的⽹关跟轮训未开启
| 50000 | 订单创建失败 | 系统无法找到匹配金额的支付通道。建议开启浮动通道。

###	付款完成回调通知
用户完成付款后，Onepay 会根据请求中的 `callback_url` 发起回调通知。
**请求方式**
```
POST
```
**入参**
入参以 `application/json` 方式传递
| 参数名 | 类型 | 必选 | 备注 | 示例
| :---- | :---- | :---- | :---- | :----
| callbacks | string | Y | 状态值 | CODE_SUCCESS 成功 <br> CODE_FAILURE 失败
| appid | string | Y | 应用ID | 20200442
| pay_type | String | Y | 支付方式 | alipay
| success_url | string | Y | 调用成功后返回地址 | http://abc.def.com/ghi
| error_url | string | Y | 支付失败时自动跳转的地址 | http://abc.def.com/ghi
| out_uid | string | Y | 请求支付用户标识 | USR001234857
| out_trade_no | string | Y | 商户订单号 | ON202009234456782553
| amount | string | Y | 交易金额，单位：元，精确到两位小数 | 24.00
| amount_true | string | Y | 实付金额，单位：元，精确到两位小数 | 24.00
| sign | string | Y | 签名 | df2badfaec9244aba72d71b1108c6870
**示例**
```json
{
	"callbacks":"CODE_SUCCESS",
	"appid": "20200442",
	"pay_type": "alipay",
	"success_url" : "http://abc.def.com/ghi",
	"error_url" : "http://abc.def.com/ghi",
	"out_uid" : "USR001234857",
	"out_trade_no" : "ON202009234456782553",
	"amount" : "24.00",
	"amount_true" : "24.00",
	"sign" : "df2badfaec9244aba72d71b1108c6870",
}
```
**出参**
接收到请求回调后，需要返回 `success` 字符串，否则回调不成功。
**注意**
回调通知是用户支付成功的重要凭证之一，请务必做到以下几点：
1.	回调通知必须做签名验证
1.	回调之后，请使用订单查询接口进一步确认订单信息，防止假回调

###	订单查询
查询特定订单的支付状态
**接口URL**
```
/index/getorder
```
**请求方式**
```
POST
```
**入参**
入参以 `application/json` 方式传递
| 参数名 | 类型 | 必选 | 备注 | 示例
| :---- | :---- | :---- | :---- | :----
| appid | string | Y | 商户唯一标识 | 20200442
| out_trade_no | string | Y | 商户订单号 | ON202009234456782553
| sign | string | Y | 签名 | df2badfaec9244aba72d71b1108c6870
**出参**
| 参数名 | 类型 | 必选 | 备注 | 示例
| :---- | :---- | :---- | :---- | :----
| out_trade_no | string | Y | 商户的订单号 | ON202009234456782553
| amount | string | Y | 订单的⾦额，单位：元，精确到两位小数 | 24.00
| money | string | Y | 订单实付⾦额，单位：元，精确到两位小数 | 24.00
| status | int | Y | 订单状态 | 2：未⽀付 3：订单超时 4：⽀付完成
| pay_time | string | Y | ⽀付时间 | 2020-04-23 21:32:47
**示例**
```json
{
 	"code":200,
 	"msg":"获取订单成功",
 	"data":[
		{
			"out_trade_no":"ON202009234456782553",
			"amount":"24.00",
			"money":"23.99",
			"status":4,
			"pay_time":"2020-04-23 21:32:47",
			"order_verification_timestamp": 1684029324,
			"order_verification_key": "df2badfaec9244aba72d71b1108c6870"
		}
	]
}
```
**注意**
1.	回调通知不是可信的支付结果凭证
1.	必须在回调之后通过订单查询接口 `/index/getorder` 来获取最终的订单状态
