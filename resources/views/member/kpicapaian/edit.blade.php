<form id="form-ubah" class="ajax-form" method="post" action="{{ url('kpicapaian/update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_capaian" value="{{$data->id_capaian}}">
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_kpi" class="form-control form-control-sm">
            @if($kpi)
                @foreach($kpi as $item)
                    <option value="{{$item->id_kpi}}" @if($data->id_kpi == $item->id_kpi) selected @endif>{{$item->nama_kpi}}</option>
                @endforeach
            @endif
        </select>
        <label>KPI</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="id_target" id="select_target" class="form-control form-control-sm">
        </select>
        <label>Target KPI</label>
    </div>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="status_capaian" class="form-control form-control-sm">
            @foreach(array('Y' => 'Tercapai', 'N' => 'Tidak Tercapai') as $key => $item)
                <option value="{{$key}}" @if($data->status_capaian == $key) selected @endif>{{$item}}</option>
            @endforeach
        </select>
        <label>Capaian</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="permasalahan" class="form-control">{{ $data->permasalahan }}</textarea>
        <label>Permasalahan</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="solusi" class="form-control">{{ $data->solusi }}</textarea>
        <label>Solusi</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="kendala" class="form-control">{{ $data->kendala }}</textarea>
        <label>Rencana Selanjutnya</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="tautan" value="{{ $data->tautan }}" class="form-control form-control-sm">
        <label>Tautan</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_form-ubah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>
<script>
$(function(){
    // Data kpitarget dari server
    var allKpitarget = @json($kpitarget);
    var selectedTarget = {{ $data->id_target }};
    
    // Natural sort function
    function naturalSort(a, b) {
        return a.nama_kpitarget.localeCompare(b.nama_kpitarget, undefined, {numeric: true, sensitivity: 'base'});
    }
    
    function updateTargetOptions(id_kpi) {
        var $selectTarget = $('#select_target');
        $selectTarget.empty();
        
        if(id_kpi && id_kpi !== 'null'){
            var filtered = allKpitarget.filter(function(item){
                return item.id_kpi == id_kpi;
            });
            
            // Sort dengan natural sort
            filtered.sort(naturalSort);
            
            if(filtered.length > 0){
                filtered.forEach(function(item){
                    var isSelected = item.id_target == selectedTarget ? ' selected' : '';
                    $selectTarget.append('<option value="' + item.id_target + '"' + isSelected + '>' + item.nama_kpitarget + '</option>');
                });
            } else {
                $selectTarget.append('<option value="null">--tidak ada target untuk KPI ini--</option>');
            }
        } else {
            $selectTarget.append('<option value="null">--pilih dulu KPI--</option>');
        }
    }
    
    // Load target berdasarkan KPI yang sudah dipilih saat halaman dibuka
    updateTargetOptions($('select[name="id_kpi"]').val());
    
    // Update target ketika KPI diubah
    $('select[name="id_kpi"]').on('change', function(){
        selectedTarget = null; // Reset selected target ketika KPI berubah
        updateTargetOptions($(this).val());
    });
});
</script>
    