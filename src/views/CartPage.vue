<template>
  <div>
    <Header />
    <div class="container mt-4">
      <h2 class="mb-4">GIỎ HÀNG CỦA BẠN</h2>
      
      <div v-if="cartStore.items.length === 0" class="text-center py-5">
        <h4>Giỏ hàng trống</h4>
        <router-link to="/" class="btn btn-primary mt-3">Mua sắm ngay</router-link>
      </div>
      
      <div v-else>
        <div class="row">
          <div class="col-md-8">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="table-dark">
                  <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in cartStore.items" :key="item.productId">
                    <td>
                      <div class="d-flex align-items-center">
                        <img :src="item.productImage || 'https://via.placeholder.com/50'" width="50" height="50" class="me-2 rounded">
                        <span>{{ item.productName }}</span>
                      </div>
                    </td>
                    <td>{{ formatPrice(item.price) }}đ</td>
                    <td style="width: 100px;">
                      <input type="number" v-model.number="item.quantity" min="1" 
                             class="form-control"
                             @change="updateQuantity(item.productId, item.quantity)">
                    </td>
                    <td class="fw-bold text-danger">{{ formatPrice(item.price * item.quantity) }}đ</td>
                    <td>
                      <button class="btn btn-danger btn-sm" @click="removeItem(item.productId)">
                        🗑️ Xóa
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Thông tin đơn hàng</h5>
              </div>
              <div class="card-body">
                <p class="d-flex justify-content-between">
                  <strong>Tổng sản phẩm:</strong>
                  <span>{{ cartStore.totalItems }}</span>
                </p>
                <p class="d-flex justify-content-between">
                  <strong>Tổng tiền:</strong>
                  <span class="text-danger fw-bold fs-5">{{ formatPrice(cartStore.totalPrice) }}đ</span>
                </p>
                <hr>
                <router-link to="/checkout" class="btn btn-success w-100">
                  🛒 Tiến hành đặt hàng
                </router-link>
                <button class="btn btn-outline-danger w-100 mt-2" @click="clearCart">
                  🗑️ Xóa giỏ hàng
                </button>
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
import { onMounted } from 'vue'
import { useCartStore } from '../stores/cart'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'

const cartStore = useCartStore()

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const updateQuantity = async (productId, quantity) => {
  if (quantity < 1) quantity = 1
  await cartStore.updateQuantity(productId, quantity)
}

const removeItem = async (productId) => {
  await cartStore.removeItem(productId)
}

const clearCart = async () => {
  if (confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) {
    await cartStore.clearCart()
  }
}

onMounted(() => {
  cartStore.fetchCart()
})
</script>

<style scoped>
input[type="number"] {
  text-align: center;
}
</style>