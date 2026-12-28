<template>
  <div class="register-container">
    <h2>用户注册</h2>
    <div class="input-box">
      <input v-model="form.user" type="text" placeholder="请输入用户名" />
    </div>
    <div class="input-box">
      <input v-model="form.passwd" type="password" placeholder="请输入密码" />
    </div>
    <button @click="handleRegister" :disabled="isLoading" class="register-btn">
      {{ isLoading ? '注册中...' : '注册' }}
    </button>
    <p class="tip">已有账号？<router-link to="/login">去登录</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import qs from 'qs' // 【修复1】必须引入 qs 模块

const router = useRouter()
const isLoading = ref(false)

const form = ref({
  user: '',
  passwd: ''
})

const handleRegister = async () => {
  // 前端基础校验
  if (!form.value.user || !form.value.passwd) {
    alert('用户名和密码不能为空！')
    return
  }

  isLoading.value = true

  try {
    // 【修复2】去掉多余的 axios.post 嵌套
    const response = await axios.post(
      "http://localhost:8000/register.php", 
      
      // 【修复3】使用 form.value.xxx 获取正确的值
      qs.stringify({
        user: form.value.user,
        passwd: form.value.passwd
      }),
      
      // 【补充】使用 qs 序列化时，必须将请求头设置为表单格式
      {
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        }
      }
    )

    // 因为你的 PHP 后端直接返回的是 "success" 或 "fail" 字符串，而不是 JSON
    // 所以这里判断 response.data 是否等于 'success'
    if (response.data.trim() === 'success') {
      alert('注册成功，即将跳转到登录页')
      router.push('/login')
    } else {
      alert('注册失败，后端返回内容：' + response.data)
    }
  } catch (error) {
    console.error('注册出错:', error)
    alert('网络请求失败，请检查后端服务是否启动')
  } finally {
    isLoading.value = false
  }
}
</script>

<style scoped>
.register-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background: #f5f7fa;
}

.register-container h2 {
  margin-bottom: 30px;
  color: #333;
}

.input-box {
  margin-bottom: 15px;
}

.input-box input {
  width: 260px;
  padding: 10px 15px;
  border: 1px solid #dcdfe6;
  border-radius: 4px;
  font-size: 14px;
}

.register-btn {
  width: 290px;
  padding: 10px;
  background: #409eff;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 15px;
  margin-top: 10px;
}

.register-btn:disabled {
  background: #a0cfff;
  cursor: not-allowed;
}

.tip {
  margin-top: 15px;
  font-size: 14px;
  color: #666;
}

.tip a {
  color: #409eff;
  text-decoration: none;
}
</style>