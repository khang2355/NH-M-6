<template>
  <div>
    <Header />
    <div class="container mt-4">
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      
      <div v-else-if="product" class="row">
        <div class="col-md-5">
          <img :src="product.imageUrl || 'https://via.placeholder.com/400x400?text=No+Image'" 
               class="img-fluid rounded shadow" 
               :alt="product.name">
        </div>
        <div class="col-md-7">
          <h2 class="mb-3">{{ product.name }}</h2>
          <p class="text-muted">Danh mục: {{ product.categoryName }}</p>
          
          <div class="price mb-3">
            <span class="text-danger fw-bold fs-1">{{ formatPrice(product.price) }}đ</span>
            <span v-if="product.salePrice" class="text-decoration-line-through text-muted ms-2 fs-5">
              {{ formatPrice(product.salePrice) }}đ
            </span>
          </div>
          
          <div class="stock mb-3">
            <span :class="product.quantity > 0 ? 'text-success' : 'text-danger'">
              {{ product.quantity > 0 ? 'Còn hàng' : 'Hết hàng' }}
            </span>
            <span v-if="product.quantity > 0" class="ms-2">({{ product.quantity }} sản phẩm)</span>
          </div>
          
          <div class="description mb-4">
            <h5>Mô tả sản phẩm:</h5>
            <p>{{ product.description }}</p>
          </div>
          
          <div class="action d-flex gap-3">
            <div class="quantity" style="width: 120px;">
              <label class="form-label">Số lượng:</label>
              <input type="number" v-model.number="quantity" min="1" :max="product.quantity" class="form-control">
            </div>
            <button class="btn btn-primary btn-lg" @click="addToCart" :disabled="product.quantity === 0">
              🛒 Thêm vào giỏ hàng
            </button>
          </div>
          
          <div v-if="addSuccess" class="alert alert-success mt-3">
            ✅ Đã thêm vào giỏ hàng thành công!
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
import { useCartStore } from '../stores/cart'
import api from '../services/api'

const route = useRoute()
const cartStore = useCartStore()
const product = ref(null)
const loading = ref(true)
const quantity = ref(1)
const addSuccess = ref(false)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const fetchProduct = async () => {
  loading.value = true
  try {
    const slug = route.params.slug
    const response = await api.get(`/products/slug/${slug}`)
    product.value = response.data
  } catch (error) {
    console.error('Lỗi khi lấy sản phẩm:', error)
  } finally {
    loading.value = false
  }
}

const addToCart = async () => {
  const result = await cartStore.addToCart(product.value.id, quantity.value)
  if (result.success) {
    addSuccess.value = true
    setTimeout(() => {
      addSuccess.value = false
    }, 2000)
  } else {
    alert(result.message)
  }
}

onMounted(() => {
  fetchProduct()
})
</script>

<style scoped>
.price {
  border-bottom: 1px solid #eee;
  padding-bottom: 15px;
}
.description {
  border-top: 1px solid #eee;
  padding-top: 15px;
}
</style>