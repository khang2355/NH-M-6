<template>
  <div>
    <Header />
    <div class="container mt-4">
      <h2 class="mb-4">THANH TOÁN</h2>
      
      <div v-if="cartStore.items.length === 0" class="text-center py-5">
        <h4>Giỏ hàng trống</h4>
        <router-link to="/" class="btn btn-primary mt-3">Mua sắm ngay</router-link>
      </div>
      
      <div v-else class="row">
        <div class="col-md-7">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Thông tin nhận hàng</h5>
            </div>
            <div class="card-body">
              <form @submit.prevent="submitOrder">
                <div class="mb-3">
                  <label class="form-label">Họ và tên *</label>
                  <input type="text" v-model="order.fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Số điện thoại *</label>
                  <input type="tel" v-model="order.phone" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Địa chỉ nhận hàng *</label>
                  <textarea v-model="order.address" class="form-control" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Phương thức thanh toán</label>
                  <select v-model="order.paymentMethod" class="form-select">
                    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                    <option value="BANKING">Chuyển khoản ngân hàng</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Ghi chú</label>
                  <textarea v-model="order.notes" class="form-control" rows="2" placeholder="Ghi chú về đơn hàng..."></textarea>
                </div>
              </form>
            </div>
          </div>
        </div>
        
        <div class="col-md-5">
          <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
              <h5 class="mb-0">Đơn hàng của bạn</h5>
            </div>
            <div class="card-body">
              <div v-for="item in cartStore.items" :key="item.productId" class="mb-2 pb-2 border-bottom">
                <div class="d-flex justify-content-between">
                  <span>{{ item.productName }} x {{ item.quantity }}</span>
                  <span class="text-danger">{{ formatPrice(item.price * item.quantity) }}đ</span>
                </div>
              </div>
              <hr>
              <div class="d-flex justify-content-between mb-2">
                <strong>Tạm tính:</strong>
                <span>{{ formatPrice(cartStore.totalPrice) }}đ</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <strong>Phí vận chuyển:</strong>
                <span class="text-success">Miễn phí</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between">
                <strong class="fs-5">Tổng cộng:</strong>
                <strong class="text-danger fs-5">{{ formatPrice(cartStore.totalPrice) }}đ</strong>
              </div>
              <button class="btn btn-success w-100 mt-3" @click="submitOrder" :disabled="loading">
                {{ loading ? 'Đang xử lý...' : 'ĐẶT HÀNG NGAY' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'
import { useAuthStore } from '../stores/auth'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'
import api from '../services/api'

const router = useRouter()
const cartStore = useCartStore()
const authStore = useAuthStore()
const loading = ref(false)

const order = reactive({
  fullname: authStore.user?.fullname || '',
  phone: '',
  address: '',
  paymentMethod: 'COD',
  notes: ''
})

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const submitOrder = async () => {
  if (!order.fullname || !order.phone || !order.address) {
    alert('Vui lòng nhập đầy đủ thông tin nhận hàng')
    return
  }
  
  loading.value = true
  
  try {
    const orderData = {
      shippingAddress: order.address,
      shippingPhone: order.phone,
      paymentMethod: order.paymentMethod,
      notes: order.notes
    }
    
    const response = await api.post('/orders', orderData)
    
    if (response.data) {
      alert('Đặt hàng thành công!')
      await cartStore.clearCart()
      router.push('/orders')
    }
  } catch (error) {
    alert(error.response?.data?.message || 'Đặt hàng thất bại')
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (authStore.user) {
    order.fullname = authStore.user.fullname || ''
  }
})
</script>