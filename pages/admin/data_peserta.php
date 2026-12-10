
<?php
session_start();
require_once __DIR__ . '/../../koneksi.php';

// Mengambil jumlah peserta
$queryPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran");
$totalPeserta = $queryPeserta ? mysqli_num_rows($queryPeserta) : 0;

// Mengambil 5 data peserta
$dataPeserta = mysqli_query($conn, "SELECT * FROM peserta_pameran LIMIT 5");

// Mengambil nama kolom tabel
$header = mysqli_query($conn, "SHOW COLUMNS FROM peserta_pameran");
?>

<!-- TAILWIND CSS -->
<script src="https://cdn.tailwindcss.com"></script>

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
<div class="w-full bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-7">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-7">

        <div class="flex items-center gap-4">

            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>

            <div>
                <h3 class="text-xl font-bold text-primary">
                    Data Peserta
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Rekapan peserta yang telah terdaftar.
                </p>
            </div>

        </div>

        <!-- JUMLAH PESERTA -->
        <div class="flex items-center gap-3 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">

            <div>
                <p class="text-xs text-slate-500 font-medium">
                    Total Peserta
                </p>

                <h4 class="text-2xl font-bold text-primary">
                    <?= $totalPeserta; ?>
                </h4>
            </div>

            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <i class="fas fa-user-group text-primary"></i>
            </div>

        </div>

    </div>

    <!-- TABEL -->
    <div class="w-full overflow-x-auto rounded-xl border border-slate-200">

        <table class="w-full min-w-[700px] text-left border-collapse">

            <!-- TABLE HEADER -->
            <thead class="bg-slate-50">

                <tr>

                    <th class="px-5 py-4 text-xs font-bold text-primary uppercase tracking-wider">
                        No.
                    </th>

                    <?php while ($kolom = mysqli_fetch_assoc($header)): ?>

                        <th class="px-5 py-4 text-xs font-bold text-primary uppercase tracking-wider whitespace-nowrap">
                            <?= htmlspecialchars($kolom['Field']); ?>
                        </th>

                    <?php endwhile; ?>

                </tr>

            </thead>

            <!-- TABLE BODY -->
            <tbody class="divide-y divide-slate-100">

                <?php if ($dataPeserta && mysqli_num_rows($dataPeserta) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($dataPeserta)): ?>

                        <tr class="hover:bg-blue-50/50 transition duration-200">

                            <!-- NOMOR -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-primary text-xs font-bold">
                                    <?= $no++; ?>
                                </span>
                            </td>

                            <!-- DATA PESERTA -->
                            <?php foreach ($row as $nilai): ?>

                                <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">

                                    <?= htmlspecialchars($nilai ?? '-'); ?>

                                </td>

                            <?php endforeach; ?>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="100%" class="px-5 py-12 text-center">

                            <div class="flex flex-col items-center gap-3">

                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center">
                                    <i class="fas fa-users-slash text-slate-400 text-xl"></i>
                                </div>

                                <p class="text-sm font-semibold text-slate-500">
                                    Belum ada data peserta.
                                </p>

                            </div>

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- FOOTER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5">

        <p class="text-xs text-slate-400">
            Menampilkan maksimal 5 data peserta.
        </p>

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
