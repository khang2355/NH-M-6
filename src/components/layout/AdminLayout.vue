<template>
  <div class="admin-layout">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <router-link class="navbar-brand" to="/admin">
          ⚙️ Admin Panel - GYM GEAR
        </router-link>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <router-link class="nav-link" to="/admin" exact-active-class="active">
                📊 Dashboard
              </router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link" to="/admin/products" active-class="active">
                🏷️ Quản lý sản phẩm
              </router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link" to="/admin/orders" active-class="active">
                📦 Quản lý đơn hàng
              </router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link" to="/admin/users" active-class="active">
                👥 Quản lý người dùng
              </router-link>
            </li>
          </ul>
          <router-link class="btn btn-outline-light me-2" to="/">🏠 Về trang chủ</router-link>
          <button class="btn btn-danger" @click="logout">🚪 Đăng xuất</button>
        </div>
      </div>
    </nav>
    <div class="container-fluid mt-3">
      <router-view />
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '../../stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const logout = () => {
  authStore.logout()
  router.push('/')
}
</script>

<style scoped>
.admin-layout {
  min-height: 100vh;
  background-color: #f4f6f9;
}
.active {
  font-weight: bold;
  background-color: rgba(255,255,255,0.2);
}
</style>