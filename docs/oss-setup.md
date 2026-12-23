# FilePress 阿里云 OSS 接入与部署

本次修改已写入本地 `D:\code\FilePress`。尚未上传服务器，也未使用真实阿里云凭据测试。

## 接入后的行为

- 网站后台的“存储位置”可以新增、编辑阿里云 OSS，并测试读、写、删除权限。
- 将 OSS 设为默认后，原生库新上传的文件由浏览器分片直传 OSS；PHP 负责授权和登记。
- 单文件下载先校验网站权限，再跳转到两小时有效的 OSS 下载地址。
- 图片缩略图、视频封面继续使用原有 GD/Imagick、FFmpeg 配置；服务器可选用同地域 OSS 内网读取原文件，处理后保存到默认存储。
- 视频播放使用临时签名地址。页面长时间打开、地址过期后，需要重新打开或刷新。
- 不自动搬迁原有本地文件，不扫描导入 Bucket 中已有的任意文件。本次主要支持原生库上传、预览、单文件下载和删除。
- 上传失败可在同一页面重试，保留已经传完的分片；刷新、关闭页面或清空网站缓存后不能继续原会话。会话有效期 24 小时。
- 为兼容现有附件表，文件名最多 100 个字符，扩展名最多 15 字节；对象路径保持在 60 字节以内。
- 批量打包下载仍走网站原有流程，不能按单文件直链下载来估算其带宽、磁盘占用。

## 1. 创建 Bucket

在阿里云 OSS 控制台创建专用 Bucket：

| 项目 | 建议 |
| --- | --- |
| 名称 | 使用 3 至 30 个小写字母、数字或短横线；首尾为字母或数字 |
| 地域 | 与 ECS 实际地域相同；先在 ECS 实例详情确认 |
| 存储类型 | 标准存储 |
| 读写权限 | 私有 |
| 传输加速 | 初次配置不需要开启 |

当前 FilePress 的数据库字段 `connect_storage.bucket` 长度为 30，因此接入界面限制为 30 个字符。已有 Bucket 名称超过此长度时，应先单独评估数据库扩容，不能直接截断名称。

中国香港的地域代码是 `cn-hongkong`。只有确认 ECS 和 Bucket 都在中国香港时，才使用这个值并打开内网开关。其他地域请填实际代码，例如 `cn-shanghai`。

## 2. 配置 RAM 权限

创建供网站使用的 RAM 用户及 AccessKey，为其授予这个专用 Bucket 的权限。无需使用主账号密钥，也无需把密钥发到聊天中。

以下自定义策略将权限限定到一个 Bucket。把两处 `YOUR_BUCKET` 换成真实名称：

```json
{
  "Version": "1",
  "Statement": [
    {
      "Effect": "Allow",
      "Action": ["oss:ListObjects"],
      "Resource": ["acs:oss:*:*:YOUR_BUCKET"]
    },
    {
      "Effect": "Allow",
      "Action": [
        "oss:GetObject",
        "oss:PutObject",
        "oss:DeleteObject",
        "oss:ListParts",
        "oss:AbortMultipartUpload"
      ],
      "Resource": ["acs:oss:*:*:YOUR_BUCKET/*"]
    }
  ]
}
```

网站会使用 `dzz/`、`tmpupload/`、`pichomethumb/` 等路径；不能只授权某一个原文件目录，否则连接测试或封面保存会失败。

## 3. 配置跨域 CORS

在目标 Bucket 的“数据安全 -> 跨域设置”中创建规则：

| 项目 | 值 |
| --- | --- |
| 来源 | 网站实际地址的协议和主机名，有非默认端口时也要包含端口；不带末尾 `/` |
| 允许 Methods | `GET`、`HEAD`、`PUT` |
| 允许 Headers | `*` |
| 暴露 Headers | `ETag`、`Content-Length`、`Content-Range`、`x-oss-request-id` |
| 缓存时间 | `600` 秒 |
| 返回 Vary: Origin | 开启 |

例如目前用 IP 访问 HTTP 网站时，来源是 `http://8.218.221.75`。以后改成 HTTPS 或域名，需要添加对应新来源。这里填写的是网站地址，不是宝塔 `:8888` 面板地址。

PHP 服务器上的连接测试不受浏览器 CORS 限制，因此“测试连接成功”不能代替实际网页上传测试。

## 4. 部署本地更新

推荐使用本次生成的增量包 `D:\code\FilePress-OSS-update.zip`。压缩包保留项目相对路径，仅包含本次 OSS 接入所需代码、SDK 与这份说明。完整清单见 `docs/oss-update-files.txt`。

1. 在宝塔备份网站文件和数据库。
2. 将增量包上传到实际网站根目录。之前使用的路径是 `/www/wwwroot/FutureWorld/`，请以宝塔该站点的实际根目录为准。
3. 在该根目录解压，覆盖同名文件。解压后应直接看到 `core/api/oss.php`，不能多套一层项目文件夹。
4. 在网站“系统工具 -> 更新缓存”中刷新模板和设置缓存；然后刷新浏览器。配置 OSS 前执行，避免清除正在上传的会话。
5. PHP 启用 `curl`、`openssl`、`SimpleXML`、`mbstring`；网站原有的 MySQL、图片扩展也要保留。已带官方 OSS PHP SDK，不需要在服务器安装 Composer。

现有安装不需要执行 SQL 或重新安装网站。`install/data/install_data.sql` 中的修改只供以后全新安装使用，不包含在增量包中。

增量包不包含本地数据库配置、上传文件、`data/template/` 编译缓存、日志及测试代码。请勿通过覆盖整个本地项目来替代本次增量部署。

## 5. 在网站后台填写配置

登录 FilePress 网站的管理员账号，进入“存储位置”，点击底部 `+`，选择“阿里云 OSS”。这不是宝塔的软件管理页面。

网站后台路径为：

```text
index.php?mod=pichome&op=storagesetting
```

| 字段 | 填写内容 |
| --- | --- |
| 存储位置 | 自己识别用的名称，例如 `视频存储 OSS` |
| Bucket | 第 1 步创建的名称，不含 URL 或斜线 |
| 存储桶地域 | 实际地域代码，例如 `cn-hongkong` |
| AccessKey ID / Secret | 第 2 步专用 RAM 用户的凭据 |
| 服务器使用同地域 OSS 内网 | 仅在 ECS 与 Bucket 同地域、服务器可访问内网 Endpoint 时打开 |
| OSS 自定义 HTTPS 域名 | 初次留空；以后绑定 Bucket 的独立域名并配好 HTTPS 后再填 |

请通过 HTTPS 网站后台填写凭据。宝塔面板自身启用 HTTPS，并不代表网站后台也启用了 HTTPS。

点击“测试连接并保存”。测试会临时写入、读取并删除一个小文件；失败时不会保存配置。编辑时 ID 和 Secret 留空表示保留原值；更换 ID 时必须同时输入对应的新 Secret。

保存后，在列表中将 OSS “设为默认”。此时才切换后续新文件上传位置。更换 Bucket 或地域请新增存储配置，避免影响已上传文件的地址。

## 6. 验证实际使用

1. 刷新原生库页面，先上传一张图片，再上传一个短 MP4。
2. 打开浏览器开发者工具的 Network：文件分片应为直接发往 OSS 公网域名的 `PUT` 请求，网站接口只发送会话、签名和完成请求。
3. 在 Bucket 中确认出现 `dzz/` 下的新文件；网站素材库中能看到对应记录。
4. 测试视频封面和播放。需要在“本地存储”的编辑配置中继续启用 FFmpeg/媒体处理；OSS 一行显示的是这些本地处理能力的状态。
5. 点击单个视频下载，网站应返回 `302`，后续视频数据由 OSS 域名返回。
6. 检查旧的本地文件仍能访问，测试分享页面下载和无下载权限时的拦截。
7. 如需测试删除，请只用测试素材，通过网站回收站彻底删除，再检查 OSS 对应对象。

服务器处理视频时仍需临时下载原文件到本地缓存，保留足够磁盘空间。上传、下载直传不代表转码可以不占服务器 CPU、磁盘和时间。

## 7. 中断上传与费用

为 Bucket 设置“清理未完成分片”的生命周期规则，例如保留 3 天后清理。只添加针对未完成分片的规则，不要误设为删除所有正常文件；修改前保留已有生命周期配置。

设置默认存储不会迁移旧文件。回切本地默认存储后，已经存到 OSS 的素材仍需要原 OSS 配置，不能删除 Bucket、凭据或存储位置。

浏览器直接从 OSS 下载视频会产生 OSS 公网下行流量或相应套餐用量，另有存储、请求等计费项；ECS 的 5 Mbps 固定带宽套餐不覆盖这些 OSS 费用。同地域内网适用于服务器与 OSS 之间的数据读取，不能替代用户下载的公网流量。具体单价按 Bucket 地域及阿里云当前账单规则确认。

## 常见问题

| 现象 | 优先检查 |
| --- | --- |
| 后台没有 OSS 选项 | 模板文件是否完整上传、是否刷新网站缓存 |
| `AccessDenied` / `403` | RAM 策略、Bucket Policy、地域与密钥是否匹配 |
| `SignatureDoesNotMatch` | Secret、地域、服务器时钟以及代理是否改变 URL 或请求头 |
| 连接测试超时 | 先关内网选项确认公网可用，再核对同地域与服务器 DNS/网络 |
| 连接成功但网页上传失败 | Bucket 的 CORS 来源、PUT 方法和 Headers |
| 提示会话过期 | 重新选择文件上传；不要在上传中刷新页面或清理网站缓存 |
| 有视频但没有封面 | 本地媒体处理开关、FFmpeg/ffprobe、PHP 执行权限、缓存磁盘及后台缩略图任务 |
| 下载仍只有服务器带宽的速度 | 下载的是否旧本地文件、是否批量打包；Network 是否跳到了 OSS |
| 下载链接过期 | 重新进入页面或刷新以取得新签名；不要把签名 URL 当永久地址 |

## 本地验证

```powershell
node tests/oss-integration.test.cjs D:\phpstudy_pro\Extensions\php\php7.3.4nts\php.exe
node tests/oss-upload.test.cjs
node tests/oss-settings.test.cjs
```

已用本地模拟 OSS HTTP 服务和官方 SDK 验证分片上传、分页核对分片、权限与大小检查、登记失败重试、完成响应丢失恢复、下载链接及取消/删除。前端测试覆盖进度、分片重试、登记重试、队列状态，以及 OSS 配置的新增、编辑、保留密钥、错误反馈和现有 Vue 模板编译。PHP 语法检查使用本机 PHP 7.3.4。

模拟服务不验证阿里云真实签名、RAM 权限、CORS、计费，也不替代服务器上的 FFmpeg 与完整网页验证。上线前仍需按第 6 节测试。

## 官方参考

- [OSS PHP SDK 源码](https://github.com/aliyun/aliyun-oss-php-sdk/tree/v2.7.3)
- [OSS 跨域设置](https://help.aliyun.com/zh/oss/user-guide/configure-cross-origin-resource-sharing/)
- [ListParts 权限说明](https://help.aliyun.com/zh/oss/developer-reference/listparts)
- [OSS 文档与计费入口](https://help.aliyun.com/zh/oss/)
