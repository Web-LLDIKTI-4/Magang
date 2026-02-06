@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Magang" 
    subtitle="Daftar Log Harian Magang"
/>

<div class="card">
    <x-loading />
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlogkegiatan/listdata') }}");
    })
</script>
@stop 