<p>
  <button class="btn btn-primary btn-sm" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
    Data log bulanan bulan <b class="ms-1 me-1"> {{ Carbon\Carbon::create()->month($bulan)->format('F')}}</b> tahun <b class="ms-1 me-1"> {{ $tahun }}</b>
  </button>
</p>
<div class="collapse" id="collapseExample">
  <div class="card card-body">
    @if(!$logharian->isEMpty())
        <table class="table table-striped table-sm" id="tabel-data">
            <thead>
                <tr>
                    <th width="1%">No</th><th>Tanggal</th><th>Deskripsi</th><th>Link Dokumen</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logharian as $row)
                    <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->tanggal }}</td>
                    <td>{!! $row->deskripsi !!}</td>
                    <td><a href="{{ $row->tautan }}" target="_blank">{{ $row->tautan }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div>tidak ada log harian bulan <b>{{ Carbon\Carbon::create()->month($bulan)->format('F')}}</b> tahun <b>{{ $tahun }}</b> </div>
    @endif
  </div>
</div>
<form class="ajax-form" method="post" action="{{ url('logbulanan/insert') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="bulan" value="{{$bulan}}">
    <input type="hidden" name="tahun" value="{{$tahun}}">    
    <div class="alert alert-solid-info d-flex align-items-center">
        Panduan Pengisian Log Bulanan : <br />
        1. Bagaimana aktifitas mentoring oleh mentor ? <br />
        2. Apa yang dikerjakan dan bagaimana perkembangannya, apakah itu pekerjaan rutin atau yang berkaitan dengan KPI ? <br />
        3. Tantangan apa yang dihadapi selama magang dan berikan alternatif solusi untuk menghadapainya ? <br />
        4. Apa saja dan jelaskan pengembangan kompetensi (hardskill maupun softskill) yang telah dicapai ? <br />
        minimal 200 kata (angka dan tanda baca tidak di hitung kata).
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea class="form-control deskripsi" name="deskripsi" rows="10" style="height: auto; min-height: 200px;">
            @if($isi)
                {{ formatTextForm($isi->deskripsi) }}
            @endif
        </textarea>
        <label>Log bulanan : Bulan <b>{{ Carbon\Carbon::create()->month($bulan)->format('F')}}</b> Tahun <b>{{ $tahun }}</b> </label>
        <p id="wordCount" class="ps-5">Jumlah kata: 0</p>
        <span id="deskripsi_error" class="text-danger"></span>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">       
        <input type="text" class="form-control" name="tautan" value="{{ $isi->tautan ?? '' }}">
        <label>Tautan Dokumen (Keterangan : Tautan google drive yang berisikan dokumen laporan bulanan)</label>
    </div>
    <br>
    <button type="submit" id="btnSubmit_form-tambah" class="btn btn-sm btn-primary"><i class="ri-save-2-fill pe-1"></i> Simpan</button>
</form>
        
<script>
    $(function(){
        // Fungsi untuk menghitung word count
        function updateWordCount() {
            var text = $('.deskripsi').val().trim();
            var wordCount = text ? text.split(/\s+/).length : 0;
            $('#wordCount').text("Jumlah kata: " + wordCount);
        }

        // Hitung word count saat halaman load
        updateWordCount();

        // Hitung word count saat input berubah
        $('.deskripsi').on('input', function() {
            updateWordCount();
        });
    });
</script>