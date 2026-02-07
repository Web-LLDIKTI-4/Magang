<form class="ajax-form" method="post" action="{{ url('desa/update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_desa" value="{{$data->id_desa}}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kecamatan" class="form-control">
        @if($kecamatan)
            @foreach($kecamatan as $item)
                <option value="{{$item->id_kecamatan}}" @if($data->id_kecamatan == $item->id_kecamatan) selected @endif>{{$item->kecamatan}}</option>
            @endforeach
        @endif
        </select>
        <label>Tim Kerja</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="desa" class="form-control form-control-sm" value="{{$data->desa}}">
        <label>Posisi Magang</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-desa">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>

    