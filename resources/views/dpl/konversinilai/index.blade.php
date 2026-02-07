@extends('layouts/template')
@section('title','Data Nilai Structure form')
@section('container')

<x-header-page 
    title="Konversi Nilai" 
    subtitle="Struktur Form"
/>

<div class="card">
    <div class="card-header">
        <x-button 
            modal="modalku" 
            modalSrc="{{ url('dplkonversinilai/tambah') }}" 
            title="Tambah Data"
            icon="ri-add-line me-1"
        >Tambah Data</x-button>
    </div>
    <x-loading />
</div>
<x-script url="dplkonversinilai/listdata" />
@stop 