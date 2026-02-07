@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Magang" 
    subtitle="Daftar Laporan Magang"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="dpllaptugasakhir/listdata" />
<script>
$(function(){
    $("body").on("change","[id^=form-nilai-]",function(e){
        e.preventDefault();     
        var form = $(this);
        var action = form.attr("action");
        var dString = form.serialize();
        $.ajax({
            type:'post',
            url:action,
            data:dString,
            success:function(ret){
                var msg = ret.message || ret.messages;
                if(ret.success == true){		
                    if ($('#dataTable').length && $.fn.DataTable.isDataTable('#dataTable')) {
                        $('#dataTable').DataTable().ajax.reload();
                    }
                    toastr.success(msg);
                }else{                    
                    toastr.warning(msg);
                }
            },
            error:function(xhr,ajaxOptions,thrownError){
                console.log(xhr.status+"\n"+xhr.responseText+"\n"+thrownError);
                toastr.error('Terjadi kesalahan');
            }			
        });
    });
});
</script>
@stop 