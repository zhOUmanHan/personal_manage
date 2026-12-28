import {createRouter,createWebHashHistory} from 'vue-router'
import { useUserStore } from '@/store/userStore.js'; // 引入用户状态仓库
import {createPinia} from 'pinia'
const pinia = createPinia() //初始化Pinia（路由守卫中需单独创建）

const loginVue=()=>import('./login.vue')
const registerVue=()=>import('./register.vue')
const tasksManageVue=()=>import('./tasks_manage.vue')
const personalCenterVue=()=>import('./personal-center.vue')

const router=createRouter({
	history:createWebHashHistory(),
	routes:[
		{path:'/',redirect:'/login'},
		{path:'/login',component:loginVue},
    {path:'/register',component:registerVue},
		{path:'/tasks_manage',component:tasksManageVue},
		{path:'/personal-center',component:personalCenterVue}
	]
})

router.beforeEach((to,from,next)=>{
  //把 /register 也加入直接放行的白名单
  if(to.path== '/' || to.path==='/login' || to.path==='/register'){
    next()
  }else{
    const userStore = useUserStore(pinia) // 传入Pinia实例
    if(userStore.isChecked){ // 用Pinia的isChecked判断
      next()
    }else{
      alert('请不要非法登录！')
      next('/')
    }
  }
})

//添加守卫
// router.beforeEach((to,from,next)=>{
// 	if(to.path=='/' || to.path=='/login'){
// 		next()
// 	}else{
// 		const ischeck=sessionStorage.getItem("ischecked")
// 		if(ischeck=='yes'){
// 			next()
// 		}else{
// 			alert('请不要非法登录！')
// 			next('/')
// 		}
// 	}
// })
export default router