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
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_target" id="select_target" class="form-control form-control-sm">
            <option value="null">--pilih dulu KPI--</option>
        </select>
        <label>Target KPI</label>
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
    // Data kpitarget dari server
    var allKpitarget = @json($kpitarget);
    
    // Natural sort function
    function naturalSort(a, b) {
        return a.nama_kpitarget.localeCompare(b.nama_kpitarget, undefined, {numeric: true, sensitivity: 'base'});
    }
    
    $('select[name="id_kpi"]').on('change', function(){
        var id_kpi = $(this).val();
        var $selectTarget = $('#select_target');
        
        $selectTarget.empty();
        
        if(id_kpi && id_kpi !== 'null'){
            // Filter kpitarget berdasarkan id_kpi
            var filtered = allKpitarget.filter(function(item){
                return item.id_kpi == id_kpi;
            });
            
            // Sort dengan natural sort
            filtered.sort(naturalSort);
            
            if(filtered.length > 0){
                filtered.forEach(function(item){
                    $selectTarget.append('<option value="' + item.id_target + '">' + item.nama_kpitarget + '</option>');
                });
            } else {
                $selectTarget.append('<option value="null">--tidak ada target untuk KPI ini--</option>');
            }
        } else {
            $selectTarget.append('<option value="null">--pilih dulu KPI--</option>');
        }
    });
});
</script>