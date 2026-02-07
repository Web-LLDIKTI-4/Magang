<form class="ajax-form" method="post" action="{{ url('dpllaporan/insert') }}" data-table="laporandpl-dataTable">
    @csrf
    @method('PUT')
    <input type="hidden" name="bulan" value="{{$bulan}}">
    <input type="hidden" name="tahun" value="{{$tahun}}">
    <div class="alert alert-info">
        Panduan Pengisian :<br>
        1. Bagaimana aktifitas mentoring dan koordinasi dengan mahasiswa maupun perangkat desa dan atau kecamatan ?<br>
        2. Tantangan apa yang dihadapi selama di lokasi dan berikan alternatif solusi untuk menghadapainya ?<br>
        3. Apa saja dan jelaskan pengembangan kompetensi (hardskill maupun softskill) mahasiswa yang telah dicapai ?<br>
        4. Bagaimana capaian KPI yang telah ditetapkan berdasarkan program kerja para mahasiswa dan berikan penjelasannya?<br>
        minimal 200 kata (angka dan tanda baca tidak di hitung kata).
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea class="form-control summernote" name="deskripsi">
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
    $('.summernote').summernote({
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['misc', ['undo', 'redo']],
            // Anda tidak perlu menyertakan 'insert' di sini
        ],
        minHeight: 300, // Atur ketinggian minimum editor teks di sini (dalam piksel)
        // Opsi lainnya disini
        callbacks: {
            onKeyup: function() {
                var text = $(this).summernote('code');
                var plainText = text.replace(/(<([^>]+)>)/ig,"").trim(); // Menghapus tag HTML dari teks
                var wordArray = plainText.match(/\b[a-zA-Z]+\b/g); // Mencocokkan kata-kata (hanya huruf)
                var wordCount = wordArray ? wordArray.length : 0; // Menghitung panjang array kata atau 0 jika null
                $('#wordCount').text("Jumlah kata: " + wordCount);
            },
            onPaste: function (e) {
                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('text/html');
                e.preventDefault();
                var div = $('<div></div>');
                div.html(bufferText);
                div.find('*').removeAttr('style');
                setTimeout(function () {
                    document.execCommand('insertHtml', false, div.html());
                }, 10);
            }
        }
    });
});
</script>