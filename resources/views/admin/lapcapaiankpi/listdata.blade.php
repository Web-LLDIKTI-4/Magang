<x-table 
    tableId="dataTable"
    :ajaxUrl="route('lapcapaiankpi.listdataserver')"
    :withSearch="false"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id kpicapaian'],
        ['title' => 'Posisi Magang', 'priority' => 2],
        ['title' => 'Ketua Kelompok', 'priority' => 2],
        ['title' => 'KPI'],
        ['title' => 'Tahapan'],
        ['title' => 'Target KPI'],
        ['title' => 'Status Capaian'],
        ['title' => 'Tautan'],
        ['title' => 'Permasalahan'],
        ['title' => 'Solusi'],
        ['title' => 'Rencana Selanjutnya'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_target', 'name' => 'id_target', 'visible' => false],
        ['data' => 'desa', 'name' => 'desa'],
        ['data' => 'pjdesa', 'name' => 'pjdesa'],
        ['data' => 'nama_kpi', 'name' => 'nama_kpi'],
        ['data' => 'tahapan', 'name' => 'tahapan'],
        ['data' => 'nama_kpitarget', 'name' => 'nama_kpitarget'],
        ['data' => 'status_capaian', 'name' => 'status_capaian'],
        ['data' => 'tautan', 'name' => 'tautan'],
        ['data' => 'permasalahan', 'name' => 'permasalahan'],
        ['data' => 'solusi', 'name' => 'solusi'],
        ['data' => 'kendala', 'name' => 'kendala'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>

<hr>
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('lapcapaiankpi/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>

<script type="text/javascript">
  $(function () {
    var table = $('#dataTable').DataTable();
    
    // Custom render for HTML columns
    table.on('draw', function () {
        // Column 6: nama_kpitarget, Column 9: permasalahan, Column 10: solusi, Column 11: kendala
        [6, 9, 10, 11].forEach(function(colIndex) {
            table.column(colIndex).nodes().each(function(cell, i) {
                var data = table.cell(cell).data();
                if (data) {
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data;
                    var strippedText = tempDiv.textContent || tempDiv.innerText || '';
                    $(cell).html("<div class='text-wrap'>" + strippedText + "</div>");
                }
            });
        });
    });
  });
</script>