@props([
    'tableId' => 'dataTable',
    'data' => collect(),
    'columns' => [],
])

<div class="table-responsive">
<table class="table table-bordered table-sm" id="{{ $tableId }}">
    <thead>
        <tr>
            <th></th>
            <th>No</th>
            @forelse ($columns as $column)
                <th>{{ is_array($column) ? $column['header'] : $column->header }}</th>
            @empty
            @endforelse
        </tr>
    </thead>
    <tbody>
        @if($data->isEmpty())
            
        @else
            @foreach($data as $row)
                <tr>
                    <td></td>
                    <td>{{ $loop->iteration }}</td>
                    @foreach($columns as $column)
                        @php
                            $field = is_array($column) ? $column['field'] : $column->field;
                            $render = is_array($column) && isset($column['render']) ? $column['render'] : null;
                        @endphp
                        <td>
                            @if($render)
                                {!! $render($row) !!}
                            @else
                                {{ data_get($row, $field, '-') }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        @endif
    </tbody>
    <tfoot>
        <tr>
            <th></th>
            <th>No</th>
            @forelse ($columns as $column)
                <th>{{ is_array($column) ? $column['header'] : $column->header }}</th>
            @empty
            @endforelse
        </tr>
    </tfoot>
</table>
</div>
<script>
    $(function () {

    let table = $('#{{ $tableId }}').DataTable({
        paging: true,
        lengthChange: true,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: false,
        responsive: {
            details: {
                type: 'column',
                target: 0
            }
        },
        serverSide: false,
        language: {
            "zeroRecords": "Tidak ada data yang ditemukan",
            "infoEmpty": "Tidak ada data yang tersedia",
            "sEmptyTable": "Tidak ada data yang tersedia di tabel"
        },
        columnDefs: [
            { 
                className: 'dtr-control',
                orderable: false,
                targets: 0 // Kolom control terpisah
            },
            { targets: 'no-sort', orderable: false }, // Tambahkan class 'no-sort' pada kolom 'Aksi'
            { 
                responsivePriority: 1, 
                targets: 1
            },
            { 
                responsivePriority: 2, 
                targets: 2
            }
        ],
        initComplete: function () {
            var table = this;
            this.api()
                .columns()
                .every(function (index) {
                    var column = this;
                    var title = column.footer().textContent;
    
                    // Create input element and add event listener
                    if (index !== 0 && index !== 1 && index !== {{ count($columns) - 1 }}) { // Skip column control (index 0), "No" (index 1), and "Aksi" (last index)
                        $('<input type="text" class="form-control form-control-sm p-1" placeholder="Pencarian" />')
                            .appendTo($(column.footer()).empty())
                            .on('keyup change clear', function () {
                                if (column.search() !== this.value) {
                                    column.search(this.value).draw();
                                }
                            });
                    }
                });
        }
    });
})
</script>
