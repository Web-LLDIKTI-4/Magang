@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Magang" 
    subtitle="Daftar Laporan Magang"
/>

<div class="card">
    <div class="card-body">
        <p id="resultcontent">loading data</p>
    </div>
</div>
<script>
$(function(){
    $('#modalku').on('show.bs.modal', function () {
        $(".modal-dialog").addClass("modal-lg");
    })
    $("#resultcontent").load("{{ url('laptugasakhir/listdata') }}");
})
</script>
@stop 