<x-table 
    tableId="dataTable"
    :ajaxUrl="route('kpitarget.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'KPI', 'priority' => 2],
        ['title' => 'Target KPI'],
        ['title' => 'Jumlah'],
        ['title' => 'Satuan'],
        ['title' => 'Aksi', 'priority' => 1],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'nama_kpi', 'name' => 'nama_kpi'],
        ['data' => 'nama_kpitarget', 'name' => 'nama_kpitarget'],
        ['data' => 'persen', 'name' => 'persen'],
        ['data' => 'tahapan', 'name' => 'tahapan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>

<script type="text/javascript">
  $(function () {
    var table = $('#dataTable').DataTable();
    
    // Custom render for nama_kpitarget column (index 2)
    table.on('draw', function () {
        table.column(2).nodes().each(function(cell, i) {
            var data = table.cell(cell).data();
            if (data) {
                $(cell).html("<div class='text-wrap'>" + data + "</div>");
            }
        });
    });
  });
</script>