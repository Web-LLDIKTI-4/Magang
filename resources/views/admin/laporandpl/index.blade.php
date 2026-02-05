@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan DPL" 
    subtitle="Daftar Laporan DPL"
/>

<div class="card">
    <x-loading />
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlaporandpl/listdata') }}");
    })
</script>
@stop 