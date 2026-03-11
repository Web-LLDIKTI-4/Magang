<form id="form-tambah" class="ajax-form" method="post" action="{{ url('logkegiatan/insert') }}">
    @csrf
    @method('PUT')
    {{-- <div class="form-group form-floating form-floating-outline mb-6">
        <input type="date" name="tanggal" class="form-control form-control-sm">
        <label>Tanggal</label>
        <span id="tanggal_error" class="text-danger"></span>
    </div> --}}
    <div class="alert alert-solid-info d-flex align-items-center">
        <span class="alert-icon rounded">
            <i class="ri-error-warning-line ri-22px"></i>
        </span>
            Panduan Pengisian :<br>
            tidak diisikan gambar/dokumentasi kegiatan, hanya narasi atas kegiatan yang telah dilakukan
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="deskripsi" class="form-control form-control-sm deskripsi" rows="10" style="height: auto; min-height: 200px;"></textarea>
        <label>Deskripsi</label>
        <p id="wordCount">Jumlah kata: 0</p>
        <span id="deskripsi_error" class="text-danger"></span>
    </div>
    <div class="row">
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="volume" class="form-control form-control-sm">
            <label>Volume</label>
            <span id="volume_error" class="text-danger"></span>
        </div>
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="satuan" class="form-control form-control-sm">
            <label>Satuan</label>
            <span id="satuan_error" class="text-danger"></span>
        </div>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kpi" class="form-control form-control-sm">
            @if($kpi)
                @foreach($kpi as $row)
                    <option value="{{ $row->id_kpi }}">{{ $row->nama_kpi }}</option>
                @endforeach
            @endif
        </select>
        <label>KPI</label>
        <span id="id_kpi_error" class="text-danger"></span>
    </div>
    <div class="alert alert-solid-info d-flex align-items-center">Keterangan : Tautan dokumentasi kegiatan dalam bentuk google drive atau media sosial</div>

    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" class="form-control" name="tautan">
        <label>Tautan Dokumen</label>
    </div>
    <hr/>
    <x-button type="submit" id="btnSubmit_form-tambah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>
        
<script>
    $(function(){
        $('.deskripsi').on('input', function() {
            var text = $(this).val().trim();
            var wordCount = text ? text.split(/\s+/).length : 0;
            $('#wordCount').text("Jumlah kata: " + wordCount);
        });
    });
</script>