# 安全代码审计报告

**项目名称**: aapay-php
**审计日期**: 2025-10-29
**审计范围**: 整个应用代码库
**严重程度**: 🔴 高危

---

## 执行摘要

本次安全审计发现了多个**高危和中危安全漏洞**，包括敏感信息泄露、不安全的加密实践、调试模式开启等问题。建议立即采取修复措施。

**发现问题总数**: 8个高危 + 6个中危 + 4个低危

---

## 🔴 高危漏洞 (Critical)

### 1. 敏感信息硬编码泄露
**严重程度**: 🔴 高危
**位置**:
- `application/database.php:17-24` - MySQL数据库凭证
- `application/config.php:254-259` - Redis密码
- `application/config.php:263-267` - 支付宝私钥配置
- `application/gateway/controller/Index.php:1033` - API密钥硬编码
- `application/gateway/controller/Withdrawal.php:433` - API密钥硬编码
- `application/gateway/controller/Activity.php:11` - 加密密钥硬编码
- `application/common/service/Crypt.php:13-14` - AES密钥和IV硬编码

**问题描述**:
```php
// application/database.php
'hostname' => 'mysql.optecx.com',
'database' => 'onepay',
'username' => 'onepay',
'password' => 'SV*8vGlUD1n*dSmf',  // ⚠️ 明文密码

// application/config.php
'redis' => [
    'hostname' => 'redis.optecx.com',
    'hostport' => 6379,
    'pwd' => 'Redis123$',  // ⚠️ 明文密码
]

// application/common/service/Crypt.php
private $key = '1118e878e31e2658';  // ⚠️ 硬编码密钥
private $iv = 'd8222257f444403g';   // ⚠️ 硬编码IV
```

**风险影响**:
- 一旦代码泄露，攻击者可直接访问数据库和Redis
- 所有加密数据可被解密
- 可能导致完全的系统控制权丧失

**修复建议**:
1. 使用环境变量存储所有敏感配置
2. 将配置文件加入.gitignore
3. 使用密钥管理服务(KMS)
4. 立即更换所有已泄露的凭证

---

### 2. 调试模式在生产环境开启
**严重程度**: 🔴 高危
**位置**: `application/config.php:19`

**问题描述**:
```php
'app_debug' => true,  // ⚠️ 调试模式开启
```

**风险影响**:
- 暴露详细的错误信息和堆栈跟踪
- 泄露文件路径、数据库结构等敏感信息
- 便于攻击者进行进一步攻击

**修复建议**:
```php
'app_debug' => false,  // 生产环境必须关闭
'show_error_msg' => false,
```

---

### 3. 不安全的密码哈希算法
**严重程度**: 🔴 高危
**位置**: `application/common/model/Admin.php:130, 286, 362`

**问题描述**:
```php
// 使用MD5加密密码
return $data['passwd'] == md5($data['passwd_salt'] . $passwd);
$updateData['passwd'] = md5($passwdSalt . $passwd);
```

**风险影响**:
- MD5已被证明不安全，存在碰撞攻击
- 即使加盐也不足以抵御彩虹表攻击
- 密码可能被暴力破解

**修复建议**:
```php
// 使用PHP内置的password_hash函数
$hash = password_hash($passwd, PASSWORD_ARGON2ID);
// 验证时使用
password_verify($passwd, $data['passwd']);
```

---

### 4. 危险的eval()函数使用
**严重程度**: 🔴 高危
**位置**: `thinkphp/library/think/view/driver/Php.php:95`

**问题描述**:
```php
public function display($content, $data = [])
{
    $this->content = $content;
    extract($data, EXTR_OVERWRITE);
    eval('?>' . $this->content);  // ⚠️ 危险的eval
}
```

**风险影响**:
- 如果$content可被用户控制，将导致代码执行漏洞
- 可能被利用植入后门
- 攻击者可获取服务器完全控制权

**修复建议**:
- 避免使用eval()
- 如必须使用，确保输入经过严格验证和过滤
- 使用沙箱环境执行不可信代码

---

### 5. 不安全的AES加密实现
**严重程度**: 🔴 高危
**位置**: `application/common/service/Crypt.php`

**问题描述**:
```php
// 使用固定的IV和密钥
private $key = '1118e878e31e2658';
private $iv = 'd8222257f444403g';

public function encrypt($strContent){
    $strEncrypted = openssl_encrypt($strContent, "AES-128-CBC",
        $this->key, OPENSSL_RAW_DATA, $this->iv);
    return base64_encode($strEncrypted);
}
```

**风险影响**:
- 固定IV使得相同明文产生相同密文，易受攻击
- 密钥和IV硬编码，无法安全更换
- AES-128强度不足，建议使用AES-256

**修复建议**:
1. 使用随机IV，并与密文一起存储
2. 使用环境变量存储密钥
3. 升级到AES-256-GCM（提供认证加密）
```php
$iv = random_bytes(16);
$ciphertext = openssl_encrypt($plaintext, 'AES-256-GCM', $key,
    OPENSSL_RAW_DATA, $iv, $tag);
return base64_encode($iv . $tag . $ciphertext);
```

---

### 6. 数据库凭证和结构信息泄露
**严重程度**: 🔴 高危
**位置**: `application/database.php:36`

**问题描述**:
```php
'debug' => true,  // ⚠️ 数据库调试开启
'sql_explain' => true,
```

**风险影响**:
- 可能在日志中记录SQL查询
- 暴露数据库结构和查询逻辑
- 便于SQL注入攻击

**修复建议**:
```php
'debug' => false,  // 生产环境关闭
'sql_explain' => false,
```

---

### 7. Session安全配置不足
**严重程度**: 🔴 高危
**位置**: `application/config.php:224-239`

**问题描述**:
```php
'cookie' => [
    'secure' => false,    // ⚠️ 未启用HTTPS传输
    'httponly' => '',     // ⚠️ 未设置HttpOnly
]
```

**风险影响**:
- Cookie可通过HTTP明文传输，易被窃取
- JavaScript可访问Cookie，易受XSS攻击
- Session劫持风险

**修复建议**:
```php
'cookie' => [
    'secure' => true,      // 仅HTTPS传输
    'httponly' => true,    // 防止JavaScript访问
    'samesite' => 'Strict' // 防止CSRF
]
```

---

### 8. 缺少CSRF防护
**严重程度**: 🔴 高危
**位置**: 整个应用

**问题描述**:
- 未发现CSRF token验证机制
- 敏感操作（如转账、修改密码）未进行CSRF防护

**风险影响**:
- 攻击者可伪造用户请求
- 可能导致未授权的操作执行
- 资金安全风险

**修复建议**:
1. 启用ThinkPHP的CSRF保护
2. 在表单中添加CSRF token
3. 验证所有POST/PUT/DELETE请求

---

## 🟡 中危漏洞 (High)

### 9. IP白名单验证可能被绕过
**严重程度**: 🟡 中危
**位置**: `application/common/model/Admin.php:86-92`

**问题描述**:
```php
$isLoginIp = config('base.login_ip');
if($isLoginIp && $isLoginIp != '0.0.0.0'){
    $isLoginIp = explode(',',$isLoginIp);
    if(!in_array(request()->ip(),$isLoginIp)){
        return ['code' => 0, 'msg' => '不允许的登录IP：'.request()->ip()];
    }
}
```

**风险影响**:
- X-Forwarded-For头可能被伪造
- 代理环境下获取真实IP不准确

**修复建议**:
- 验证X-Forwarded-For的来源
- 使用可信代理列表
- 记录完整的IP链路

---

### 10. 日志文件可能包含敏感信息
**严重程度**: 🟡 中危
**位置**: `application/config.php:169-180`

**问题描述**:
- 日志级别包含'debug'和'sql'
- 可能记录敏感数据

**修复建议**:
1. 生产环境移除'debug'级别
2. 过滤敏感信息后再记录
3. 限制日志文件访问权限

---

### 11. 输入验证不足
**严重程度**: 🟡 中危
**位置**: 多处控制器

**问题描述**:
- 虽然使用了`input()`函数获取参数
- 但部分地方未进行充分的类型和范围验证

**修复建议**:
1. 使用ThinkPHP验证器
2. 对所有用户输入进行严格验证
3. 实施白名单验证策略

---

### 12. 错误信息可能泄露敏感信息
**严重程度**: 🟡 中危
**位置**: `application/config.php:158`

**问题描述**:
```php
'error_message' => '页面错误！请稍后再试～',
'show_error_msg' => false,
```

虽然配置看起来安全，但由于`app_debug`为true，这些设置会被忽略。

---

### 13. 缺少请求频率限制
**严重程度**: 🟡 中危
**位置**: 登录接口等

**问题描述**:
- 虽然有密码错误次数限制
- 但可能不够全面（如账号枚举）

**修复建议**:
- 实施全局请求频率限制
- 使用验证码
- 实施账号锁定机制

---

### 14. WebSocket通信未加密
**严重程度**: 🟡 中危
**位置**: `application/socket/controller/Events.php`

**问题描述**:
- WebSocket连接未验证是否使用WSS（加密）
- 敏感数据可能明文传输

**修复建议**:
- 强制使用WSS协议
- 实施token认证
- 对敏感数据加密后传输

---

## 🟢 低危漏洞 (Medium)

### 15. 代码中存在注释的敏感信息
**严重程度**: 🟢 低危
**位置**: `application/database.php:23`

**问题描述**:
```php
// 'password' => 'zP5vUqJ0ITlJcYrxlTMFlkODWjKc3ZS=',
```

旧密码仍在注释中，虽然可能已失效，但应删除。

---

### 16. 部分代码使用print_r/var_dump调试
**严重程度**: 🟢 低危
**位置**: 多个Socket控制器文件

**问题描述**:
- 存在调试输出语句
- 可能泄露内部数据结构

**修复建议**:
- 移除所有调试输出
- 使用日志系统

---

### 17. 未设置内容安全策略(CSP)
**严重程度**: 🟢 低危

**修复建议**:
添加CSP头：
```php
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline';");
```

---

### 18. 缺少安全响应头
**严重程度**: 🟢 低危

**修复建议**:
添加安全响应头：
```php
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000');
```

---

## ✅ 未发现的问题

以下安全检查**未发现明显问题**：

1. **SQL注入**: 使用了ThinkPHP的ORM，参数化查询，未发现直接拼接SQL
2. **反序列化漏洞**: 未发现不安全的unserialize使用
3. **文件上传漏洞**: 未找到明显的文件上传功能代码
4. **后门代码**: 未发现明显的webshell或后门代码
5. **恶意外部连接**: 未发现可疑的外部URL或远程代码加载

---

## 修复优先级建议

### 🔴 紧急修复（24小时内）
1. 将所有敏感配置移至环境变量，更换已泄露的凭证
2. 关闭生产环境调试模式
3. 修复Cookie安全配置

### 🟡 高优先级（1周内）
4. 升级密码哈希算法
5. 修复AES加密实现
6. 实施CSRF防护
7. 加强WebSocket安全

### 🟢 中优先级（1个月内）
8. 完善输入验证
9. 优化日志记录
10. 添加安全响应头
11. 实施请求频率限制

---

## 合规性建议

如果系统涉及支付业务，建议：
1. 进行PCI DSS合规性评估
2. 实施数据加密（传输和静态）
3. 建立安全审计日志
4. 定期进行渗透测试
5. 建立应急响应计划

---

## 总结

本项目存在**多个高危安全漏洞**，主要集中在：
- 敏感信息泄露
- 不安全的加密实践
- 配置安全问题

**建议立即采取修复措施**，特别是敏感配置迁移和调试模式关闭。同时建议：
1. 建立安全开发规范
2. 实施代码审查流程
3. 使用自动化安全扫描工具
4. 定期进行安全培训
5. 建立漏洞响应机制

---

**审计人员**: Claude
**报告版本**: 1.0
**生成时间**: 2025-10-29
