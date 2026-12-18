<?php
/**
 * SAHABAT Jatinom - REST API Endpoint untuk XAMPP
 * Menangani sinkronisasi basis data MySQL dan LocalStorage
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$rawInput = file_get_contents('php://input');
$input = json_decode($rawInput, true);
if (!is_array($input)) {
    $input = $_POST;
}

$response = [
    'success' => false,
    'message' => 'Aksi tidak dikenal',
    'db_connected' => $db_connected
];

if (!$db_connected && $action !== 'status') {
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi ke MySQL XAMPP terputus: ' . ($db_error ?: 'Pastikan Apache & MySQL XAMPP berjalan.'),
        'db_connected' => false
    ]);
    exit;
}

switch ($action) {
    case 'status':
        $tables = [];
        if ($db_connected) {
            $res = $conn->query("SHOW TABLES");
            if ($res) {
                while ($row = $res->fetch_array()) {
                    $tables[] = $row[0];
                }
            }
        }
        $response = [
            'success' => true,
            'db_connected' => $db_connected,
            'db_name' => DB_NAME,
            'host' => DB_HOST,
            'tables' => $tables,
            'message' => $db_connected ? 'Terhubung ke MySQL XAMPP (' . DB_NAME . ')' : 'MySQL XAMPP Offline (Menggunakan Penyimpanan Lokal Browser)'
        ];
        break;

    case 'get_pengurus':
        $res = $conn->query("SELECT * FROM `pengurus` ORDER BY `urutan` ASC, `id` ASC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_pengurus':
        $input = json_decode(file_get_contents('php://input'), true);
        if ($input) {
            $lembaga = $conn->real_escape_string($input['lembaga'] ?? 'Ansor');
            $jabatan = $conn->real_escape_string($input['jabatan'] ?? '');
            $nama = $conn->real_escape_string($input['nama'] ?? '');
            $nia = $conn->real_escape_string($input['nia'] ?? '-');
            $kontak = $conn->real_escape_string($input['kontak'] ?? '-');
            $urutan = intval($input['urutan'] ?? 99);

            if (isset($input['id']) && $input['id'] > 0) {
                $id = intval($input['id']);
                $check = $conn->query("SELECT `id` FROM `pengurus` WHERE `id`=$id");
                if ($check && $check->num_rows > 0) {
                    $q = "UPDATE `pengurus` SET `lembaga`='$lembaga', `jabatan`='$jabatan', `nama`='$nama', `nia`='$nia', `kontak`='$kontak', `urutan`=$urutan WHERE `id`=$id";
                } else {
                    $q = "INSERT INTO `pengurus` (`id`, `lembaga`, `jabatan`, `nama`, `nia`, `kontak`, `urutan`) VALUES ($id, '$lembaga', '$jabatan', '$nama', '$nia', '$kontak', $urutan)";
                }
            } else {
                $q = "INSERT INTO `pengurus` (`lembaga`, `jabatan`, `nama`, `nia`, `kontak`, `urutan`) VALUES ('$lembaga', '$jabatan', '$nama', '$nia', '$kontak', $urutan)";
            }
            $conn->query($q);
            $response = ['success' => true, 'message' => 'Data pengurus berhasil disimpan'];
        }
        break;

    case 'delete_pengurus':
        $input = json_decode(file_get_contents('php://input'), true);
        if ($input && isset($input['id'])) {
            $id = intval($input['id']);
            $conn->query("DELETE FROM `pengurus` WHERE `id` = $id");
            $response = ['success' => true, 'message' => 'Data pengurus berhasil dihapus'];
        }
        break;

    case 'get_users':
        $res = $conn->query("SELECT `id`, `user_id`, `username`, `nama`, `role`, `pin`, `email`, `akses`, `status` FROM `users`");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'get_kader':
        $res = $conn->query("SELECT * FROM `kader` ORDER BY `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $lembagaArr = array_values(array_filter(array_map('trim', explode(',', $row['lembaga'] ?? 'Ansor'))));
                $data[] = [
                    'id' => $row['kader_id'] ?: ('KDR-' . $row['id']),
                    'kader_id' => $row['kader_id'],
                    'nama' => $row['nama'],
                    'nik' => $row['nik'] ?? '',
                    'nia' => $row['nia'] ?? '',
                    'tempatLahir' => $row['tempat_lahir'] ?? '',
                    'tglLahir' => $row['tgl_lahir'] ?? '',
                    'alamat' => $row['alamat'] ?? '-',
                    'wa' => $row['wa'] ?? '-',
                    'email' => $row['email'] ?? '',
                    'pekerjaan' => $row['pekerjaan'] ?? '',
                    'kaderisasiKhusus' => $row['kaderisasi_khusus'] ?? 'Belum Ada',
                    'lembaga' => count($lembagaArr) > 0 ? $lembagaArr : ['Ansor'],
                    'kaderisasi' => $row['kaderisasi'] ?? 'Belum Kaderisasi',
                    'jabatan' => $row['jabatan'] ?? 'Anggota'
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_kader':
        // Pastikan kolom tambahan tersedia tanpa error
        @$conn->query("ALTER TABLE `kader` ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) DEFAULT NULL");
        @$conn->query("ALTER TABLE `kader` ADD COLUMN IF NOT EXISTS `pekerjaan` VARCHAR(100) DEFAULT NULL");
        @$conn->query("ALTER TABLE `kader` ADD COLUMN IF NOT EXISTS `kaderisasi_khusus` VARCHAR(255) DEFAULT 'Belum Ada'");

        if ($input && !empty($input['nama'])) {
            $kaderId = $conn->real_escape_string($input['id'] ?? $input['kader_id'] ?? ('KDR-' . time()));
            $nama = $conn->real_escape_string(trim($input['nama']));
            $nik = $conn->real_escape_string(trim($input['nik'] ?? ''));
            $nia = $conn->real_escape_string(trim($input['nia'] ?? ''));
            $tempatLahir = $conn->real_escape_string(trim($input['tempatLahir'] ?? ''));
            $tglLahirRaw = trim($input['tglLahir'] ?? '');
            $tglLahirSql = $tglLahirRaw ? ("'" . $conn->real_escape_string($tglLahirRaw) . "'") : "NULL";
            $alamat = $conn->real_escape_string(trim($input['alamat'] ?? '-'));
            $wa = $conn->real_escape_string(trim($input['wa'] ?? '-'));
            $email = $conn->real_escape_string(trim($input['email'] ?? ''));
            $pekerjaan = $conn->real_escape_string(trim($input['pekerjaan'] ?? ''));
            $kaderisasiKhusus = $conn->real_escape_string(trim($input['kaderisasiKhusus'] ?? 'Belum Ada'));
            $lembagaVal = is_array($input['lembaga'] ?? null) ? implode(', ', $input['lembaga']) : ($input['lembaga'] ?? 'Ansor');
            $lembaga = $conn->real_escape_string($lembagaVal ?: 'Ansor');
            $kaderisasi = $conn->real_escape_string(trim($input['kaderisasi'] ?? 'Belum Kaderisasi'));
            $jabatan = $conn->real_escape_string(trim($input['jabatan'] ?? 'Anggota'));

            $q = "INSERT INTO `kader` (`kader_id`, `nama`, `nik`, `nia`, `tempat_lahir`, `tgl_lahir`, `alamat`, `wa`, `email`, `pekerjaan`, `kaderisasi_khusus`, `lembaga`, `kaderisasi`, `jabatan`)
                  VALUES ('$kaderId', '$nama', '$nik', '$nia', '$tempatLahir', $tglLahirSql, '$alamat', '$wa', '$email', '$pekerjaan', '$kaderisasiKhusus', '$lembaga', '$kaderisasi', '$jabatan')
                  ON DUPLICATE KEY UPDATE
                  `nama`=VALUES(`nama`), `nik`=VALUES(`nik`), `nia`=VALUES(`nia`), `tempat_lahir`=VALUES(`tempat_lahir`),
                  `tgl_lahir`=VALUES(`tgl_lahir`), `alamat`=VALUES(`alamat`), `wa`=VALUES(`wa`), `email`=VALUES(`email`),
                  `pekerjaan`=VALUES(`pekerjaan`), `kaderisasi_khusus`=VALUES(`kaderisasi_khusus`), `lembaga`=VALUES(`lembaga`),
                  `kaderisasi`=VALUES(`kaderisasi`), `jabatan`=VALUES(`jabatan`)";

            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Data kader berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan kader: ' . $conn->error];
            }
        } else {
            $response = ['success' => false, 'message' => 'Nama kader wajib diisi'];
        }
        break;

    case 'delete_kader':
        if ($input && !empty($input['id'])) {
            $kaderId = $conn->real_escape_string($input['id']);
            $conn->query("DELETE FROM `kader` WHERE `kader_id`='$kaderId'");
            $response = ['success' => true, 'message' => 'Data kader berhasil dihapus'];
        }
        break;

    case 'get_agenda':
        $res = $conn->query("SELECT * FROM `agenda` ORDER BY `tanggal` ASC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'get_warta':
        $res = $conn->query("SELECT * FROM `warta` ORDER BY `tanggal` DESC, `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'get_surat':
        $res = $conn->query("SELECT * FROM `surat` ORDER BY `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'update_user_pin':
        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $newPin = $conn->real_escape_string($input['new_pin'] ?? '');
        $callerRole = $input['caller_role'] ?? '';
        if ($callerRole !== 'Super Admin') {
            $response = ['success' => false, 'message' => 'Hanya Super Admin yang memiliki hak akses untuk mengubah sandi/PIN akun pengguna.'];
            break;
        }
        if (!$userId || !$newPin) {
            $response = ['success' => false, 'message' => 'Data User ID atau Sandi/PIN baru tidak valid.'];
            break;
        }
        $q = "UPDATE `users` SET `pin`='$newPin' WHERE `user_id`='$userId'";
        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Sandi/PIN akun pengguna berhasil diperbarui oleh Super Admin.'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal memperbarui sandi: ' . $conn->error];
        }
        break;

    case 'register_member':
        // Pastikan kolom status mendukung 'Menunggu' dan 'Ditolak'
        $conn->query("ALTER TABLE `users` MODIFY COLUMN `status` ENUM('Aktif', 'Nonaktif', 'Menunggu', 'Ditolak') DEFAULT 'Aktif'");

        $nama = trim($input['nama'] ?? '');
        $username = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', trim($input['username'] ?? '')));
        $pin = trim($input['pin'] ?? '');
        $wa = trim($input['wa'] ?? '');
        $banom = trim($input['banom'] ?? 'GP Ansor');

        if (!$nama || !$username || !$pin) {
            $response = ['success' => false, 'message' => 'Nama lengkap, username, dan password wajib diisi.'];
            break;
        }

        $unameEsc = $conn->real_escape_string($username);
        $cek = $conn->query("SELECT `id` FROM `users` WHERE `username`='$unameEsc'");
        if ($cek && $cek->num_rows > 0) {
            $response = ['success' => false, 'message' => "Username @$username sudah terdaftar. Silakan gunakan username lain."];
            break;
        }

        $userId = 'MBR-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6));
        $namaEsc = $conn->real_escape_string($nama);
        $pinEsc = $conn->real_escape_string($pin);
        $waEsc = $conn->real_escape_string($wa);
        $aksesEsc = $conn->real_escape_string("Mengisi E-Kader, Melihat Warta Ansor & Keuangan ($banom)");

        $q = "INSERT INTO `users` (`user_id`, `username`, `nama`, `role`, `pin`, `email`, `akses`, `status`)
              VALUES ('$userId', '$unameEsc', '$namaEsc', 'Anggota', '$pinEsc', '$waEsc', '$aksesEsc', 'Menunggu')";
        if ($conn->query($q)) {
            $response = [
                'success' => true,
                'message' => 'Pengajuan akun anggota berhasil dikirim. Menunggu persetujuan Ketua Ansor, Sekretaris Ansor, atau Super Admin.',
                'data' => [
                    'user_id' => $userId,
                    'username' => $username,
                    'nama' => $nama,
                    'role' => 'Anggota',
                    'pin' => $pin,
                    'email' => $wa,
                    'akses' => "Mengisi E-Kader, Melihat Warta Ansor & Keuangan ($banom)",
                    'status' => 'Menunggu'
                ]
            ];
        } else {
            $response = ['success' => false, 'message' => 'Gagal menyimpan pengajuan akun: ' . $conn->error];
        }
        break;

    case 'approve_member':
        $conn->query("ALTER TABLE `users` MODIFY COLUMN `status` ENUM('Aktif', 'Nonaktif', 'Menunggu', 'Ditolak') DEFAULT 'Aktif'");

        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $actionType = $input['action_type'] ?? 'approve'; // approve | reject | delete
        $callerRole = $input['caller_role'] ?? '';

        $allowedRoles = ['Ketua Ansor', 'Sekretaris Ansor', 'Sekretaris', 'Super Admin'];
        if (!in_array($callerRole, $allowedRoles, true)) {
            $response = ['success' => false, 'message' => 'Hanya Ketua Ansor, Sekretaris Ansor, atau Super Admin yang dapat menyetujui pengajuan akun anggota.'];
            break;
        }
        if (!$userId) {
            $response = ['success' => false, 'message' => 'User ID tidak valid.'];
            break;
        }

        if ($actionType === 'delete' || $actionType === 'reject') {
            $q = "DELETE FROM `users` WHERE `user_id`='$userId' AND `role`='Anggota'";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Pengajuan / akun anggota berhasil dihapus.'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menghapus akun: ' . $conn->error];
            }
        } else {
            $q = "UPDATE `users` SET `status`='Aktif' WHERE `user_id`='$userId' AND `role`='Anggota'";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Akun anggota telah disetujui dan diaktifkan.'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyetujui akun: ' . $conn->error];
            }
        }
        break;

    case 'get_keuangan':
        $res = $conn->query("SELECT * FROM `keuangan` ORDER BY `tanggal` ASC, `id` ASC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_keuangan':
        $trxId = $conn->real_escape_string($input['trx_id'] ?? ('TRX-' . time()));
        $tanggal = $conn->real_escape_string($input['tanggal'] ?? date('Y-m-d'));
        $jenis = ($input['jenis'] ?? '') === 'pengeluaran' ? 'pengeluaran' : 'pemasukan';
        $kategori = $conn->real_escape_string($input['kategori'] ?? 'Kas Ranting');
        $jumlah = floatval($input['jumlah'] ?? 0);
        $keterangan = $conn->real_escape_string($input['keterangan'] ?? '');
        $pj = $conn->real_escape_string($input['pj'] ?? '');

        if (!empty($input['id'])) {
            $id = intval($input['id']);
            $q = "UPDATE `keuangan` SET `tanggal`='$tanggal', `jenis`='$jenis', `kategori`='$kategori', `jumlah`=$jumlah, `keterangan`='$keterangan', `pj`='$pj' WHERE `id`=$id";
        } else {
            $q = "INSERT INTO `keuangan` (`trx_id`, `tanggal`, `jenis`, `kategori`, `jumlah`, `keterangan`, `pj`) VALUES ('$trxId', '$tanggal', '$jenis', '$kategori', $jumlah, '$keterangan', '$pj')";
        }

        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Catatan transaksi keuangan berhasil disimpan'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal menyimpan transaksi: ' . $conn->error];
        }
        break;

    case 'get_lpj_data':
        $startDate = isset($_GET['start_date']) && !empty($_GET['start_date']) ? $conn->real_escape_string($_GET['start_date']) : '';
        $endDate = isset($_GET['end_date']) && !empty($_GET['end_date']) ? $conn->real_escape_string($_GET['end_date']) : '';

        // Struktur Pengurus
        $resPengurus = $conn->query("SELECT * FROM `pengurus` ORDER BY `urutan` ASC, `id` ASC");
        $struktur = [];
        if ($resPengurus) {
            while ($p = $resPengurus->fetch_assoc()) {
                $struktur[] = $p;
            }
        }

        // Hitung total pengurus & kader
        $totalPengurus = count($struktur);
        $resKdr = $conn->query("SELECT COUNT(*) as total FROM `kader`");
        $totalKader = $resKdr ? intval($resKdr->fetch_assoc()['total']) : 0;

        // Agenda dalam periode
        $whereAgenda = "WHERE 1=1";
        if ($startDate) $whereAgenda .= " AND `tanggal` >= '$startDate'";
        if ($endDate) $whereAgenda .= " AND `tanggal` <= '$endDate'";
        $resAgenda = $conn->query("SELECT * FROM `agenda` $whereAgenda ORDER BY `tanggal` ASC, `id` ASC");
        $agenda = [];
        if ($resAgenda) {
            while ($a = $resAgenda->fetch_assoc()) {
                $agenda[] = $a;
            }
        }

        // Keuangan: Saldo Awal (sebelum startDate)
        $saldoAwal = 0;
        if ($startDate) {
            $resSaldoAwal = $conn->query("SELECT 
                SUM(CASE WHEN `jenis`='pemasukan' THEN `jumlah` ELSE 0 END) as total_masuk,
                SUM(CASE WHEN `jenis`='pengeluaran' THEN `jumlah` ELSE 0 END) as total_keluar
                FROM `keuangan` WHERE `tanggal` < '$startDate'");
            if ($resSaldoAwal) {
                $rowSA = $resSaldoAwal->fetch_assoc();
                $saldoAwal = floatval($rowSA['total_masuk'] ?? 0) - floatval($rowSA['total_keluar'] ?? 0);
            }
        }

        // Keuangan dalam periode
        $whereKeu = "WHERE 1=1";
        if ($startDate) $whereKeu .= " AND `tanggal` >= '$startDate'";
        if ($endDate) $whereKeu .= " AND `tanggal` <= '$endDate'";

        $resKeuMasuk = $conn->query("SELECT * FROM `keuangan` $whereKeu AND `jenis`='pemasukan' ORDER BY `tanggal` ASC, `id` ASC");
        $pemasukan = [];
        $totalPemasukan = 0;
        if ($resKeuMasuk) {
            while ($km = $resKeuMasuk->fetch_assoc()) {
                $pemasukan[] = $km;
                $totalPemasukan += floatval($km['jumlah']);
            }
        }

        $resKeuKeluar = $conn->query("SELECT * FROM `keuangan` $whereKeu AND `jenis`='pengeluaran' ORDER BY `tanggal` ASC, `id` ASC");
        $pengeluaran = [];
        $totalPengeluaran = 0;
        if ($resKeuKeluar) {
            while ($kk = $resKeuKeluar->fetch_assoc()) {
                $pengeluaran[] = $kk;
                $totalPengeluaran += floatval($kk['jumlah']);
            }
        }

        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        $response = [
            'success' => true,
            'data' => [
                'periode' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'struktur' => $struktur,
                'total_pengurus' => $totalPengurus,
                'total_kader' => $totalKader,
                'agenda' => $agenda,
                'total_agenda' => count($agenda),
                'keuangan' => [
                    'saldo_awal' => $saldoAwal,
                    'pemasukan' => $pemasukan,
                    'total_pemasukan' => $totalPemasukan,
                    'pengeluaran' => $pengeluaran,
                    'total_pengeluaran' => $totalPengeluaran,
                    'saldo_akhir' => $saldoAkhir
                ]
            ]
        ];
        break;

    default:
        $response = ['success' => false, 'message' => 'Aksi ' . htmlspecialchars($action) . ' belum didukung'];
        break;
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
