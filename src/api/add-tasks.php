<?php
    // 跨域请求设置
    header("Access-Control-Allow-Origin:*"); // 指定所有域名访问
    header("Access-Control-Allow-Credentials:true"); // 跨域资源共享
    header("Access-Control-Allow-Headers:Origin,x-Requested-With,Content-Type,Accept,platform,token"); // 响应头设置
    header("Access-Control-Allow-Methods:GET,POST,PUT,DELETE,OPTIONS,PATCH"); // 响应类型
    
    // 处理 OPTIONS 预检请求
    if($_SERVER['REQUEST_METHOD'] == 'OPTIONS'){
        exit();
    }

    // 配置数据库信息
    $hostname = "localhost";      // mysql服务器地址
    $username = "root";           // 数据库用户名
    $password = "root";           // 数据库用户密码
    $database = "login";          // 要操作的数据库
    $port = 3380;                 // 端口号

    // 创建数据库连接
    $conn = mysqli_connect($hostname, $username, $password, $database, $port);
    if(!$conn){
        echo "fail: 数据库连接失败! " . mysqli_connect_error();
        exit;
    }
    
    // 设置编码为utf8
    mysqli_set_charset($conn, "utf8");
    
    // 接收前端传来的数据（增加默认值防止未定义索引报错）
    $name = $_POST['name'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $type = $_POST['type'] ?? '';
    
    // 接收前端传来的当前登录用户名
    $user = $_POST['user'] ?? '';
    
    // 安全校验：如果没有获取到用户信息，直接返回失败
    if(empty($user)) {
        echo "fail: 用户未登录";
        exit;
    }
    
    // 【安全优化】使用 mysqli_real_escape_string 防止 SQL 注入
    $safe_user = mysqli_real_escape_string($conn, $user);
    $safe_name = mysqli_real_escape_string($conn, $name);
    $safe_desc = mysqli_real_escape_string($conn, $desc);
    $safe_type = mysqli_real_escape_string($conn, $type);

    // 【核心修改】SQL语句中，desc 是 MySQL 保留关键字，必须用反引号 ` 括起来！
    $sql = "INSERT INTO tasks (`user`, `name`, `desc`, `type`) VALUES ('$safe_user', '$safe_name', '$safe_desc', '$safe_type')";
    
    // 执行SQL语句
    if(mysqli_query($conn, $sql)){
        // 获取刚刚插入数据的自增 ID（可选，方便调试）
        $last_id = mysqli_insert_id($conn);
        echo "success";
    } else {
        // 如果失败，把具体的 SQL 错误信息返回给前端
        echo "fail: " . mysqli_error($conn); 
    }
    
    // 关闭数据库连接
    mysqli_close($conn);
?>