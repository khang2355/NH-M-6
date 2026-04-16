<template>
  <div>
    <h2 class="mb-4">Quản lý đơn hàng</h2>
    
    <div class="card">
      <div class="card-body">
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary"></div>
          <p class="mt-2">Đang tải dữ liệu...</p>
        </div>
        <div v-else-if="orders.length === 0" class="text-center py-5">
          <p>Không có đơn hàng nào</p>
        </div>
        <div v-else class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="order in orders" :key="order.id">
                <td>#{{ order.id }}</td>
                <td>{{ order.shippingAddress?.split(',')[0] || 'N/A' }}</td>
                <td>{{ formatDate(order.orderDate) }}</td>
                <td class="text-danger">{{ formatPrice(order.totalAmount) }}đ</td>
                <td>
                  <select :value="order.status" @change="updateStatus(order.id, $event.target.value)" class="form-select form-select-sm">
                    <option value="PENDING">Chờ xử lý</option>
                    <option value="CONFIRMED">Đã xác nhận</option>
                    <option value="SHIPPING">Đang giao</option>
                    <option value="DELIVERED">Đã giao</option>
                    <option value="CANCELLED">Đã hủy</option>
                  </select>
                </td>
                <td>
                  <span :class="order.paymentStatus === 'PAID' ? 'text-success' : 'text-warning'">
                    {{ order.paymentStatus === 'PAID' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                  </span>
                </td>
                <td>
                  <button class="btn btn-info btn-sm" @click="viewDetail(order)">
                    Chi tiết
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <!-- Modal Chi tiết -->
    <div class="modal fade" :class="{ show: showDetailModal }" tabindex="-1" style="display: block;" v-if="showDetailModal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Chi tiết đơn hàng #{{ selectedOrder?.id }}</h5>
            <button type="button" class="btn-close" @click="showDetailModal = false"></button>
          </div>
          <div class="modal-body">
            <div v-if="selectedOrder">
              <div class="row">
                <div class="col-md-6">
                  <p><strong>Ngày đặt:</strong> {{ formatDate(selectedOrder.orderDate) }}</p>
                  <p><strong>Trạng thái:</strong> {{ getStatusText(selectedOrder.status) }}</p>
                  <p><strong>Phương thức thanh toán:</strong> {{ selectedOrder.paymentMethod === 'COD' ? 'COD' : 'Chuyển khoản' }}</p>
                </div>
                <div class="col-md-6">
                  <p><strong>Người nhận:</strong> {{ selectedOrder.shippingAddress?.split(',')[0] || 'N/A' }}</p>
                  <p><strong>SĐT:</strong> {{ selectedOrder.shippingPhone }}</p>
                  <p><strong>Địa chỉ:</strong> {{ selectedOrder.shippingAddress }}</p>
                </div>
              </div>
              <hr>
              <h6>Sản phẩm:</h6>
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="detail in selectedOrder.details" :key="detail.productId">
                    <td>{{ detail.productName }}</td>
                    <td>{{ detail.quantity }}</td>
                    <td>{{ formatPrice(detail.price) }}đ</td>
                    <td>{{ formatPrice(detail.subtotal) }}đ</td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr class="fw-bold">
                    <td colspan="3" class="text-end">Tổng cộng:</td>
                    <td class="text-danger">{{ formatPrice(selectedOrder.totalAmount) }}đ</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-backdrop fade show" v-if="showDetailModal"></div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../services/api'

const orders = ref([])
const loading = ref(false)
const showDetailModal = ref(false)
const selectedOrder = ref(null)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('vi-VN')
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
    const response = await api.get('/admin/orders')
    orders.value = response.data
  } catch (error) {
    console.error('Lỗi khi lấy đơn hàng:', error)
  } finally {
    loading.value = false
  }
}

const updateStatus = async (id, status) => {
  try {
    await api.put(`/admin/orders/${id}/status`, { status })
    alert('Cập nhật trạng thái thành công')
    fetchOrders()
  } catch (error) {
    alert('Cập nhật thất bại')
  }
}

const viewDetail = (order) => {
  selectedOrder.value = order
  showDetailModal.value = true
}

onMounted(() => {
  fetchOrders()
})
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0,0,0,0.5);
}
</style>