<?php
/**
 * src/Services/DatVeService.php
 * Nghiệp vụ cốt lõi của CineMini (LTW08): giữ ghế 10 phút, xác nhận đặt vé QR và soát vé 1 lần.
 */

declare(strict_types=1);

namespace App\Services;

use PDO;
use PDOException;
use Throwable;

class DatVeService
{
    public const TOI_DA_GHE = 6;
    public const PHUT_GIU_GHE = 10;

    public function __construct(private PDO $db)
    {
    }

    public function giuGhe(int $suatId, int $gheId, int $uid): array
    {
        try {
            $this->db->beginTransaction();

            $stSuat = $this->db->prepare("SELECT id, phong_chieu_id, trang_thai FROM suat_chieu WHERE id = ?");
            $stSuat->execute([$suatId]);
            $suat = $stSuat->fetch();
            if (!$suat || $suat['trang_thai'] !== 'dang_mo') {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu không tồn tại hoặc đã đóng.'];
            }

            $stGhe = $this->db->prepare("SELECT id FROM ghe WHERE id = ? AND phong_chieu_id = ?");
            $stGhe->execute([$gheId, (int)$suat['phong_chieu_id']]);
            if ($stGhe->fetch() === false) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Ghế không thuộc phòng chiếu này.'];
            }

            $stVe = $this->db->prepare("SELECT id FROM ve WHERE suat_chieu_id = ? AND ghe_id = ?");
            $stVe->execute([$suatId, $gheId]);
            if ($stVe->fetch() !== false) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Ghế này đã được bán.'];
            }

            $this->db->prepare("DELETE FROM giu_ghe WHERE suat_chieu_id = ? AND het_han < NOW()")
                     ->execute([$suatId]);

            $stCuaToi = $this->db->prepare(
                "SELECT TIMESTAMPDIFF(SECOND, NOW(), het_han) AS giay
                 FROM giu_ghe WHERE suat_chieu_id = ? AND ghe_id = ? AND nguoi_dung_id = ?"
            );
            $stCuaToi->execute([$suatId, $gheId, $uid]);
            $existing = $stCuaToi->fetch();
            if ($existing !== false) {
                $this->db->commit();
                return [
                    'thanh_cong'   => true,
                    'thong_bao'    => 'Ghế đang được giữ cho bạn.',
                    'giay_con_lai' => max(0, (int)$existing['giay']),
                ];
            }

            $stDem = $this->db->prepare(
                "SELECT COUNT(*) FROM giu_ghe WHERE suat_chieu_id = ? AND nguoi_dung_id = ? AND het_han >= NOW()"
            );
            $stDem->execute([$suatId, $uid]);
            if ((int)$stDem->fetchColumn() >= self::TOI_DA_GHE) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Mỗi lượt chỉ được chọn tối đa ' . self::TOI_DA_GHE . ' ghế.'];
            }

            $this->db->prepare(
                "INSERT INTO giu_ghe (suat_chieu_id, ghe_id, nguoi_dung_id, het_han)
                 VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))"
            )->execute([$suatId, $gheId, $uid, self::PHUT_GIU_GHE]);

            $this->db->commit();
            return [
                'thanh_cong'   => true,
                'thong_bao'    => 'Đã giữ ghế trong 10 phút.',
                'giay_con_lai' => self::PHUT_GIU_GHE * 60,
            ];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if (($e->errorInfo[1] ?? 0) === 1062) {
                return ['thanh_cong' => false, 'thong_bao' => 'Ghế này vừa được người khác giữ!'];
            }
            throw $e;
        }
    }

    public function boGiuGhe(int $suatId, int $gheId, int $uid): bool
    {
        $st = $this->db->prepare("DELETE FROM giu_ghe WHERE suat_chieu_id = ? AND ghe_id = ? AND nguoi_dung_id = ?");
        $st->execute([$suatId, $gheId, $uid]);
        return $st->rowCount() > 0;
    }

    public function xacNhanDatVe(int $suatId, int $uid, array $gheIds, string $phuongThuc = 'gia_lap_online'): array
    {
        $gheIds = array_values(array_unique(array_filter(array_map('intval', $gheIds), fn($id) => $id > 0)));
        if (empty($gheIds)) {
            return ['thanh_cong' => false, 'thong_bao' => 'Vui lòng chọn ít nhất 1 ghế.'];
        }
        if (count($gheIds) > self::TOI_DA_GHE) {
            return ['thanh_cong' => false, 'thong_bao' => 'Chỉ được đặt tối đa ' . self::TOI_DA_GHE . ' ghế mỗi lần.'];
        }
        if (!in_array($phuongThuc, ['vietqr', 'gia_lap_online', 'tai_quay'], true)) {
            $phuongThuc = 'vietqr';
        }
        $trangThaiDon = $phuongThuc === 'vietqr' ? 'cho_thanh_toan' : 'da_thanh_toan';

        try {
            $this->db->beginTransaction();

            $stSuat = $this->db->prepare("SELECT id, phong_chieu_id, gia_co_ban, trang_thai FROM suat_chieu WHERE id = ?");
            $stSuat->execute([$suatId]);
            $suat = $stSuat->fetch();
            if (!$suat || $suat['trang_thai'] !== 'dang_mo') {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu không khả dụng.'];
            }

            $this->db->prepare("DELETE FROM giu_ghe WHERE suat_chieu_id = ? AND het_han < NOW()")
                     ->execute([$suatId]);

            $placeholders = implode(',', array_fill(0, count($gheIds), '?'));
            $stGhe = $this->db->prepare(
                "SELECT g.id, g.ma_ghe, hv.gia_phu_thu,
                        v.id AS da_ban_id,
                        gg.nguoi_dung_id AS giu_boi_id
                 FROM ghe g
                 JOIN hang_ve hv ON hv.id = g.hang_ve_id
                 LEFT JOIN ve v ON v.ghe_id = g.id AND v.suat_chieu_id = ?
                 LEFT JOIN giu_ghe gg ON gg.ghe_id = g.id AND gg.suat_chieu_id = ? AND gg.het_han >= NOW()
                 WHERE g.phong_chieu_id = ? AND g.id IN ({$placeholders})
                 FOR UPDATE"
            );
            $stGhe->execute([$suatId, $suatId, (int)$suat['phong_chieu_id'], ...$gheIds]);
            $dsGhe = $stGhe->fetchAll();

            if (count($dsGhe) !== count($gheIds)) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Có ghế không hợp lệ.'];
            }

            $tongTien = 0;
            $chiTiet = [];
            foreach ($dsGhe as $g) {
                if ($g['da_ban_id'] !== null) {
                    $this->db->rollBack();
                    return ['thanh_cong' => false, 'thong_bao' => "Ghế {$g['ma_ghe']} đã có người mua."];
                }
                if ($g['giu_boi_id'] !== null && (int)$g['giu_boi_id'] !== $uid) {
                    $this->db->rollBack();
                    return ['thanh_cong' => false, 'thong_bao' => "Ghế {$g['ma_ghe']} đang được người khác giữ."];
                }
                $giaVe = (int)$suat['gia_co_ban'] + (int)$g['gia_phu_thu'];
                $tongTien += $giaVe;
                $chiTiet[] = ['ghe_id' => (int)$g['id'], 'gia_ve' => $giaVe];
            }

            $maDon = 'CM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $this->db->prepare(
                "INSERT INTO don_ve (nguoi_dung_id, suat_chieu_id, ma_don, tong_tien, phuong_thuc, trang_thai)
                 VALUES (?, ?, ?, ?, ?, ?)"
            )->execute([$uid, $suatId, $maDon, $tongTien, $phuongThuc, $trangThaiDon]);
            $donVeId = (int)$this->db->lastInsertId();

            $stVe = $this->db->prepare(
                "INSERT INTO ve (don_ve_id, suat_chieu_id, ghe_id, nguoi_dung_id, ma_ve, gia_ve)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            foreach ($chiTiet as $ct) {
                $stVe->execute([$donVeId, $suatId, $ct['ghe_id'], $uid, bin2hex(random_bytes(16)), $ct['gia_ve']]);
            }

            $this->db->prepare("DELETE FROM giu_ghe WHERE suat_chieu_id = ? AND ghe_id IN ({$placeholders})")
                     ->execute([$suatId, ...$gheIds]);

            $this->db->commit();
            return [
                'thanh_cong' => true,
                'thong_bao'  => $trangThaiDon === 'cho_thanh_toan'
                    ? "Đã tạo đơn #{$maDon}. Vui lòng quét mã VietQR để hoàn tất thanh toán."
                    : "Đặt vé thành công! Mã đơn: {$maDon}",
                'ma_don'     => $maDon,
                'don_ve_id'  => $donVeId,
                'trang_thai' => $trangThaiDon,
                'tong_tien'  => $tongTien,
            ];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if (($e->errorInfo[1] ?? 0) === 1062) {
                return ['thanh_cong' => false, 'thong_bao' => 'Một trong các ghế vừa được người khác đặt trước.'];
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function xacNhanThanhToanVietQR(string $maDon, ?int $soTienThucNhan = null): array
    {
        return $this->capNhatThanhToanVietQR(trim($maDon), $soTienThucNhan);
    }

    private function capNhatThanhToanVietQR(string $maDon, ?int $soTienThucNhan): array
    {
        if ($maDon === '') {
            return ['thanh_cong' => false, 'thong_bao' => 'Thiếu mã đơn hàng.'];
        }
        try {
            $this->db->beginTransaction();
            $st = $this->db->prepare("SELECT id, tong_tien, trang_thai FROM don_ve WHERE ma_don = ? FOR UPDATE");
            $st->execute([$maDon]);
            $don = $st->fetch();
            if (!$don) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy mã đơn hàng.'];
            }
            if ($don['trang_thai'] === 'da_thanh_toan') {
                $this->db->commit();
                return ['thanh_cong' => true, 'thong_bao' => 'Đơn vé đã được xác nhận thanh toán trước đó.', 'da_xu_ly' => true];
            }
            if ($don['trang_thai'] === 'da_huy') {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Đơn vé đã bị hủy.'];
            }
            if ($soTienThucNhan !== null && $soTienThucNhan < (int)$don['tong_tien']) {
                $this->db->rollBack();
                return ['thanh_cong' => false, 'thong_bao' => 'Số tiền chuyển khoản chưa đủ theo giá trị đơn.'];
            }
            $this->db->prepare("UPDATE don_ve SET trang_thai = 'da_thanh_toan' WHERE id = ? AND trang_thai = 'cho_thanh_toan'")
                     ->execute([(int)$don['id']]);
            $this->db->commit();
            return ['thanh_cong' => true, 'thong_bao' => 'Xác nhận thanh toán VietQR thành công!'];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function soatVe(int $suatId, string $maVe, int $nhanVienId): array
    {
        $maVe = strtolower(trim($maVe));
        if ($maVe === '') {
            return ['hop_le' => false, 'trang_thai' => 'khong_ton_tai', 'thong_bao' => 'Vui lòng nhập hoặc quét mã vé.'];
        }

        $stUpd = $this->db->prepare(
            "UPDATE ve v
             JOIN don_ve dv ON dv.id = v.don_ve_id
             SET v.da_soat_luc = NOW(), v.nguoi_soat_id = ?
             WHERE v.ma_ve = ? AND v.suat_chieu_id = ? AND v.da_soat_luc IS NULL AND dv.trang_thai = 'da_thanh_toan'"
        );
        $stUpd->execute([$nhanVienId, $maVe, $suatId]);

        if ($stUpd->rowCount() === 1) {
            $stInfo = $this->db->prepare(
                "SELECT v.id, v.ma_ve, v.da_soat_luc, g.ma_ghe, hv.ten AS ten_hang,
                        nd.ho_ten AS ten_khach, p.ten AS ten_phim
                 FROM ve v
                 JOIN ghe g ON g.id = v.ghe_id
                 JOIN hang_ve hv ON hv.id = g.hang_ve_id
                 JOIN nguoi_dung nd ON nd.id = v.nguoi_dung_id
                 JOIN suat_chieu sc ON sc.id = v.suat_chieu_id
                 JOIN phim p ON p.id = sc.phim_id
                 WHERE v.ma_ve = ?"
            );
            $stInfo->execute([$maVe]);
            $info = $stInfo->fetch();

            $this->db->prepare(
                "INSERT INTO luot_soat_ve (ve_id, suat_chieu_id, ma_ve_nhap, nhan_vien_id, ket_qua, ghi_chu)
                 VALUES (?, ?, ?, ?, 'hop_le', ?)"
            )->execute([(int)$info['id'], $suatId, $maVe, $nhanVienId, "Ghế {$info['ma_ghe']} - {$info['ten_khach']}"]);

            return [
                'hop_le'     => true,
                'trang_thai' => 'hop_le',
                'thong_bao'  => "VÉ HỢP LỆ — Mời khách vào rạp (Ghế {$info['ma_ghe']})",
                'chi_tiet'   => $info,
            ];
        }

        $stCheck = $this->db->prepare(
            "SELECT v.id, v.suat_chieu_id, v.da_soat_luc, g.ma_ghe, nd.ho_ten AS ten_khach,
                    sc.bat_dau, p.ten AS ten_phim
             FROM ve v
             JOIN ghe g ON g.id = v.ghe_id
             JOIN nguoi_dung nd ON nd.id = v.nguoi_dung_id
             JOIN suat_chieu sc ON sc.id = v.suat_chieu_id
             JOIN phim p ON p.id = sc.phim_id
             WHERE v.ma_ve = ?"
        );
        $stCheck->execute([$maVe]);
        $row = $stCheck->fetch();

        if ($row === false) {
            $this->db->prepare(
                "INSERT INTO luot_soat_ve (ve_id, suat_chieu_id, ma_ve_nhap, nhan_vien_id, ket_qua, ghi_chu)
                 VALUES (NULL, ?, ?, ?, 'khong_ton_tai', 'Mã vé không tồn tại')"
            )->execute([$suatId, $maVe, $nhanVienId]);

            return ['hop_le' => false, 'trang_thai' => 'khong_ton_tai', 'thong_bao' => 'VÉ KHÔNG TỒN TẠI — Mã QR không khớp hệ thống.'];
        }

        if ((int)$row['suat_chieu_id'] !== $suatId) {
            $ghiChu = "Vé thuộc suất {$row['ten_phim']} lúc {$row['bat_dau']}";
            $this->db->prepare(
                "INSERT INTO luot_soat_ve (ve_id, suat_chieu_id, ma_ve_nhap, nhan_vien_id, ket_qua, ghi_chu)
                 VALUES (?, ?, ?, ?, 'sai_suat', ?)"
            )->execute([(int)$row['id'], $suatId, $maVe, $nhanVienId, $ghiChu]);

            return ['hop_le' => false, 'trang_thai' => 'sai_suat', 'thong_bao' => "VÉ SAI SUẤT CHIẾU — {$ghiChu}.", 'chi_tiet' => $row];
        }

        $ghiChu = "Đã soát lúc {$row['da_soat_luc']}";
        $this->db->prepare(
            "INSERT INTO luot_soat_ve (ve_id, suat_chieu_id, ma_ve_nhap, nhan_vien_id, ket_qua, ghi_chu)
             VALUES (?, ?, ?, ?, 'da_dung', ?)"
        )->execute([(int)$row['id'], $suatId, $maVe, $nhanVienId, $ghiChu]);

        return ['hop_le' => false, 'trang_thai' => 'da_dung', 'thong_bao' => "VÉ ĐÃ ĐƯỢC SỬ DỤNG — {$ghiChu} (Ghế {$row['ma_ghe']}).", 'chi_tiet' => $row];
    }
}
