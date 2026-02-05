@extends('layouts/template')
@section('container')

<x-header-page 
    title="Capaian KPI Magang" 
    subtitle="Daftar Capaian KPI Magang"
/>

<div class="card">
    <x-loading />
</div>
<script>
$(function(){
    $('#modalku').on('show.bs.modal', function () {
        $(".modal-dialog").addClass("modal-lg");
    })
    $("#resultcontent").load("{{ url('lapcapaiankpi/listdata') }}");
})
</script>
@stop 