<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// --- IMPORT MODEL ---
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian; // Pastikan model ini di-import untuk grafik
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Data User Admin yang sedang login
        $user = Auth::guard('admin')->user();

        // 2. Hitung Total Jumlah Buku
        $totalBuku = Buku::count();

        // 3. Hitung Buku yang Sedang Dipinjam (Status 'Dipinjam')
        $bukuDipinjam = Peminjaman::where('status_peminjaman', 'Dipinjam')->count();

        // 4. Hitung Buku yang Dikembalikan HARI INI
        $bukuDikembalikanHariIni = Peminjaman::where('status_peminjaman', 'Kembali')
            ->whereDate('tanggal_pengembalian', Carbon::today())
            ->count();

        // 5. Ambil 5 Riwayat Transaksi Terbaru
        $riwayatTerbaru = Peminjaman::with(['anggota', 'buku'])
            ->latest() // Urutkan dari yang terbaru
            ->take(5)  // Ambil 5 data saja
            ->get();

        // ==========================================
        // DATA GRAFIK 1: HARIAN (7 Hari Terakhir)
        // ==========================================
        $labelHarian = [];
        $dataPinjamHarian = [];
        $dataKembaliHarian = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labelHarian[] = $date->translatedFormat('l'); // Menghasilkan: Senin, Selasa, dll

            $dataPinjamHarian[] = Peminjaman::whereDate('tanggal_pinjam', $date)->count();
            $dataKembaliHarian[] = Pengembalian::whereDate('tanggal_dikembalikan', $date)->count();
        }

        // ==========================================
        // DATA GRAFIK 2: MINGGUAN (4 Minggu di Bulan Ini)
        // ==========================================
        $labelMingguan = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
        $dataPinjamMingguan = [];
        $dataKembaliMingguan = [];

        $startOfMonth = Carbon::now()->startOfMonth();
        for($i = 0; $i < 4; $i++) {
            $startWeek = $startOfMonth->copy()->addWeeks($i);
            $endWeek = ($i == 3) ? $startOfMonth->copy()->endOfMonth() : $startWeek->copy()->addDays(6);

            $dataPinjamMingguan[] = Peminjaman::whereBetween('tanggal_pinjam', [$startWeek, $endWeek])->count();
            $dataKembaliMingguan[] = Pengembalian::whereBetween('tanggal_dikembalikan', [$startWeek, $endWeek])->count();
        }

        // ==========================================
        // DATA GRAFIK 3: BULANAN (12 Bulan di Tahun Ini)
        // ==========================================
        $labelBulanan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $dataPinjamBulanan = [];
        $dataKembaliBulanan = [];
        $currentYear = Carbon::now()->year;

        for ($m = 1; $m <= 12; $m++) {
            $dataPinjamBulanan[] = Peminjaman::whereYear('tanggal_pinjam', $currentYear)->whereMonth('tanggal_pinjam', $m)->count();
            $dataKembaliBulanan[] = Pengembalian::whereYear('tanggal_dikembalikan', $currentYear)->whereMonth('tanggal_dikembalikan', $m)->count();
        }

        // 6. Kirim semua variabel ke View
        return view('auth.admin.dashboard', compact(
            'user',
            'totalBuku',
            'bukuDipinjam',
            'bukuDikembalikanHariIni',
            'riwayatTerbaru',
            'labelHarian', 'dataPinjamHarian', 'dataKembaliHarian',
            'labelMingguan', 'dataPinjamMingguan', 'dataKembaliMingguan',
            'labelBulanan', 'dataPinjamBulanan', 'dataKembaliBulanan'
        ));
    }
}
