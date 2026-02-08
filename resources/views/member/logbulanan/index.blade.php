@extends('layouts/template')
@section('container')
<x-header-page 
    title="Log Bulanan" 
    subtitle="Daftar Log Bulanan"
/>

<div class="card mb-5">
    <x-loading />
</div>
<div class="card">
    <div class="card-header">
        <div class="alert alert-info">
            Pilih tahun dan bulan lalu tekan filter untuk menambahkan log bulanan (Jika pada bulan tersebut sudah ada data, maka data akan ditampilkan).
        </div>
        <form method="post" id="form-filter-bulan" action="{{ url('logbulanan/tambah') }}">
            @csrf
            <div class="row">
                <div class="col form-group form-floating form-floating-outline mb-6">
                    <select name="tahun" class="form-control form-control-sm">
                        @for($th=date('Y')-1; $th<=date('Y'); $th++)
                        <option value="{{ $th }}" @if($th == date("Y")) selected @endif>{{ $th }}</option>
                        @endfor
                    </select>
                    <label>Pilih Tahun</label>
                </div>
                <div class="col form-group form-floating form-floating-outline mb-6">
                    <select name="bulan" class="form-control form-control-sm">
                        @foreach ($namaBulan as $nomorBulan => $bulan)
                            <option value="{{ $nomorBulan }}" @if($nomorBulan == date("m")) selected @endif>{{ $bulan }}</option>
                        @endforeach
                    </select>
                    <label> Pilih Bulan </label>
                </div>
                <div class="col mt-1">
                    <button type="submit" id="btnSubmit_form-filter-bulan" class="btn btn-primary btn-lg"><i class="ri-filter-3-fill pe-1"></i> Filter Data</button>
                </div>
            </div>
        </form> 
    </div>
</div>
<x-script url="logbulanan/listdata" />

<script>
$(function(){
    $("#form-filter-bulan").on("submit", function(e){
        e.preventDefault();
        var form = $(this);
        var action = form.attr("action");
        var btnSubmit = $("#btnSubmit_form-filter-bulan");
        var btnHtml = btnSubmit.html();
        
        $.ajax({
            type: 'post',
            url: action,
            data: form.serialize(),
            beforeSend: function(){
                btnSubmit.prop("disabled", true);
                btnSubmit.html("<span class='spinner-grow spinner-grow-sm me-2'></span> loading...");
            },
            complete: function(){
                btnSubmit.prop("disabled", false);
                btnSubmit.html(btnHtml);
            },
            success: function(html){
                $("#resultcontent").html(html);
            },
            error: function(xhr){
                toastr.error('Terjadi kesalahan');
                console.log(xhr.responseText);
            }
        });
    });
});
</script>
@stop 