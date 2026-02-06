<form id="form-ubah" method="post" action="{{ url('user/updateuser') }}" data-table="dataTable-user">
    @csrf
    @method('PUT')
    <input type="hidden" name="id" value="{{ $data->id }}">
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $data->name }}" >
            <label>Nama</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="email" class="form-control form-control-sm" value="{{ $data->email }}">
            <label>Email</label>
        </div>
    </div>
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="password" class="form-control form-control-sm">
            <label>Password</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="role" class="form-control form-control-sm" disabled>
                @foreach($role as $row)
                    <option value="{{ trim($row) }}" @if($data->role == $row) selected @endif>{{$row}}</option>
                @endforeach
            </select>
            <label>Role</label>
            <input type="hidden" name="role" value="{{$data->role}}"/>
        </div>
    </div>

    <div class="form-group form-floating form-floating-outline mb-6">
        <select id="akses" class="form-control form-control-sm" name="akses">
            <option value="null" selected>--pilih--</option>
            @foreach($akses as $key=>$val)
                <option value="{{ trim($key) }}" @if($data->akses == $key) selected @endif>{{$val}}</option>
            @endforeach
        </select>  
        <label>Tambah akses (<span class="text-danger">Hanya role mahasiswa yang bisa jadi Ketua Kelompok Magang</span>)</label>
    </div>
    <hr>
    <button type="submit" id="btnSubmit_form-ubah" class="btn btn-sm btn-primary">
        <i class="ri-save-line me-2"></i>
        Simpan
    </button>
</form>