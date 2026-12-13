<?php
/**
 * src/Data/KhoRap.php
 * Lớp truy cập dữ liệu (PDO) cho suất chiếu, sơ đồ ghế, vé QR và thống kê của CineMini.
 */

declare(strict_types=1);

namespace App\Data;

use PDO;

class KhoRap
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function danhSachSuatChieu(?int $phimId = null, ?string $ngay = null, bool $chiDangMo = true): array
    {
        $dk = [];
        $ts = [];

        if ($chiDangMo) {
            $dk[] = "sc.trang_thai = 'dang_mo'";
            $dk[] = "sc.bat_dau >= CURDATE()";
        }
        if ($phimId !== null && $phimId > 0) {
            $dk[] = 'sc.phim_id = ?';
            $ts[] = $phimId;
        }
        if ($ngay !== null && $ngay !== '') {
            $dk[] = 'DATE(sc.bat_dau) = ?';
            $ts[] = $ngay;
        }

        $where = $dk ? 'WHERE ' . implode(' AND ', $dk) : '';

        $sql = "SELECT sc.*,
                       p.ten AS ten_phim, p.poster, p.thoi_luong, p.do_tuoi, p.mo_ta,
                       tl.ten AS ten_the_loai,
                       pc.ten AS ten_phong, pc.so_hang, pc.so_cot,
                       (SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) AS tong_ghe,
                       (SELECT COUNT(*) FROM ve v WHERE v.suat_chieu_id = sc.id) AS da_ban
                FROM suat_chieu sc
                JOIN phim p ON p.id = sc.phim_id
                JOIN the_loai tl ON tl.id = p.the_loai_id
                JOIN phong_chieu pc ON pc.id = sc.phong_chieu_id
                {$where}
                ORDER BY sc.bat_dau ASC";

        $st = $this->db->prepare($sql);
        $st->execute($ts);
        return $st->fetchAll();
    }

    public function timSuatChieu(int $suatId): ?array
    {
        $sql = "SELECT sc.*,
                       p.ten AS ten_phim, p.poster, p.thoi_luong, p.do_tuoi,
                       tl.ten AS ten_the_loai,
                       pc.ten AS ten_phong, pc.so_hang, pc.so_cot
                FROM suat_chieu sc
                JOIN phim p ON p.id = sc.phim_id
                JOIN the_loai tl ON tl.id = p.the_loai_id
                JOIN phong_chieu pc ON pc.id = sc.phong_chieu_id
                WHERE sc.id = ?";

        $st = $this->db->prepare($sql);
        $st->execute([$suatId]);
        $row = $st->fetch();
        return $row !== false ? $row : null;
    }

    public function soDoGhe(int $suatId, ?int $uid = null): array
    {
        $suat = $this->timSuatChieu($suatId);
        if ($suat === null) {
            return ['suat' => null, 'ghe' => [], 'giay_con_lai' => 0];
        }

        $sql = "SELECT g.id, g.hang_chu, g.so_cot, g.ma_ghe, g.hang_ve_id,
                       hv.ten AS ten_hang, hv.ma_mau, hv.gia_phu_thu,
                       (? + hv.gia_phu_thu) AS gia_ve,
                       v.id AS ve_id,
                       gg.nguoi_dung_id AS giu_boi_id,
                       TIMESTAMPDIFF(SECOND, NOW(), gg.het_han) AS giay_con_lai
                FROM ghe g
                JOIN hang_ve hv ON hv.id = g.hang_ve_id
                LEFT JOIN ve v ON v.ghe_id = g.id AND v.suat_chieu_id = ?
                LEFT JOIN giu_ghe gg ON gg.ghe_id = g.id AND gg.suat_chieu_id = ? AND gg.het_han >= NOW()
                WHERE g.phong_chieu_id = ?
                ORDER BY g.hang_chu ASC, g.so_cot ASC";

        $st = $this->db->prepare($sql);
        $st->execute([
            (int)$suat['gia_co_ban'],
            $suatId,
            $suatId,
            (int)$suat['phong_chieu_id'],
        ]);

        $dsGhe = [];
        $maxConLai = 0;
        foreach ($st->fetchAll() as $r) {
            $trangThai = 'trong';
            if ($r['ve_id'] !== null) {
                $trangThai = 'da_ban';
            } elseif ($r['giu_boi_id'] !== null) {
                if ($uid !== null && (int)$r['giu_boi_id'] === $uid) {
                    $trangThai = 'dang_giu_boi_toi';
                    $maxConLai = max($maxConLai, (int)($r['giay_con_lai'] ?? 0));
                } else {
                    $trangThai = 'dang_giu';
                }
            }

            $dsGhe[] = [
                'id'           => (int)$r['id'],
                'hang_chu'     => $r['hang_chu'],
                'so_cot'       => (int)$r['so_cot'],
                'ma_ghe'       => $r['ma_ghe'],
                'hang_ve_id'   => (int)$r['hang_ve_id'],
                'ten_hang'     => $r['ten_hang'],
                'ma_mau'       => $r['ma_mau'],
                'gia_ve'       => (int)$r['gia_ve'],
                'trang_thai'   => $trangThai,
                'giay_con_lai' => $trangThai === 'dang_giu_boi_toi' ? max(0, (int)$r['giay_con_lai']) : 0,
            ];
        }

        return [
            'suat'         => $suat,
            'ghe'          => $dsGhe,
            'giay_con_lai' => $maxConLai,
        ];
    }

    public function veCuaNguoiDung(int $uid): array
    {
        $sql = "SELECT v.id, v.ma_ve, v.gia_ve, v.da_soat_luc,
                       dv.ma_don, dv.ngay_dat, dv.phuong_thuc, dv.trang_thai AS trang_thai_don,
                       sc.id AS suat_chieu_id, sc.bat_dau, sc.ket_thuc,
                       p.ten AS ten_phim, p.poster, p.do_tuoi,
                       pc.ten AS ten_phong,
                       g.ma_ghe, hv.ten AS ten_hang
                FROM ve v
                JOIN don_ve dv ON dv.id = v.don_ve_id
                JOIN suat_chieu sc ON sc.id = v.suat_chieu_id
                JOIN phim p ON p.id = sc.phim_id
                JOIN phong_chieu pc ON pc.id = sc.phong_chieu_id
                JOIN ghe g ON g.id = v.ghe_id
                JOIN hang_ve hv ON hv.id = g.hang_ve_id
                WHERE v.nguoi_dung_id = ?
                ORDER BY sc.bat_dau DESC, v.id DESC";

        $st = $this->db->prepare($sql);
        $st->execute([$uid]);
        return $st->fetchAll();
    }

    public function timDonTheoMa(string $maDon, int $uid): ?array
    {
        $sql = "SELECT dv.*, sc.bat_dau, p.ten AS ten_phim, p.poster, p.do_tuoi, pc.ten AS ten_phong,
                       GROUP_CONCAT(g.ma_ghe ORDER BY g.hang_chu, g.so_cot SEPARATOR ', ') AS danh_sach_ghe
                FROM don_ve dv
                JOIN suat_chieu sc ON sc.id = dv.suat_chieu_id
                JOIN phim p ON p.id = sc.phim_id
                JOIN phong_chieu pc ON pc.id = sc.phong_chieu_id
                JOIN ve v ON v.don_ve_id = dv.id
                JOIN ghe g ON g.id = v.ghe_id
                WHERE dv.ma_don = ? AND dv.nguoi_dung_id = ?
                GROUP BY dv.id";
        $st = $this->db->prepare($sql);
        $st->execute([$maDon, $uid]);
        $row = $st->fetch();
        return $row !== false ? $row : null;
    }

    public function lichSuSoatVe(?int $suatId = null, int $limit = 15): array
    {
        $where = $suatId ? 'WHERE l.suat_chieu_id = ?' : '';
        $ts = $suatId ? [$suatId] : [];
        $ts[] = $limit;

        $sql = "SELECT l.*, nd.ho_ten AS ten_nhan_vien,
                       g.ma_ghe, kh.ho_ten AS ten_khach
                FROM luot_soat_ve l
                JOIN nguoi_dung nd ON nd.id = l.nhan_vien_id
                LEFT JOIN ve v ON v.id = l.ve_id
                LEFT JOIN ghe g ON g.id = v.ghe_id
                LEFT JOIN nguoi_dung kh ON kh.id = v.nguoi_dung_id
                {$where}
                ORDER BY l.thoi_gian DESC, l.id DESC
                LIMIT ?";

        $st = $this->db->prepare($sql);
        $st->execute($ts);
        return $st->fetchAll();
    }

    public function thongKeTongQuan(string $tuNgay, string $denNgay): array
    {
        $tu = $tuNgay . ' 00:00:00';
        $den = $denNgay . ' 23:59:59';

        $sqlSuat = "SELECT sc.id, sc.bat_dau, p.ten AS ten_phim, pc.ten AS ten_phong,
                           (SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) AS tong_ghe,
                           COUNT(dv.id) AS so_ve_ban,
                           SUM(CASE WHEN dv.id IS NOT NULL AND v.da_soat_luc IS NOT NULL THEN 1 ELSE 0 END) AS so_da_soat,
                           COALESCE(SUM(CASE WHEN dv.id IS NOT NULL THEN v.gia_ve ELSE 0 END), 0) AS doanh_thu
                    FROM suat_chieu sc
                    JOIN phim p ON p.id = sc.phim_id
                    JOIN phong_chieu pc ON pc.id = sc.phong_chieu_id
                    LEFT JOIN ve v ON v.suat_chieu_id = sc.id
                    LEFT JOIN don_ve dv ON dv.id = v.don_ve_id AND dv.trang_thai = 'da_thanh_toan'
                    WHERE sc.bat_dau BETWEEN ? AND ?
                    GROUP BY sc.id, sc.bat_dau, p.ten, pc.ten, pc.id
                    ORDER BY sc.bat_dau ASC";
        $st = $this->db->prepare($sqlSuat);
        $st->execute([$tu, $den]);
        $theoSuat = $st->fetchAll();

        $sqlHang = "SELECT hv.id, hv.ten, hv.ma_mau,
                           COUNT(dv.id) AS so_ve,
                           COALESCE(SUM(CASE WHEN dv.id IS NOT NULL THEN v.gia_ve ELSE 0 END), 0) AS doanh_thu
                    FROM hang_ve hv
                    LEFT JOIN ghe g ON g.hang_ve_id = hv.id
                    LEFT JOIN ve v ON v.ghe_id = g.id
                    LEFT JOIN don_ve dv ON dv.id = v.don_ve_id AND dv.trang_thai = 'da_thanh_toan'
                    LEFT JOIN suat_chieu sc ON sc.id = v.suat_chieu_id AND sc.bat_dau BETWEEN ? AND ?
                    WHERE v.id IS NULL OR sc.id IS NOT NULL
                    GROUP BY hv.id, hv.ten, hv.ma_mau
                    ORDER BY hv.id ASC";
        $stHang = $this->db->prepare($sqlHang);
        $stHang->execute([$tu, $den]);
        $theoHang = $stHang->fetchAll();

        $sqlVao = "SELECT v.ma_ve, v.da_soat_luc, g.ma_ghe, hv.ten AS ten_hang,
                          nd.ho_ten AS ten_khach, nd.email, p.ten AS ten_phim, sc.bat_dau
                   FROM ve v
                   JOIN ghe g ON g.id = v.ghe_id
                   JOIN hang_ve hv ON hv.id = g.hang_ve_id
                   JOIN nguoi_dung nd ON nd.id = v.nguoi_dung_id
                   JOIN suat_chieu sc ON sc.id = v.suat_chieu_id
                   JOIN phim p ON p.id = sc.phim_id
                   WHERE v.da_soat_luc IS NOT NULL AND sc.bat_dau BETWEEN ? AND ?
                   ORDER BY v.da_soat_luc DESC
                   LIMIT 50";
        $stVao = $this->db->prepare($sqlVao);
        $stVao->execute([$tu, $den]);
        $khachVaoCua = $stVao->fetchAll();

        $tongDoanhThu = 0;
        $tongVeBan = 0;
        $tongDaSoat = 0;
        $tongGhe = 0;
        foreach ($theoSuat as &$s) {
            $s['doanh_thu'] = (int)$s['doanh_thu'];
            $s['so_ve_ban'] = (int)$s['so_ve_ban'];
            $s['so_da_soat'] = (int)$s['so_da_soat'];
            $s['tong_ghe'] = (int)$s['tong_ghe'];
            $s['ty_le_lap_day'] = $s['tong_ghe'] > 0 ? round(($s['so_ve_ban'] / $s['tong_ghe']) * 100, 1) : 0.0;

            $tongDoanhThu += $s['doanh_thu'];
            $tongVeBan += $s['so_ve_ban'];
            $tongDaSoat += $s['so_da_soat'];
            $tongGhe += $s['tong_ghe'];
        }
        unset($s);

        return [
            'chi_so' => [
                'tong_doanh_thu' => $tongDoanhThu,
                'tong_ve_ban'    => $tongVeBan,
                'tong_da_soat'   => $tongDaSoat,
                'ty_le_lap_day'  => $tongGhe > 0 ? round(($tongVeBan / $tongGhe) * 100, 1) : 0.0,
            ],
            'theo_suat'     => $theoSuat,
            'theo_hang'     => $theoHang,
            'khach_vao_cua' => $khachVaoCua,
        ];
    }

    public function danhSachPhongChieu(): array
    {
        return $this->db->query('SELECT * FROM phong_chieu ORDER BY id ASC')->fetchAll();
    }

    public function danhSachPhimNgan(): array
    {
        return $this->db->query("SELECT id, ten FROM phim WHERE trang_thai != 'ngung_chieu' ORDER BY id DESC")->fetchAll();
    }

    public function themSuatChieu(int $phimId, int $phongId, string $batDau, string $ketThuc, int $giaCoBan): int
    {
        $st = $this->db->prepare(
            "INSERT INTO suat_chieu (phim_id, phong_chieu_id, bat_dau, ket_thuc, gia_co_ban, trang_thai)
             VALUES (?, ?, ?, ?, ?, 'dang_mo')"
        );
        $st->execute([$phimId, $phongId, $batDau, $ketThuc, $giaCoBan]);
        return (int)$this->db->lastInsertId();
    }
}
