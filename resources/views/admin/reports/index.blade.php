@extends('admin.layouts.sidebar')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Laporan</h1>

    <!-- Tampilkan Pesan Error atau Sukses -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Card untuk Filter Laporan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Filter Data (Per Bulan)</h6>
        </div>
        <div class="card-body">
            <form id="reportForm">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="month">Bulan</label>
                            <select name="month" id="month" class="form-control">
                                <option value="">-- Pilih Bulan --</option>
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Maret</option>
                                <option value="04">April</option>
                                <option value="05">Mei</option>
                                <option value="06">Juni</option>
                                <option value="07">Juli</option>
                                <option value="08">Agustus</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="year">Tahun</label>
                            <select name="year" id="year" class="form-control">
                                <option value="">-- Pilih Tahun --</option>
                                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Filter Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Teks untuk Menampilkan Rentang Tanggal -->
    <div class="alert alert-info" id="dateRangeInfo" style="display: none;">
        Menampilkan data bulan: <strong id="dateRangeText"></strong>
    </div>

    <!-- Card untuk Diagram -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Grafik Pemesanan per Bulan</h6>
                </div>
                <div class="card-body">
                    <canvas id="bookingsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Proporsi Status Kamar</h6>
                </div>
                <div class="card-body">
                    <canvas id="roomsStatusChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Card untuk Aksi Cetak/Unduh -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Laporan Pemesanan (PDF)</h6>
                </div>
                <div class="card-body text-center">
                    <p>Cetak data pemesanan berdasarkan filter bulan di atas.</p>
                    <!-- Tombol PDF yang sudah diperbaiki -->
                    <button id="downloadPdf" class="btn btn-danger btn-lg" disabled data-pdf-url="{{ route('admin.reports.bookings-pdf-filtered') }}">
                        <i class="fas fa-file-pdf mr-2"></i> Cetak PDF
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Laporan Kamar (Excel)</h6>
                </div>
                <div class="card-body text-center">
                    <p>Unduh semua data kamar ke dalam file Excel.</p>
                    <a href="{{ route('admin.reports.rooms-excel') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-file-excel mr-2"></i> Unduh Excel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Script untuk Chart dan Interaksi -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bookingsChartCtx = document.getElementById('bookingsChart').getContext('2d');
        const roomsStatusChartCtx = document.getElementById('roomsStatusChart').getContext('2d');
        const downloadPdfBtn = document.getElementById('downloadPdf');

        let bookingsChart = new Chart(bookingsChartCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Jumlah Pemesanan',
                    data: [], // Data kosong awalnya
                    backgroundColor: 'rgba(233, 30, 99, 0.5)',
                    borderColor: 'rgba(233, 30, 99, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        let roomsStatusChart = new Chart(roomsStatusChartCtx, {
            type: 'pie',
            data: {
                labels: [], 
                datasets: [{
                    data: [],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                }
            }
        });

        // --- Fungsi untuk Update Chart ---
        function updateChartsAndPdfLink() {
            const month = document.getElementById('month').value;
            const year = document.getElementById('year').value;

            if (month && year) {
                // Tampilkan info rentang tanggal
                const monthName = new Date(year, month - 1).toLocaleDateString('id-ID', { month: 'long' });
                document.getElementById('dateRangeInfo').style.display = 'block';
                document.getElementById('dateRangeText').innerText = `Menampilkan data bulan: ${monthName} ${year}`;

                // Fetch data chart dari server
                fetch(`/admin/reports/chart-data?month=${month}&year=${year}`)
                    .then(response => response.json())
                    .then(data => {
                        // --- TAMBAHKAN INI UNTUK DEBUG ---
                        console.log('Data dari server:', data);
                        // -----------------------------------------

                        // Update chart pemesanan
                        bookingsChart.data.labels = data.bookings.labels;
                        bookingsChart.data.datasets[0].data = data.bookings.data;
                        bookingsChart.update();

                        // Update chart status kamar
                        roomsStatusChart.data.labels = data.rooms_status.labels;
                        roomsStatusChart.data.datasets[0].data = data.rooms_status.data;
                        roomsStatusChart.update();
                    });

                // Update link PDF
                const pdfUrl = downloadPdfBtn.dataset.pdfUrl;
                downloadPdfBtn.onclick = function() {
                    window.open(`${pdfUrl}?month=${month}&year=${year}`, '_blank');
                };
                downloadPdfBtn.disabled = false;
            } else {
                document.getElementById('dateRangeInfo').style.display = 'none';
                downloadPdfBtn.disabled = true;
            }
        }

        // --- Event Listener untuk Filter ---
        document.getElementById('reportForm').addEventListener('submit', function (e) {
            e.preventDefault();
            updateChartsAndPdfLink();
        });

        // --- PANGGIL FUNGSI SAAT HALAMAN PERTAMA KALI DIMUAT ---
        // Ini akan mengambil data bulan saat ini dan menampilkannya
        updateChartsAndPdfLink();
    });
</script>
@endpush