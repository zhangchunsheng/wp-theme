# 烙馍主题（Luomor）

一个用于展示、发布和下载 WordPress 主题与插件的中文 WordPress 主题。功能结构参考主题展示/数字下载网站，页面设计、代码与文案独立实现。目前内置 **Wayu（蛙鱼）**、**Hanwang（汉王）**、**NavHub** 主题，以及 **Huoshao（火烧）**、**Hancode（彭城汉码）** 插件内容。

- 主题版本：1.3.0
- WordPress：6.0+
- PHP：7.4+
- 前端依赖：无第三方 CSS、字体或 JavaScript 库
- 数字交易：可选集成 Easy Digital Downloads（EDD）

## 功能

### 主题展示

- 非对称首页首屏、Wayu 预览、主题特写与手风琴功能介绍
- 主题目录、分类筛选、发布日期/名称排序、分页
- 主题卡片：截图、分类、摘要、版本、免费/价格状态
- 主题详情：演示、下载、项目源码、运行环境、许可证、功能清单、常见问题、更新记录
- 图片放大预览、结构化 SoftwareApplication 数据
- 新增主题后自动进入首页、目录、搜索和导航配置流程
- 独立插件目录、分类、详情、后台发布字段、搜索与首页插件推荐

### 内容与账户

- 独立文档内容类型、文档分类、文档搜索、文档侧栏
- 标准文章、页面、归档、搜索、404、评论和小工具模板
- 登录弹窗、注册/找回密码入口、账户页面和退出登录
- 账户页支持 EDD 购买记录和资料编辑；未安装 EDD 时链接到 WordPress 个人资料

### 外观与交互

- 原创“麦白纸面＋烙金圆印”视觉，中文宋体标题
- 响应式桌面/移动导航，独立子菜单展开按钮
- 浅色、暗黑及跟随系统模式，访客选择保存在本机
- 搜索对话框、手风琴、图片灯箱、返回顶部、代码复制
- 键盘焦点、跳转正文链接、原生对话框焦点管理和减少动态效果适配

### 可选交易功能

安装并启用 **Easy Digital Downloads** 后，主题会显示购物车与结算入口。在主题的“EDD 下载商品 ID”字段中关联商品，即可使用 EDD 的加入购物车、价格选项、结算、订单和下载流程。

**主题本身不处理支付，也不伪造订单。** 支付宝、微信支付或其他收款方式需要由站点管理员在 EDD 及相应支付网关中配置。

## 安装

1. 将整个目录打包为 ZIP，确保压缩包内有一层主题目录，且该目录直接包含 `style.css`。
2. 在 WordPress 后台进入“外观 → 主题 → 添加 → 上传主题”。
3. 上传 ZIP，安装并启用“烙馍主题 (Luomor)”。
4. 进入“设置 → 固定链接”，点击一次“保存更改”以刷新主题和文档的 URL 规则。

首次启用时会自动创建：

- `Wayu（蛙鱼）`、`Hanwang（汉王）`与`NavHub`主题，包含版本、演示、GitHub、Releases、功能和环境信息
- `Huoshao（火烧）`与`Hancode（彭城汉码）`插件及各自分类
- `Wayu 安装与使用指南`文档
- `我的账户`页面
- 首页、主题、插件、Wayu 和文档中心组成的主导航（仅在尚未分配主导航时创建）

初始内容写入由 `lm_content_seeded` 选项防止重复执行。不会覆盖已有同 slug 内容。演示与下载链接均指向用户提供的项目。主题升级后，后台版本迁移仅补充缺失的内容、预览图和插件导航，不替换已有分类或自定义字段。

## GitHub Actions 自动发布

推送任意 Git 标签都会触发 `.github/workflows/release.yml`，自动完成：

1. 从该标签对应的已提交源码生成 ZIP，压缩包内顶层目录为 `luomor/`。
2. 校验 ZIP 完整性及主题名称。
3. 以标签名作为 Release 版本号和标题，自动生成发行说明并上传 ZIP。
4. 工作流重复运行时，覆盖同一 Release 中的同名 ZIP 附件。

发布示例：

```bash
# 发布前先更新 style.css 中的 Version，并提交、推送源码。
git tag v1.0.0
git push origin v1.0.0
```

上述示例会创建版本 `v1.0.0`，并上传 `luomor-1.0.0.zip`。不带 `v` 前缀的标签也可以，例如标签 `1.0.0` 同样生成 `luomor-1.0.0.zip`。

工作流使用 GitHub 内置的 `GITHUB_TOKEN`，无需单独配置 Release 密钥；仓库工作流权限需允许 `contents: write`。

## 后台使用

### 发布新主题

进入“主题 → 添加主题”，填写标题、摘要、正文和特色图片，并在“主题发布信息”中设置：

- 版本、价格、WordPress/PHP 要求、许可证
- 演示、下载、项目源码和外部文档地址
- 功能特性：每行一条，格式为 `标题|说明|图标`
- 更新记录：每行一条，格式为 `版本|日期|说明`
- EDD 商品 ID（仅付费下载需要）

免费主题或插件的价格填 `0`，下载地址通常指向项目的 Releases 页面。

### 发布新插件

进入“插件 → 添加插件”，使用与主题相同的发布信息字段。插件目录为 `/plugins/`，分类使用独立的“插件分类”，不会混入主题分类。

功能图标可使用：`layout`、`moon`、`zap`、`users`、`heart`、`code`、`palette`、`smartphone`、`shield`、`book`。

### 外观设置

进入“外观 → 自定义 → 烙馍主题设置”：

- 修改首屏标题与介绍、页脚介绍和品牌强调色
- 开关主题特写、WordPress 介绍和服务模块
- 服务模块默认关闭，只有填写服务标题后才显示，不预置虚构服务
- 设置邮箱、QQ、微信二维码、服务时间和 GitHub 地址
- 选择账户、用户协议和退款政策页面
- 设置真实备案信息；未设置时不输出备案链接

隐私政策使用 WordPress 自带的隐私政策页面设置。友情链接使用 WordPress 链接管理数据。

## 页面地址

默认固定链接下：

- 主题目录：`/themes/`
- Wayu 详情：`/themes/wayu/`
- Hanwang 详情：`/themes/hanwang/`
- NavHub 详情：`/themes/navhub/`
- 插件目录：`/plugins/`
- Huoshao 详情：`/plugins/huoshao/`
- Hancode 详情：`/plugins/hancode/`
- 文档中心：`/docs/`
- 账户中心：`/account/`

如果使用不同站点语言或修改了 rewrite 规则，请以后台实际链接为准。

## 开发

```text
├── assets/css/main.css       # 全部前台样式与响应式规则
├── assets/js/main.js         # 无依赖前端交互
├── assets/images/            # 品牌图、占位图与 Wayu 预览
├── inc/content-types.php     # 主题/文档类型与后台字段
├── inc/customizer.php        # 外观设置
├── inc/edd.php               # EDD 可选集成
├── inc/seed.php              # 幂等初始内容
├── inc/setup.php             # 主题支持、菜单、小工具与查询
├── inc/template-tags.php     # 模板数据与辅助函数
├── front-page.php            # 首页
├── archive-lm_theme.php      # 主题目录
├── single-lm_theme.php       # 主题详情
├── archive-lm_doc.php        # 文档中心
└── single-lm_doc.php         # 单篇文档
```

无需 Node.js 构建。修改 CSS/JS 后直接刷新即可；开发时请禁用页面缓存。

## 验证

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
node --check assets/js/main.js
php tests/static-smoke.php
```

建议同时在 WordPress 中检查：主题激活、桌面/手机导航、搜索、明暗模式、主题详情、文档、登录与 EDD 结算。支付测试应使用网关沙箱，不要直接发起真实付款。

## 资源与许可

- 烙馍主题代码和原创视觉：GPL-2.0-or-later。
- Wayu 预览图来自 [zhangchunsheng/wordpress-theme-wayu](https://github.com/zhangchunsheng/wordpress-theme-wayu)，原项目采用 GPL-3.0；本主题仅对截图进行了展示比例裁切。
- 未使用参考站的图片、主题源码、商标或营销文案。

详见 `LICENSE` 与 `assets/images/README.md`。
