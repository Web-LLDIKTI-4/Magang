@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Bulanan Mentor" 
    subtitle="Daftar Laporan Bulanan Mentor"
/>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col form-group form-floating form-floating-outline mb-6">
                <select name="tahun" id="filter_tahun" class="form-control form-control-sm">
                    @for($th=date('Y')-1; $th<=date('Y'); $th++)
                        <option value="{{ $th }}" @if($th == date("Y")) selected @endif>{{ $th }}</option>
                    @endfor
                </select>
                <label>Pilih Tahun</label>
            </div>
            <div class="col form-group form-floating form-floating-outline mb-6">
                <select name="bulan" id="filter_bulan" class="form-control form-control-sm">
                    @foreach ($namaBulan as $nomorBulan => $bulan)
                        <option value="{{ $nomorBulan }}" @if($nomorBulan == date("m")) selected @endif>{{ $bulan }}</option>
                    @endforeach
                </select>
                <label> Pilih Bulan </label>
            </div>
            <div class="col mt-1">
                <button type="button" id="btn-filter" class="btn btn-lg btn-secondary me-2">
                    <i class="ri-filter-3-fill pe-1"></i> Filter
                </button>
                <button type="button" id="btn-tambah-laporan" class="btn btn-lg btn-primary" data-bs-toggle="modal" data-bs-target="#modalku">
                    <i class="ri-add-line pe-1"></i> Tambah/Edit Laporan
                </button>
            </div>
        </div>
    </div>
    
    <x-loading />
</div>
<x-script url="dpllaporan/listdata" />
<script>
$(function(){
    // Filter button handler
    $('#btn-filter').on('click', function(){
        var tahun = $('#filter_tahun').val();
        var bulan = $('#filter_bulan').val();
        var table = $('#laporandpl-dataTable').DataTable();
        table.ajax.url("{{ route('dpllaporan.listdataserver') }}?tahun=" + tahun + "&bulan=" + bulan).load();
    });

    $('#btn-tambah-laporan').on('click', function(){
        var tahun = $('#filter_tahun').val();
        var bulan = $('#filter_bulan').val();
        var url = "{{ url('dpllaporan/tambah') }}?tahun=" + tahun + "&bulan=" + bulan;
        $('#modalku .modal-body').load(url, function(){
            // Init select2 if any
            $(this).find('.select2').each(function(){
                $(this).select2({
                    dropdownParent: $('#modalku')
                });
            });
        });
    });
});
</script>
@stop 