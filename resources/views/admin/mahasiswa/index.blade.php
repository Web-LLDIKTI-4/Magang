@extends('layouts/template')
@section('container')

<x-header-page 
    title="Peserta Magang" 
    subtitle="Daftar Peserta Magang"
/>

<div class="card">
    <div class="card-header">
        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ url('mahasiswa/import') }}" title="Import Data Mahasiswa">
            <i class="ri-chat-upload-line me-1"></i> Import Data Mahasiswa
        </a>
    </div>
    <div class="card-body">
        <x-loading />
    </div>
</div>
<x-script url="mahasiswa/listdata" />
@stop 