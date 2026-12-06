<nav class="w-full bg-[#efb058] border-b-[3px] border-[#144799]">
  <div class="max-w-[1140px] mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
    <!-- Nama Page -->
    <span class="text-lg md:text-xl font-extrabold tracking-wide text-[#144799] uppercase">
      KELOLA BAND
    </span>

    <!-- Menu Navigasi -->
    <div class="flex items-center gap-6 md:gap-8">
      <a 
        href="dashboard.php" 
        class="text-xs md:text-sm font-bold tracking-wider text-[#144799] uppercase hover:text-[#18345F] hover:underline underline-offset-4 transition"
      >
        Dashboard Admin
      </a>
      <a 
        href="../../proses/logout.php" 
        onclick="return confirm('Apakah Anda yakin ingin keluar?')"
        class="text-xs md:text-sm font-bold tracking-wider bg-[#144799] text-white px-4 py-2 border-2 border-[#144799] uppercase hover:bg-[#18345F] hover:border-[#18345F] transition"
      >
        Logout
      </a>
    </div>
  </div>
</nav>