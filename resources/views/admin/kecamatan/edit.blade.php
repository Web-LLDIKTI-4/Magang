<form class="ajax-form" method="post" action="{{ url('kecamatan/update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_kecamatan" value="{{$data->id_kecamatan}}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="kecamatan" class="form-control form-control-sm" value="{{ $data->kecamatan }}">
        <label>Tim Kerja</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-kecamatan">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>
    