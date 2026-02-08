<x-table 
    tableId="dataTable"
    :ajaxUrl="route('laptugasakhir.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Id Lap'],
        ['title' => 'NIM', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Perguruan Tinggi'],
        ['title' => 'Program Studi'],
        ['title' => 'Laporan'],
        // ['title' => 'Nilai Akhir Magang'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_tugasakhir', 'name' => 'id_tugasakhir', 'visible' => false],
        ['data' => 'nim', 'name' => 'nim'],
        ['data' => 'nama', 'name' => 'nama'],
        ['data' => 'nm_lemb', 'name' => 'nm_lemb'],
        ['data' => 'prodi', 'name' => 'prodi'],
        ['data' => 'tautan', 'name' => 'tautan'],
        // ['data' => 'nilai_dpl', 'name' => 'nilai_dpl', 'className' => 'text-center'],
        // ['data' => 'action', 'name' => 'action', 'className' => 'text-center', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>

<hr>
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('laptugasakhir/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>
