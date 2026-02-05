<x-table 
    tableId="dataTable"
    :ajaxUrl="route('pjdesa.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id pjdesa'],
        ['title' => 'Nama Tim Kerja', 'priority' => 2],
        ['title' => 'Posisi Magang'],
        ['title' => 'Ketua Kelompok Magang'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'id_pjdesa', 'name' => 'id_pjdesa', 'visible' => false],
        ['data' => 'kecamatan', 'name' => 'kecamatan'],
        ['data' => 'desa', 'name' => 'desa'],
        ['data' => 'pjdesa', 'name' => 'pjdesa'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>