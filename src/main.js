

import { createApp } from 'vue'
import { createPinia } from 'pinia' // 引入Pinia
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate' // 持久化插件
import App from './login/index.vue'
import router from './login/router.js'          // 路由配置文件（确保路由已正确定义）

// 1. 创建Pinia实例
const pinia = createPinia()
// 2. 启用Pinia持久化插件
pinia.use(piniaPluginPersistedstate)





// 3. 创建Vue实例并注册插件
createApp(App)
  .use(pinia) // 注册Pinia
  .use(router) // 注册路由
  .mount('#app') // 挂载到页面的#app元素