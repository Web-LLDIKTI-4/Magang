<form class="ajax-form" method="post" action="{{ url('kecamatan/insert') }}">
    @csrf
    @method('PUT')
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="kecamatan" class="form-control form-control-sm">
        <label>Tim Kerja</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-kecamatan">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>
