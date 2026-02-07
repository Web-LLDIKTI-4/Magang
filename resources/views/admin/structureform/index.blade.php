@extends('layouts/template')
@section('title','Konversi Nilai')
@section('container')
<x-header-page 
    title="Konversi Nilai" 
    subtitle="Struktur Form"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="admstructureform/listdata" />
@stop 