@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan DPL" 
    subtitle="Daftar Laporan DPL"
/>

<div class="card">
    <div class="card-body">
        <p id="resultcontent">loading data</p>
    </div>
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlaporandpl/listdata') }}");
    })
</script>
@stop 