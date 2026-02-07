<x-table 
    tableId="dataTable"
    :ajaxUrl="route('logbulanan.listdataserver')"
    :headers="[
        ['title' => 'No', 'attr' => 'width=1'],
        ['title' => 'Tahun'],
        ['title' => 'Bulan'],
        ['title' => 'Tautan'],
        ['title' => 'Aksi'],
        // ['title' => 'Nilai'],
        // ['title' => 'Hasil Verifikasi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'tahun', 'name' => 'tahun'],
        ['data' => 'nama_bulan', 'name' => 'nama_bulan'],
        ['data' => 'tautan', 'name' => 'tautan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        // ['data' => 'nilai', 'name' => 'nilai'],
        // ['data' => 'hasil_verifikasi', 'name' => 'hasil_verifikasi'],
    ]"
/>