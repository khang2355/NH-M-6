<template>
  <div class="register-page">
    <Header />
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
              <h4 class="mb-0">ĐĂNG KÝ TÀI KHOẢN</h4>
            </div>
            <div class="card-body">
              <div v-if="error" class="alert alert-danger">{{ error }}</div>
              <div v-if="success" class="alert alert-success">{{ success }}</div>
              
              <form @submit.prevent="handleRegister">
                <div class="mb-3">
                  <label class="form-label">Tên đăng nhập *</label>
                  <input type="text" v-model="form.username" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Mật khẩu *</label>
                  <input type="password" v-model="form.password" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Xác nhận mật khẩu *</label>
                  <input type="password" v-model="confirmPassword" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Họ và tên *</label>
                  <input type="text" v-model="form.fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email *</label>
                  <input type="email" v-model="form.email" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Số điện thoại</label>
                  <input type="tel" v-model="form.phone" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Địa chỉ</label>
                  <textarea v-model="form.address" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100" :disabled="loading">
                  {{ loading ? 'Đang xử lý...' : 'Đăng ký' }}
                </button>
              </form>
              
              <div class="text-center mt-3">
                <router-link to="/login">Đã có tài khoản? Đăng nhập ngay</router-link>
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
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'

const router = useRouter()
const authStore = useAuthStore()
const loading = ref(false)
const error = ref('')
const success = ref('')
const confirmPassword = ref('')

const form = reactive({
  username: '',
  password: '',
  fullname: '',
  email: '',
  phone: '',
  address: ''
})

const handleRegister = async () => {
  if (form.password !== confirmPassword.value) {
    error.value = 'Mật khẩu xác nhận không khớp'
    return
  }
  
  loading.value = true
  error.value = ''
  success.value = ''
  
  const result = await authStore.register(form)
  
  if (result.success) {
    success.value = 'Đăng ký thành công! Vui lòng đăng nhập.'
    setTimeout(() => {
      router.push('/login')
    }, 2000)
  } else {
    error.value = result.message
  }
  
  loading.value = false
}
</script>