package org.example.be.service;

import org.example.be.dto.ChiTietSanPhamRequestDTO;
import org.example.be.dto.ChiTietSanPhamResponseDTO;
import java.util.List;

public interface ChiTietSanPhamService {
    List<ChiTietSanPhamResponseDTO> getAllChiTietSanPham();
    ChiTietSanPhamResponseDTO getChiTietSanPhamById(Integer id);
    ChiTietSanPhamResponseDTO createChiTietSanPham(ChiTietSanPhamRequestDTO requestDTO);
    ChiTietSanPhamResponseDTO updateChiTietSanPham(Integer id, ChiTietSanPhamRequestDTO requestDTO);
    void deleteChiTietSanPham(Integer id);
}