<template>
  <!-- 页面根容器：统一控制页面布局、背景样式 -->
  <div class="task-app">
    <!-- 顶部导航栏：系统名称 + 导航链接 -->
    <div class="navbar">
      <h1>个人任务管理系统</h1>
      <div class="nav-links">
        <span class="active">任务管理</span>
         <!-- 个人中心标签：点击触发goToPersonalCenter方法，实现跳转 -->
        <span @click="goToPersonalCenter">个人中心</span>
      </div>
    </div>

    <!-- 任务列表表格 -->
    <table class="task-table">
      <thead>
        <tr>
          <th>序号</th>
          <th>任务名称</th>
          <th>任务描述</th>
          <th>类型</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody>
        <!-- 循环渲染任务列表：v-for遍历taskList，key绑定唯一标识task.id -->
        <tr v-for="(task, index) in taskList" :key="task.id">
          <td>{{ index + 1 }}</td><!-- 序号：索引+1（从1开始） -->
          <td>{{ task.name }}</td><!-- 任务名称：绑定任务对象的name属性 -->
          <td>{{ task.desc }}</td><!-- 任务描述：绑定任务对象的desc属性 -->
          <td>{{ task.type }}</td><!-- 任务类型：绑定任务对象的type属性 -->
          <td>
            <!-- 修改按钮：点击传递当前任务对象给editTask方法 -->
            <button @click="editTask(task)" class="edit-btn">修改</button>
             <!-- 删除按钮：点击传递当前任务ID给deleteTask方法 -->
            <button @click="deleteTask(task.id)" class="del-btn">删除</button>
          </td>
        </tr>
        <!-- 空列表提示：当taskList长度为0时显示，colspan="5"跨5列居中 -->
        <tr v-if="taskList.length === 0">
          <td colspan="5">暂无任务</td>
        </tr>
      </tbody>
    </table>

    <!-- 添加任务表单：双向绑定新增任务数据 -->
    <div class="add-form">
      <!-- 任务名称输入框：双向绑定newTask.name -->
      <input v-model="newTask.name" placeholder="任务名称" />
      <!-- 任务描述输入框：双向绑定newTask.desc -->
      <input v-model="newTask.desc" placeholder="任务描述" />
	   <!-- 任务类型输入框：双向绑定newTask.type -->
      <input v-model="newTask.type" placeholder="任务类型" />
      <!-- 添加按钮：点击触发addTask方法 -->
      <button @click="addTask" class="add-btn">添加</button>
    </div>
  </div>
</template>

<script setup>
  // 引入Vue3组合式API：ref创建响应式数据，onMounted页面挂载钩子
import { ref, onMounted } from 'vue';
// 引入Axios：用于发起HTTP请求与后端交互
import axios from 'axios';
// 引入Vue Router：用于页面跳转
import { useRouter } from 'vue-router'; 

// 初始化路由实例：获取路由操作对象
const router = useRouter();
// 跳转个人中心的方法
const goToPersonalCenter = () => {
  router.push('/personal-center'); 
};

// 【核心修改1】统一在这里获取当前登录的用户名
const currentUser = sessionStorage.getItem('user') || '';

// 任务列表响应式数据
const taskList = ref([]);

// 新增任务的表单数据响应式对象
const newTask = ref({
  name: '', 
  desc: '', 
  type: '' 
});

// 页面挂载钩子
onMounted(() => {
  getTasks();
});

// 获取任务列表的异步函数
const getTasks = async () => {
  if (!currentUser) {
    console.warn('未获取到当前用户，无法查询任务');
    return;
  }
  try {
    // 【核心修改2】改用 URLSearchParams 发送 Form Data，完美适配 PHP 的 $_POST
    const params = new URLSearchParams();
    params.append('user', currentUser);

    const res = await axios.post('http://localhost:8000/get-tasks.php', params, {
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      }
    });
    
    console.log('API响应数据:', res.data);
    taskList.value = res.data;
  } catch (err) {
    console.error('获取任务失败:', err);
    alert('获取任务失败，请检查后端服务是否启动');
  }
};

// 添加任务的异步函数
const addTask = async () => {
  if (!newTask.value.name || !newTask.value.type) {
    alert('请填写任务名称和类型');
    return;
  }
  if (!currentUser) {
    alert('用户未登录，无法添加任务');
    return;
  }
  try {
    // 创建URLSearchParams对象
    const params = new URLSearchParams();
    params.append('name', newTask.value.name);
    params.append('desc', newTask.value.desc);
    params.append('type', newTask.value.type);
    params.append('user', currentUser); 
     
    // 发起POST请求
    const res = await axios.post(
      'http://localhost:8000/add-tasks.php',
      params, 
      {
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        }
      }
    );
    
    // 【核心修改3】根据后端真实的返回结果来判断是否成功
    if (res.data.includes('success')) {
      alert('添加成功');
      newTask.value = { name: '', desc: '', type: '' };
      getTasks();
    } else {
      alert('添加失败: ' + res.data); // 把后端的报错弹出来
    }
  } catch (err) {
    console.error('添加异常:', err);
    alert('添加失败: ' + err.message);
  }
};

// 删除任务的异步函数
const deleteTask = async (id) => {
  if (confirm('确定删除吗？')) {
    try {
      const res = await axios.get(`http://localhost:8000/delete-tasks.php?id=${id}&user=${currentUser}`);
      if (res.data.includes('success')) {
        alert('删除成功');
        getTasks(); 
      } else {
        alert('删除失败: ' + res.data);
      }
    } catch (err) {
      console.error('删除异常:', err);
      alert('删除失败');
    }
  }
};

// 修改任务的异步函数
const editTask = async (task) => {
  const newName = prompt('请输入新的任务名称:', task.name);
  if (newName === null) return; 

  const newDesc = prompt('请输入新的任务描述:', task.desc);
  if (newDesc === null) return; 

  const newType = prompt('请输入新的任务类型(工作/生活/学习):', task.type);
  if (newType === null) return; 
  
  if (!newName || !newType) {
    alert('任务名称和类型不能为空');
    return;
  }
  
  try {
    const params = new URLSearchParams();
    params.append('id', task.id); 
    params.append('name', newName);
    params.append('desc', newDesc);
    params.append('type', newType);
    params.append('user', currentUser); 
    
    const res = await axios.post(
      'http://localhost:8000/update-tasks.php',
      params,
      {
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        }
      }
    );
    
    // 【核心修改4】根据后端真实返回判断
    if (res.data.includes('success')) {
      alert('修改成功'); 
      getTasks(); 
    } else {
      alert('修改失败: ' + res.data);
    }
  } catch (err) {
    console.error('修改失败:', err);
    alert('修改失败: ' + err.message);
  }
};
</script>

<style scoped>
/* 页面容器样式 */
.task-app {
  width: 90%;
  margin: 20px auto;
  min-height: 100vh;
  font-family: "微软雅黑";
  background-image: url(/src/assets/images/任务管理.jpg);
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
}

/* 导航栏样式 */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #2196F3;
  color: white;
  padding: 10px 20px;
  margin-bottom: 20px;
}
.nav-links span {
  margin: 0 15px;
  cursor: pointer;
}
.nav-links .active {
  font-weight: bold;
  border-bottom: 2px solid white;
}

/* 表格样式 */
.task-table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
  margin-bottom: 20px;
}
.task-table th, .task-table td {
  border: 1px solid #ddd;
  padding: 10px;
}
.task-table th {
  background: #f5f5f5;
}

/* 表单样式 */
.add-form {
  display: flex;
  gap: 10px;
}
.add-form input, .add-form select {
  padding: 8px;
  flex: 1;
}

/* 按钮样式 */
.add-btn {
  background: #4CAF50;
  color: white;
  border: none;
  padding: 8px 20px;
  cursor: pointer;
}
.edit-btn {
  background: #FF9800;
  color: white;
  border: none;
  padding: 5px 10px;
  margin-right: 5px;
  cursor: pointer;
}
.del-btn {
  background: #F44336;
  color: white;
  border: none;
  padding: 5px 10px;
  cursor: pointer;
}
</style>