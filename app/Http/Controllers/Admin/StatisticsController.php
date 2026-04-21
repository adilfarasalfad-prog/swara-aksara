<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    /**
     * Display statistics dashboard.
     */
    public function index()
    {
        // Total members (non-admin users)
        $totalMembers = User::where('is_admin', false)->count();

        // Borrowing today
        $borrowToday = Peminjaman::whereDate('tanggal_pinjam', today())->count();

        // Borrowing this month
        $borrowThisMonth = Peminjaman::whereMonth('tanggal_pinjam', now()->month)
            ->whereYear('tanggal_pinjam', now()->year)
            ->count();

        // Returned this month
        $returnThisMonth = Peminjaman::whereMonth('tanggal_kembali', now()->month)
            ->whereYear('tanggal_kembali', now()->year)
            ->count();

        // Monthly statistics for chart (borrowing vs return)
        $monthlyStats = [];
        for ($m = 1; $m <= 12; $m++) {
            $borrow = Peminjaman::whereMonth('tanggal_pinjam', $m)
                ->whereYear('tanggal_pinjam', now()->year)
                ->count();
            $return = Peminjaman::whereMonth('tanggal_kembali', $m)
                ->whereYear('tanggal_kembali', now()->year)
                ->count();
            $monthlyStats[] = [
                'month' => $this->getMonthName($m),
                'borrow' => $borrow,
                'return' => $return
            ];
        }

        // Top readers (users with most borrowings)
        $topReaders = User::withCount('peminjamans')
            ->orderBy('peminjamans_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.statistik', compact(
            'totalMembers',
            'borrowToday',
            'borrowThisMonth',
            'returnThisMonth',
            'monthlyStats',
            'topReaders'
        ));
    }

    /**
     * Get month name from number.
     */
    private function getMonthName($month)
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return $months[$month - 1] ?? '';
    }
}
