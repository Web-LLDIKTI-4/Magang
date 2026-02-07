@extends('layouts/template')
@section('container')

<x-header-page 
    title="Kata Sandi" 
    subtitle="Kelola Kata Sandi"
/>

<div class="card">
    <div class="card-body">
        <form method="post" class="ajax-form" action="{{ url('setting/update') }}">
            @csrf
            @method('PUT')
            <div class="form-group form-floating form-floating-outline mb-6">
                <input type="text" name="plama" class="form-control">
                <label>Masukan Password Lama</label>
                <span id="plama_error" class="text-danger"></span>
            </div>
            <div class="row">
                <div class="form-group col form-floating form-floating-outline mb-6">
                    <input type="text" name="pbaru" class="form-control">
                    <label>Masukan Password Baru</label>
                    <span id="pbaru_error" class="text-danger"></span>
                </div>
                <div class="form-group col form-floating form-floating-outline mb-6">
                    <input type="text" name="pbaruulangi" class="form-control">
                    <label>Ulangi Password Baru</label>
                    <span id="pbaruulangi_error" class="text-danger"></span>
                </div>
            </div>
            <hr>
            <x-button type="submit" id="btnSubmit_form-update" class="btn-primary">
                <i class="ri-save-3-line ri-16px me-2"></i>
                Simpan
            </x-button>
        </form>
    </div>
</div>
<x-script />
@stop 