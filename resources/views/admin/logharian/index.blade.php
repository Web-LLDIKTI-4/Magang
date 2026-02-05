@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Magang" 
    subtitle="Daftar Log Harian Magang"
/>

<div class="card">
    <div class="card-body">
        <p id="resultcontent">loding data</p>
    </div>
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlogharian/listdata') }}");
    })
</script>
@stop 