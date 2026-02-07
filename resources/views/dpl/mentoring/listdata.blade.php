<x-table 
    tableId="dataTable"
    :ajaxUrl="route('dplmentoring.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'ID MENTORING'],
        ['title' => 'Nim', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Prodi'],
        ['title' => 'Aksi'],
        ['title' => 'Nilai Log Bulanan'],
        ['title' => 'Nilai & Free Form'],
        ['title' => 'Tugas akhir'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_mentoring', 'name' => 'id_mentoring', 'visible' => false],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'prodi', 'name' => 'prodi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ['data' => 'rekapnilai', 'name' => 'rekapnilai'],
        ['data' => 'nilai_freeform', 'name' => 'nilai_freeform'],
        ['data' => 'tugasakhir', 'name' => 'tugasakhir'],
    ]"
/>