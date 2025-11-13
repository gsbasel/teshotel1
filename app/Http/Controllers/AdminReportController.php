<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index')->with('page-title', 'Laporan');
    }

    // --- Method untuk PDF (Versi Tanpa Filter) ---
    public function bookingsPdf()
    {
        $bookings = Booking::with('room')->latest()->get();
        $pdf = Pdf::loadView('admin.reports.bookings_pdf', compact('bookings'));
        return $pdf->download('laporan_pemesanan_full.pdf');
    }

    // --- Method untuk PDF (Versi Dengan Filter) ---
    public function bookingsPdfFiltered(Request $request)
    {
        $month = $request->query('month');
        $year = $request->query('year');

        $bookingsQuery = Booking::with('room')->latest();
        if ($month && $year) {
            $bookingsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
        }
        $bookings = $bookingsQuery->get();
        
        // CEK: Jika tidak ada data, kembali dengan pesan error
        if ($bookings->isEmpty()) {
            return back()->with('error', 'Tidak ada data pemesanan pada bulan dan tahun yang dipilih.');
        }

        try {
            $monthName = date('F', mktime(0, 0, 0, $month));
            $filename = "laporan_pemesanan_{$monthName}_{$year}.pdf";
            
            $pdf = Pdf::loadView('admin.reports.bookings_pdf', compact('bookings'));
            return $pdf->download($filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    // --- Method untuk Data Chart ---
    public function getChartData(Request $request)
{
    $month = $request->query('month');
    $year = $request->query('year');

    // --- PERBAIKAN LOGI: GRAFIK PER BULAN ---
    $bookingsQuery = Booking::query();
    if ($month && $year) {
        // Jika ada filter, gunakan bulan dan tahun yang dipilih
        $bookingsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
    } else {
        // JIKA TIDAK ADA FILTER, tampilkan data 12 bulan terakhir
        $bookingsQuery->whereYear('created_at', date('Y'))
                      ->whereRaw('created_at >= LAST_DAY(NOW() - INTERVAL 11 MONTH)');
    }

    // Mengelompokkan data per bulan dan menghitung totalnya
    $bookingsData = $bookingsQuery
        ->selectRaw('MONTHNAME(created_at) as month_name, COUNT(*) as total')
        ->groupBy('month_name')
        ->orderByRaw('MONTH(created_at)') // Urutkan dari Januari ke Desember
        ->pluck('total', 'month_name')
        ->toArray();

    return response()->json([
        'bookings' => [
            'labels' => array_keys($bookingsData), // ['January', 'February', ...]
            'data' => array_values($bookingsData), // [10, 19, 3, ...]
        ],
        'rooms_status' => [
            'labels' => array_keys($roomsStatusData),
            'data' => array_values($roomsStatusData),
        ],
    ]);
}

    // Method Excel-nya biarkan seperti yang sudah berhasil
    public function roomsExcel()
    {
        // ... kode roomsExcel Anda yang sudah berhasil ...
    }
}