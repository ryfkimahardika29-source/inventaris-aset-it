-- Skema + data contoh untuk MySQL / MariaDB (XAMPP).
-- Cara pakai: buka phpMyAdmin > tab Import > pilih file ini > Go.

CREATE DATABASE IF NOT EXISTS inventaris_aset
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventaris_aset;

DROP TABLE IF EXISTS aset;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL,
    created_at    DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(50)  NOT NULL UNIQUE,
    keterangan VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE aset (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_aset         VARCHAR(20)  NOT NULL UNIQUE,
    nama_perangkat    VARCHAR(100) NOT NULL,
    kategori_id       INT UNSIGNED NOT NULL,
    merek             VARCHAR(50)  NULL,
    model             VARCHAR(50)  NULL,
    serial_number     VARCHAR(50)  NULL UNIQUE,
    ip_address        VARCHAR(45)  NULL,
    mac_address       CHAR(17)     NULL,
    lokasi            VARCHAR(100) NOT NULL,
    kondisi           ENUM('Baik', 'Perlu Perbaikan', 'Rusak') NOT NULL DEFAULT 'Baik',
    tanggal_pembelian DATE         NULL,
    keterangan        TEXT         NULL,
    created_at        DATETIME     NOT NULL,
    updated_at        DATETIME     NOT NULL,
    INDEX idx_aset_kondisi (kondisi),
    CONSTRAINT fk_aset_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun demo: admin / admin123 (segera ganti di produksi)
INSERT INTO users (username, password_hash, nama_lengkap, created_at) VALUES
('admin', '$2y$10$cP5omhpAYS5Vqn40k9TU0OrUzB44WnoTdjP7i7HyuKBTs/bdlvWTW', 'Administrator IT', '2026-01-05 08:00:00');

INSERT INTO kategori (id, nama, keterangan) VALUES
(1, 'Laptop',       'Laptop kerja karyawan'),
(2, 'PC Desktop',   'Komputer meja / workstation'),
(3, 'Router',       'Router dan gateway jaringan'),
(4, 'Switch',       'Switch managed dan unmanaged'),
(5, 'Access Point', 'Perangkat Wi-Fi'),
(6, 'Printer',      'Printer dan scanner'),
(7, 'Server',       'Server fisik'),
(8, 'UPS',          'Catu daya cadangan');

-- Data contoh (dummy) untuk demo
INSERT INTO aset (kode_aset, nama_perangkat, kategori_id, merek, model, serial_number, ip_address, mac_address, lokasi, kondisi, tanggal_pembelian, keterangan, created_at, updated_at) VALUES
('AST-0001', 'Laptop Staf Keuangan', 1, 'Lenovo', 'ThinkPad E14 Gen 5', 'PF4KX2A1', '192.168.10.21', '8C:16:45:3A:21:07', 'Ruang Keuangan Lt. 2', 'Baik', '2023-03-14', 'Windows 11 Pro, RAM 16 GB, SSD 512 GB.', '2026-01-12 09:12:00', '2026-11-04 10:20:00'),
('AST-0002', 'Laptop Staf HRD', 1, 'ASUS', 'ExpertBook B1402', 'N3NXCV07B21245', '192.168.10.22', 'A8:5E:45:19:C2:40', 'Ruang HRD Lt. 2', 'Perlu Perbaikan', '2022-08-02', 'Baterai cepat habis (battery health 58%), sudah diajukan penggantian baterai.', '2026-01-12 09:20:00', '2026-12-09 14:05:00'),
('AST-0003', 'PC Resepsionis', 2, 'HP', 'ProDesk 400 G7 SFF', '4CE1234XYZ', '192.168.10.30', '3C:52:82:6F:10:9A', 'Lobi Lt. 1', 'Baik', '2021-11-20', NULL, '2026-01-12 09:31:00', '2026-06-18 11:40:00'),
('AST-0004', 'PC Admin Gudang', 2, 'Dell', 'OptiPlex 3080', '7H2K9M3', '192.168.20.15', 'B0:7B:25:44:8E:12', 'Gudang', 'Rusak', '2020-06-10', 'Power supply mati total, menunggu unit pengganti.', '2026-01-12 09:45:00', '2026-12-11 08:30:00'),
('AST-0005', 'Router Utama (Gateway)', 3, 'MikroTik', 'RB4011iGS+RM', 'HE908K2P1QA', '192.168.1.1', '2C:C8:1B:7D:00:01', 'Ruang Server', 'Baik', '2022-01-05', 'Gateway internet dan DHCP server untuk VLAN 10/20/30. Backup konfigurasi tiap minggu.', '2026-01-13 10:00:00', '2026-12-12 16:15:00'),
('AST-0006', 'Router Kantor Cabang', 3, 'MikroTik', 'hAP ac2', 'D7A20B9C4E1F', '192.168.30.1', '2C:C8:1B:52:9A:33', 'Kantor Cabang Cianjur', 'Baik', '2023-05-22', 'Terhubung ke kantor pusat via VPN L2TP/IPsec.', '2026-01-13 10:10:00', '2026-09-02 13:00:00'),
('AST-0007', 'Core Switch', 4, 'Cisco', 'Catalyst 2960-X 24-Port', 'FOC2231X0AB', '192.168.1.2', '70:0B:4F:2E:81:C0', 'Ruang Server', 'Baik', '2022-01-05', 'Trunk ke switch lantai. VLAN 10 (Staf), 20 (Gudang), 99 (Manajemen).', '2026-01-13 10:20:00', '2026-10-21 09:45:00'),
('AST-0008', 'Switch Lantai 2', 4, 'TP-Link', 'TL-SG1024D', '2219503001234', NULL, NULL, 'Ruang Panel Lt. 2', 'Perlu Perbaikan', '2021-02-17', 'Unmanaged. Port 7 dan 12 mati, kabel sementara dipindah ke port lain.', '2026-01-13 10:30:00', '2026-12-05 15:20:00'),
('AST-0009', 'Access Point Lobi', 5, 'Ubiquiti', 'UniFi U6 Lite', 'U6L2306A1B2C', '192.168.1.11', '74:83:C2:A1:5D:90', 'Lobi Lt. 1', 'Baik', '2023-09-11', 'SSID Kantor-Staf dan Kantor-Tamu (guest isolation aktif).', '2026-01-14 08:15:00', '2026-07-30 10:00:00'),
('AST-0010', 'Access Point Ruang Rapat', 5, 'TP-Link', 'EAP225', '2210402007788', '192.168.1.12', '50:C7:BF:3E:12:6A', 'Ruang Rapat Lt. 2', 'Baik', '2022-10-03', NULL, '2026-01-14 08:25:00', '2026-05-14 14:10:00'),
('AST-0011', 'Printer Divisi Keuangan', 6, 'Epson', 'L6290', 'X5NT012345', '192.168.10.50', '64:C6:D2:0B:77:41', 'Ruang Keuangan Lt. 2', 'Perlu Perbaikan', '2022-04-18', 'Hasil cetak bergaris, perlu head cleaning atau ganti print head.', '2026-01-14 08:40:00', '2026-11-27 13:35:00'),
('AST-0012', 'Server File & Backup', 7, 'Dell', 'PowerEdge T150', '9XK2HQ3', '192.168.1.5', 'D0:8E:79:1C:4A:B2', 'Ruang Server', 'Baik', '2023-02-01', 'Ubuntu Server 22.04, Samba file share, backup harian ke NAS.', '2026-01-14 09:00:00', '2026-11-15 17:00:00'),
('AST-0013', 'UPS Ruang Server', 8, 'APC', 'Smart-UPS SMT1500I', 'AS2214123456', NULL, NULL, 'Ruang Server', 'Baik', '2022-01-05', 'Baterai diganti Juli 2026. Backup kurang lebih 25 menit untuk router, switch, dan server.', '2026-01-14 09:10:00', '2026-07-08 10:30:00'),
('AST-0014', 'Printer Gudang', 6, 'Brother', 'HL-L2350DW', 'E78123K9N654321', '192.168.20.40', '3C:2A:F4:88:19:0D', 'Gudang', 'Rusak', '2020-09-09', 'Roller penarik kertas aus, kertas sering macet.', '2026-01-14 09:20:00', '2026-12-10 09:50:00');
