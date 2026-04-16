<template>
  <div>
    <h2 class="mb-4">Dashboard</h2>
    
    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
          <div class="card-body">
            <h5 class="card-title">Tổng sản phẩm</h5>
            <h2 class="mb-0">{{ stats.totalProducts }}</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
          <div class="card-body">
            <h5 class="card-title">Tổng đơn hàng</h5>
            <h2 class="mb-0">{{ stats.totalOrders }}</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark">
          <div class="card-body">
            <h5 class="card-title">Doanh thu</h5>
            <h2 class="mb-0">{{ formatPrice(stats.totalRevenue) }}đ</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
          <div class="card-body">
            <h5 class="card-title">Người dùng</h5>
            <h2 class="mb-0">{{ stats.totalUsers }}</h2>
          </div>
        </div>
      </div>
    </div>
    
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Đơn hàng gần đây</h5>
          </div>
          <div class="card-body">
            <div v-if="loading" class="text-center py-3">
              <div class="spinner-border spinner-border-sm"></div> Đang tải...
            </div>
            <div v-else-if="recentOrders.length === 0" class="text-center py-3">
              Không có đơn hàng nào
            </div>
            <div v-else class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr class="table-dark">
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="order in recentOrders" :key="order.id">
                    <td>#{{ order.id }}</td>
                    <td>{{ order.shippingAddress?.split(',')[0] || 'N/A' }}</td>
                    <td class="text-danger">{{ formatPrice(order.totalAmount) }}đ</td>
                    <td>
                      <span :class="getStatusClass(order.status)" class="badge">
                        {{ getStatusText(order.status) }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../services/api'

const stats = ref({
  totalProducts: 0,
  totalOrders: 0,
  totalRevenue: 0,
  totalUsers: 0
})
const recentOrders = ref([])
const loading = ref(false)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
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

const fetchStats = async () => {
  loading.value = true
  try {
    console.log('Đang lấy dữ liệu thống kê...')
    
    const products = await api.get('/admin/products?size=100')
    const orders = await api.get('/admin/orders')
    const users = await api.get('/admin/users')
    
    console.log('Products:', products.data)
    console.log('Orders:', orders.data)
    console.log('Users:', users.data)
    
    stats.value.totalProducts = products.data.totalElements || products.data.length || 0
    stats.value.totalOrders = orders.data.length || 0
    stats.value.totalRevenue = orders.data.reduce((sum, o) => sum + (o.totalAmount || 0), 0)
    stats.value.totalUsers = users.data.length || 0
    
    recentOrders.value = orders.data.slice(0, 5)
  } catch (error) {
    console.error('Lỗi khi lấy thống kê:', error)
    alert('Lỗi: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchStats()
})
</script>