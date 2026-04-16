import { createRouter, createWebHistory } from 'vue-router'

// Import views
import HomePage from '../views/HomePage.vue'
import ProductDetailPage from '../views/ProductDetailPage.vue'
import CartPage from '../views/CartPage.vue'
import CheckoutPage from '../views/CheckoutPage.vue'
import LoginPage from '../views/LoginPage.vue'
import RegisterPage from '../views/RegisterPage.vue'
import ProfilePage from '../views/ProfilePage.vue'
import OrderHistoryPage from '../views/OrderHistoryPage.vue'
import OrderDetailPage from '../views/OrderDetailPage.vue'

// Admin layout and views
import AdminLayout from '../components/layout/AdminLayout.vue'
import DashboardPage from '../views/admin/DashboardPage.vue'
import ProductManagePage from '../views/admin/ProductManagePage.vue'
import OrderManagePage from '../views/admin/OrderManagePage.vue'
import UserManagePage from '../views/admin/UserManagePage.vue'

const routes = [
  // Public routes
  { path: '/', name: 'Home', component: HomePage },
  { path: '/product/:slug', name: 'ProductDetail', component: ProductDetailPage },
  { path: '/category/:id', name: 'Category', component: HomePage },
  { path: '/search', name: 'Search', component: HomePage },
  
  // Auth routes
  { path: '/login', name: 'Login', component: LoginPage, meta: { guest: true } },
  { path: '/register', name: 'Register', component: RegisterPage, meta: { guest: true } },
  
  // Protected routes
  { path: '/cart', name: 'Cart', component: CartPage, meta: { requiresAuth: true } },
  { path: '/checkout', name: 'Checkout', component: CheckoutPage, meta: { requiresAuth: true } },
  { path: '/profile', name: 'Profile', component: ProfilePage, meta: { requiresAuth: true } },
  { path: '/orders', name: 'Orders', component: OrderHistoryPage, meta: { requiresAuth: true } },
  { path: '/orders/:id', name: 'OrderDetail', component: OrderDetailPage, meta: { requiresAuth: true } },
  
  // Admin routes - Cách 1: Dùng path tuyệt đối
  { path: '/admin', name: 'Admin', component: AdminLayout, meta: { requiresAdmin: true } },
  { path: '/admin/products', name: 'AdminProducts', component: ProductManagePage, meta: { requiresAdmin: true } },
  { path: '/admin/orders', name: 'AdminOrders', component: OrderManagePage, meta: { requiresAdmin: true } },
  { path: '/admin/users', name: 'AdminUsers', component: UserManagePage, meta: { requiresAdmin: true } }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guard
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  const user = JSON.parse(localStorage.getItem('user') || 'null')
  const role = user?.role
  
  console.log('Router guard:', { path: to.path, token: !!token, role, requiresAdmin: to.meta.requiresAdmin })
  
  if (to.meta.requiresAuth && !token) {
    next({ name: 'Login', query: { redirect: to.fullPath } })
  } else if (to.meta.guest && token) {
    next({ name: 'Home' })
  } else if (to.meta.requiresAdmin && role !== 'ADMIN') {
    console.log('Không có quyền admin, chuyển về trang chủ')
    next({ name: 'Home' })
  } else {
    next()
  }
})

export default router