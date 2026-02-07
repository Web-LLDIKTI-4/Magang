<x-table 
    tableId="dataTable"
    :ajaxUrl="route('dplkonversinilai.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Aksi'],
        ['title' => 'Nim', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Prodi'],
        ['title' => 'Matakuliah'],
        ['title' => 'SKS'],
        ['title' => 'Nilai DPL'],
        ['title' => 'Nilai DPA'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'prodi', 'name' => 'prodi'],
        ['data' => 'matakuliah', 'name' => 'matakuliah'],
        ['data' => 'sks', 'name' => 'sks'],
        ['data' => 'nilai_dpl', 'name' => 'nilai_dpl'],
        ['data' => 'nilai_dpa', 'name' => 'nilai_dpa'],
    ]"
/>