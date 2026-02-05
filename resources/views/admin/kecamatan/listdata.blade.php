<x-table 
    tableId="dataTable"
    :ajaxUrl="route('kecamatan.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id Tim Kerja'],
        ['title' => 'Tim Kerja', 'priority' => 2],
        ['title' => 'Aksi', 'priority' => 1],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_kecamatan', 'name' => 'id_kecamatan', 'visible' => false],
        ['data' => 'kecamatan', 'name' => 'kecamatan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>