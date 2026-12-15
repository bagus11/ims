<script>
    // Call Function
        function loadAssignmentList(){
            getCallback('getAssignment',null,function(response){
                swal.close()
                mappingTable(response.data)
            })
        }
        loadAssignmentList()
    // Call Function

    // Operation
        $('#btn_refresh').on('click', loadAssignmentList)
        $('#assignment_table').on('click','.approvalTransaction', function(){
            var data = {
                'id':$(this).data('tc') ,
                'des':$(this).data('des') ,
            }
            getCallback('detailPurchaseTransaction',data,function(response){
                swal.close()
                fillTrxApproval(response)
                $('#approvalTransactionModal').modal('show')
            })
        })
        onChange('select_approval','approval_id')
        $('#btn_save_approval').on('click', function(){
            $('.message_error').html('')
            var data ={
                'id' : $('#transaction_code').val(),
                'approval_id' : $('#approval_id').val(),
                'approve_comment' : $('#approve_comment').val(),
            }
            postCallback('updateAssignment',data, function(response){
                swal.close()
                $('#approvalTransactionModal').modal('hide')
                    toastr['success'](response.meta.message);
                    getCallbackNoSwal('getAssignment',null,function(res){
                        mappingTable(res.data)
                    })
            })
        })
    // Operation

    // FUnction
        function mappingTable(response){
            var data =''
                $('#assignment_table').DataTable().clear();
                $('#assignment_table').DataTable().destroy();
                        for(i = 0; i < response.length; i++ )
                        {
                            data += `<tr>
                                    <td>${trxDateTime(response[i].created_at, 'YYYY-MM-DD HH:mm:ss')}</td>
                                    <td>${trxEscape(response[i].request_code)}</td>
                                    <td>${trxTypeLabel(response[i].request_type)}</td>
                                    <td>${trxEscape(response[i].user_relation ? response[i].user_relation.name : '-')}</td>
                                    <td>${trxEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>
                                    <td>${trxStatusTag(response[i])}</td>
                                    <td class="text-right">
                                        <button type="button" class="approvalTransaction btn btn-sm trx-btn-primary" data-tc="${trxEscape(response[i].request_code)}" data-des="${trxEscape(response[i].des_location_id)}">
                                            Review
                                        </button>
                                    </td>
                                </tr>
                                `;
                        }
                $('#assignment_table > tbody:first').html(data);
                var table = $('#assignment_table').DataTable({
                    scrollX  : true,
                    order: [[0, 'desc']],
                    pageLength: 25,
                    columnDefs: [{ targets: -1, orderable: false }],
                    language: {
                        'paginate': {
                            'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                            'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                        }
                    }
                })
                autoAdjustColumns(table)
        }
    // FUnction
</script>
