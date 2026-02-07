<x-table 
    tableId="laporandpl-dataTable"
    :ajaxUrl="route('dpllaporan.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Tahun'],
        ['title' => 'Bulan'],
        ['title' => 'Tautan'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'tahun', 'name' => 'tahun'],
        ['data' => 'bulan_nama', 'name' => 'bulan_nama'],
        ['data' => 'tautan', 'name' => 'tautan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>