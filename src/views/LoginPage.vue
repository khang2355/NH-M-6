<template>
  <div class="login-page">
    <Header />
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
              <h4 class="mb-0">ĐĂNG NHẬP</h4>
            </div>
            <div class="card-body">
              <div v-if="error" class="alert alert-danger">{{ error }}</div>
              
              <form @submit.prevent="handleLogin">
                <div class="mb-3">
                  <label class="form-label">Tên đăng nhập</label>
                  <input type="text" v-model="username" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Mật khẩu</label>
                  <input type="password" v-model="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100" :disabled="loading">
                  {{ loading ? 'Đang xử lý...' : 'Đăng nhập' }}
                </button>
              </form>
              
              <div class="text-center mt-3">
                <router-link to="/register">Chưa có tài khoản? Đăng ký ngay</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'

const router = useRouter()
const authStore = useAuthStore()
const username = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

const handleLogin = async () => {
  loading.value = true
  error.value = ''
  
  console.log('Đang đăng nhập với:', username.value)
  
  const result = await authStore.login(username.value, password.value)
  
  console.log('Kết quả đăng nhập:', result)
  
  if (result.success) {
    console.log('Chuyển hướng về trang chủ')
    router.push('/')
  } else {
    error.value = result.message
  }
  
  loading.value = false
}
</script>