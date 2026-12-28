<?php
// 1. 解决跨域问题
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=utf-8"); // 改为返回 JSON 格式

// 2. 数据库连接配置
$dbHost = 'localhost';
$dbUser = 'root';       // 数据库用户名
$dbPwd = 'root';        // 数据库密码
$dbName = 'login';      // 数据库名

// 3. 连接数据库
$conn = mysqli_connect($dbHost, $dbUser, $dbPwd, $dbName, 3380);
if (!$conn) {
    echo json_encode(['status' => 'fail', 'msg' => '数据库连接失败: ' . mysqli_connect_error()]);
    exit;
}
mysqli_set_charset($conn, 'utf8');

// 4. 接收前端传来的个人信息
$user = $_POST['user'] ?? '';
$school = $_POST['school'] ?? '';
$age = $_POST['age'] ?? '';
$intro = $_POST['intro'] ?? '';

// 【数据隔离核心】校验用户是否登录，防止未授权访问
if (empty($user)) {
    echo json_encode(['status' => 'fail', 'msg' => '用户信息缺失，请重新登录']);
    exit;
}

// 校验用户是否登录
if (empty($user)) {
    echo json_encode(['status' => 'fail', 'msg' => '用户信息缺失，请重新登录']);
    exit;
}

// 5. 配置上传目录
$uploadDir = 'uploads/';
// 若uploads目录不存在则创建
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$avatar_path = ''; // 图片路径，默认为空

// 6. 处理上传的图片（如果有选择图片）
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    
    // 生成唯一文件名：时间戳+随机数+扩展名
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
   // 【优化】文件名中加入用户名，方便后台排查是哪个用户上传的图片
    $newFileName = $user . '_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
    $targetFile = $uploadDir . $newFileName;

    // 校验：是否为图片
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        echo json_encode(['status' => 'fail', 'msg' => '不是有效的图片文件']);
        exit;
    }

    // 校验：允许的图片格式
    $allowTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($fileExt, $allowTypes)) {
        echo json_encode(['status' => 'fail', 'msg' => '仅支持JPG、JPEG、PNG、GIF格式']);
        exit;
    }

    // 校验：文件大小不超过5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['status' => 'fail', 'msg' => '图片大小不能超过5MB']);
        exit;
    }

    // 7. 上传图片到服务器
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        // 生成可访问的图片路径
        $avatar_path = 'http://localhost:8000/' . $targetFile;
    } else {
        echo json_encode(['status' => 'fail', 'msg' => '图片上传失败']);
        exit;
    }
}

// 8. 将个人信息和图片路径存入 user_profile 表
// 【数据隔离核心】这里的 user 字段在数据库中必须设置为 UNIQUE（唯一索引）
$sql = "INSERT INTO user_profile (user, school, age, intro, avatar_path) 
        VALUES ('$user', '$school', '$age', '$intro', '$avatar_path')
        ON DUPLICATE KEY UPDATE 
        school='$school', age='$age', intro='$intro'";

// 如果这次上传了新图片，才更新图片路径
if (!empty($avatar_path)) {
    $sql .= ", avatar_path='$avatar_path'";
}

if (mysqli_query($conn, $sql)) {
    // 保存成功，返回 JSON
    echo json_encode([
        'status' => 'success',
        'msg' => '保存成功',
        'avatar_path' => $avatar_path
    ]);
} else {
    echo json_encode(['status' => 'fail', 'msg' => '数据库存储失败: ' . mysqli_error($conn)]);
}

// 9. 关闭数据库连接
mysqli_close($conn);
?>