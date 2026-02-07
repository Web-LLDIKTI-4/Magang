<form class="ajax-form" method="post" action="{{ url('kpi/update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_kpi" value="{{$data->id_kpi}}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="nama_kpi" class="form-control" value="{{$data->nama_kpi}}">
        <label>Nama KPI</label>
    </div>
    <x-button type="submit" id="btnSubmit_ubah-kpi">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>