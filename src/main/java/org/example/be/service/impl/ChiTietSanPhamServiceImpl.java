package org.example.be.service.impl;

import org.example.be.dto.ChiTietSanPhamRequestDTO;
import org.example.be.dto.ChiTietSanPhamResponseDTO;
import org.example.be.entity.ChiTietSanPham;
import org.example.be.entity.Product;
import org.example.be.exception.BeerResponseException;
import org.example.be.repository.ChiTietSanPhamRepository;
import org.example.be.repository.ProductRepository;
import org.example.be.service.ChiTietSanPhamService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.List;
import java.util.stream.Collectors;

@Service
@Transactional
public class ChiTietSanPhamServiceImpl implements ChiTietSanPhamService {

    @Autowired
    private ChiTietSanPhamRepository chiTietSanPhamRepository;

    @Autowired
    private ProductRepository productRepository;

    @Override
    public List<ChiTietSanPhamResponseDTO> getAllChiTietSanPham() {
        List<ChiTietSanPham> list = chiTietSanPhamRepository.findAllWithProduct();
        return list.stream()
                .map(this::convertToResponseDTO)
                .collect(Collectors.toList());
    }

    @Override
    public ChiTietSanPhamResponseDTO getChiTietSanPhamById(Integer id) {
        ChiTietSanPham chiTiet = chiTietSanPhamRepository.findById(id)
                .orElseThrow(() -> new BeerResponseException("Không tìm thấy chi tiết sản phẩm với ID: " + id));
        return convertToResponseDTO(chiTiet);
    }

    @Override
    public ChiTietSanPhamResponseDTO createChiTietSanPham(ChiTietSanPhamRequestDTO requestDTO) {
        System.out.println("createChiTietSanPham: " + requestDTO);

        // Kiểm tra dữ liệu
        if (requestDTO.getSanPhamId() == null) {
            throw new BeerResponseException("sanPhamId không được để trống");
        }

        // Kiểm tra sản phẩm tồn tại
        Product product = productRepository.findById(requestDTO.getSanPhamId())
                .orElseThrow(() -> new BeerResponseException("Không tìm thấy sản phẩm với ID: " + requestDTO.getSanPhamId()));

        // Tạo mới
        ChiTietSanPham chiTiet = new ChiTietSanPham();
        chiTiet.setSanPhamId(requestDTO.getSanPhamId());
        chiTiet.setMauSac(requestDTO.getMauSac());
        chiTiet.setKichCo(requestDTO.getKichCo());
        chiTiet.setChatLieu(requestDTO.getChatLieu());
        chiTiet.setBaoHanh(requestDTO.getBaoHanh());
        chiTiet.setXuatXu(requestDTO.getXuatXu());

        ChiTietSanPham saved = chiTietSanPhamRepository.save(chiTiet);
        saved.setSanPham(product);

        return convertToResponseDTO(saved);
    }

    @Override
    public ChiTietSanPhamResponseDTO updateChiTietSanPham(Integer id, ChiTietSanPhamRequestDTO requestDTO) {
        System.out.println("updateChiTietSanPham ID: " + id + ", data: " + requestDTO);

        // Kiểm tra tồn tại
        ChiTietSanPham chiTiet = chiTietSanPhamRepository.findById(id)
                .orElseThrow(() -> new BeerResponseException("Không tìm thấy chi tiết sản phẩm với ID: " + id));

        // Kiểm tra sản phẩm tồn tại
        Product product = productRepository.findById(requestDTO.getSanPhamId())
                .orElseThrow(() -> new BeerResponseException("Không tìm thấy sản phẩm với ID: " + requestDTO.getSanPhamId()));

        // Cập nhật
        chiTiet.setSanPhamId(requestDTO.getSanPhamId());
        chiTiet.setMauSac(requestDTO.getMauSac());
        chiTiet.setKichCo(requestDTO.getKichCo());
        chiTiet.setChatLieu(requestDTO.getChatLieu());
        chiTiet.setBaoHanh(requestDTO.getBaoHanh());
        chiTiet.setXuatXu(requestDTO.getXuatXu());

        ChiTietSanPham updated = chiTietSanPhamRepository.save(chiTiet);
        updated.setSanPham(product);

        return convertToResponseDTO(updated);
    }

    @Override
    public void deleteChiTietSanPham(Integer id) {
        System.out.println("deleteChiTietSanPham ID: " + id);

        ChiTietSanPham chiTiet = chiTietSanPhamRepository.findById(id)
                .orElseThrow(() -> new BeerResponseException("Không tìm thấy chi tiết sản phẩm với ID: " + id));

        chiTietSanPhamRepository.delete(chiTiet);
        System.out.println("Đã xóa thành công ID: " + id);
    }

    private ChiTietSanPhamResponseDTO convertToResponseDTO(ChiTietSanPham chiTiet) {
        ChiTietSanPhamResponseDTO dto = new ChiTietSanPhamResponseDTO();
        dto.setId(chiTiet.getId());
        dto.setMauSac(chiTiet.getMauSac());
        dto.setKichCo(chiTiet.getKichCo());
        dto.setChatLieu(chiTiet.getChatLieu());
        dto.setBaoHanh(chiTiet.getBaoHanh());
        dto.setXuatXu(chiTiet.getXuatXu());

        if (chiTiet.getSanPham() != null) {
            dto.setTenSanPham(chiTiet.getSanPham().getTenSanPham());
            dto.setLoai(chiTiet.getSanPham().getLoai());
        }

        return dto;
    }
}