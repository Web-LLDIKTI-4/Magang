@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Bulanan Mentor" 
    subtitle="Daftar Laporan Bulanan Mentor"
/>

<div class="card">
    <div class="card-header">
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="col form-group form-floating form-floating-outline">
                <select name="tahun" id="filter_tahun" class="form-control form-control-sm">
                    @for($th=date('Y')-1; $th<=date('Y'); $th++)
                        <option value="{{ $th }}" @if($th == date("Y")) selected @endif>{{ $th }}</option>
                    @endfor
                </select>
                <label>Pilih Tahun</label>
            </div>
            <div class="col form-group form-floating form-floating-outline">
                <select name="bulan" id="filter_bulan" class="form-control form-control-sm">
                    @foreach ($namaBulan as $nomorBulan => $bulan)
                        <option value="{{ $nomorBulan }}" @if($nomorBulan == date("m")) selected @endif>{{ $bulan }}</option>
                    @endforeach
                </select>
                <label> Pilih Bulan </label>
            </div>
            <x-button id="btn-filter" class="btn-success">
                <i class="ri-filter-2-line me-2"></i>
                Filter
            </x-button>
            <x-button id="btn-tambah-laporan" title="Tambah Laporan Bulanan Mentor">
                <i class="ri-add-line me-2"></i>
                Tambah / Edit Laporan Bulanan Mentor
            </x-button>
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