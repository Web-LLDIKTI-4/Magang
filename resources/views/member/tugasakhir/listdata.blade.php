<x-table 
    tableId="dataTable"
    :ajaxUrl="route('tugasakhir.listdataserver')"
    :headers="[
        ['title' => 'No', 'attr' => 'width=1'],
        ['title' => 'Tautan Laporan Tugas Akhir KKN'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'tautan_laporan', 'name' => 'tautan_laporan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>