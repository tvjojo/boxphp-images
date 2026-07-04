# BoxPHP Images - 图像处理库

## 应用功能

图像处理与上传 PHP 库（非独立应用，作为 Composer 包集成到其他应用中）。

- **图像上传**：文件上传、格式验证、存储管理
- **图像处理**：缩放、裁剪、水印、格式转换
- **图像删除**：从存储中移除图像文件
- **信息查询**：获取图像元数据、地址、尺寸

## API 接口

作为 **类库** 使用，通过 `BoxPHP\Images\Images` 入口调用：

| 方法 | 说明 |
|------|------|
| `$images->controller->upload($files, $options)` | 上传图像，返回成功/失败及存储信息 |
| `$images->controller->delete($storedName)` | 删除已存储的图像 |
| `$images->controller->getInfo($storedName)` | 获取图像信息（尺寸、类型、路径） |

### 参数说明

**upload() 选项**：

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| width | int | 原图 | 缩放宽度 |
| height | int | 原图 | 缩放高度 |
| quality | int | 90 | JPEG 压缩质量 |
| watermark | bool | false | 是否添加水印 |
| allowed_types | array | ['jpg','png','gif','webp'] | 允许的格式 |

### 返回格式

```json
{
    "success": true,
    "data": {
        "stored_name": "abc123.jpg",
        "original_name": "photo.jpg",
        "size": 204800,
        "width": 800,
        "height": 600,
        "mime": "image/jpeg",
        "url": "/uploads/abc123.jpg"
    },
    "message": "上传成功"
}
```

## 配置要点

创建实例时传递配置数组：

| 配置项 | 默认值 | 说明 |
|--------|--------|------|
| `upload_dir` | `./uploads` | 存储目录 |
| `max_size` | 10MB | 最大文件大小 |
| `allowed_extensions` | jpg,png,gif,webp | 允许的扩展名 |
| `watermark_image` | null | 水印图片路径 |
| `watermark_position` | bottom-right | 水印位置 |

## 基本性能参数

| 操作 | 延迟 | 说明 |
|------|------|------|
| 上传 + 缩放 800px | 20-100ms | 取决于图片原始大小 |
| 上传（原图） | 5-50ms | 仅存储 |
| 删除 | < 5ms | 文件系统操作 |
| 水印添加 | +10-30ms | 额外处理时间 |

## 协作机制

- **不是独立应用**：作为 Composer 库被 `boxphp-writer` 等应用调用
- **存储层**：默认文件系统存储，可通过扩展切换到 OSS/S3
- **安全**：验证文件类型、大小；防止路径穿越攻击
- **依赖**：PHP >=8.1，`ext-gd` 或 `ext-imagick`（推荐 Imagick 以获得更好质量）
- **网关**：文件上传请求经 `boxphp-gateway:Rust(:8888)` → Writer → Images 库处理

## 使用示例

```php
use BoxPHP\Images\Images;

$images = new Images(['upload_dir' => '/data/uploads']);

$result = $images->controller->upload($_FILES['image'], [
    'width' => 800,
    'watermark' => true
]);

if ($result['success']) {
    echo 'URL: ' . $result['data']['url'];
}
```

> 完整 HTML 文档见 `docs/index.html`
