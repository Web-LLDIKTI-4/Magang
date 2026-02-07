<form method="post" id="form-create" class="ajax-form" action="{{ url('user/insert') }}" data-table="dataTable-user">
    @csrf
    @method('PUT')
    <x-table 
        tableId="tabel-data"
        :ajaxUrl="route('user.getdatamemberserver')"
        :withSearch="true"
        :headers="[
            ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
            ['title' => 'NIM', 'priority' => 2],
            ['title' => 'Nama', 'priority' => 2],
            ['title' => 'Perguruan Tinggi'],
            ['title' => '<input type=checkbox id=checkAll> Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'nim', 'name' => 'nim'],
            ['data' => 'nama', 'name' => 'nama'],
            ['data' => 'perguruan_tinggi', 'name' => 'perguruan_tinggi', 'orderable' => false],
            ['data' => 'checkbox', 'name' => 'checkbox', 'orderable' => false, 'searchable' => false],
        ]"
    />
    <hr>
    <x-button type="submit" id="btnSubmit_form-create" class="btn-primary" title="Tambah User">
        <i class="ri-user-add-line me-2"></i>
        Tambah User
    </x-button>
</form>

<script>
// Function to uncheck all checkboxes
function uncheckAllCheckboxes() {
    $("input[name='createuser[]']").prop('checked', false);
    $('#checkAll').prop('checked', false);
}

$('#modalku').on('show.bs.modal', function (e) {
    uncheckAllCheckboxes();
});

// Check all functionality
$(document).on('change', '#checkAll', function() {
    var table = $('#tabel-data').DataTable();
    table.$("input[name='createuser[]']").prop('checked', $(this).prop('checked'));
});

$(function () {
    var table = $('#tabel-data').DataTable();

    // Custom form submit handler for multi-page checkbox handling
    $("#form-create").on("submit", function(e) {
        e.preventDefault();
        e.stopImmediatePropagation(); // Prevent global .ajax-form handler

        var uniqueCheckedCheckboxes = [];
        table.$("input[name='createuser[]']:checked").each(function () {
            var value = $(this).val();
            if (!uniqueCheckedCheckboxes.includes(value)) {
                uniqueCheckedCheckboxes.push(value);
            }
        });

        var formData = $(this).serializeArray().filter(function (item) {
            return item.name !== 'createuser[]';
        });

        $.each(uniqueCheckedCheckboxes, function (index, value) {
            formData.push({ name: 'createuser[]', value: value });
        });

        var action = $(this).attr("action");
        var id = $(this).attr("id");
        var btnHtml = $("#btnSubmit_" + id).html();

        $.ajax({
            url: action,
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $("#btnSubmit_" + id).prop("disabled", true);
                $("#btnSubmit_" + id).html("<span class='spinner-grow spinner-grow-sm me-2' role='status'></span> Loading...");
            },
            complete: function() {
                $("#btnSubmit_" + id).prop("disabled", false);
                $("#btnSubmit_" + id).html(btnHtml);
            },
            success: function(data) {
                if (data.success === true) {
                    toastr.success(data.message || 'Data berhasil disimpan');
                    table.ajax.reload();
                    uncheckAllCheckboxes();
                    $('#dataTable-user').DataTable().ajax.reload();
                    $('#modalku').modal('hide');
                } else {
                    toastr.warning(data.message || data.error || 'Terjadi kesalahan');
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                console.log(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                toastr.error('Terjadi kesalahan saat menyimpan data');
            }
        });
    });
});
</script>
