@extends('layouts/template')
@section('container')

<x-header-page 
    title="Capaian KPI Magang" 
    subtitle="Daftar Capaian KPI Magang"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="lapcapaiankpi/listdata" />
@stop 