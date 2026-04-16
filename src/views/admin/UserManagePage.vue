<template>
  <div>
    <h2 class="mb-4">Quản lý người dùng</h2>
    
    <div class="card">
      <div class="card-body">
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary"></div>
          <p class="mt-2">Đang tải dữ liệu...</p>
        </div>
        <div v-else-if="users.length === 0" class="text-center py-5">
          <p>Không có người dùng nào</p>
        </div>
        <div v-else class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in users" :key="user.id">
                <td>{{ user.id }}</td>
                <td>{{ user.username }}</td>
                <td>{{ user.fullname }}</td>
                <td>{{ user.email }}</td>
                <td>{{ user.phone || '---' }}</td>
                <td>
                  <span :class="user.role === 'ADMIN' ? 'text-danger' : 'text-primary'">
                    {{ user.role === 'ADMIN' ? 'Admin' : 'Khách hàng' }}
                  </span>
                </td>
                <td>
                  <span :class="user.status ? 'text-success' : 'text-danger'">
                    {{ user.status ? 'Hoạt động' : 'Khóa' }}
                  </span>
                </td>
                <td>
                  <button v-if="user.role !== 'ADMIN'" class="btn btn-warning btn-sm" @click="toggleStatus(user)">
                    {{ user.status ? 'Khóa' : 'Mở khóa' }}
                  </button>
                  <span v-else class="text-muted">Admin</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../services/api'

const users = ref([])
const loading = ref(false)

const fetchUsers = async () => {
  loading.value = true
  try {
    const response = await api.get('/admin/users')
    users.value = response.data
  } catch (error) {
    console.error('Lỗi khi lấy người dùng:', error)
  } finally {
    loading.value = false
  }
}

const toggleStatus = async (user) => {
  if (confirm(`Bạn có chắc muốn ${user.status ? 'khóa' : 'mở khóa'} tài khoản ${user.username}?`)) {
    try {
      await api.put(`/admin/users/${user.id}/status`, { status: !user.status })
      alert('Cập nhật trạng thái thành công')
      fetchUsers()
    } catch (error) {
      alert('Cập nhật thất bại')
    }
  }
}

onMounted(() => {
  fetchUsers()
})
</script>