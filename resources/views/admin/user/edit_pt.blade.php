<form id="form-ubah" method="post" action="{{ url('user/updateuserpt') }}" data-table="dataTable-user">
    @csrf
    @method('PUT')
    <input type="hidden" name="id" value="{{$user->id}}">
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="name" value="{{$user->name}}" class="form-control form-control-sm">
            <label>Nama</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select name="kodept" id="select2" class="form-control form-control-sm" readonly>
                @foreach($sp as $item)
                    <option value="{{$item->npsn}}">{{$item->nm_lemb}}</option>
                @endforeach
            </select>
            <label>Perguruan Tinggi</label>
        </div>
    </div>
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="password" class="form-control form-control-sm">
            <label>Password</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select name="role" class="form-control form-control-sm">
                @if($role)
                    @foreach($role as $val)
                        <option value="{{$val}}">{{$val}}</option>
                    @endforeach
                @endif
            </select>
            <label>Role</label>
        </div>
    </div>
    <hr>
    <button type="submit" id="btnSubmit_form-ubah" class="btn btn-sm btn-primary">
        <i class="ri-save-line me-2"></i>
        Simpan
    </button>
</form>
        
<script>
$(function(){
    $('#select2').select2();
});
</script>