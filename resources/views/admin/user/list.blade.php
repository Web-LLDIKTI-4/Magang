<x-table 
    tableId="dataTable-user"
    :ajaxUrl="route('user.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Username'],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'NIM/NIP'],
        ['title' => 'Tim Kerja/Perguruan Tinggi'],
        ['title' => 'Role'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'email', 'name' => 'email'],
        ['data' => 'name', 'name' => 'name'],
        ['data' => 'nim_nidn', 'name' => 'nim_nidn', 'orderable' => false, 'searchable' => false],
        ['data' => 'perguruan_tinggi', 'name' => 'perguruan_tinggi', 'orderable' => false, 'searchable' => false],
        ['data' => 'role', 'name' => 'role'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>
