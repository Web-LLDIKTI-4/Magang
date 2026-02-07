<x-table 
    tableId="dataTable"
    :ajaxUrl="route('desaprofile.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id profile'],
        ['title' => 'Tahun', 'priority' => 2],
        ['title' => 'Desa', 'priority' => 2],
        ['title' => 'Potensi'],
        ['title' => 'Masalah'],
        ['title' => 'Aksi', 'priority' => 1],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_profile', 'name' => 'id_profile', 'visible' => false],
        ['data' => 'tahun', 'name' => 'tahun'],
        ['data' => 'desa', 'name' => 'desa'],
        ['data' => 'potensi', 'name' => 'potensi'],
        ['data' => 'masalah', 'name' => 'masalah'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>

<script type="text/javascript">
    $(function () {
        var table = $('#dataTable').DataTable();
        
        // Custom render for potensi (index 4) and masalah (index 5) columns
        table.on('draw', function () {
            [4, 5].forEach(function(colIndex) {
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