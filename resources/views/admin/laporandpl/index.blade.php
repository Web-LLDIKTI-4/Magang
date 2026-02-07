@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Bulanan DPL" 
    subtitle="Daftar Laporan Bulanan DPL"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="admlaporandpl/listdata" />
@stop 