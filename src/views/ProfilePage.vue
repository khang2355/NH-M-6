<template>
  <div>
    <Header />
    <div class="container mt-4">
      <h2 class="mb-4">HỒ SƠ CÁ NHÂN</h2>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm text-center">
            <div class="card-body">
              <div class="avatar mb-3">
                <img :src="user?.avatar || 'https://via.placeholder.com/150'" 
                     class="rounded-circle" 
                     style="width: 150px; height: 150px; object-fit: cover;">
              </div>
              <h5>{{ user?.fullname }}</h5>
              <p class="text-muted">{{ user?.username }}</p>
              <p class="text-muted">{{ user?.email }}</p>
              <button class="btn btn-outline-primary mt-2" @click="showChangePassword = true">
                Đổi mật khẩu
              </button>
            </div>
          </div>
        </div>
        
        <div class="col-md-8">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Cập nhật thông tin</h5>
            </div>
            <div class="card-body">
              <div v-if="success" class="alert alert-success">{{ success }}</div>
              <div v-if="error" class="alert alert-danger">{{ error }}</div>
              
              <form @submit.prevent="updateProfile">
                <div class="mb-3">
                  <label class="form-label">Họ và tên</label>
                  <input type="text" v-model="profile.fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" v-model="profile.email" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Số điện thoại</label>
                  <input type="tel" v-model="profile.phone" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Địa chỉ</label>
                  <textarea v-model="profile.address" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" :disabled="loading">
                  {{ loading ? 'Đang lưu...' : 'Cập nhật' }}
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal đổi mật khẩu -->
    <div class="modal fade" :class="{ show: showChangePassword }" tabindex="-1" style="display: block;" v-if="showChangePassword">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Đổi mật khẩu</h5>
            <button type="button" class="btn-close" @click="showChangePassword = false"></button>
          </div>
          <div class="modal-body">
            <div v-if="pwdError" class="alert alert-danger">{{ pwdError }}</div>
            <div v-if="pwdSuccess" class="alert alert-success">{{ pwdSuccess }}</div>
            <form @submit.prevent="changePassword">
              <div class="mb-3">
                <label class="form-label">Mật khẩu cũ</label>
                <input type="password" v-model="passwordData.oldPassword" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <input type="password" v-model="passwordData.newPassword" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Xác nhận mật khẩu mới</label>
                <input type="password" v-model="passwordData.confirmPassword" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Đổi mật khẩu</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-backdrop fade show" v-if="showChangePassword"></div>
    
    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'
import { useAuthStore } from '../stores/auth'
import api from '../services/api'

const authStore = useAuthStore()
const user = ref(null)
const loading = ref(false)
const success = ref('')
const error = ref('')
const showChangePassword = ref(false)
const pwdError = ref('')
const pwdSuccess = ref('')

const profile = reactive({
  fullname: '',
  email: '',
  phone: '',
  address: ''
})

const passwordData = reactive({
  oldPassword: '',
  newPassword: '',
  confirmPassword: ''
})

const fetchProfile = async () => {
  try {
    const response = await api.get('/user/profile')
    user.value = response.data
    profile.fullname = response.data.fullname
    profile.email = response.data.email
    profile.phone = response.data.phone || ''
    profile.address = response.data.address || ''
  } catch (error) {
    console.error('Lỗi khi lấy profile:', error)
  }
}

const updateProfile = async () => {
  loading.value = true
  success.value = ''
  error.value = ''
  
  try {
    const response = await api.put('/user/profile', profile)
    user.value = response.data
    success.value = 'Cập nhật thông tin thành công!'
    setTimeout(() => {
      success.value = ''
    }, 3000)
  } catch (error) {
    error.value = error.response?.data?.message || 'Cập nhật thất bại'
  } finally {
    loading.value = false
  }
}

const changePassword = async () => {
  if (passwordData.newPassword !== passwordData.confirmPassword) {
    pwdError.value = 'Mật khẩu mới không khớp'
    return
  }
  
  pwdError.value = ''
  pwdSuccess.value = ''
  
  try {
    await api.post('/user/change-password', {
      oldPassword: passwordData.oldPassword,
      newPassword: passwordData.newPassword
    })
    pwdSuccess.value = 'Đổi mật khẩu thành công!'
    setTimeout(() => {
      showChangePassword.value = false
      pwdSuccess.value = ''
      passwordData.oldPassword = ''
      passwordData.newPassword = ''
      passwordData.confirmPassword = ''
    }, 2000)
  } catch (error) {
    pwdError.value = error.response?.data?.message || 'Đổi mật khẩu thất bại'
  }
}

onMounted(() => {
  fetchProfile()
})
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0,0,0,0.5);
}
.avatar img {
  border: 3px solid #007bff;
}
</style>