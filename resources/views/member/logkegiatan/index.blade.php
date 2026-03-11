@extends('layouts/template')
@section('container')
<x-header-page 
    title="Log Harian Magang" 
    subtitle="Daftar Log Harian Magang"
/> 

<div class="card">
    {{-- <div class="card-header">
        <x-button class="btn-sm btn-primary" modal="modalku" :modalSrc="url('logkegiatan/tambah')" title="Tambah Log Harian Magang">
            <i class="ri-add-line me-3"></i> 
            Tambah Log Harian Magang
        </x-button>
    </div> --}}
    <x-loading />
</div>
<x-script url="logkegiatan/listdata"/>
@stop 