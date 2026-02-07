<form class="ajax-form" method="post" action="{{ url('kpi/insert') }}">
    @csrf
    @method('PUT')
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="nama_kpi" class="form-control">
        <label>Nama KPI</label>
    </div>
    <x-button type="submit" id="btnSubmit_tambah-kpi">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>