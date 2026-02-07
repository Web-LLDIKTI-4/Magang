<form class="ajax-form" method="post" action="{{ url('desa/insert') }}">
    @csrf
    @method('PUT')
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kecamatan" class="form-control">
        <option value="">--pilih--</option>
        @if($kecamatan)
            @foreach($kecamatan as $item)
                <option value="{{$item->id_kecamatan}}">{{$item->kecamatan}}</option>
            @endforeach
        @endif
        </select>
        <label>Tim Kerja</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="desa" class="form-control form-control-sm">
        <label>Posisi Magang</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-desa">
        <i class="tf-icons ri-save-3-fill ri-16px me-1"></i> 
        Simpan
    </x-button>
</form>
