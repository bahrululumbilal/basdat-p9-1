<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$allowed_metode = ['Tunai', 'QRIS'];

$result = pg_query(
    $conn,
    "SELECT TRIM(id_pegawai) AS id_pegawai, nama_pegawai
     FROM pegawai WHERE peran = 'Kasir' ORDER BY id_pegawai"
);
$kasirList = pg_fetch_all($result);

$result = pg_query(
    $conn,
    "SELECT TRIM(id_menu) AS id_menu, nama_menu, harga FROM menu ORDER BY id_menu"
);
$menuList = pg_fetch_all($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tanggal       = $_POST['tanggal'] ?? date('Y-m-d');
    $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $idPegawai     = $_POST['id_pegawai'] ?? '';
    $metode        = $_POST['metode'] ?? '';
    $daftarMenu    = $_POST['id_menu'] ?? [];
    $daftarQty     = $_POST['qty'] ?? [];

    // Kumpulkan menu yang dipilih. Kalau menu sama dipilih dua kali, qty-nya digabung.
    $detail = [];
    foreach ($daftarMenu as $i => $idMenu) {
        if ($idMenu === '') continue;

        $qty = (int)($daftarQty[$i] ?? 0);
        if ($qty <= 0) continue;

        $result = pg_query_params($conn, "SELECT harga FROM menu WHERE id_menu = $1", [$idMenu]);
        $harga = pg_fetch_result($result, 0, 0);
        if ($harga === false || $harga === null) continue;

        if (isset($detail[$idMenu])) {
            $detail[$idMenu]['qty'] += $qty;
            $detail[$idMenu]['subtotal'] = $detail[$idMenu]['harga'] * $detail[$idMenu]['qty'];
        } else {
            $detail[$idMenu] = [
                'id_menu'  => $idMenu,
                'qty'      => $qty,
                'harga'    => (int)$harga,
                'subtotal' => (int)$harga * $qty
            ];
        }
    }

    if ($namaPelanggan === '' || $idPegawai === '' || !in_array($metode, $allowed_metode, true)) {
        pesan('Nama pelanggan, kasir, dan metode pembayaran wajib diisi!', 'error');
    } elseif (count($detail) === 0) {
        pesan('Minimal satu menu harus dipilih!', 'error');
    } else {

        $total = 0;
        foreach ($detail as $d) {
            $total += $d['subtotal'];
        }

        $idPesanan = buatId($conn, 'pesanan', 'id_pesanan', 'PSN', 6);

        // Transaksi: pesanan, pelanggan, detail, dan pembayaran tersimpan bersamaan (ACID).
        pg_query($conn, 'BEGIN');
        $berhasil = true;

        // Nama pelanggan ditulis langsung di form. Kalau belum ada di tabel pelanggan,
        // datanya dibuat otomatis sebagai catatan histori. Kalau sudah ada, dipakai lagi.
        // Pencocokan memakai LOWER(), jadi "bilal" dan "Bilal" dianggap pelanggan yang sama.
        $result = pg_query_params(
            $conn,
            "SELECT TRIM(id_pelanggan) AS id_pelanggan
             FROM pelanggan
             WHERE LOWER(TRIM(nama_pelanggan)) = LOWER(TRIM($1))
             ORDER BY id_pelanggan LIMIT 1",
            [$namaPelanggan]
        );
        $pl = pg_fetch_assoc($result);

        if ($pl) {
            $idPelanggan = $pl['id_pelanggan'];
        } else {
            $idPelanggan = buatId($conn, 'pelanggan', 'id_pelanggan', 'PLG', 6);
            $berhasil = (bool) pg_query_params(
                $conn,
                "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan) VALUES ($1, $2)",
                [$idPelanggan, $namaPelanggan]
            );
        }

        if ($berhasil) {
            $berhasil = (bool) pg_query_params(
                $conn,
                "INSERT INTO pesanan
                 (id_pesanan, tanggal, total_harga, status_pembayaran, id_pelanggan)
                 VALUES ($1, $2, $3, 'Lunas', $4)",
                [$idPesanan, $tanggal, $total, $idPelanggan]
            );
        }

        foreach ($detail as $d) {
            if (!$berhasil) break;
            $berhasil = (bool) pg_query_params(
                $conn,
                "INSERT INTO detail_pesanan (id_pesanan, id_menu, kuantitas, subtotal)
                 VALUES ($1, $2, $3, $4)",
                [$idPesanan, $d['id_menu'], $d['qty'], $d['subtotal']]
            );
        }

        if ($berhasil) {
            $berhasil = (bool) pg_query_params(
                $conn,
                "INSERT INTO pembayaran
                 (id_pesanan, id_bayar, metode, status_bayar, id_pegawai)
                 VALUES ($1, 1, $2, 'Berhasil', $3)",
                [$idPesanan, $metode, $idPegawai]
            );
        }

        if ($berhasil) {
            pg_query($conn, 'COMMIT');
            pesan('Pesanan berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } else {
            $pesanError = pg_last_error($conn);
            pg_query($conn, 'ROLLBACK');
            pesan('Pesanan gagal disimpan: ' . $pesanError, 'error');
        }
    }
}

$judul = 'Tambah Pesanan';

// Satu baris form menu. Dipakai untuk baris pertama dan sebagai contoh
// yang dikloning JavaScript kalau pengguna mau menambah menu.
$barisMenu = function () use ($menuList) {
    ?>
    <div class="form-box baris-menu">
        <select name="id_menu[]">
            <option value="">-- tidak ada --</option>
            <?php foreach ($menuList as $m): ?>
            <option value="<?= e($m['id_menu']) ?>">
                <?= e($m['nama_menu']) ?> (<?= e(rupiah($m['harga'])) ?>)
            </option>
            <?php endforeach; ?>
        </select>
        Qty: <input type="number" name="qty[]" value="1" min="1">
        <button type="button" class="delete-btn" onclick="hapusBaris(this)">Hapus</button>
    </div>
    <?php
};

include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧾 Tambah Pesanan</h2>

    <form method="POST">

        <input type="date" name="tanggal" value="<?= e($tanggal ?? date('Y-m-d')) ?>" required>

        <input type="text" name="nama_pelanggan" placeholder="Nama Pelanggan"
               value="<?= e($namaPelanggan ?? '') ?>" required>

        <select name="id_pegawai" required>
            <option value="">-- pilih kasir --</option>
            <?php if ($kasirList): ?>
                <?php foreach ($kasirList as $pg): ?>
                <option value="<?= e($pg['id_pegawai']) ?>"
                    <?= (($idPegawai ?? '') === $pg['id_pegawai']) ? 'selected' : '' ?>>
                    <?= e($pg['nama_pegawai']) ?>
                </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>

        <select name="metode" required>
            <?php foreach ($allowed_metode as $m): ?>
            <option value="<?= e($m) ?>"
                <?= (($metode ?? '') === $m) ? 'selected' : '' ?>>
                <?= e($m) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <h3>Item Pesanan</h3>

        <div id="daftar-menu">
            <?php $barisMenu(); ?>
        </div>

        <button type="button" id="tambah-menu">➕ Tambah Menu</button>

        <template id="contoh-baris">
            <?php $barisMenu(); ?>
        </template>

        <p><button type="submit">Simpan Pesanan</button></p>
    </form>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<script>
function tambahBaris() {
    var contoh = document.getElementById('contoh-baris');
    var baris = contoh.content.firstElementChild.cloneNode(true);
    document.getElementById('daftar-menu').appendChild(baris);
}

function hapusBaris(tombol) {
    var daftar = document.getElementById('daftar-menu');
    if (daftar.children.length > 1) {
        tombol.parentElement.remove();
    } else {
        alert('Minimal satu menu harus ada.');
    }
}

document.getElementById('tambah-menu').addEventListener('click', tambahBaris);
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
