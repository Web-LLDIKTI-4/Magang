@extends('layouts/template')
@section('container')
<x-header-page 
    title="Perguruan Tinggi" 
    subtitle="Daftar Perguruan Tinggi"
/>

<div class="card">
    <div class="card-header">
        <div class="d-flex">
            <form id="form-tambah" method="post" action="{{ url('perguruantinggi/getdata') }}">
                @csrf
                @method('PUT')
                <button  type="submit" id="btnSubmit_form-tambah" class="btn btn-sm btn-primary">
                    <i class="ri-loop-left-line me-2"></i> 
                    Sync PDDIKTI
                </button>
            </form>&nbsp;
            <a href="#modalku" data-bs-toggle="modal" data-src="{{ url('perguruantinggi/tambah') }}" class="btn btn-primary btn-sm modalButton" title="Tambah Perguruan Tinggi">
                <i class="ri-play-list-add-line me-2"></i>Tambah PT
            </a>
        </div>
    </div>
    <x-loading />
</div>
<x-script url="perguruantinggi/listdata" />
@stop 