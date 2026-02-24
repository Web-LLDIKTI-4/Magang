@props([
    'tableId' => 'dataTable',
    'ajaxUrl' => '',
    'columns' => [],
    'headers' => [],
    'withSearch' => false,
    'responsive' => true,
])

<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm" id="{{ $tableId }}">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th class="text-center" {!! isset($header['attr']) ? $header['attr'] : '' !!}
                            @if($responsive && isset($header['priority']))
                                data-priority="{{ $header['priority'] }}"
                            @endif>
                            {!! $header['title'] !!}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{-- Content here --}}
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        var table = $('#{{ $tableId }}').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ $ajaxUrl }}",
            columns: @json($columns),
            @if($responsive)
            responsive: true,
            @endif
            @if($withSearch)
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap'>" + data + "</div>";
                    },
                    targets: 3
                }
            ],
            @endif
        });
    });
</script>
