@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Magang" 
    subtitle="Rincian Log Harian Magang"
/>

<div class="card p-4">
    <x-table 
        tableId="dataTable"
        :ajaxUrl="route('admlogharian.permhsserver', $email)"
        :withSearch="false"
        :headers="[
            ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
            ['title' => 'Tanggal', 'priority' => 2],
            ['title' => 'Deskripsi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal'],
            ['data' => 'deskripsi', 'name' => 'deskripsi'],
        ]"
    />

    <hr />
    <div>
        <x-button class="btn-success mb-3 w-fit" route="{{ url('admlogharian/export/' . urlencode($email)) }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        var table = $('#dataTable').DataTable();
        
        // Custom render for deskripsi column
        table.on('draw', function () {
            table.column(2).nodes().each(function(cell, i) {
                var data = table.cell(cell).data();
                if (data) {
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data;
                    var strippedText = tempDiv.textContent || tempDiv.innerText || '';
                    $(cell).html("<div class='text-wrap width-200'>" + strippedText + "</div>");
                }
            });
        });
    });
</script>
@stop 