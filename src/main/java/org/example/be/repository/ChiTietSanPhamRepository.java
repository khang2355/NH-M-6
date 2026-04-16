package org.example.be.repository;

import org.example.be.entity.ChiTietSanPham;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.stereotype.Repository;

import java.util.List;

@Repository
public interface ChiTietSanPhamRepository extends JpaRepository<ChiTietSanPham, Integer> {

    @Query("SELECT c FROM ChiTietSanPham c LEFT JOIN FETCH c.sanPham")
    List<ChiTietSanPham> findAllWithProduct();

    List<ChiTietSanPham> findBySanPhamId(Integer sanPhamId);
}