<template>
  <div class="personal-container">
    <!-- 顶部导航 -->
    <div class="navbar">
      <h1>个人任务管理系统</h1>
      <div class="nav-links">
        <span @click="goToWelcome">任务管理</span>
        <span class="active">个人中心</span>
      </div>
    </div>

    <div class="personal-main">
      <div class="info-section">
        <!-- 个人信息 -->
        <div class="info-item">
          <label>用户名：</label>
          <span>{{ username }}</span>
        </div>
        <div class="info-item">
          <label>学校：</label>
          <!-- 绑定 school 响应式变量 -->
          <input type="text" v-model="school" placeholder="请输入学校名称" />
        </div>
        <div class="info-item">
          <label>年龄：</label>
          <!-- 绑定 age 响应式变量 -->
          <input type="text" v-model="age" placeholder="请输入年龄" />
        </div>
        <div class="info-item">
          <label>个人简介：</label>
          <!-- 绑定 intro 响应式变量 -->
          <input type="text" v-model="intro" placeholder="请输入个人简介" />
        </div>

        <!-- 图片上传+展示区域 -->
        <div class="image-area">
          <input type="file" @change="onFileChange" accept="image/*" class="file-input" />
          
          <!-- 保存按钮：同时保存个人信息和图片 -->
          <button @click="saveProfile" class="upload-btn">
            保存信息并上传图片
          </button>

          <!-- 图片预览区域 -->
          <div v-if="imageUrl" class="image-preview">
            <h4>已上传图片：</h4>
            <img :src="imageUrl" alt="用户上传的图片" class="preview-img" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();

// 响应式变量
const username = ref('');
const school = ref('');      // 新增：学校
const age = ref('');         // 新增：年龄
const intro = ref('');       // 新增：个人简介
const selectedFile = ref(null);
const imageUrl = ref('');

// 页面挂载时获取用户信息和已有资料
onMounted(async () => {
  try {
    const userStoreModule = await import('@/store/userStore.js');
    const { useUserStore } = userStoreModule;
    const userStore = useUserStore();
    username.value = userStore.username || sessionStorage.getItem('user') || '未登录用户';
    
    // 从后端获取该用户已有的个人资料
    await fetchProfile();
  } catch (error) {
    console.error('获取用户信息失败:', error);
    username.value = '未登录用户';
  }
});

// 获取用户已有资料
const fetchProfile = async () => {
  try {
    const response = await axios.post('http://localhost:8000/getProfile.php', {
      user: username.value
    });
    const data = response.data;
    if (data.status === 'success') {
      school.value = data.data.school || '';
      age.value = data.data.age || '';
      intro.value = data.data.intro || '';
      imageUrl.value = data.data.avatar_path || '';
    }
  } catch (error) {
    console.error('获取个人资料失败:', error);
  }
};

const goToWelcome = () => {
  router.push('/tasks_manage');
};

const onFileChange = (event) => {
  selectedFile.value = event.target.files[0];
  // 本地预览图片
  if (selectedFile.value) {
    imageUrl.value = URL.createObjectURL(selectedFile.value);
  }
};

// 保存个人信息并上传图片
const saveProfile = async () => {
  if (!username.value || username.value === '未登录用户') {
    alert('用户未登录，无法保存！');
    return;
  }

  const formData = new FormData();
  formData.append('user', username.value);
  formData.append('school', school.value);
  formData.append('age', age.value);
  formData.append('intro', intro.value);
  
  // 如果有选择图片，追加到 FormData
  if (selectedFile.value) {
    formData.append('image', selectedFile.value);
  }

  try {
    const response = await axios.post('http://localhost:8000/saveProfile.php', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    
    const res = response.data;
    if (res.status === 'success') {
      alert('保存成功！');
      // 如果后端返回了新的图片路径，更新预览
      if (res.avatar_path) {
        imageUrl.value = res.avatar_path;
      }
    } else {
      alert('保存失败：' + (res.msg || '未知错误'));
    }
  } catch (error) {
    console.error('保存失败:', error);
    alert('保存失败，请重试！');
  }
};
</script>

<style scoped>
/* 样式保持不变，省略... */
.personal-container {
  font-family: "微软雅黑";
  background: #f5f9ff;
  padding: 20px 0;
  width: 90%;
  margin: 20px auto;
  min-height: 100vh;
  background-image: url(/src/assets/images/个人中心.jpg);
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #2196F3;
  color: white;
  padding: 10px 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}
.nav-links span {
  margin: 0 15px;
  cursor: pointer;
}
.nav-links .active {
  font-weight: bold;
  border-bottom: 2px solid white;
}

.personal-main {
  display: flex;
  justify-content: center;
}
.info-section {
  display: flex;
  flex-direction: column;
  gap: 20px;
  width: 500px;
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.info-item {
  display: flex;
  align-items: center;
  gap: 15px;
}
.info-item label {
  width: 80px;
  text-align: right;
  font-weight: 500;
  color: #333;
}
.info-item input {
  flex: 1;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.image-area {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-top: 20px;
}
.file-input {
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.upload-btn {
  padding: 8px 20px;
  border: none;
  border-radius: 4px;
  background: #2196F3;
  color: white;
  cursor: pointer;
}
.upload-btn:disabled {
  background: #90CAF9;
  cursor: not-allowed;
}

.image-preview {
  margin-top: 15px;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.preview-img {
  width: 200px;
  height: auto;
  border-radius: 4px;
}
</style>