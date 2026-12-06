@extends('layouts.app')
@section('title', 'Laporan PDF & Excel')
@section('page-title', 'Pusat Laporan PDF & Excel')
@section('content')
<div class="row">
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-success"><i class="fas fa-tractor"></i></span><div class="info-box-content"><span class="info-box-text">Total Panen</span><span class="info-box-number">{{ number_format($ringkasan['total_panen_kg'],0,',','.') }} kg</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-info"><i class="fas fa-coins"></i></span><div class="info-box-content"><span class="info-box-text">Nilai Panen</span><span class="info-box-number">Rp {{ number_format($ringkasan['total_nilai_panen'],0,',','.') }}</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-warning"><i class="fas fa-shopping-cart"></i></span><div class="info-box-content"><span class="info-box-text">Transaksi</span><span class="info-box-number">{{ $ringkasan['total_transaksi'] }} Pesanan</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-primary"><i class="fas fa-chart-line"></i></span><div class="info-box-content"><span class="info-box-text">Omzet</span><span class="info-box-number">Rp {{ number_format($ringkasan['total_omzet'],0,',','.') }}</span></div></div></div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-danger">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-file-pdf text-danger mr-1"></i> Export PDF (DomPDF)</h3></div>
            <div class="card-body">
                <a href="{{ route('laporan.pdf.panen') }}" class="btn btn-outline-danger btn-block mb-2"><i class="fas fa-download mr-1"></i> Download PDF Laporan Hasil Panen</a>
                <a href="{{ route('laporan.pdf.rantai-pasok') }}" class="btn btn-danger btn-block"><i class="fas fa-download mr-1"></i> Download PDF Laporan Rantai Pasok</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-file-excel text-success mr-1"></i> Export Excel (.xlsx)</h3></div>
            <div class="card-body">
                <a href="{{ route('laporan.excel.panen') }}" class="btn btn-outline-success btn-block mb-2"><i class="fas fa-download mr-1"></i> Download Excel Data Panen (.xlsx)</a>
                <a href="{{ route('laporan.excel.pesanan') }}" class="btn btn-outline-success btn-block mb-2"><i class="fas fa-download mr-1"></i> Download Excel Transaksi Rantai Pasok (.xlsx)</a>
                <a href="{{ route('laporan.excel.full') }}" class="btn btn-success btn-block"><i class="fas fa-file-excel mr-1"></i> Download Excel Lengkap (Multi-Sheet .xlsx)</a>
            </div>
        </div>
    </div>
</div>
@endsection
