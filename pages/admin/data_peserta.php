<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Mengambil jumlah peserta
$queryPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran");
$totalPeserta = $queryPeserta ? mysqli_num_rows($queryPeserta) : 0;

// Mengambil data peserta (hapus LIMIT 5 jika ingin tampil semua)
$dataPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran LIMIT 5");

// Mengambil nama kolom & deteksi Primary Key secara otomatis
$header = mysqli_query($conn, "SHOW COLUMNS FROM peserta_pameran");
$columns = [];
$primaryKey = 'id_peserta'; // default fallback

if ($header) {
    while ($kolom = mysqli_fetch_assoc($header)) {
        $columns[] = $kolom['Field'];
        if ($kolom['Key'] === 'PRI') {
            $primaryKey = $kolom['Field'];
        }
    }
}
?>

<!-- TAILWIND CSS & FONT AWESOME -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#144799',
                secondary: '#476FA8',
                softblue: '#F1F5FB'
            }
        }
    }
}
</script>

        <!-- DATA PESERTA -->
        <div class="w-full bg-white rounded-2xl border-2 border-slate-200 shadow-sm p-6 md:p-7">
            
    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] === 'edit_sukses'): ?>
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-check-circle"></i> Data peserta berhasil diperbarui.
            </div>
        <?php elseif ($_GET['pesan'] === 'hapus_sukses'): ?>
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-trash-alt"></i> Data peserta berhasil dihapus.
            </div>
        <?php elseif ($_GET['pesan'] === 'gagal'): ?>
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan saat memproses data.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-7">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-primary">Data Peserta</h3>
                <p class="text-sm text-slate-500 mt-1">Rekapan peserta yang telah terdaftar.</p>
            </div>
        </div>

        <!-- JUMLAH PESERTA -->
        <div class="flex items-center gap-3 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Peserta</p>
                <h4 class="text-2xl font-bold text-primary"><?= $totalPeserta; ?></h4>
            </div>
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <i class="fas fa-user-group text-primary"></i>
            </div>
        </div>
    </div>

<!-- TABEL -->
    <div class="w-full overflow-x-auto rounded-xl border border-slate-300">
        <table class="w-full min-w-[700px] text-left border-collapse">
            <!-- TABLE HEADER -->
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-5 py-4 text-xs font-bold text-primary uppercase tracking-wider border border-slate-200">
                        No.
                    </th>
                    <?php foreach ($columns as $col): ?>
                        <th class="px-5 py-4 text-xs font-bold text-primary uppercase tracking-wider whitespace-nowrap border border-slate-200">
                            <?= htmlspecialchars($col); ?>
                        </th>
                    <?php endforeach; ?>
                    <th class="px-5 py-4 text-xs font-bold text-primary uppercase tracking-wider text-center whitespace-nowrap border border-slate-200">
                        Aksi
                    </th>
                </tr>
            </thead>

            <!-- TABLE BODY -->
            <tbody>
                <?php if ($dataPeserta && mysqli_num_rows($dataPeserta) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($dataPeserta)): ?>
                        <?php $idData = $row[$primaryKey] ?? ''; ?>
                        <tr class="hover:bg-blue-50/50 transition duration-200">
                            <!-- NOMOR -->
                            <td class="px-5 py-4 border border-slate-200">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-primary text-xs font-bold">
                                    <?= $no++; ?>
                                </span>
                            </td>

                            <!-- DATA PESERTA -->
                            <?php foreach ($columns as $col): ?>
                                <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap border border-slate-200">
                                    <?= htmlspecialchars($row[$col] ?? '-'); ?>
                                </td>
                            <?php endforeach; ?>

                            <!-- TOMBOL AKSI -->
                            <td class="px-5 py-4 text-center whitespace-nowrap border border-slate-200">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        onclick='openEditModal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                                        <i class="fas fa-pen"></i> Edit
                                    </button>

                                    <a href="../../proses/hapus_peserta.php?id=<?= urlencode($idData); ?>"
                                       onclick="return confirm('Yakin ingin menghapus data peserta ini?');"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= count($columns) + 2; ?>" class="px-5 py-12 text-center border border-slate-200">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center">
                                    <i class="fas fa-users-slash text-slate-400 text-xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-500">Belum ada data peserta.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- FOOTER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5">
        <p class="text-xs text-slate-400">Menampilkan maksimal 5 data peserta.</p>
        <a href="data_peserta.php"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-blue-800 text-white text-sm font-semibold rounded-lg transition duration-200">
            Lihat Semua Data
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>

    <!-- TOMBOL KEMBALI KE DASHBOARD -->
    <div class="mt-5 flex justify-start">
        <a href="dashboard.php"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-blue-800 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-200">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- MODAL EDIT PESERTA -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h4 class="text-lg font-bold text-primary">Edit Data Peserta</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <form action="../../proses/edit_peserta.php" method="POST" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
            <input type="hidden" name="pk_column" value="<?= htmlspecialchars($primaryKey); ?>">
            <input type="hidden" name="pk_value" id="edit_pk_value">

            <?php foreach ($columns as $col): ?>
                <?php if ($col === $primaryKey) continue; ?>
                <div>
                    <label for="edit_<?= htmlspecialchars($col); ?>" class="block text-xs font-bold text-slate-600 uppercase mb-1">
                        <?= htmlspecialchars(str_replace('_', ' ', $col)); ?>
                    </label>
                    <input type="text"
                           id="edit_<?= htmlspecialchars($col); ?>"
                           name="fields[<?= htmlspecialchars($col); ?>]"
                           class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-blue-100">
                </div>
            <?php endforeach; ?>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 bg-primary hover:bg-blue-800 text-white text-sm font-semibold rounded-lg transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const primaryKey = <?= json_encode($primaryKey); ?>;
const columns = <?= json_encode($columns); ?>;

function openEditModal(rowData) {
    document.getElementById('edit_pk_value').value = rowData[primaryKey] ?? '';

    columns.forEach(col => {
        if (col === primaryKey) return;
        const input = document.getElementById('edit_' + col);
        if (input) {
            input.value = rowData[col] ?? '';
        }
    });

    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>