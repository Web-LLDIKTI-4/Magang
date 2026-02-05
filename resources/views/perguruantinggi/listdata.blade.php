
<x-table 
    tableId="dataTable"
    :ajaxUrl="route('perguruantinggi.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Kode PT'],
        ['title' => 'Nama Perguruan Tinggi', 'priority' => 2],
        ['title' => 'Alamat'],
       // ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'npsn', 'name' => 'npsn'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'jln', 'name' => 'jln'],
       // ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>