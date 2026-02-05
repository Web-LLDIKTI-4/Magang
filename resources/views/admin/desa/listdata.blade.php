<x-table 
    tableId="dataTable"
    :ajaxUrl="route('desa.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id desa'],
        ['title' => 'Kecamatan', 'priority' => 2],
        ['title' => 'Desa'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'id_desa', 'name' => 'id_desa', 'visible'=> false],
        ['data' => 'kecamatan', 'name' => 'kecamatan'],
        ['data' => 'desa', 'name' => 'desa'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>