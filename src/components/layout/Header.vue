<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <router-link class="navbar-brand fw-bold" to="/">
        🏋️ GYM GEAR STORE
      </router-link>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/">Trang chủ</router-link>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              Danh mục
            </a>
            <ul class="dropdown-menu">
              <li><router-link class="dropdown-item" to="/category/1">Áo tập Gym</router-link></li>
              <li><router-link class="dropdown-item" to="/category/2">Quần tập Gym</router-link></li>
              <li><router-link class="dropdown-item" to="/category/3">Giày tập Gym</router-link></li>
              <li><router-link class="dropdown-item" to="/category/4">Phụ kiện Gym</router-link></li>
            </ul>
          </li>
        </ul>
        
        <form class="d-flex me-3" @submit.prevent="search">
          <input v-model="keyword" class="form-control me-2" type="search" placeholder="Tìm sản phẩm...">
          <button class="btn btn-outline-light" type="submit">🔍</button>
        </form>
        
        <ul class="navbar-nav">
          <li class="nav-item">
            <router-link class="nav-link position-relative" to="/cart">
              🛒 Giỏ hàng
              <span v-if="cartStore.totalItems > 0" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ cartStore.totalItems }}
              </span>
            </router-link>
          </li>
          
          <template v-if="authStore.isLoggedIn">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                👤 {{ authStore.user?.fullname }}
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <router-link class="dropdown-item" to="/profile">👤 Hồ sơ</router-link>
                </li>
                <li>
                  <router-link class="dropdown-item" to="/orders">📦 Đơn hàng</router-link>
                </li>
                <li v-if="authStore.user?.role === 'ADMIN'">
                  <router-link class="dropdown-item text-danger fw-bold" to="/admin">
                    ⚙️ Quản trị
                  </router-link>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <a class="dropdown-item text-danger" href="#" @click.prevent="logout">
                    🚪 Đăng xuất
                  </a>
                </li>
              </ul>
            </li>
          </template>
          
          <template v-else>
            <li class="nav-item">
              <router-link class="nav-link" to="/login">Đăng nhập</router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link" to="/register">Đăng ký</router-link>
            </li>
          </template>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'  // Đã sửa đường dẫn: ../../stores/auth
import { useCartStore } from '../../stores/cart'  // Đã sửa đường dẫn: ../../stores/cart

const router = useRouter()
const authStore = useAuthStore()
const cartStore = useCartStore()
const keyword = ref('')

const search = () => {
  if (keyword.value.trim()) {
    router.push(`/search?q=${keyword.value}`)
  }
}

const logout = () => {
  authStore.logout()
}
</script>

<style scoped>
.navbar {
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.navbar-brand {
  font-size: 1.5rem;
}
</style>