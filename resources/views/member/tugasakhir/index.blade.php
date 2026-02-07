@extends('layouts/template')
@section('container')
<x-header-page 
    title="Laporan Magang" 
    subtitle="Daftar Laporan Magang"
/>

<div class="card">
    <div class="card-header">
        <x-button class="btn-sm btn-primary" modal="modalku" :modalSrc="url('tugasakhir/tambah')" title="Tambah Laporan Magang">
            <i class="ri-add-line me-3"></i> 
            Tambah Laporan Magang
        </x-button>
    </div>
    <x-loading />
</div>
<x-script url="tugasakhir/listdata"/>
@stop 