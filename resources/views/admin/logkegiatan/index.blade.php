@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Magang" 
    subtitle="Daftar Log Harian Magang"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="admlogkegiatan/listdata" />
@stop 