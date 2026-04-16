package org.example.be.entity;

import jakarta.persistence.*;
import lombok.Getter;
import lombok.Setter;

@Entity
@Getter
@Setter
@Table(name = "chi_tiet_san_pham")
public class ChiTietSanPham {
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Integer id;

    @Column(name = "san_pham_id")
    private Integer sanPhamId;

    @Column(name = "mau_sac", length = 50)
    private String mauSac;

    @Column(name = "kich_co", length = 50)
    private String kichCo;

    @Column(name = "chat_lieu", length = 100)
    private String chatLieu;

    @Column(name = "bao_hanh")
    private Integer baoHanh;

    @Column(name = "xuat_xu", length = 100)
    private String xuatXu;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "san_pham_id", insertable = false, updatable = false)
    private Product sanPham;
}