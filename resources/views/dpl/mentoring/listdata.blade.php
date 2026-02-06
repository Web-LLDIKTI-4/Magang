<x-table 
    tableId="dataTable"
    :ajaxUrl="route('dplmentoring.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'ID MENTORING'],
        ['title' => 'Nim', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Prodi'],
        ['title' => 'Aksi'],
        ['title' => 'Nilai Log Bulanan'],
        ['title' => 'Nilai & Free Form'],
        ['title' => 'Tugas akhir'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_mentoring', 'name' => 'id_mentoring', 'visible' => false],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'prodi', 'name' => 'prodi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ['data' => 'rekapnilai', 'name' => 'rekapnilai'],
        ['data' => 'nilai_freeform', 'name' => 'nilai_freeform'],
        ['data' => 'tugasakhir', 'name' => 'tugasakhir'],
    ]"
/>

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
            let id_mentoring = data.id_mentoring;
            const dString = "id_mentoring="+id_mentoring;
            $.ajax({
                url: 'dplmentoring/destroy',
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