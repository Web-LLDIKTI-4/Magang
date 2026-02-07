<form class="ajax-form" method="post" action="{{ url('mahasiswa/update') }}" data-table="user_datatable">
    @csrf
    @method('PUT')
    <input type="hidden" name="id_mahasiswa" value="{{ $data->id_mahasiswa }}">
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group form-floating form-floating-outline mb-4">
                <input type="text" class="form-control" name="nim" value="{{ $data->nim }}" placeholder="NIM">
                <label>NIM</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group form-floating form-floating-outline mb-4">
                <input type="text" class="form-control" name="tahun_masuk" value="{{ $data->tahun_masuk }}" placeholder="Tahun Masuk">
                <label>Tahun Masuk</label>
            </div>
        </div>
    </div>
    
    <div class="form-group form-floating form-floating-outline mb-4">
        <input type="text" class="form-control" name="nama" value="{{ $data->nama }}" placeholder="Nama Lengkap">
        <label>Nama Lengkap</label>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group form-floating form-floating-outline mb-4">
                <input type="email" class="form-control" name="email" value="{{ $data->email }}" placeholder="Email">
                <label>Email</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group form-floating form-floating-outline mb-4">
                <input type="text" class="form-control" name="phone" value="{{ $data->phone }}" placeholder="No. HP">
                <label>No. HP</label>
            </div>
        </div>
    </div>
    
    <div class="form-group form-floating form-floating-outline mb-4">
        <input type="text" class="form-control" name="prodi" value="{{ $data->prodi }}" placeholder="Program Studi">
        <label>Program Studi</label>
    </div>
    
    <div class="form-group form-floating form-floating-outline mb-4">
        <select class="form-control select2" id="select2-kodept" name="kodept">
            <option value="">-- Pilih Perguruan Tinggi --</option>
            @if($satuanpendidikan)
                @foreach($satuanpendidikan as $pt)
                    <option value="{{ $pt->npsn }}" @if($data->kodept == $pt->npsn) selected @endif>{{ $pt->nm_lemb }}</option>
                @endforeach
            @endif
        </select>
        <label>Perguruan Tinggi</label>
    </div>
    
    <hr>
    <button type="submit" id="btnSubmit_form-ubah" class="btn btn-sm btn-primary">
        <i class="ri-save-line me-2"></i>
        Simpan
    </button>
</form>
