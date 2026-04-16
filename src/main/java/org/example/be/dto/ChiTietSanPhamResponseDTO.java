package org.example.be.dto;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class ChiTietSanPhamResponseDTO {
    private Integer id;
    private String tenSanPham;
    private String loai;
    private String mauSac;
    private String kichCo;
    private String chatLieu;
    private Integer baoHanh;
    private String xuatXu;
}