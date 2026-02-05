<x-table 
    tableId="dataTable"
    :ajaxUrl="route('admlogharian.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Kodept'],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Nim', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Jumlah Hari'],
        ['title' => 'Aksi', 'priority' => 1],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'kodept', 'name' => 'kodept'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'jumlah_log', 'name' => 'jumlah_log'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => true],
    ]"
/>

<hr />
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('admlogharian/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>