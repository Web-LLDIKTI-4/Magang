@extends('layouts/template')
@section('container')

<x-header-page 
    title="Nilai Free Form DPL" 
    subtitle="Free Form"
/>

<div class="card">
    <div class="card-header">
        <x-button 
            modal="modalku" 
            modalSrc="{{ url('dplfreeform/tambah') }}" 
            title="Tambah Data"
            icon="ri-add-line me-1"
        >Tambah Data</x-button>
    </div>
    <x-loading />
</div>
<x-script url="dplfreeform/listdata" />
@stop 