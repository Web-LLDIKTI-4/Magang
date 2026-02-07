@extends('layouts/template')
@section('container')
<x-header-page 
    title="Profil" 
    subtitle="Kelola Profil"
/> 

<x-loading />
<x-script url="mhsprofile/data" />
@stop 