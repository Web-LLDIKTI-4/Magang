@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kelola User" 
    subtitle="Daftar Kelola User"
/>

<div class="card">
    <div class="card-header d-flex flex-column flex-md-row gap-3">
        <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ url('user/getdatamember') }}" title="Tambah User Mahasiswa">
            <i class="ri-user-add-line me-2"></i>
            Tambah User Mahasiswa
        </a>
        <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ url('user/adduser') }}" title="Tambah User DPL/Admin">
            <i class="ri-user-add-line me-2"></i>
            Tambah User Non Mahasiswa
        </a>
        {{-- <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ url('user/adduserpt') }}" title="Buat User">tambah user perguruan tinggi</a> --}}
    </div>
    <x-loading />
</div>
<script>
$(function(){
    $('#modalku').on('show.bs.modal', function (e) {
        $(".modal-dialog").addClass('modal-xl');
    })
    $("#resultcontent").load("{{ url('user/listdata') }}");

})    
</script>
@stop 