@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Bulanan Magang" 
    subtitle="Daftar Log Bulanan Magang"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="admlogbulanan/listdata" />
@stop 