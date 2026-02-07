<x-table 
    tableId="dataTable"
    :ajaxUrl="route('admlogkehadiran.listdataserver')"
    :withSearch="false"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Tanggal', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Waktu Masuk'],
        ['title' => 'Waktu Pulang'],
        ['title' => 'Status Kehadiran'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'tanggal', 'name' => 'tanggal'],
        ['data' => 'nama_mahasiswa', 'name' => 'nama_mahasiswa'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'waktu_masuk', 'name' => 'waktu_masuk'],
        ['data' => 'waktu_pulang', 'name' => 'waktu_pulang'],
        ['data' => 'status_kehadiran', 'name' => 'status_kehadiran', 'className' => 'text-center'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>

<hr />
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('admlogkehadiran/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>