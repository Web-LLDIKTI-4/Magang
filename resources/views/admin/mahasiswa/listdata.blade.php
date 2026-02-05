
<x-table 
    tableId="user_datatable"
    :ajaxUrl="route('mahasiswa.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Nim'],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Email'],
        ['title' => 'Hp'],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'email', 'name' => 'email'],
        ['data' => 'phone', 'name' => 'phone'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>