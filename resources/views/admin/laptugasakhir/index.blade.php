@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Magang" 
    subtitle="Daftar Laporan Magang"
/>

<div class="card">
    <x-loading />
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