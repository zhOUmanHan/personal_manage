<template>
  <!-- 登录页容器：负责页面整体布局 -->
  <div class="login-container">
    <!-- 登录主卡片：左右分栏 -->
    <div class="login-card">
      <!-- 左侧：系统名称+简约装饰 -->
      <div class="left-area">
        
         <!-- 装饰图容器 -->
        <div class="decor">
          <img src="/src/assets/images/login/1.png" class="decor-img" alt="登录装饰图">
        </div>
      </div>

      <!-- 右侧：登录表单 -->
      <div class="right-area">
        <h1>个人任务管理系统</h1>
        <div class="input-box">
          <!-- 账号输入框：v-model绑定user变量（响应式） -->
          <input v-model="user" type="text" placeholder="请输入您的账号" />
        </div>
        <div class="input-box">
          <!-- 密码输入框：v-model绑定passwd变量（响应式） -->
          <input v-model="passwd" type="password" placeholder="请输入您的密码" />
        </div>
        <!-- 登录按钮：点击触发check方法 -->
        <button @click="check" class="login-btn">登录</button>
        <button @click="goToRegister" class="login-btn">注册</button>
      </div>
    </div>
  </div>
</template>

<script setup>
// 引入Vue3响应式API：ref用于创建响应式变量
import { ref } from 'vue';
// 引入Axios：用于发起HTTP请求
import axios from 'axios';
// 引入qs：用于序列化表单数据（适配后端application/x-www-form-urlencoded格式）
import qs from 'qs';
// 引入Vue Router的useRouter：用于路由跳转
import { useRouter } from 'vue-router';
// 引入Pinia的用户Store：用于存储用户状态
import { useUserStore } from '@/store/userStore.js';
// 初始化路由实例：后续用于页面跳转
const router = useRouter();
// 创建响应式变量：存储用户输入的账号
const user = ref('');
// 创建响应式变量：存储用户输入的密码
const passwd = ref('');
//跳到注册页面
const goToRegister = () => {
  router.push('/register') 
}

const check = () => {
  //  1. 发起POST请求到后端登录接口
  axios.post("http://localhost:8000/api-check.php", // 后端接口地址
  qs.stringify({// 用qs序列化参数（转为key=value格式）
    user: user.value,// 传递账号
    passwd: passwd.value // 传递密码
  }))
  // 2. 处理接口响应
  .then(({ data }) => { // 解构响应中的data字段
    if (data.trim() === 'success') {// 后端返回"success"表示登录成功
      const userStore = useUserStore();// 获取Pinia的用户Store实例
      // 调用Store的setUserInfo方法，存储用户名和登录状态
      userStore.setUserInfo({ 
        username: user.value, 
        isChecked: true 
      });
         // 【关键修改：增加下面这一行，把用户存到 sessionStorage】
        sessionStorage.setItem('user', user.value); 
      alert('登录成功！');// 提示用户
      router.push('/tasks_manage');// 跳转到任务管理页
    } else { // 后端返回非"success"表示登录失败
      alert("登录失败！");
    }
  })
  //  3. 捕获请求错误（如网络异常、接口报错）
  .catch((err) => {
    console.error('请求失败：', err);// 控制台打印错误信息
    alert('网络错误，请稍后再试');// 提示用户
  });
};
</script>

<style scoped>
/* 全局样式：极简背景 */
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #40C4FF; /* 图片同款浅蓝色背景 */
  margin: 0;
  padding: 20px;
  font-family: "微软雅黑";
}

/* 登录卡片：左右分栏核心样式 */
.login-card {
  width: 800px;
  height: 500px;
  background: #fff;
  border-radius: 20px;
  display: flex;
  overflow: hidden;
}

/* 左侧区域：占40%，浅色背景+系统名+装饰 */
.left-area {
  width: 40%;
  background: #E0F7FF;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.left-area h1 {
  color: #333;
  font-size: 24px;
  margin-bottom: 50px;
}
/* 图片装饰区：核心样式调整 */
.decor {
  width: 100%; /* 占满左侧区域宽度 */
  height: auto; /* 高度自适应 */
  display: flex;
  align-items: center;
  justify-content: center;
}
/* 装饰图片样式：适配布局 */
.decor-img {
  width: 80%; /* 图片宽度占装饰区80%，避免过大 */
  height: auto; /* 保持宽高比，不拉伸变形 */
  border-radius: 10px; /* 轻微圆角，贴合整体风格 */
  object-fit: cover; /* 裁剪多余部分，保证显示完整 */
}

/* 右侧区域：占60%，白色背景+登录表单 */
.right-area {
  width: 60%;
  background: #fff;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.right-area h2 {
  font-size: 28px;
  color: #333;
  margin-bottom: 40px;
}
/* 输入框样式：极简 */
.input-box {
  width: 80%;
  margin-bottom: 25px;
}
.input-box input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 16px;
  box-sizing: border-box;
}
/* 登录按钮：蓝色渐变（贴合图片） */
.login-btn {
  width: 80%;
  padding: 12px;
  background: linear-gradient(to right, #40C4FF, #2196F3);
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 18px;
  cursor: pointer;
  margin-bottom: 20px;
}
</style>