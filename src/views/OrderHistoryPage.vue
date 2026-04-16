<template>
  <div>
    <Header />
    <div class="container mt-4">
      <h2 class="mb-4">LỊCH SỬ ĐƠN HÀNG</h2>
      
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      
      <div v-else-if="orders.length === 0" class="text-center py-5">
        <h4>Bạn chưa có đơn hàng nào</h4>
        <router-link to="/" class="btn btn-primary mt-3">Mua sắm ngay</router-link>
      </div>
      
      <div v-else class="row">
        <div v-for="order in orders" :key="order.id" class="col-md-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
              <span>Đơn hàng #{{ order.id }}</span>
              <span :class="getStatusClass(order.status)" class="badge">
                {{ getStatusText(order.status) }}
              </span>
            </div>
            <div class="card-body">
              <p class="mb-1">📅 Ngày đặt: {{ formatDate(order.orderDate) }}</p>
              <p class="mb-1">💰 Tổng tiền: <strong class="text-danger">{{ formatPrice(order.totalAmount) }}đ</strong></p>
              <p class="mb-1">🚚 Địa chỉ: {{ order.shippingAddress }}</p>
              <p class="mb-1">📞 SĐT: {{ order.shippingPhone }}</p>
              <p class="mb-1">💳 Thanh toán: {{ order.paymentMethod === 'COD' ? 'COD' : 'Chuyển khoản' }}</p>
              <div class="mt-2">
                <strong>Sản phẩm:</strong>
                <ul class="mt-1">
                  <li v-for="detail in order.details" :key="detail.productId">
                    {{ detail.productName }} x {{ detail.quantity }} = {{ formatPrice(detail.subtotal) }}đ
                  </li>
                </ul>
              </div>
            </div>
            <div class="card-footer bg-white">
              <router-link :to="`/orders/${order.id}`" class="btn btn-primary btn-sm">
                Xem chi tiết
              </router-link>
              <button v-if="order.status === 'PENDING'" class="btn btn-danger btn-sm ms-2" @click="cancelOrder(order.id)">
                Hủy đơn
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
import { ref, onMounted } from 'vue'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'
import api from '../services/api'

const orders = ref([])
const loading = ref(true)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('vi-VN')
}

const getStatusClass = (status) => {
  switch(status) {
    case 'PENDING': return 'bg-warning text-dark'
    case 'CONFIRMED': return 'bg-info text-dark'
    case 'SHIPPING': return 'bg-primary'
    case 'DELIVERED': return 'bg-success'
    case 'CANCELLED': return 'bg-danger'
    default: return 'bg-secondary'
  }
}

const getStatusText = (status) => {
  switch(status) {
    case 'PENDING': return 'Chờ xử lý'
    case 'CONFIRMED': return 'Đã xác nhận'
    case 'SHIPPING': return 'Đang giao'
    case 'DELIVERED': return 'Đã giao'
    case 'CANCELLED': return 'Đã hủy'
    default: return status
  }
}

const fetchOrders = async () => {
  loading.value = true
  try {
    const response = await api.get('/orders')
    orders.value = response.data
  } catch (error) {
    console.error('Lỗi khi lấy đơn hàng:', error)
  } finally {
    loading.value = false
  }
}

const cancelOrder = async (id) => {
  if (confirm('Bạn có chắc muốn hủy đơn hàng này?')) {
    try {
      await api.put(`/orders/${id}/cancel`)
      alert('Đã hủy đơn hàng thành công')
      await fetchOrders()
    } catch (error) {
      alert(error.response?.data?.message || 'Hủy đơn hàng thất bại')
    }
  }
}

onMounted(() => {
  fetchOrders()
})
</script>