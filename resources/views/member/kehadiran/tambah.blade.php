<div class="divider">
  <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
</div>
<span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
<div class="d-flex justify-content-center">
    <div class="row">
        <div class="col ">
            <form class="ajax-form" method="post" action="{{ url('logkehadiran/insert') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="mode" value="datang">
                <button type="submit" id="btnSubmit_form-datang" @if($data && $data->waktu_masuk) disabled @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
            </form>
        </div>
        <div class="col">
            <form class="ajax-form" method="post" action="{{ url('logkehadiran/insert') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="mode" value="pulang">
                <button type="submit" id="btnSubmit_form-pulang"  @if($data && $data->waktu_pulang) disabled @endif class="btn btn-sm btn-danger"> <i class="ri-time-line pe-1"></i> Pulang</button>
            </form>
        </div>
    </div>
</div>