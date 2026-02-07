@extends('layouts/template')
@section('container')

<x-header-page 
    title="Konversi Nilai" 
    subtitle="Free Form"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="admfreeform/listdata" />
@stop 