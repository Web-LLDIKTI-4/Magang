<form id="form-ubah" class="ajax-form" method="post" action="{{ url('tugasakhir/update') }}">
    @csrf
    @method('PUT')    
    <input type="hidden" name="id_tugasakhir" value="{{$data->id_tugasakhir}}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="tautan" class="form-control form-control-sm">{{$data->tautan}}</textarea>
        <label>Tautan laporan tugas akhir KKN</label>
        <div class="alert alert-outline-primary alert-dismissible mt-1">(contoh : https://drive.google.com/drive/folders/1q9d9jNrB07_iYV1fRK9ZhEkpimJsXYZ)</div>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_form-ubah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>
