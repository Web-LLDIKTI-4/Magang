@if(Auth::user()->role == 'dpl')
<div class="alert alert-info"> (Info DPL) Jika mahasiswa belum masuk ke daftar silahkan kelola melalui menu "<a href="{{ url('dplmentoring') }}">Kelola Data Mentoring Mahasiswa</a>"</div>
@endif

<x-table 
    tableId="dataTable"
    :ajaxUrl="route('admlaporandpl.listdataserver')"
    :withSearch="false"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Bulan', 'priority' => 2],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Deskripsi'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'nama_bulan', 'name' => 'nama_bulan'],
        ['data' => 'nama_dpl', 'name' => 'nama_dpl'],
        ['data' => 'deskripsi', 'name' => 'deskripsi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'visible' => false],
    ]"
/>

<hr>
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ url('admlaporandpl/export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>

<script type="text/javascript">
  $(function () {
    var table = $('#dataTable').DataTable();
    
    // Custom render for deskripsi column
    table.on('draw', function () {
        table.column(3).nodes().each(function(cell, i) {
            var data = table.cell(cell).data();
            if (data) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                var strippedText = tempDiv.textContent || tempDiv.innerText || '';
                $(cell).html(strippedText);
            }
        });
    });
  });
</script>