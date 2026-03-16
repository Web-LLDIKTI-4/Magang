<form method="post" action="{{ url('user/updateuser') }}" data-table="dataTable-user" class="ajax-form">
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
            <select id="role" class="form-control form-control-sm" disabled>
                @foreach($role as $val)
                    @if ($val == "dpl")
                        <option value="dpl" @if($data->role == "dpl") selected @endif>Mentor</option>
                    @else
                        <option value="{{ $val }}" @if($data->role == $val) selected @endif>{{ ucwords($val) }}</option>
                    @endif
                @endforeach
            </select>
            <label>Role</label>
            <input type="hidden" name="role" value="{{$data->role}}"/>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="sistem_magang" name="sistem_magang" class="form-control form-control-sm">
                <option value="" selected>-- Pilih --</option>
                <option value="BDH" @if($data->sistem_magang == 'BDH') selected @endif>Bekerja Dari Rumah</option>
                <option value="BDK" @if($data->sistem_magang == 'BDK') selected @endif>Bekerja Dari Kantor</option>
                <option value="BDS" @if($data->sistem_magang == 'BDS') selected @endif>Bekerja Dari Mana Saja</option>
            </select>
            <label>Sistem Magang</label>
        </div>
    </div>

    <div class="form-group col form-floating form-floating-outline mb-6">
        <input type="text" name="password" class="form-control form-control-sm">
        <label>Password</label>
    </div>

    @if ($data->role == 'mahasiswa')
        <div class="form-group form-floating form-floating-outline mb-6">
            <select id="akses" class="form-control form-control-sm" name="akses">
                <option value="null" selected>--pilih--</option>
                @foreach($akses as $key=>$val)
                    <option value="{{ trim($key) }}" @if($data->akses == $key) selected @endif>{{$val}}</option>
                @endforeach
            </select>  
            <label>Tambah akses (<span class="text-danger">Hanya role mahasiswa yang bisa jadi Ketua Kelompok Magang</span>)</label>
        </div>
    @endif
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-user">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>