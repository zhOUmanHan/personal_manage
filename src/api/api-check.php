<?php
// 跨域请求设置
header("Access-Control-Allow-Origin:*"); // 指定所有域名访问
header("Access-Control-Allow-Credentials:true"); // 跨域资源共享
header("Access-Control-Allow-Headers:Origin,x-Requested-With,Content-Type,Accept,platform,token"); // 响应头设置
header("Access-Control-Allow-Methods:GET,POST,PUT,DELETE,OPTIONS,PATCH"); // 响应类型

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit();
}

// 配置数据库信息
$hostname = "localhost";  // mysql服务器地址
$username = "root";       // 数据库用户名
$password = "root";       // 数据库用户密码
$database = "login";       // 要操作的数据库

// 创建数据库连接
$conn = mysqli_connect($hostname, $username, $password, $database,3380);
if (!$conn) {
    echo "数据库连接失败！";
}

// 设置编码为utf8
mysqli_set_charset($conn, 'utf8'); 

// 接收前端传来的账号和密码
	// $user="abc";
	// $passwd="123";
	$user=$_POST['user'];
	$passwd=$_POST['passwd'];

// 写SQL语句
$sql = "select * from admin where user='".$user."' and passwd='".$passwd."'";

// 执行sql语句
$result = mysqli_query($conn, $sql);

// 统计结果集记录数
$rows = mysqli_num_rows($result);

// 判断
if ($rows > 0) {
    echo "success";
} else {
    echo "fail";
}

// 关闭数据库连接
mysqli_close($conn);
?>