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
    
    // 接收前端 GET 请求传来的数据（增加默认值防止未定义索引报错）
    $id = $_GET['id'] ?? '';
    $user = $_GET['user'] ?? '';
    
    // 安全校验：如果没有获取到用户信息或ID，直接返回失败
    if(empty($user)) {
        echo "fail: 用户未登录";
        exit;
    }
    if(empty($id)) {
        echo "fail: 缺少任务ID";
        exit;
    }

    // 【安全优化】使用 mysqli_real_escape_string 防止 SQL 注入
    $safe_user = mysqli_real_escape_string($conn, $user);
    $safe_id = mysqli_real_escape_string($conn, $id);

    // SQL语句加上 and user 条件，确保只能删除属于当前登录用户的任务
    $sql = "DELETE FROM tasks WHERE id='$safe_id' AND user='$safe_user'";
    
    // 执行SQL语句
    if(mysqli_query($conn, $sql)){
        // 检查是否有实际被删除的行
        if (mysqli_affected_rows($conn) > 0) {
            echo "success";
        } else {
            // 如果没有行被删除，可能是 ID 不存在，或者该任务不属于当前用户
            echo "fail: 任务不存在或无权删除";
        }
    } else {
        // 如果失败，把具体的 SQL 错误信息返回给前端
        echo "fail: " . mysqli_error($conn); 
    }
    
    // 关闭数据库连接
    mysqli_close($conn);
?>