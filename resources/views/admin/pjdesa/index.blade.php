@extends('layouts/template')
@section('container')

<x-header-page 
    title="Ketua Kelompok Magang" 
    subtitle="Daftar Ketua Kelompok Magang"
/>

<div class="card">
    <div class="card-header">
        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ url('pjdesa/tambah') }}" title="Tambah Data"><i class="ri-add-circle-line me-1"></i>Tambah Data</a>
    </div>
    <x-loading />
</div>
<x-script url="pjdesa/listdata" />
@stop 