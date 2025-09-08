@extends('TokoRetail.layouts.main')
@section('container')
<div class="container">
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
          <a href="/kasir/keluar" class="btn icon"><i class="fa fa-left-long size"></i></a>
          <br>
          <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
          <h3 align="center">Barang Keluar</h3>
          <br>
        </div>
    </div>
</div>

<div class="col-lg-8 container">
    <div class="mb-3">
        <label for="filterType" class="form-label">Cetak Berdasarkan</label>
        <select class="form-select" id="filterType" onchange="toggleFilterOptions()">
            <option value="monthYear">Bulan dan Tahun</option>
            <option value="customDate">Tanggal</option>
            <option value="week">Minggu</option>
        </select>
    </div>

    <div id="monthYearFilter">
        <div class="mb-3">
            <label for="month" class="form-label">Bulan</label>
            <select class="form-select" id="month" name="month">
                @foreach(range(1, 12) as $month)
                    <option value="{{ $month }}">{{ ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$month - 1] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Tahun</label>
            <select class="form-select" id="year" name="year">
                @foreach(range(date('Y'), date('Y')-10) as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div id="customDateFilter" style="display: none;">
        <div class="mb-3">
            <label for="tglAwal" class="form-label">Tanggal Awal</label>
            <input type="date" class="form-control" id="tglAwal" name="tglAwal">
        </div>

        <div class="mb-3">
            <label for="tglAkhir" class="form-label">Tanggal Akhir</label>
            <input type="date" class="form-control" id="tglAkhir" name="tglAkhir">
        </div>
    </div>

    <div id="weekFilter" style="display: none;">
        <div class="mb-3">
            <label for="week" class="form-label">Minggu</label>
            <input type="text" class="form-control" id="week" name="week" readonly placeholder="Pilih minggu">
        </div>
        <div class="mb-3">
            <input type="week" id="weekPicker" style="position: fixed; opacity: 0;">
        </div>
    </div>

    <br><br>
    <a href="javascript:void(0)" onclick="return generateReportUrl()" class="btn btn-success col-md-12">
        Cetak Laporan <span data-feather="printer"></span>
    </a>
</div>

<script>
function toggleFilterOptions() {
    const filterType = document.getElementById('filterType').value;
    document.getElementById('monthYearFilter').style.display = filterType === 'monthYear' ? 'block' : 'none';
    document.getElementById('customDateFilter').style.display = filterType === 'customDate' ? 'block' : 'none';
    document.getElementById('weekFilter').style.display = filterType === 'week' ? 'block' : 'none';
}

function generateReportUrl() {
    const filterType = document.getElementById('filterType').value;
    let url = '/kasir/keluar/cetak/';

    if (filterType === 'monthYear') {
        const month = document.getElementById('month').value;
        const year = document.getElementById('year').value;
        const startDate = `${year}-${month.padStart(2, '0')}-01`;
        const endDate = new Date(year, month, 0).toISOString().split('T')[0];
        url += `${startDate}/${endDate}`;
    } else if (filterType === 'customDate') {
        const tglAwal = document.getElementById('tglAwal').value;
        const tglAkhir = document.getElementById('tglAkhir').value;
        if (!tglAwal || !tglAkhir) {
            alert('Please select both start and end dates');
            return false;
        }
        url += `${tglAwal}/${tglAkhir}`;
    } else if (filterType === 'week') {
        const weekInput = document.getElementById('weekPicker').value;
        if (!weekInput) {
            alert('Anda belum memilih minggu');
            return false;
        }
        const [year, week] = weekInput.split('-W');
        const startDate = getDateOfISOWeek(parseInt(week), parseInt(year));
        const endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + 6);
        url += `${startDate.toISOString().split('T')[0]}/${endDate.toISOString().split('T')[0]}`;
    }

    window.open(url, '_blank');
    return false;
}

function getDateOfISOWeek(week, year) {
    const simple = new Date(year, 0, 1 + (week - 1) * 7);
    const dow = simple.getDay();
    const ISOweekStart = simple;
    if (dow <= 4)
        ISOweekStart.setDate(simple.getDate() - simple.getDay() + 1);
    else
        ISOweekStart.setDate(simple.getDate() + 8 - simple.getDay());
    return ISOweekStart;
}

document.addEventListener('DOMContentLoaded', function() {
    const weekInput = document.getElementById('week');
    const weekPicker = document.getElementById('weekPicker');

    weekInput.addEventListener('click', function() {
        const rect = weekInput.getBoundingClientRect();
        const viewportHeight = window.innerHeight;
        const viewportWidth = window.innerWidth;
        
        // Position the week picker near the center of the screen
        weekPicker.style.top = `${viewportHeight / 2 - 100}px`;
        weekPicker.style.left = `${viewportWidth / 2 - 150}px`;
        
        weekPicker.showPicker();
    });

    weekPicker.addEventListener('change', function() {
        const [year, week] = this.value.split('-W');
        const indonesianMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const startDate = getDateOfISOWeek(parseInt(week), parseInt(year));
        const endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + 6);
        
        const formattedDate = `Minggu ${week}, ${startDate.getDate()} ${indonesianMonths[startDate.getMonth()]} - ${endDate.getDate()} ${indonesianMonths[endDate.getMonth()]} ${year}`;
        weekInput.value = formattedDate;
    });
});
</script>

@endsection