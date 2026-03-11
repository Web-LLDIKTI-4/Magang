@extends('layouts/template')
@section('title','Home')
@section('container')
<div class="container-xxl flex-grow-1 container-p-y">
    
    <div class="row g-6">
    <!-- Organic Sessions Chart-->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-1">Informasi Mentor</h5>
                <p class="mb-0 card-subtitle">Kegiatan Mentor</p>
            </div>
            <div class="card-body">
                @if($jumlahdpl != 0)
                <div class="d-flex align-items-center mb-6">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-info rounded">
                        <i class="ri-user-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        <h6 class="mb-1">Mentor</h6>
                        <small>{{$jumlahdpl}}</small>
                    </div>
                </div>
                @endif                
                <div class="d-flex align-items-center mb-6">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-info rounded">
                        <i class="ri-booklet-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        @if(Auth::user()->role === 'dpl')
                            @php
                                $persenjumlahlaporandpl = round(($jumlahlaporandpl/4)*100,1);
                            @endphp
                            <h6 class="mb-1">Laporan Bulanan</h6>
                            <small>{{$jumlahlaporandpl}} : {{$persenjumlahlaporandpl}} %</small>
                        @else
                            @php
                                if($jumlahlaporandpl > 0 && $jumlahdpl > 0){
                                    $persenjumlahlaporandpl = round(($jumlahlaporandpl/($jumlahdpl*4))*100,1);
                                }else{
                                    $persenjumlahlaporandpl = 0;
                                }
                            @endphp
                            <h6 class="mb-1">Laporan Mentor</h6>
                            <small>{{$jumlahlaporandpl}} : {{$persenjumlahlaporandpl}} %</small>
                        @endif  
                        
                    </div>
                </div>
                {{-- <div class="d-flex align-items-center">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-info rounded">
                        <i class="ri-star-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        <h6 class="mb-1">Konversi Nilai</h6>
                        @php
                        if($jumlahdplnilaikonversi == 0){
                            $persenjumlahdplnilaikonversi=0;
                        }else{
                            $persenjumlahdplnilaikonversi = round(($jumlahdplnilaikonversi/$jumlahdplmentoring)*100,1);
                        }
                        @endphp
                        <small>{{ $jumlahdplnilaikonversi }} : {{$persenjumlahdplnilaikonversi}} %</small>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    <!--/ Organic Sessions Chart-->

    <!-- Project Timeline Chart-->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="row">
                <div class="border-0 border-md-start">
                    <div class="card-header">
                        {{-- <div class="d-flex justify-content-between">
                            <div class="dropdown">
                                <button
                                class="btn btn-text-secondary rounded-pill text-muted border-0 p-1 ms-auto"
                                type="button"
                                id="projectTimeline"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="ri-more-2-line ri-20px"></i>
                                </button>
                                <!--
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="projectTimeline">
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                                <a class="dropdown-item" href="javascript:void(0);">Update</a>
                                </div>  
                                -->                 
                            </div>
                        </div> --}}
                        <h5 class="mb-1">Informasi Peserta</h5>
                        <p class="mb-0 card-subtitle">Magang</p>
                    </div>
                    <div class="card-body">
                        @if (Auth::user()->role == 'admin')
                            <div class="d-flex align-items-center mb-6">
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-primary rounded">
                                    <i class="ri-graduation-cap-line ri-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">Perguruan Tinggi Peserta Magang</h6>
                                    <small>{{ $jumlahpt }}</small>
                                </div>
                            </div>
                        @endif
                        <div class="d-flex align-items-center mb-6">
                            <div class="avatar">
                                <div class="avatar-initial bg-label-primary rounded">
                                <i class="ri-user-line ri-24px"></i>
                                </div>
                            </div>
                            <div class="ms-3 d-flex flex-column">
                                <h6 class="mb-1">Peserta Magang</h6>
                                @php
                                if($jumlahmahasiswa > 0)
                                    $persenjumlhmahasiswa = 100;
                                else
                                    $persenjumlhmahasiswa = 0;
                                @endphp
                                <small>{{ $jumlahmahasiswa }} : {{$persenjumlhmahasiswa}} %</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <div class="avatar">
                                <div class="avatar-initial bg-label-primary rounded">
                                    <i class="ri-chat-history-line ri-24px"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                @php
                                    if($jumlahlogbulanan == 0 || $jumlahmahasiswa == 0){
                                        $persenjumlahlogbulanan = 0;
                                    }else{
                                        $persenjumlahlogbulanan = round(($jumlahlogbulanan/($jumlahmahasiswa*1))*100,1);
                                    }
                                @endphp
                                <h6 class="mb-1">Log Bulanan Mahasiswa</h6>
                                <small>{{$jumlahlogbulanan}} : {{$persenjumlahlogbulanan}}%</small>
                            </div>  
                        </div>
                        @if($jumlahlogkegiatan)
                            <div class="d-flex align-items-center mb-6">
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-primary rounded">
                                    <i class="ri-bank-card-2-line ri-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3 d-flex flex-column">
                                    <h6 class="mb-1">Log Harian Mahasiswa</h6>
                                    @php
                                        if($jumlahmahasiswa > 0){
                                            $persenjumlahlogkegiatan = round(($jumlahlogkegiatan/($jumlahmahasiswa*30))*100,1);
                                        }else{
                                            $persenjumlahlogkegiatan = 0;
                                        }
                                    @endphp
                                    <small>{{$jumlahlogkegiatan}} : {{$persenjumlahlogkegiatan}}%</small>
                                </div>  
                            </div>                
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Project Timeline Chart-->
    </div>
</div>
@stop 