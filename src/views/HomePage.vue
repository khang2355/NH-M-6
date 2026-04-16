<template>
  <div class="home-page">
    <Header />
    <div class="container mt-4">
      <div class="row">
        <div class="col-12">
          <h2 class="text-center mb-4">SẢN PHẨM NỔI BẬT</h2>
        </div>
      </div>
      
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      
      <div v-else class="row">
        <div v-for="product in products" :key="product.id" class="col-md-3 mb-4">
          <div class="card h-100 shadow-sm product-card">
            <img :src="product.imageUrl || 'https://via.placeholder.com/300x300?text=No+Image'" 
                 class="card-img-top" 
                 style="height: 200px; object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title">{{ product.name }}</h5>
              <p class="card-text text-muted small">{{ product.description?.substring(0, 60) }}...</p>
              <div class="price">
                <span class="text-danger fw-bold fs-5">{{ formatPrice(product.price) }}đ</span>
                <span v-if="product.salePrice" class="text-decoration-line-through text-muted ms-2">
                  {{ formatPrice(product.salePrice) }}đ
                </span>
              </div>
            </div>
            <div class="card-footer bg-white border-0">
              <router-link :to="`/product/${product.slug}`" class="btn btn-primary w-100">
                Xem chi tiết
              </router-link>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Pagination -->
      <nav v-if="totalPages > 1" class="mt-4">
        <ul class="pagination justify-content-center">
          <li class="page-item" :class="{ disabled: currentPage === 0 }">
            <a class="page-link" href="#" @click.prevent="changePage(currentPage - 1)">Trước</a>
          </li>
          <li v-for="page in totalPages" :key="page" class="page-item" :class="{ active: currentPage === page - 1 }">
            <a class="page-link" href="#" @click.prevent="changePage(page - 1)">{{ page }}</a>
          </li>
          <li class="page-item" :class="{ disabled: currentPage === totalPages - 1 }">
            <a class="page-link" href="#" @click.prevent="changePage(currentPage + 1)">Sau</a>
          </li>
        </ul>
      </nav>
    </div>
    <Footer />
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Header from '../components/layout/Header.vue'
import Footer from '../components/layout/Footer.vue'
import api from '../services/api'

const route = useRoute()
const router = useRouter()
const products = ref([])
const loading = ref(false)
const currentPage = ref(0)
const totalPages = ref(1)

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const changePage = (page) => {
  if (page >= 0 && page < totalPages.value) {
    currentPage.value = page
  }
}

const fetchProducts = async () => {
  loading.value = true
  try {
    let url = `/products?page=${currentPage.value}&size=12`
    
    if (route.params.id) {
      url = `/products/category/${route.params.id}?page=${currentPage.value}&size=12`
    } else if (route.query.q) {
      url = `/products/search?keyword=${route.query.q}&page=${currentPage.value}&size=12`
    }
    
    const response = await api.get(url)
    products.value = response.data.content
    totalPages.value = response.data.totalPages
  } catch (error) {
    console.error('Lỗi khi lấy sản phẩm:', error)
  } finally {
    loading.value = false
  }
}

watch([() => route.params.id, () => route.query.q, currentPage], () => {
  fetchProducts()
})

onMounted(() => {
  fetchProducts()
})
</script>

<style scoped>
.product-card {
  transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}
.price {
  margin-top: 10px;
}
</style>