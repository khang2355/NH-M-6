<template>
  <div>
    <Header />
    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>CHI TIẾT ĐƠN HÀNG #{{ order?.id }}</h2>
        <router-link to="/orders" class="btn btn-outline-secondary">
          ← Quay lại
        </router-link>
      </div>
      
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      
      <div v-else-if="order" class="row">
        <div class="col-md-8">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Sản phẩm</h5>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr class="table-dark">
                      <th>Sản phẩm</th>
                      <th>Đơn giá</th>
                      <th>Số lượng</th>
                      <th>Thành tiền</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="detail in order.details" :key="detail.productId">
                      <td>{{ detail.productName }}</td>
                      <td>{{ formatPrice(detail.price) }}đ</td>
                      <td>{{ detail.quantity }}</td>
                      <td class="text-danger">{{ formatPrice(detail.subtotal) }}đ</td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr class="fw-bold">
                      <td colspan="3" class="text-end">Tổng cộng:</td>
                      <td class="text-danger fs-5">{{ formatPrice(order.totalAmount) }}đ</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
              <h5 class="mb-0">Thông tin đơn hàng</h5>
            </div>
            <div class="card-body">
              <p><strong>Trạng thái:</strong> 
                <span :class="getStatusClass(order.status)" class="badge ms-2">
                  {{ getStatusText(order.status) }}
                </span>
              </p>
              <p><strong>Ngày đặt:</strong> {{ formatDate(order.orderDate) }}</p>
              <p><strong>Phương thức thanh toán:</strong> 
                {{ order.paymentMethod === 'COD' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản ngân hàng' }}
              </p>
              <p><strong>Trạng thái thanh toán:</strong> 
                <span :class="order.paymentStatus === 'PAID' ? 'text-success' : 'text-warning'">
                  {{ order.paymentStatus === 'PAID' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                </span>
              </p>
            </div>
          </div>
          
          <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
              <h5 class="mb-0">Thông tin nhận hàng</h5>
            </div>
            <div class="card-body">
              <p><strong>Người nhận:</strong> {{ order.shippingAddress?.split(',')[0] || '' }}</p>
              <p><strong>Số điện thoại:</strong> {{ order.shippingPhone }}</p>
              <p><strong>Địa chỉ:</strong> {{ order.shippingAddress }}</p>
              <p v-if="order.notes"><strong>Ghi chú:</strong> {{ order.notes }}</p>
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
import { useRoute } from 'vue-router'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'
import api from '../services/api'

const route = useRoute()
const order = ref(null)
const loading = ref(true)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('vi-VN', {
    hour: '2-digit',
    minute: '2-digit',
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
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

const fetchOrder = async () => {
  loading.value = true
  try {
    const id = route.params.id
    const response = await api.get(`/orders/${id}`)
    order.value = response.data
  } catch (error) {
    console.error('Lỗi khi lấy chi tiết đơn hàng:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchOrder()
})
</script>