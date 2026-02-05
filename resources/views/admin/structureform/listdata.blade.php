
<x-table 
    tableId="dataTable"
    :ajaxUrl="route('admstructureform.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'ID KONVERSI'],
        ['title' => 'Nim', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Prodi'],
        ['title' => 'Matakuliah'],
        ['title' => 'SKS'],
        ['title' => 'Nilai DPL'],
        ['title' => 'Nilai DPA'],
        ['title' => 'Nilai Akhir'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_konversi', 'name' => 'id_konversi', 'visible' => false],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'prodi', 'name' => 'prodi'],
        ['data' => 'matakuliah', 'name' => 'matakuliah'],
        ['data' => 'sks', 'name' => 'sks'],
        ['data' => 'nilai_dpl', 'name' => 'nilai_dpl'],
        ['data' => 'nilai_dpa', 'name' => 'nilai_dpa'],
        ['data' => 'nilai_akhir', 'name' => 'nilai_akhir'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>

<hr>
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('admstructureform/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>

<script type="text/javascript">
  $(function () {
    var table = $('#dataTable').DataTable();


    // Menangani klik tombol hapus
    $("body").on('click','[id^=hapus]', function() {
        // Mendapatkan baris yang diklik
        var data = table.row($(this).parents('tr')).data();
        // Lakukan apa pun yang diperlukan untuk mengonfirmasi pengguna sebelum menghapus data
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            // Lakukan permintaan AJAX untuk menghapus data
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            let id_konversi = data.id_konversi;
            const dString = "id_konversi="+id_konversi;
            $.ajax({
                url: 'dplkonversinilai/destroy',
                method: 'PUT',
                data:dString,
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Sertakan CSRF token dalam header
                },
                success: function(response) {
                    if (response && response.message) {
                        // Jika pesan sukses, tampilkan pesan berhasil
                        $.notify(response.message, {
                            type: 'success',
                            animate: {
                                enter: 'animated rollIn',
                                exit: 'animated rollOut'
                            },
                            z_index: 2000
                        });
                        table.ajax.reload();
                    }
                    
                    
                },
                error: function(xhr, status, error) {
                    // Tangani kesalahan seperti CSRF token mismatch atau kesalahan server
                    console.log(xhr.status); // Kode status HTTP
                    console.log(xhr.responseText); // Pesan kesalahan dari server
                    console.log(error); // Pesan kesalahan bawaan dari jQuery
                    $.notify('Terjadi kesalahan saat menghapus data', {
                        type: 'danger',
                        animate: {
                            enter: 'animated rollIn',
                            exit: 'animated rollOut'
                        },
                        z_index: 2000
                    });
                }
            });
        }
    });
  });
</script>