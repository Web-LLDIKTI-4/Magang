<x-table 
    tableId="dataTable"
    :ajaxUrl="route('kpi.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'ID KPI', 'visible' => false],
        ['title' => 'KPI', 'priority' => 2],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'id_kpi', 'name' => 'id_kpi', 'visible' => false],
        ['data' => 'nama_kpi', 'name' => 'nama_kpi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>