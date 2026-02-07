@extends('layouts/template')
@section('container')

<x-header-page 
    title="Mentoring Mahasiswa Magang" 
    subtitle="Daftar Mahasiswa Mentor Magang"
/>

<div class="card">
    <div class="card-header">
        <x-button 
            modal="modalku" 
            modalSrc="{{ url('dplmentoring/tambah') }}" 
            title="Tambah Mahasiswa"
            icon="ri-add-line me-1"
        >Tambah mahasiswa</x-button>
    </div>
    <x-loading />
</div>
<x-script url="dplmentoring/listdata" modalSize="modal-xl" />
@stop 