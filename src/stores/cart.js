import { defineStore } from 'pinia'
import api from '../services/api'  // Sửa từ service thành services

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    loading: false
  }),

  getters: {
    totalItems: (state) => state.items.reduce((sum, item) => sum + item.quantity, 0),
    totalPrice: (state) => state.items.reduce((sum, item) => sum + (item.price * item.quantity), 0)
  },

  actions: {
    async fetchCart() {
      const token = localStorage.getItem('token')
      if (!token) return
      
      this.loading = true
      try {
        const response = await api.get('/cart')
        this.items = response.data
      } catch (error) {
        console.error('Lỗi khi lấy giỏ hàng:', error)
      } finally {
        this.loading = false
      }
    },

    async addToCart(productId, quantity = 1) {
      try {
        await api.post('/cart/add', null, { params: { productId, quantity } })
        await this.fetchCart()
        return { success: true }
      } catch (error) {
        return { 
          success: false, 
          message: error.response?.data?.message || 'Thêm vào giỏ thất bại' 
        }
      }
    },

    async updateQuantity(productId, quantity) {
      try {
        await api.put('/cart/update', null, { params: { productId, quantity } })
        await this.fetchCart()
      } catch (error) {
        console.error('Lỗi khi cập nhật số lượng:', error)
      }
    },

    async removeItem(productId) {
      try {
        await api.delete(`/cart/remove/${productId}`)
        await this.fetchCart()
      } catch (error) {
        console.error('Lỗi khi xóa sản phẩm:', error)
      }
    },

    async clearCart() {
      try {
        await api.delete('/cart/clear')
        this.items = []
      } catch (error) {
        console.error('Lỗi khi xóa giỏ hàng:', error)
      }
    }
  }
})