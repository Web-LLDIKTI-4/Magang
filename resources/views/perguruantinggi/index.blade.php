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
            
            <x-button modal="modalku" modalSrc="{{ url('perguruantinggi/tambah') }}" title="Tambah Perguruan Tinggi">
                <i class="ri-add-line me-2"></i>
                Tambah Perguruan Tinggi
            </x-button>
        </div>
    </div>
    <x-loading />
</div>
<x-script url="perguruantinggi/listdata" />
@stop 