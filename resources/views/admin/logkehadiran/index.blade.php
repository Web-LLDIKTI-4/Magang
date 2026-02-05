@extends('layouts/template')
@section('container')

<x-header-page 
    title="Kehadiran Magang" 
    subtitle="Daftar Kehadiran Magang"
/>

<div class="card">
    <x-loading />
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlogkehadiran/listdata') }}");
    })
</script>
@stop 