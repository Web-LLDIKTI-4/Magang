<div class="alert alert-info">
    Gunakan <a href="{{ url('assets/format_doc/format_mahasiswa.xlsx') }}">template</a> untuk upload data
</div>
<form method="post" class="ajax-upload" action="{{ url('mahasiswa/prosesimport') }}" data-reload-url="{{ url('mahasiswa/listdata') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="file" name="file" class="form-control form-control-sm">
    <hr>
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="ri-save-line me-1"></i> Simpan
    </button>
</form>