package org.example.be.controller;

import org.example.be.dto.ChiTietSanPhamRequestDTO;
import org.example.be.dto.ChiTietSanPhamResponseDTO;
import org.example.be.service.ChiTietSanPhamService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/chi-tiet-san-pham")
@CrossOrigin(origins = "*")
public class ChiTietSanPhamController {

    @Autowired
    private ChiTietSanPhamService chiTietSanPhamService;

    // GET: Lấy danh sách
    @GetMapping
    public ResponseEntity<List<ChiTietSanPhamResponseDTO>> getAll() {
        List<ChiTietSanPhamResponseDTO> list = chiTietSanPhamService.getAllChiTietSanPham();
        return ResponseEntity.ok(list);
    }

    // GET: Lấy theo ID
    @GetMapping("/{id}")
    public ResponseEntity<?> getById(@PathVariable Integer id) {
        try {
            ChiTietSanPhamResponseDTO dto = chiTietSanPhamService.getChiTietSanPhamById(id);
            return ResponseEntity.ok(dto);
        } catch (Exception e) {
            Map<String, String> error = new HashMap<>();
            error.put("error", e.getMessage());
            return ResponseEntity.status(HttpStatus.NOT_FOUND).body(error);
        }
    }

    // POST: Thêm mới
    @PostMapping
    public ResponseEntity<?> create(@RequestBody ChiTietSanPhamRequestDTO requestDTO) {
        try {
            System.out.println("Nhận request POST: " + requestDTO);
            ChiTietSanPhamResponseDTO created = chiTietSanPhamService.createChiTietSanPham(requestDTO);
            return ResponseEntity.status(HttpStatus.CREATED).body(created);
        } catch (Exception e) {
            e.printStackTrace();
            Map<String, String> error = new HashMap<>();
            error.put("error", e.getMessage());
            return ResponseEntity.badRequest().body(error);
        }
    }

    // PUT: Cập nhật
    @PutMapping("/{id}")
    public ResponseEntity<?> update(@PathVariable Integer id,
                                    @RequestBody ChiTietSanPhamRequestDTO requestDTO) {
        try {
            System.out.println("Nhận request PUT ID: " + id);
            System.out.println("Dữ liệu: " + requestDTO);
            ChiTietSanPhamResponseDTO updated = chiTietSanPhamService.updateChiTietSanPham(id, requestDTO);
            return ResponseEntity.ok(updated);
        } catch (Exception e) {
            e.printStackTrace();
            Map<String, String> error = new HashMap<>();
            error.put("error", e.getMessage());
            return ResponseEntity.badRequest().body(error);
        }
    }

    // DELETE: Xóa
    @DeleteMapping("/{id}")
    public ResponseEntity<?> delete(@PathVariable Integer id) {
        try {
            System.out.println("Nhận request DELETE ID: " + id);
            chiTietSanPhamService.deleteChiTietSanPham(id);
            Map<String, String> response = new HashMap<>();
            response.put("message", "Đã xóa chi tiết sản phẩm có ID: " + id);
            return ResponseEntity.ok(response);
        } catch (Exception e) {
            e.printStackTrace();
            Map<String, String> error = new HashMap<>();
            error.put("error", e.getMessage());
            return ResponseEntity.badRequest().body(error);
        }
    }
}