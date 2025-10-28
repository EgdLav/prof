import {createRouter, createWebHistory} from 'vue-router'
export default createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            component: () => import('../views/CardsPage.vue')
        },
        {
            path: '/login',
            component: () => import('../views/LoginPage.vue')
        },
        {
            path: '/register',
            component: () => import('../views/RegisterPage.vue')
        },
        {
            path: '/profile',
            component: () => import('../views/ProfilePage.vue')
        },
        {
            path: '/post',
            component: () => import('../views/PostPage.vue')
        },
        {
            path: '/user/:id',
            component: () => import('../views/ProfilePage.vue')
        },
        {
            path: '/edit/:id',
            component: () => import('../views/EditPage.vue'),
            props: true,
        }
        ],
})