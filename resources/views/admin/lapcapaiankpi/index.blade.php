@extends('layouts/template')
@section('container')

<x-header-page 
    title="Capaian KPI Magang" 
    subtitle="Daftar Capaian KPI Magang"
/>

<div class="card">
    <div class="card-body">
        <p id="resultcontent">loding data</p>
    </div>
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