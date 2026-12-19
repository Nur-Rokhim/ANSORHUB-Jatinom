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
        @$conn->query("ALTER TABLE `pengurus` MODIFY COLUMN `id` BIGINT NOT NULL AUTO_INCREMENT");
        if ($input && !empty($input['nama'])) {
            $lembaga = $conn->real_escape_string($input['lembaga'] ?? 'Ansor');
            $jabatan = $conn->real_escape_string($input['jabatan'] ?? '');
            $nama = $conn->real_escape_string($input['nama'] ?? '');
            $nia = $conn->real_escape_string($input['nia'] ?? '-');
            $kontak = $conn->real_escape_string($input['kontak'] ?? '-');
            $urutan = intval($input['urutan'] ?? 99);

            $idDigits = preg_replace('/[^0-9]/', '', (string)($input['id'] ?? ''));
            if ($idDigits !== '' && $idDigits !== '0') {
                $check = $conn->query("SELECT `id` FROM `pengurus` WHERE `id`=$idDigits");
                if ($check && $check->num_rows > 0) {
                    $q = "UPDATE `pengurus` SET `lembaga`='$lembaga', `jabatan`='$jabatan', `nama`='$nama', `nia`='$nia', `kontak`='$kontak', `urutan`=$urutan WHERE `id`=$idDigits";
                } else {
                    $q = "INSERT INTO `pengurus` (`id`, `lembaga`, `jabatan`, `nama`, `nia`, `kontak`, `urutan`) VALUES ($idDigits, '$lembaga', '$jabatan', '$nama', '$nia', '$kontak', $urutan)";
                }
            } else {
                $q = "INSERT INTO `pengurus` (`lembaga`, `jabatan`, `nama`, `nia`, `kontak`, `urutan`) VALUES ('$lembaga', '$jabatan', '$nama', '$nia', '$kontak', $urutan)";
            }
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Data pengurus berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan pengurus: ' . $conn->error];
            }
        }
        break;

    case 'delete_pengurus':
        if ($input && isset($input['id'])) {
            $idDigits = preg_replace('/[^0-9]/', '', (string)$input['id']);
            if ($idDigits !== '') {
                $conn->query("DELETE FROM `pengurus` WHERE `id` = $idDigits");
            }
            $response = ['success' => true, 'message' => 'Data pengurus berhasil dihapus'];
        }
        break;

    case 'get_users':
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `pending_pin` VARCHAR(50) DEFAULT NULL");
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `must_change_pin` TINYINT(1) DEFAULT 0");
        // Tandai akun non-Super Admin yang masih memakai PIN default '1234' agar wajib ubah saat login pertama kali
        @$conn->query("UPDATE `users` SET `must_change_pin`=1 WHERE `role`!='Super Admin' AND `role`!='Anggota' AND `pin`='1234'");
        $res = $conn->query("SELECT `id`, `user_id`, `username`, `nama`, `role`, `pin`, `must_change_pin`, `pending_pin`, `email`, `akses`, `status` FROM `users`");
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
            $tglLahirSql = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglLahirRaw) ? ("'" . $conn->real_escape_string($tglLahirRaw) . "'") : "NULL";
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
        $res = $conn->query("SELECT * FROM `agenda` ORDER BY `tanggal` ASC, `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'id' => $row['agenda_id'] ?: ('AGD-' . $row['id']),
                    'agenda_id' => $row['agenda_id'],
                    'judul' => $row['judul'],
                    'kategori' => $row['kategori'],
                    'tanggal' => $row['tanggal'],
                    'waktu' => $row['waktu'],
                    'tempat' => $row['tempat'],
                    'tuanRumah' => $row['tuan_rumah'] ?? '',
                    'keterangan' => $row['keterangan'] ?? '',
                    'status' => $row['status'] ?? 'Mendatang'
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_agenda':
        if ($input && !empty($input['judul'])) {
            $agendaId = $conn->real_escape_string($input['id'] ?? $input['agenda_id'] ?? ('AGD-' . time()));
            $judul = $conn->real_escape_string(trim($input['judul']));
            $kategori = $conn->real_escape_string(trim($input['kategori'] ?? 'Ansor'));
            $tanggal = $conn->real_escape_string(trim($input['tanggal'] ?? date('Y-m-d')));
            $waktu = $conn->real_escape_string(trim($input['waktu'] ?? '19.30 WIB'));
            $tempat = $conn->real_escape_string(trim($input['tempat'] ?? '-'));
            $tuanRumah = $conn->real_escape_string(trim($input['tuanRumah'] ?? $input['tuan_rumah'] ?? ''));
            $keterangan = $conn->real_escape_string(trim($input['keterangan'] ?? ''));
            $status = ($input['status'] ?? '') === 'Selesai' ? 'Selesai' : 'Mendatang';

            $q = "INSERT INTO `agenda` (`agenda_id`, `judul`, `kategori`, `tanggal`, `waktu`, `tempat`, `tuan_rumah`, `keterangan`, `status`)
                  VALUES ('$agendaId', '$judul', '$kategori', '$tanggal', '$waktu', '$tempat', '$tuanRumah', '$keterangan', '$status')
                  ON DUPLICATE KEY UPDATE
                  `judul`=VALUES(`judul`), `kategori`=VALUES(`kategori`), `tanggal`=VALUES(`tanggal`),
                  `waktu`=VALUES(`waktu`), `tempat`=VALUES(`tempat`), `tuan_rumah`=VALUES(`tuan_rumah`),
                  `keterangan`=VALUES(`keterangan`), `status`=VALUES(`status`)";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Agenda berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan agenda: ' . $conn->error];
            }
        }
        break;

    case 'delete_agenda':
        if ($input && !empty($input['id'])) {
            $agendaId = $conn->real_escape_string($input['id']);
            $conn->query("DELETE FROM `agenda` WHERE `agenda_id`='$agendaId'");
            $response = ['success' => true, 'message' => 'Agenda berhasil dihapus'];
        }
        break;

    case 'get_warta':
        $res = $conn->query("SELECT * FROM `warta` ORDER BY `tanggal` DESC, `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'id' => $row['warta_id'] ?: ('NWS-' . $row['id']),
                    'warta_id' => $row['warta_id'],
                    'judul' => $row['judul'],
                    'kategori' => $row['kategori'],
                    'tanggal' => $row['tanggal'],
                    'penulis' => $row['penulis'],
                    'ringkasan' => $row['ringkasan'],
                    'isi' => $row['isi'],
                    'gambar' => $row['gambar'] ?? ''
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_warta':
        if ($input && !empty($input['judul'])) {
            $wartaId = $conn->real_escape_string($input['id'] ?? $input['warta_id'] ?? ('NWS-' . time()));
            $judul = $conn->real_escape_string(trim($input['judul']));
            $kategori = $conn->real_escape_string(trim($input['kategori'] ?? 'GP Ansor'));
            $tanggal = $conn->real_escape_string(trim($input['tanggal'] ?? date('Y-m-d')));
            $penulis = $conn->real_escape_string(trim($input['penulis'] ?? 'Tim Media'));
            $ringkasan = $conn->real_escape_string(trim($input['ringkasan'] ?? ''));
            $isi = $conn->real_escape_string(trim($input['isi'] ?? $ringkasan));
            $gambar = $conn->real_escape_string(trim($input['gambar'] ?? ''));

            $q = "INSERT INTO `warta` (`warta_id`, `judul`, `kategori`, `tanggal`, `penulis`, `ringkasan`, `isi`, `gambar`)
                  VALUES ('$wartaId', '$judul', '$kategori', '$tanggal', '$penulis', '$ringkasan', '$isi', '$gambar')
                  ON DUPLICATE KEY UPDATE
                  `judul`=VALUES(`judul`), `kategori`=VALUES(`kategori`), `tanggal`=VALUES(`tanggal`),
                  `penulis`=VALUES(`penulis`), `ringkasan`=VALUES(`ringkasan`), `isi`=VALUES(`isi`), `gambar`=VALUES(`gambar`)";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Warta berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan warta: ' . $conn->error];
            }
        }
        break;

    case 'delete_warta':
        if ($input && !empty($input['id'])) {
            $wartaId = $conn->real_escape_string($input['id']);
            $conn->query("DELETE FROM `warta` WHERE `warta_id`='$wartaId'");
            $response = ['success' => true, 'message' => 'Warta berhasil dihapus'];
        }
        break;

    case 'get_surat':
        $res = $conn->query("SELECT * FROM `surat` ORDER BY `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'id' => $row['surat_id'] ?: ('ARS-' . $row['id']),
                    'surat_id' => $row['surat_id'],
                    'nomorSurat' => $row['nomor_surat'],
                    'jenis' => $row['jenis'],
                    'sifat' => $row['sifat'] ?? '01',
                    'tglSurat' => $row['tgl_surat'],
                    'tujuan' => $row['tujuan'],
                    'perihal' => $row['perihal'],
                    'tipe' => $row['tipe'] ?? 'Keluar'
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_surat':
        if ($input && !empty($input['nomorSurat'])) {
            $suratId = $conn->real_escape_string($input['id'] ?? $input['surat_id'] ?? ('ARS-' . time()));
            $nomorSurat = $conn->real_escape_string(trim($input['nomorSurat']));
            $jenis = $conn->real_escape_string(trim($input['jenis'] ?? 'SU'));
            $sifat = $conn->real_escape_string(trim($input['sifat'] ?? '01'));
            $tglSurat = $conn->real_escape_string(trim($input['tglSurat'] ?? date('Y-m-d')));
            $tujuan = $conn->real_escape_string(trim($input['tujuan'] ?? '-'));
            $perihal = $conn->real_escape_string(trim($input['perihal'] ?? '-'));
            $tipe = ($input['tipe'] ?? '') === 'Masuk' ? 'Masuk' : 'Keluar';

            $q = "INSERT INTO `surat` (`surat_id`, `nomor_surat`, `jenis`, `sifat`, `tgl_surat`, `tujuan`, `perihal`, `tipe`)
                  VALUES ('$suratId', '$nomorSurat', '$jenis', '$sifat', '$tglSurat', '$tujuan', '$perihal', '$tipe')
                  ON DUPLICATE KEY UPDATE
                  `nomor_surat`=VALUES(`nomor_surat`), `jenis`=VALUES(`jenis`), `sifat`=VALUES(`sifat`),
                  `tgl_surat`=VALUES(`tgl_surat`), `tujuan`=VALUES(`tujuan`), `perihal`=VALUES(`perihal`), `tipe`=VALUES(`tipe`)";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Arsip surat berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan surat: ' . $conn->error];
            }
        }
        break;

    case 'delete_surat':
        if ($input && !empty($input['id'])) {
            $suratId = $conn->real_escape_string($input['id']);
            $conn->query("DELETE FROM `surat` WHERE `surat_id`='$suratId'");
            $response = ['success' => true, 'message' => 'Arsip surat berhasil dihapus'];
        }
        break;

    case 'update_user_pin':
        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $newPinRaw = trim($input['new_pin'] ?? '');
        $callerRole = $input['caller_role'] ?? '';
        $callerUserId = $input['caller_user_id'] ?? '';
        $isSelfChange = ($callerUserId !== '' && $callerUserId === ($input['user_id'] ?? ''));

        if ($callerRole !== 'Super Admin' && !$isSelfChange) {
            $response = ['success' => false, 'message' => 'Anda hanya diperbolehkan mengubah sandi akun milik sendiri atau oleh Super Admin.'];
            break;
        }
        if (!$userId || strlen($newPinRaw) < 4) {
            $response = ['success' => false, 'message' => 'Data User ID tidak valid atau password minimal 4 karakter.'];
            break;
        }
        $newPin = $conn->real_escape_string($newPinRaw);
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `must_change_pin` TINYINT(1) DEFAULT 0");
        $mustChange = ($newPinRaw === '1234') ? 1 : 0;
        $q = "UPDATE `users` SET `pin`='$newPin', `must_change_pin`=IF(`role`='Super Admin', 0, $mustChange), `pending_pin`=NULL WHERE `user_id`='$userId'";
        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Sandi/PIN akun pengguna berhasil diperbarui.'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal memperbarui sandi: ' . $conn->error];
        }
        break;

    case 'change_first_login_pin':
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `must_change_pin` TINYINT(1) DEFAULT 0");
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `pending_pin` VARCHAR(50) DEFAULT NULL");
        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $newPinRaw = trim($input['new_pin'] ?? '');
        if (!$userId || strlen($newPinRaw) < 4) {
            $response = ['success' => false, 'message' => 'Password / PIN baru minimal 4 karakter.'];
            break;
        }
        if ($newPinRaw === '1234') {
            $response = ['success' => false, 'message' => 'Password / PIN baru tidak boleh sama dengan default (1234).'];
            break;
        }
        $newPin = $conn->real_escape_string($newPinRaw);
        $q = "UPDATE `users` SET `pin`='$newPin', `must_change_pin`=0, `pending_pin`=NULL WHERE `user_id`='$userId' AND `role`!='Super Admin'";
        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Password baru berhasil disimpan.'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal memperbarui password: ' . $conn->error];
        }
        break;

    case 'request_password_change':
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `pending_pin` VARCHAR(50) DEFAULT NULL");
        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $newPin = $conn->real_escape_string(trim($input['new_pin'] ?? ''));
        if (!$userId || !$newPin) {
            $response = ['success' => false, 'message' => 'User ID dan password baru wajib diisi.'];
            break;
        }
        $q = "UPDATE `users` SET `pending_pin`='$newPin' WHERE `user_id`='$userId' AND `role`!='Super Admin'";
        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Permohonan ubah password berhasil dikirim dan menunggu persetujuan Super Admin.'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal mengajukan permohonan ubah password: ' . $conn->error];
        }
        break;

    case 'handle_password_request':
        @$conn->query("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `pending_pin` VARCHAR(50) DEFAULT NULL");
        $userId = $conn->real_escape_string($input['user_id'] ?? '');
        $decision = $input['decision'] ?? 'approve'; // approve | reject
        $callerRole = $input['caller_role'] ?? '';
        if ($callerRole !== 'Super Admin') {
            $response = ['success' => false, 'message' => 'Hanya Super Admin yang dapat menyetujui permohonan ubah password.'];
            break;
        }
        if ($decision === 'approve') {
            $q = "UPDATE `users` SET `pin`=`pending_pin`, `pending_pin`=NULL WHERE `user_id`='$userId' AND `pending_pin` IS NOT NULL AND `pending_pin`!=''";
        } else {
            $q = "UPDATE `users` SET `pending_pin`=NULL WHERE `user_id`='$userId'";
        }
        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => $decision === 'approve' ? 'Permohonan ubah password disetujui.' : 'Permohonan ubah password ditolak.'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal memproses permohonan: ' . $conn->error];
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
        @$conn->query("ALTER TABLE `keuangan` ADD COLUMN IF NOT EXISTS `bukti_nota` LONGTEXT DEFAULT NULL");
        $res = $conn->query("SELECT * FROM `keuangan` ORDER BY `tanggal` DESC, `id` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'id' => $row['trx_id'] ?: ('TRX-' . $row['id']),
                    'trx_id' => $row['trx_id'],
                    'tanggal' => $row['tanggal'],
                    'jenis' => $row['jenis'],
                    'kategori' => $row['kategori'] ?? 'Kas Ranting',
                    'jumlah' => intval($row['jumlah']),
                    'keterangan' => $row['keterangan'] ?? '',
                    'pj' => $row['pj'] ?? '',
                    'buktiNota' => $row['bukti_nota'] ?? ''
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_keuangan':
        @$conn->query("ALTER TABLE `keuangan` ADD COLUMN IF NOT EXISTS `bukti_nota` LONGTEXT DEFAULT NULL");
        $trxId = $conn->real_escape_string($input['id'] ?? $input['trx_id'] ?? ('TRX-' . time()));
        $tanggal = $conn->real_escape_string($input['tanggal'] ?? date('Y-m-d'));
        $jenis = ($input['jenis'] ?? '') === 'pengeluaran' ? 'pengeluaran' : 'pemasukan';
        $kategori = $conn->real_escape_string($input['kategori'] ?? 'Kas Ranting');
        $jumlah = floatval($input['jumlah'] ?? 0);
        $keterangan = $conn->real_escape_string($input['keterangan'] ?? '');
        $pj = $conn->real_escape_string($input['pj'] ?? '');
        $buktiNota = $conn->real_escape_string($input['buktiNota'] ?? $input['bukti_nota'] ?? '');

        $q = "INSERT INTO `keuangan` (`trx_id`, `tanggal`, `jenis`, `kategori`, `jumlah`, `keterangan`, `pj`, `bukti_nota`)
              VALUES ('$trxId', '$tanggal', '$jenis', '$kategori', $jumlah, '$keterangan', '$pj', '$buktiNota')
              ON DUPLICATE KEY UPDATE
              `tanggal`=VALUES(`tanggal`), `jenis`=VALUES(`jenis`), `kategori`=VALUES(`kategori`),
              `jumlah`=VALUES(`jumlah`), `keterangan`=VALUES(`keterangan`), `pj`=VALUES(`pj`), `bukti_nota`=VALUES(`bukti_nota`)";

        if ($conn->query($q)) {
            $response = ['success' => true, 'message' => 'Catatan transaksi keuangan berhasil disimpan'];
        } else {
            $response = ['success' => false, 'message' => 'Gagal menyimpan transaksi: ' . $conn->error];
        }
        break;

    case 'delete_keuangan':
        if ($input && !empty($input['id'])) {
            $trxId = $conn->real_escape_string($input['id']);
            $conn->query("DELETE FROM `keuangan` WHERE `trx_id`='$trxId'");
            $response = ['success' => true, 'message' => 'Catatan transaksi keuangan berhasil dihapus'];
        }
        break;

    case 'get_absensi':
        $conn->query("CREATE TABLE IF NOT EXISTS `absensi` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `agenda_id` VARCHAR(50) NOT NULL,
            `kader_id` VARCHAR(50) NOT NULL,
            `nama` VARCHAR(100) NOT NULL,
            `jabatan` VARCHAR(100) DEFAULT 'Anggota',
            `waktu_hadir` DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_agenda_kader` (`agenda_id`, `kader_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $agendaId = isset($_GET['agenda_id']) ? $conn->real_escape_string($_GET['agenda_id']) : '';
        $where = $agendaId ? "WHERE `agenda_id`='$agendaId'" : "";
        $res = $conn->query("SELECT * FROM `absensi` $where ORDER BY `waktu_hadir` DESC");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'id' => $row['agenda_id'] . '_' . $row['kader_id'],
                    'agendaId' => $row['agenda_id'],
                    'kaderId' => $row['kader_id'],
                    'nama' => $row['nama'],
                    'jabatan' => $row['jabatan'] ?? 'Anggota',
                    'waktuHadir' => $row['waktu_hadir']
                ];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_absensi':
        $conn->query("CREATE TABLE IF NOT EXISTS `absensi` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `agenda_id` VARCHAR(50) NOT NULL,
            `kader_id` VARCHAR(50) NOT NULL,
            `nama` VARCHAR(100) NOT NULL,
            `jabatan` VARCHAR(100) DEFAULT 'Anggota',
            `waktu_hadir` DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_agenda_kader` (`agenda_id`, `kader_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $agendaId = $conn->real_escape_string($input['agendaId'] ?? $input['agenda_id'] ?? '');
        $kaderId = $conn->real_escape_string($input['kaderId'] ?? $input['kader_id'] ?? '');
        $nama = $conn->real_escape_string(trim($input['nama'] ?? ''));
        $jabatan = $conn->real_escape_string(trim($input['jabatan'] ?? 'Anggota'));
        if ($agendaId && $kaderId && $nama) {
            $q = "INSERT INTO `absensi` (`agenda_id`, `kader_id`, `nama`, `jabatan`)
                  VALUES ('$agendaId', '$kaderId', '$nama', '$jabatan')
                  ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`), `jabatan`=VALUES(`jabatan`)";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Kehadiran berhasil dicatat'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal mencatat absensi: ' . $conn->error];
            }
        }
        break;

    case 'delete_absensi':
        $agendaId = $conn->real_escape_string($input['agendaId'] ?? $input['agenda_id'] ?? '');
        $kaderId = $conn->real_escape_string($input['kaderId'] ?? $input['kader_id'] ?? '');
        if ($agendaId && $kaderId) {
            $conn->query("DELETE FROM `absensi` WHERE `agenda_id`='$agendaId' AND `kader_id`='$kaderId'");
            $response = ['success' => true, 'message' => 'Absensi dihapus'];
        }
        break;

    case 'verify_surat':
        $nomor = $conn->real_escape_string($_GET['nomor'] ?? '');
        $res = $nomor ? $conn->query("SELECT `surat_id`, `nomor_surat`, `jenis`, `tgl_surat`, `tujuan`, `perihal`, `tipe` FROM `surat` WHERE `nomor_surat`='$nomor' LIMIT 1") : false;
        if ($res && $res->num_rows > 0) {
            $response = ['success' => true, 'verified' => true, 'data' => $res->fetch_assoc()];
        } else {
            $response = ['success' => true, 'verified' => false, 'message' => 'Nomor surat belum tercatat di arsip database atau dibuat secara offline.'];
        }
        break;

    case 'get_settings':
        @$conn->query("CREATE TABLE IF NOT EXISTS `app_settings` (`setting_key` VARCHAR(64) PRIMARY KEY, `setting_value` LONGTEXT DEFAULT NULL, `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $res = $conn->query("SELECT `setting_key`, `setting_value` FROM `app_settings`");
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $decoded = json_decode($row['setting_value'], true);
                $data[$row['setting_key']] = ($decoded !== null) ? $decoded : $row['setting_value'];
            }
        }
        $response = ['success' => true, 'data' => $data];
        break;

    case 'save_settings':
        @$conn->query("CREATE TABLE IF NOT EXISTS `app_settings` (`setting_key` VARCHAR(64) PRIMARY KEY, `setting_value` LONGTEXT DEFAULT NULL, `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $key = $conn->real_escape_string($input['key'] ?? '');
        $valRaw = $input['value'] ?? null;
        if ($key && $valRaw !== null) {
            $valJson = $conn->real_escape_string(is_string($valRaw) ? $valRaw : json_encode($valRaw, JSON_UNESCAPED_UNICODE));
            $q = "INSERT INTO `app_settings` (`setting_key`, `setting_value`) VALUES ('$key', '$valJson') ON DUPLICATE KEY UPDATE `setting_value`=VALUES(`setting_value`)";
            if ($conn->query($q)) {
                $response = ['success' => true, 'message' => 'Pengaturan berhasil disimpan'];
            } else {
                $response = ['success' => false, 'message' => 'Gagal menyimpan pengaturan: ' . $conn->error];
            }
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
