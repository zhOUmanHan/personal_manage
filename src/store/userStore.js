// src/store/userStore.js
import { defineStore } from 'pinia';

// 定义并导出用户状态仓库
export const useUserStore = defineStore('user', {
  // 状态：存储用户登录信息
  state: () => ({
    username: '', // 登录账号
    isChecked: false // 是否登录
  }),
  // 方法：修改状态的动作（规范修改方式）
  actions: {
    // 设置用户信息（登录时调用）
    setUserInfo(info) {
      this.username = info.username;
      this.isChecked = info.isChecked;
    },
    // 退出登录（清空状态）
    logout() {
      this.username = '';
      this.isChecked = false;
    }
  },
  // 可选：持久化状态（刷新页面不丢失，替代sessionStorage）
  persist: {
    enabled: true,
    strategies: [{ storage: sessionStorage }] // 用sessionStorage持久化
  }
});