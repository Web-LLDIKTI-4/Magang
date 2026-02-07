@extends('layouts/template')
@section('container')

<x-header-page 
    title="Mentoring Peserta Magang" 
    subtitle="Daftar Mentoring Peserta Magang"
/>

<div class="card">
    <div class="card-header">
        <x-button 
            modal="modalku" 
            modalSrc="{{ url('dplmentoring/tambah') }}" 
            title="Tambah Mentor / Peserta Magang"
            icon="ri-add-line me-1"
        >Tambah Mentor / Peserta Magang</x-button>
    </div>
    <x-loading />
</div>
<x-script url="dplmentoring/listdata" modalSize="modal-xl" />
@stop 