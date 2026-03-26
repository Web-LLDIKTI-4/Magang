<form class="ajax-form" method="post" action="{{ url('dpllaporan/insert') }}" data-table="laporandpl-dataTable">
    @csrf
    @method('PUT')
    <input type="hidden" name="bulan" value="{{$bulan}}">
    <input type="hidden" name="tahun" value="{{$tahun}}">
    <div class="alert alert-info">
        Panduan Pengisian Log Bulanan Mentor : <br />
        1. Bagaimana aktifitas mentoring dan koordinasi dengan mahasiswa ? <br />
        2. Tantangan apa yang dihadapi selama di melakukan mentoring dan berikan alternatif solusi untuk menghadapainya ? <br />
        3. Apa saja dan jelaskan pengembangan pengetahuan dan kompetensi (hardskill maupun softskill) mahasiswa yang telah dicapai ? <br />
        4. Bagaimana capaian KPI para mentee selama proses magang dan berikan penjelasannya? <br />
        minimal 200 kata (angka dan tanda baca tidak di hitung kata).
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea class="form-control deskripsi" name="deskripsi" rows="10" style="height: auto; min-height: 200px;">
            @if($isi)
                {{ $isi->deskripsi }}
            @endif
        </textarea>
        <label>Log bulanan : Bulan <b>{{ Carbon\Carbon::create()->month($bulan)->format('F')}}</b> Tahun <b>{{ $tahun }}</b> </label>
        <p id="wordCount">Jumlah kata: 0</p>
    </div>
    <span id="deskripsi_error" class="text-danger"></span>
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" class="form-control" name="tautan" value="@if($isi) {{$isi->tautan}}  @endif">
        <label>Tautan Dokumen</label>
        <div class="alert alert-info">
        Keterangan : Tautan google drive yang berisikan dokumen laporan bulanan
        </div>

    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-laporan">
        <i class="ri-save-line me-2"></i> Simpan
    </x-button>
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