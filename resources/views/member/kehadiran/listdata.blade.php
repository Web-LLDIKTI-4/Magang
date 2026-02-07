<x-table 
    tableId="dataTable"
    :ajaxUrl="route('logkehadiran.listdataserver')"
    :headers="[
        ['title' => 'No', 'attr' => 'width=1'],
        ['title' => 'Tanggal'],
        ['title' => 'Status kehadiran'],
        ['title' => 'Jam Masuk'],
        ['title' => 'Jam Pulang'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'tanggal', 'name' => 'tanggal'],
        ['data' => 'status_kehadiran', 'name' => 'status_kehadiran'],
        ['data' => 'waktu_masuk', 'name' => 'waktu_masuk'],
        ['data' => 'waktu_pulang', 'name' => 'waktu_pulang'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>
<hr>

<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('logkehadiran/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>