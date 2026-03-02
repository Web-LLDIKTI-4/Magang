<form id="form-tambah" class="ajax-form" method="post" action="{{ url('kpicapaian/insert') }}">
    @csrf
    @method('PUT')
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kpi" class="form-control form-control-sm">
            <option value="null">--pilih KPI--</option>
            @if($kpi)
                @foreach($kpi as $item)
                    <option value="{{$item->id_kpi}}">{{$item->nama_kpi}}</option>
                @endforeach
            @endif
        </select>
        <label>KPI</label>
    </div>
    <div id="resulttargetkpi">
        <div class="form-group form-floating form-floating-outline mb-6">
            <select name="id_target" class="form-control form-control-sm">
                <option value="null">--pilih dulu KPI--</option>
            </select>
            <label>Target KPI</label>
        </div>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="status_capaian" class="form-control form-control-sm">
            @foreach(array('Y' => 'Tercapai', 'N' => 'Tidak Tercapai') as $key => $value)
                <option value="{{$key}}">{{$value}}</option>
            @endforeach
        </select>
        <label>Capaian</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="tautan" class="form-control form-control-sm">
        <label>Tautan</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="permasalahan" class="form-control"></textarea>
        <label>Permasalahan</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="solusi" class="form-control"></textarea>
        <label>Solusi</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="kendala" class="form-control"></textarea>
        <label>Rencana Selanjutnya</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_form-tambah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>
<script>
$(function(){
    $('select[name="id_kpi"]').on('change', function(){
        var id_kpi = $(this).val();
        if(id_kpi && id_kpi !== 'null'){
            $('#resulttargetkpi').html('<div class="text-center"><span class="spinner-border spinner-border-sm"></span> Loading...</div>');
            $.ajax({
                url: "{{ url('kpicapaian/kpitarget') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id_kpi: id_kpi
                },
                success: function(html){
                    $('#resulttargetkpi').html(html);
                },
                error: function(){
                    $('#resulttargetkpi').html('<div class="alert alert-danger">Gagal memuat target KPI</div>');
                }
            });
        } else {
            $('#resulttargetkpi').html('<div class="form-group form-floating form-floating-outline mb-6"><select name="id_target" class="form-control form-control-sm"><option value="null">--pilih dulu KPI--</option></select><label>Target KPI</label></div>');
        }
    });
});
</script>