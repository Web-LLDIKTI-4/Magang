@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kehadiran" 
    subtitle="Daftar Kehadiran"
/>

<div class="card">
    {{-- <div class="card-header">
        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ url('logkehadiran/tambahizin') }}" title="Laporan Izin"><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</a>
        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ url('logkehadiran/tambah') }}" title="Laporan Kehadiran"><i class="ri-calendar-todo-line pe-1"></i> Laporan Kehadiran</a>
    </div> --}}
    <x-loading />
</div>
<x-script url="logkehadiran/listdata"/>
@stop 