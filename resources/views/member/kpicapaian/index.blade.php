@extends('layouts/template')
@section('container')

<x-header-page 
    title="Capaian KPI" 
    subtitle="Daftar Capaian KPI"
/>

<div class="card">
    <div class="card-header">
        <x-button class="btn-sm btn-primary" modal="modalku" :modalSrc="url('kpicapaian/tambah')" title="Tambah Capaian KPI">
            <i class="ri-add-line me-3"></i> 
            Tambah Capaian KPI
        </x-button>
    </div>
    <x-loading />
</div>
<x-script url="kpicapaian/listdata"/>
@stop 