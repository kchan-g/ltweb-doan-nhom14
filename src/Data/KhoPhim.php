<?php
/**
 * src/Data/KhoPhim.php
 * Lớp truy cập dữ liệu (PDO) cho Phim & Thể loại của CineMini.
 */

declare(strict_types=1);

namespace App\Data;

use PDO;

class KhoPhim
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function danhSachTheLoai(): array
    {
        return $this->db->query('SELECT * FROM the_loai ORDER BY ten ASC')->fetchAll();
    }

    private function dieuKien(array $loc): array
    {
        $dk = [];
        $ts = [];

        if (($loc['q'] ?? '') !== '') {
            $dk[] = '(p.ten LIKE ? OR p.dao_dien LIKE ?)';
            $kw = '%' . addcslashes($loc['q'], '%_\\') . '%';
            $ts[] = $kw;
            $ts[] = $kw;
        }
        if (!empty($loc['tl'])) {
            $dk[] = 'p.the_loai_id = ?';
            $ts[] = (int)$loc['tl'];
        }
        if (!empty($loc['do_tuoi']) && in_array($loc['do_tuoi'], ['P', 'K', 'T13', 'T16', 'T18'], true)) {
            $dk[] = 'p.do_tuoi = ?';
            $ts[] = $loc['do_tuoi'];
        }
        if (!empty($loc['trang_thai']) && in_array($loc['trang_thai'], ['dang_chieu', 'sap_chieu', 'ngung_chieu'], true)) {
            $dk[] = 'p.trang_thai = ?';
            $ts[] = $loc['trang_thai'];
        }

        $where = $dk ? 'WHERE ' . implode(' AND ', $dk) : '';
        return [$where, $ts];
    }

    public function dem(array $loc): int
    {
        [$where, $ts] = $this->dieuKien($loc);
        $st = $this->db->prepare("SELECT COUNT(*) FROM phim p {$where}");
        $st->execute($ts);
        return (int)$st->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function trang(array $loc, string $sx, int $soDong, int $boQua): array
    {
        [$where, $ts] = $this->dieuKien($loc);
        $orderBy = match ($sx) {
            'ten'       => 'p.ten ASC, p.id DESC',
            'thoi-luong'=> 'p.thoi_luong DESC, p.id DESC',
            'cu'        => 'p.ngay_khoi_chieu ASC, p.id ASC',
            default     => 'p.ngay_khoi_chieu DESC, p.id DESC',
        };

        $sql = "SELECT p.*, tl.ten AS ten_the_loai
                FROM phim p
                JOIN the_loai tl ON tl.id = p.the_loai_id
                {$where}
                ORDER BY {$orderBy}
                LIMIT ? OFFSET ?";

        $st = $this->db->prepare($sql);
        $st->execute([...$ts, $soDong, $boQua]);
        return $st->fetchAll();
    }

    public function timTheoId(int $id): ?array
    {
        $st = $this->db->prepare(
            "SELECT p.*, tl.ten AS ten_the_loai
             FROM phim p
             JOIN the_loai tl ON tl.id = p.the_loai_id
             WHERE p.id = ?"
        );
        $st->execute([$id]);
        $row = $st->fetch();
        return $row !== false ? $row : null;
    }

    public function them(array $du): int
    {
        $st = $this->db->prepare(
            "INSERT INTO phim (the_loai_id, ten, dao_dien, dien_vien, thoi_luong, do_tuoi, ngay_khoi_chieu, poster, mo_ta, trang_thai)
             VALUES (:the_loai_id, :ten, :dao_dien, :dien_vien, :thoi_luong, :do_tuoi, :ngay_khoi_chieu, :poster, :mo_ta, :trang_thai)"
        );
        $st->execute($du);
        $id = (int)$this->db->lastInsertId();
        $this->db->prepare("INSERT IGNORE INTO phim_the_loai (phim_id, the_loai_id) VALUES (?, ?)")
                 ->execute([$id, (int)$du['the_loai_id']]);
        return $id;
    }

    public function capNhat(int $id, array $du): void
    {
        $st = $this->db->prepare(
            "UPDATE phim SET the_loai_id = :the_loai_id, ten = :ten, dao_dien = :dao_dien,
                             dien_vien = :dien_vien, thoi_luong = :thoi_luong, do_tuoi = :do_tuoi,
                             ngay_khoi_chieu = :ngay_khoi_chieu, poster = :poster, mo_ta = :mo_ta,
                             trang_thai = :trang_thai
             WHERE id = :id"
        );
        $st->execute($du + ['id' => $id]);
    }

    public function xoa(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM phim WHERE id = ?');
        $st->execute([$id]);
    }
}
