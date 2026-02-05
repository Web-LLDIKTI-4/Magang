<div class="alert alert-info"> (Info DPL) Jika mahasiswa belum masuk ke daftarsilahkan kelola melalui menu "<a href="{{ url('dplmentoring') }}">Kelola Data Mentoring Mahasiswa</a>"</div>

<x-table 
    tableId="dataTable"
    :ajaxUrl="route('admlogbulanan.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Bulan', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Deskripsi'],
        ['title' => '#', 'priority' => 1],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'nama_bulan', 'name' => 'nama_bulan'],
        ['data' => 'nama_mahasiswa', 'name' => 'nama_mahasiswa'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'deskripsi', 'name' => 'deskripsi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>

<hr>
<div>
    <x-button class="btn btn-success btn-sm" :route="route('admlogbulanan.export')">
        <i class="ri-export-line me-2"></i>
        Export Data
    </x-button>
</div>

<script type="text/javascript">
  $(function () {
    var table = $('#dataTable').DataTable();
    
    // Custom render for deskripsi column
    table.on('draw', function () {
        table.column(4).nodes().each(function(cell, i) {
            var data = table.cell(cell).data();
            if (data) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                var strippedText = tempDiv.textContent || tempDiv.innerText || '';
                $(cell).html("<div class='text-wrap width-200'>" + strippedText + "</div>");
            }
        });
    });
  });
</script>