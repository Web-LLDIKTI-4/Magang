@extends('layouts/template')
@section('container')

<x-header-page 
    title="Data Kegiatan Peserta Magang" 
    subtitle="Daftar Data Kegiatan Peserta Magang"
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