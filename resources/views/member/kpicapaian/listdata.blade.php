<x-table 
    tableId="dataTable"
    :ajaxUrl="route('kpicapaian.listdataserver')"
    :headers="[
        ['title' => 'No', 'attr' => 'width=1'],
        ['title' => 'Id kpicapaian'],
        ['title' => 'KPI'],
        ['title' => 'Tahapan'],
        ['title' => 'Target KPI'],
        ['title' => 'Sudah Terlaksana'],
        ['title' => 'Tautan'],
        ['title' => 'Permasalahan'],
        ['title' => 'Solusi'],
        ['title' => 'Kendala'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'id_target', 'name' => 'id_target', 'visible' => false],
        ['data' => 'nama_kpi', 'name' => 'nama_kpi'],
        ['data' => 'tahapan', 'name' => 'tahapan'],
        ['data' => 'nama_kpitarget', 'name' => 'nama_kpitarget'],
        ['data' => 'status_capaian', 'name' => 'status_capaian'],
        ['data' => 'tautan', 'name' => 'tautan'],
        ['data' => 'permasalahan', 'name' => 'permasalahan'],
        ['data' => 'solusi', 'name' => 'solusi'],
        ['data' => 'kendala', 'name' => 'kendala'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>