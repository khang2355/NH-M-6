package org.example.be.controller;

import jakarta.validation.Valid;
import org.example.be.dto.BeerRequestDTO;
import org.example.be.dto.BeerResponseDTO;
import org.example.be.entity.Product;
import org.example.be.exception.BeerResponseException;
import org.example.be.repository.ProductRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.ArrayList;

@RestController
@RequestMapping("/api/products")
public class ProductController {
    @Autowired
    private ProductRepository productRepository;

    @GetMapping
    public ArrayList<Product> getAllProducts() {
        return (ArrayList<Product>) productRepository.findAll();
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<BeerResponseDTO> delete(@PathVariable("id") Integer id) {
        Product p = productRepository.findById(id).orElseThrow();
        productRepository.delete(p);
        return ResponseEntity.ok(
                new BeerResponseDTO("200",
                        "Đã xoá sản phẩm có mã là " + p.getId() +
                                " có tên là " + p.getTenSanPham()));
    }

    @PostMapping("/add")
    public ResponseEntity<BeerResponseDTO> add(@Valid @RequestBody BeerRequestDTO beerRequestDTO) {
        Product p = new Product();
        p.setTenSanPham(beerRequestDTO.getName());
        p.setGia(beerRequestDTO.getPrice());
        p.setLoai("");
        p.setSoLuong(0);
        p.setTrangThai(true);
        p.setMoTa("");

        productRepository.save(p);

        return ResponseEntity.ok(
                new BeerResponseDTO("200",
                        "Đã lưu sản phẩm mới có mã là " + p.getId() +
                                " có tên là " + p.getTenSanPham()));
    }

    @PutMapping("/update/{id}")
    public ResponseEntity<BeerResponseDTO> update(@PathVariable("id") Integer id,
                                                  @Valid @RequestBody BeerRequestDTO beerRequestDTO) {
        Product pSua = productRepository.findById(id).orElseThrow(
                () -> new BeerResponseException("Không tìm thấy sản phẩm"));

        pSua.setTenSanPham(beerRequestDTO.getName());
        pSua.setGia(beerRequestDTO.getPrice());

        productRepository.save(pSua);

        return ResponseEntity.ok(
                new BeerResponseDTO("200",
                        "Đã sửa sản phẩm có mã là " + pSua.getId() +
                                " có tên là " + pSua.getTenSanPham()));
    }
}