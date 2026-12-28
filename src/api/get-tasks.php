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
        echo json_encode(['status' => 'fail', 'msg' => '数据库连接失败: ' . mysqli_connect_error()]);
        exit;
    }
    
    // 设置编码为utf8
    mysqli_set_charset($conn, "utf8");
    
    // 【核心修改1】增强版参数接收：同时兼容 Form Data 和 JSON 格式
    $user = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // 优先尝试从 $_POST 获取（Form Data 格式）
        if (isset($_POST['user']) && !empty($_POST['user'])) {
            $user = $_POST['user'];
        } else {
            // 如果 $_POST 为空，尝试读取原始输入流并解析 JSON（Request Payload 格式）
            $jsonData = file_get_contents('php://input');
            if (!empty($jsonData)) {
                $data = json_decode($jsonData, true);
                $user = $data['user'] ?? '';
            }
        }
    } elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // 兼容 GET 请求传参
        $user = $_GET['user'] ?? '';
    }
    
    // 如果用户名为空，直接返回空数组
    if(empty($user)) {
        echo json_encode([]);
        exit;
    }

    // 【安全优化】使用 mysqli_real_escape_string 防止简单的 SQL 注入
    $safe_user = mysqli_real_escape_string($conn, $user);

    // SQL 语句加上 where user 条件
    $sql = "select * from tasks where user = '$safe_user' order by id asc";
    
    // 执行SQL语句
    $result = mysqli_query($conn, $sql);
    
    // 【核心修改2】增加 SQL 执行失败的错误捕获
    if (!$result) {
        echo json_encode(['status' => 'fail', 'msg' => 'SQL执行失败: ' . mysqli_error($conn)]);
        exit;
    }
    
    // 从结果集 $result 中取出数据，并存入数组
    $arr = [];
    while($row = mysqli_fetch_array($result)){
        $arr[] = $row;
    }
    
    // 把数组转换为JSON数据格式并输出
    echo json_encode($arr);
    
    // 关闭数据库连接
    mysqli_close($conn);
?>