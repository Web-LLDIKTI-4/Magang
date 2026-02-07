@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Magang" 
    subtitle="Daftar Laporan Magang"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="laptugasakhir/listdata" />
@stop 