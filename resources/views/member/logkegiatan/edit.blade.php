<form id="form-ubah" class="ajax-form" method="post" action="{{ url('logkegiatan/update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_log" value="{{ $data->id_log }}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ $data->tanggal }}">
        <label>Tanggal</label>
        <span id="tanggal_error" class="text-danger"></span>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="deskripsi" class="form-control form-control-sm deskripsi" rows="10" style="height: auto; min-height: 200px;">{{ formatTextForm($data->deskripsi) }}</textarea>
        <p id="wordCount">Jumlah kata: 0</p>
        <label>Deskripsi</label>
        <span id="deskripsi_error" class="text-danger"></span>
    </div>
    <div class="row">
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="volume" class="form-control form-control-sm" value="{{ $data->volume }}">
            <label>Volume</label>
            <span id="volume_error" class="text-danger"></span>
        </div>
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="satuan" class="form-control form-control-sm" value="{{ $data->satuan }}">
            <label>Satuan</label>
            <span id="satuan_error" class="text-danger"></span>
        </div>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kpi" class="form-control form-control-sm">
            @if($kpi)
                @foreach($kpi as $row)
                    <option value="{{ $row->id_kpi }}" @if($row->id_kpi == $data->id_kpi) selected @endif>{{ $row->nama_kpi }}</option>
                @endforeach
            @endif
        </select>
        <label>KPI</label>
        <span id="id_kpi_error" class="text-danger"></span>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" class="form-control" name="tautan" value="{{ $data->tautan }}">
        <label>Tautan Dokumen</label>
    </div>
    <hr/>
    <x-button type="submit" id="btnSubmit_form-ubah">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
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