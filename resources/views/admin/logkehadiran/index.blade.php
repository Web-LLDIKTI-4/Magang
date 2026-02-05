@extends('layouts/template')
@section('container')

<x-header-page 
    title="Kehadiran Magang" 
    subtitle="Daftar Kehadiran Magang"
/>

<div class="card">
    <div class="card-body">
        <p id="resultcontent">loding data</p>
    </div>
</div>
<script>
    $(function(){
        $("#resultcontent").load("{{ url('admlogkehadiran/listdata') }}");
    })
</script>
@stop 