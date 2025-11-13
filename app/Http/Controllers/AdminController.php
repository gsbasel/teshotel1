<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Post;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // --- METHOD UNTUK DASHBOARD ---
    public function dashboard()
    {
        $totalRooms = Room::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalContacts = Contact::count();
        $totalPosts = Post::count();

        $recentBookings = Booking::with('room')->latest()->take(5)->get();
        $recentContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'pendingBookings',
            'totalContacts',
            'totalPosts',
            'recentBookings',
            'recentContacts'
        ));
    }

    // --- METHOD UNTUK KELOLA KAMAR ---
    public function roomsIndex()
    {
        $rooms = Room::latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'))->with('page-title', 'Kelola Kamar');
    }

    public function roomsCreate()
    {
        return view('admin.rooms.create')->with('page-title', 'Tambah Kamar Baru');
    }

    public function roomsStore(Request $request)
    {
        $validatedData = $request->validate([
            'room_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:available,booked,maintenance',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        Room::create($validatedData);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar baru berhasil ditambahkan!');
    }

    public function roomsEdit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'))->with('page-title', 'Edit Kamar');
    }

    public function roomsUpdate(Request $request, Room $room)
    {
        $validatedData = $request->validate([
            'room_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:available,booked,maintenance',
        ]);

        if ($request->hasFile('image')) {
            if ($room->image) {
                \Storage::disk('public')->delete($room->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        $room->update($validatedData);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui!');
    }

    public function roomsDestroy(Room $room)
    {
        if ($room->image) {
            \Storage::disk('public')->delete($room->image);
        }
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus!');
    }

    // --- METHOD UNTUK KELOLA PEMESANAN ---
    public function bookingsIndex()
    {
        $bookings = Booking::with('room')->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'))->with('page-title', 'Kelola Pemesanan');
    }

    public function bookingsShow(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'))->with('page-title', 'Detail Pemesanan');
    }

    public function bookingsConfirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return redirect()->route('admin.bookings.index')->with('success', 'Pemesanan berhasil dikonfirmasi!');
    }

    public function bookingsCancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('admin.bookings.index')->with('success', 'Pemesanan berhasil dibatalkan!');
    }

    // --- METHOD UNTUK KELOLA KONTAK ---
    public function contactsIndex()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'))->with('page-title', 'Kelola Kontak');
    }

    public function contactsDestroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Pesan berhasil dihapus!');
    }

    // --- METHOD UNTUK KELOLA BLOG ---
    public function postsIndex()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'))->with('page-title', 'Kelola Blog');
    }

    public function postsCreate()
    {
        return view('admin.posts.create')->with('page-title', 'Tambah Artikel Baru');
    }

    public function postsStore(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        Post::create($validatedData);
        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function postsEdit(Post $post)
    {
        return view('admin.posts.edit', compact('post'))->with('page-title', 'Edit Artikel');
    }

    public function postsUpdate(Request $request, Post $post)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                \Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        $post->update($validatedData);
        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function postsDestroy(Post $post)
    {
        if ($post->image) {
            \Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dihapus!');
    }

    // --- METHOD UNTUK LAPORAN ---
    public function index()
    {
        return view('admin.reports.index')->with('page-title', 'Laporan');
    }

    public function bookingsPdf()
    {
        $bookings = Booking::with('room')->latest()->get();
        $pdf = Pdf::loadView('admin.reports.bookings_pdf', compact('bookings'));
        return $pdf->download('laporan_pemesanan_full.pdf');
    }

    public function bookingsPdfFiltered(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $bookingsQuery = Booking::with('room')->latest();
        if ($startDate && $endDate) {
            $bookingsQuery->whereBetween('created_at', [$startDate, $endDate]);
        }
        $bookings = $bookingsQuery->get();
        
        $pdf = Pdf::loadView('admin.reports.bookings_pdf', compact('bookings'));
        return $pdf->download('laporan_pemesanan_filter.pdf');
    }

    public function getChartData(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $bookingsQuery = Booking::query();
        if ($startDate && $endDate) {
            $bookingsQuery->whereBetween('created_at', [$startDate, $endDate]);
        }
        $bookingsData = $bookingsQuery
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $bookingsLabels = [];
        $bookingsValues = [];
        for ($i = 1; $i <= 12; $i++) {
            $bookingsLabels[] = date('M', mktime(0, 0, 0, $i));
            $bookingsValues[] = $bookingsData[$i] ?? 0;
        }

        $roomsStatusData = Room::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return response()->json([
            'bookings' => [
                'labels' => $bookingsLabels,
                'data' => $bookingsValues,
            ],
            'rooms_status' => [
                'labels' => array_keys($roomsStatusData),
                'data' => array_values($roomsStatusData),
            ],
        ]);
    }

    // Mencetak Laporan Kamar ke Excel dengan PhpSpreadsheet
    public function roomsExcel()
{
    // 1. Buat objek Spreadsheet baru
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // 2. Isi Header (Judul Kolom)
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Tipe Kamar');
    $sheet->setCellValue('C1', 'Deskripsi');
    $sheet->setCellValue('D1', 'Harga');
    $sheet->setCellValue('E1', 'Status');
    $sheet->setCellValue('F1', 'Gambar');

    // 3. Ambil data dari database
    $rooms = Room::all();

    // 4. Isi Data (Mulai dari baris ke-2)
    $row = 2;
    foreach ($rooms as $room) {
        $sheet->setCellValue('A' . $row, $room->id);
        $sheet->setCellValue('B' . $row, $room->room_type);
        $sheet->setCellValue('C' . $row, $room->description);
        $sheet->setCellValue('D' . $row, $room->price);
        $sheet->setCellValue('E' . $row, $room->status);
        $sheet->setCellValue('F' . $row, $room->image);
        $row++;
    }

    // 5. Buat writer untuk format Xlsx
    $writer = new Xlsx($spreadsheet);

    // 6. Set Header untuk Download
    $filename = 'laporan_kamar_' . date('Y-m-d') . '.xlsx';
    $headers = [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
    ];

    // 7. Kirim file ke browser untuk didownload
    return response()->streamDownload(
        $writer->save('php://output'),
        $filename,
        $headers
    );
}
}   