<div class="divider">
  <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
</div>
<span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
<span id="lokasi_error" class="text-danger d-flex justify-content-center"></span>
<div id="lokasi_info" class="alert alert-info text-center mb-3" style="display:none;">
    <small><i class="ri-map-pin-line"></i> Mendapatkan lokasi Anda...</small>
</div>
<div class="d-flex justify-content-center">
    <div class="row">
        <div class="col ">
            <form class="ajax-form" id="form-datang" method="post" action="{{ url('logkehadiran/insert') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="mode" value="datang">
                <input type="hidden" name="latitude" id="latitude-datang">
                <input type="hidden" name="longitude" id="longitude-datang">
                <button type="submit" id="btnSubmit_form-datang" @if($data && $data->waktu_masuk) disabled @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
            </form>
        </div>
        <div class="col">
            <form class="ajax-form" id="form-pulang" method="post" action="{{ url('logkehadiran/insert') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="mode" value="pulang">
                <input type="hidden" name="latitude" id="latitude-pulang">
                <input type="hidden" name="longitude" id="longitude-pulang">
                <button type="submit" id="btnSubmit_form-pulang"  @if($data && $data->waktu_pulang) disabled @endif class="btn btn-sm btn-danger"> <i class="ri-time-line pe-1"></i> Pulang</button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Fungsi untuk mendapatkan lokasi user
    function getUserLocation(callback) {
        if (navigator.geolocation) {
            $('#lokasi_info').show();
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    $('#lokasi_info').hide();
                    callback(true, position.coords.latitude, position.coords.longitude);
                },
                function(error) {
                    $('#lokasi_info').hide();
                    let errorMsg = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = 'Anda harus mengizinkan akses lokasi untuk melakukan absensi';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = 'Informasi lokasi tidak tersedia';
                            break;
                        case error.TIMEOUT:
                            errorMsg = 'Permintaan lokasi timeout';
                            break;
                        default:
                            errorMsg = 'Error mendapatkan lokasi';
                    }
                    $('#lokasi_error').text(errorMsg);
                    callback(false);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            $('#lokasi_error').text('Browser Anda tidak mendukung Geolocation');
            callback(false);
        }
    }

    // Event handler untuk form datang
    $(document).on('submit', '#form-datang', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Cek apakah sudah ada koordinat
        if ($('#latitude-datang').val() && $('#longitude-datang').val()) {
            return true; // Lanjutkan submit
        }
        
        getUserLocation(function(success, lat, lng) {
            if (success) {
                const latField = document.getElementById('latitude-datang');
                const lngField = document.getElementById('longitude-datang');
                
                if (latField && lngField) {
                    latField.value = lat;
                    lngField.value = lng;
                    $('#lokasi_error').text('');
                    
                    // Submit form via AJAX (sesuai dengan ajax-form class yang sudah ada)
                    form.off('submit').submit();
                }
            }
        });
    });

    // Event handler untuk form pulang
    $(document).on('submit', '#form-pulang', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Cek apakah sudah ada koordinat
        if ($('#latitude-pulang').val() && $('#longitude-pulang').val()) {
            return true; // Lanjutkan submit
        }
        
        getUserLocation(function(success, lat, lng) {
            if (success) {
                const latField = document.getElementById('latitude-pulang');
                const lngField = document.getElementById('longitude-pulang');
                
                if (latField && lngField) {
                    latField.value = lat;
                    lngField.value = lng;
                    $('#lokasi_error').text('');
                    
                    // Submit form via AJAX (sesuai dengan ajax-form class yang sudah ada)
                    form.off('submit').submit();
                }
            }
        });
    });
});
</script>