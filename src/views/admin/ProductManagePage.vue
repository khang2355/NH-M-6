<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Quản lý sản phẩm</h2>
      <button class="btn btn-primary" @click="openModal()">
        + Thêm sản phẩm
      </button>
    </div>
    
    <div class="card">
      <div class="card-body">
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary"></div>
          <p class="mt-2">Đang tải dữ liệu...</p>
        </div>
        <div v-else-if="products.length === 0" class="text-center py-5">
          <p>Không có sản phẩm nào</p>
          <button class="btn btn-primary btn-sm" @click="openModal()">Thêm sản phẩm đầu tiên</button>
        </div>
        <div v-else class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in products" :key="product.id">
                <td>{{ product.id }}</td>
                <td>
                  <img :src="product.imageUrl || 'https://via.placeholder.com/50'" width="50" height="50" style="object-fit: cover;">
                </td>
                <td>{{ product.name }}</td>
                <td>{{ product.categoryName }}</td>
                <td class="text-danger">{{ formatPrice(product.price) }}đ</td>
                <td>{{ product.quantity }}</td>
                <td>
                  <span :class="product.status ? 'text-success' : 'text-danger'">
                    {{ product.status ? 'Còn hàng' : 'Ngừng bán' }}
                  </span>
                </td>
                <td>
                  <button class="btn btn-warning btn-sm me-1" @click="openModal(product)">
                    Sửa
                  </button>
                  <button class="btn btn-danger btn-sm" @click="deleteProduct(product.id)">
                    Xóa
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <nav v-if="totalPages > 1" class="mt-3">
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
    </div>
    
    <!-- Modal Thêm/Sửa -->
    <div class="modal fade" :class="{ show: showModal }" tabindex="-1" style="display: block;" v-if="showModal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ editingProduct ? 'Sửa sản phẩm' : 'Thêm sản phẩm' }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveProduct">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Tên sản phẩm *</label>
                  <input type="text" v-model="form.name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Slug *</label>
                  <input type="text" v-model="form.slug" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Danh mục *</label>
                  <select v-model="form.categoryId" class="form-select" required>
                    <option value="">Chọn danh mục</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Giá *</label>
                  <input type="number" v-model="form.price" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Giá khuyến mãi</label>
                  <input type="number" v-model="form.salePrice" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Số lượng *</label>
                  <input type="number" v-model="form.quantity" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label">Hình ảnh URL</label>
                  <input type="text" v-model="form.imageUrl" class="form-control" placeholder="https://...">
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label">Mô tả</label>
                  <textarea v-model="form.description" class="form-control" rows="4"></textarea>
                </div>
              </div>
              <button type="submit" class="btn btn-primary w-100">Lưu</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-backdrop fade show" v-if="showModal"></div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../services/api'

const products = ref([])
const categories = ref([])
const currentPage = ref(0)
const totalPages = ref(1)
const showModal = ref(false)
const editingProduct = ref(null)
const loading = ref(false)

const form = reactive({
  name: '',
  slug: '',
  categoryId: '',
  price: '',
  salePrice: '',
  quantity: '',
  imageUrl: '',
  description: ''
})

const formatPrice = (price) => {
  return price?.toLocaleString('vi-VN') || 0
}

const fetchProducts = async () => {
  loading.value = true
  try {
    const response = await api.get(`/admin/products?page=${currentPage.value}&size=10`)
    products.value = response.data.content || []
    totalPages.value = response.data.totalPages || 1
    console.log('Sản phẩm:', products.value)
  } catch (error) {
    console.error('Lỗi khi lấy sản phẩm:', error)
    alert('Lỗi: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await api.get('/products/categories')
    categories.value = response.data || []
    console.log('Danh mục:', categories.value)
  } catch (error) {
    console.error('Lỗi khi lấy danh mục:', error)
  }
}

const changePage = (page) => {
  if (page >= 0 && page < totalPages.value) {
    currentPage.value = page
    fetchProducts()
  }
}

const openModal = (product = null) => {
  editingProduct.value = product
  if (product) {
    form.name = product.name
    form.slug = product.slug
    form.categoryId = product.categoryId
    form.price = product.price
    form.salePrice = product.salePrice || ''
    form.quantity = product.quantity
    form.imageUrl = product.imageUrl || ''
    form.description = product.description || ''
  } else {
    resetForm()
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingProduct.value = null
  resetForm()
}

const resetForm = () => {
  form.name = ''
  form.slug = ''
  form.categoryId = ''
  form.price = ''
  form.salePrice = ''
  form.quantity = ''
  form.imageUrl = ''
  form.description = ''
}

const saveProduct = async () => {
  try {
    if (editingProduct.value) {
      await api.put(`/admin/products/${editingProduct.value.id}`, form)
      alert('Cập nhật sản phẩm thành công')
    } else {
      await api.post('/admin/products', form)
      alert('Thêm sản phẩm thành công')
    }
    closeModal()
    fetchProducts()
  } catch (error) {
    alert(error.response?.data?.message || 'Lưu sản phẩm thất bại')
  }
}

const deleteProduct = async (id) => {
  if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
    try {
      await api.delete(`/admin/products/${id}`)
      alert('Xóa sản phẩm thành công')
      fetchProducts()
    } catch (error) {
      alert('Xóa sản phẩm thất bại')
    }
  }
}

onMounted(() => {
  fetchProducts()
  fetchCategories()
})
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0,0,0,0.5);
}
</style>