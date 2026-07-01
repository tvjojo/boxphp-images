# BoxPHP Images

BoxPHP Images - 图像处理与上传包

## 快速开始

### 安装

```bash
cd /path/to/your/project
composer require boxphp/boxphp-images
```

### 使用

```php
<?php
require 'vendor/autoload.php';

// 创建 BoxPHP 框架实例
$images = new \BoxPHP\Images\Images();

// 上传图像
$files = $_FILES['image'] ?? [];
$result = $images->controller->upload($files);

if ($result['success']) {
    echo '上传成功！';
    echo '文件ID: ' . $result['data']['stored_name'];
} else {
    echo '上传失败: ' . $result['message'];
}

// 获取图像信息
$info = $images->controller->getInfo('filename.jpg');

// 删除图像
$deleteResult = $images->controller->delete('filename.jpg');
```

## API 参考

### ImageService

#### upload(filePath, fileName, options)
上传并处理图像文件

- **参数**:
  - `filePath` (string): 临时文件路径
  - `fileName` (string, 可选): 自定义文件名
  - `options` (array, 可选): 处理选项，如宽度和高度
- **返回**: 包含图像信息的数组

#### delete(storedName)
删除已上传的图像

- **参数**: `storedName` (string): 存储的文件名
- **返回**: 是否成功的布尔值

#### getInfo(storedName)
获取图像信息

- **参数**: `storedName` (string): 存储的文件名
- **返回**: 图像信息数组或 null

### ImageController

#### upload(files, options)
处理文件上传请求

- **参数**:
  - `files` (array): $_FILES 数组
  - `options` (array, 可选): 处理选项
- **返回**: 包含操作结果的数组

#### delete(storedName)
删除图像

- **参数**: `storedName` (string): 存储的文件名
- **返回**: 包含操作结果的数组

#### getInfo(storedName)
获取图像信息

- **参数**: `storedName` (string): 存储的文件名
- **返回**: 包含操作结果的数组

## 配置

### 基本配置

```php
<?php
// 配置项 $config['images'] = [
    'directory' => '/path/to/upload/dir', // 上传目录
    'allowed_extensions' => ['jpg', 'png', 'gif', 'webp'], // 允许的文件扩展名
    'max_file_size' => 10 * 1024 * 1024, // 最大文件大小（字节）
];
```

## 许可

此项目采用 Apache 2.0 许可。

## 版权所有

Copyright 2026 BoxPHP By tvjojo, asterhuang, 黄波涛; 5viv.com
