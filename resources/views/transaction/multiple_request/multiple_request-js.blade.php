<script>
        getActiveItems('getLocation',null,'location_filter','Office')
        getActiveItems('getUser',null,'reqFilter','PIC')

        function requestFilter(){
            return {
                'from' : $('#from').val(),
                'to' : $('#to').val(),
                'location_filter' : $('#location_filter').val(),
                'reqFilter' : $('#reqFilter').val(),
            }
        }
        function loadRequest(){
            getCallback('getItemRequest', requestFilter(), function(response){
                swal.close()
                mappingTable(response.data)
            })
        }
        loadRequest()
        $('#btn_filter').on('click', loadRequest)

        var array_item =[];
        $('#btn_add_request').on('click',function(){
            array_item = []
            $('#btn_edit_array_item').prop('hidden', true)
            $('#btn_add_array_item').prop('hidden', false)
            $('#select_category').prop('disabled', false)
            $('#select_location').prop('disabled', false)
            $('.message_error').html('')
            $('#quantity_product').val('')
            $('#transaction_id').val('')
            $('#select_transaction_type').val('').trigger('change')
            $('#select_product').empty()
            $('#select_product').append('<option value="">Choose Source Location First</option>')
            $('#product_id').val('')
            $('#category_id').val('')
            $('#location_id').val('')
            $('#quantity_request').val('')
            $('#des_location_id').val('')
            $('.label_uom').html('')
            $('#comment').summernote('code', '')
            renderItemList()
            getActiveItems('getLocation',null,'select_location','Location')
            getActiveItems('getActiveCategory',null,'select_category','Category')
            $('#addRequestModal').modal({backdrop: 'static', keyboard: false})
        })
        onChange('select_transaction_type','transaction_id')
        onChange('select_location','location_id')
        onChange('select_category','category_id')
        onChange('select_product','product_id')
        $('#select_category').on('change', function(){
            var data ={
                'id':$('#select_location').val(),
                'category_id':$('#select_category').val(),
            }
            getProductItems('getActiveProduct',data,'select_product','Product')
        })
        $('#select_product').on('change', function(){
            var data ={ 'id':$('#select_product').val()}
            getCallbackNoSwal('detailProduct', data, function(response){
                $('#quantity_product').val(response.detail == null ? '': response.detail.quantity)
                $('.label_uom').html(response.detail == null ? '' : '(' + trxEscape(response.detail.uom) + ')')
            })
        })
        $('#quantity_request').on('change', function(){
            var min = $("#select_product").find(":selected").data("min");
            var buffer = $("#select_product").find(":selected").data("buffer");
            var quantity_product = $('#quantity_product').val()
            var quantity_request = $('#quantity_request').val()
            var select_transaction_type = $('#select_transaction_type').val()
            if(select_transaction_type !== 3){
                var total =  parseInt(quantity_product) - parseInt(quantity_request) - parseInt(buffer)
            }else{
                var total =  parseInt(quantity_product) + parseInt(quantity_request)
            }
            if(total <= min){
                if(total < 0){
                    if(select_transaction_type == 2){
                        return
                    }else{
                        $('#quantity_request').val('')
                        toastr['error']('quantity is not enough, please contact admin');
                        return false
                    }
                }else{
                    toastr['warning']('quantity is low, please review your item balances');
                }
            }
        })
        $('#btn_add_array_item').on('click', function(){
                var item_name = $("#select_product").find(":selected").data("name");
                var uom = $("#select_product").find(":selected").data("uom");
                var quantity_product = $('#quantity_product').val()
                var product_id= $('#product_id').val()
                var quantity_request= $('#quantity_request').val()
                if(product_id =='' || quantity_request == ''){
                    toastr['error']('item and quantity cannot be null');
                    return false
                }
                if(!(parseInt(quantity_request) > 0)){
                    toastr['error']('quantity must be more than 0');
                    return false
                }
                if(array_item.some(el => el.item_name == item_name)){
                    toastr['error']('item is already exist');
                    return false
                }
                array_item.push({
                    'item_name'         : item_name,
                    'quantity_request'  : quantity_request,
                    'product_id'        : product_id,
                    'uom'               : uom,
                    'current_quantity'  : quantity_product
                })
                mappingArrayTable(array_item)
            })
         // Edit Array Table
         $('#itemListTable').on('click', '.editListItem', function(){
                $('#btn_edit_array_item').prop('hidden', false)
                $('#btn_add_array_item').prop('hidden', true)
                var id = $(this).data("id");
                $('#itemArrayId').val(id)
                $('#select_product').val(array_item[id].product_id).trigger('change')
                $('#quantity_request').val(array_item[id].quantity_request)
                $('#quantity_product').val(array_item[id].current_quantity)
            });
            $('#btn_edit_array_item').on('click', function(){
                var id = $('#itemArrayId').val()
                var item_name = $("#select_product").find(":selected").data("name");
                var uom = $("#select_product").find(":selected").data("uom");
                var quantity_request = $('#quantity_request').val()
                if($('#product_id').val() == '' || !(parseInt(quantity_request) > 0)){
                    toastr['error']('item and quantity cannot be null');
                    return false
                }
                if(array_item.some((el, index) => index != id && el.item_name == item_name)){
                    toastr['error']('item is already exist');
                    return false
                }
                $('#btn_edit_array_item').prop('hidden', true)
                $('#btn_add_array_item').prop('hidden', false)
                array_item[id].item_name = item_name
                array_item[id].uom = uom
                array_item[id].product_id = $('#product_id').val()
                array_item[id].quantity_request = quantity_request
                array_item[id].current_quantity = $('#quantity_product').val()
                mappingArrayTable(array_item)
            })
            // Edit Array Table

            // Delete Array Table
                $('#itemListTable').on('click','.deleteListItem', function(){
                    var id = $(this).data("id");
                    $('#btn_edit_array_item').prop('hidden', true)
                    $('#btn_add_array_item').prop('hidden', false)
                    array_item.splice(id,1)
                    mappingArrayTable(array_item)
                })
            // Delete Array Table

            $('#btn_save_transaction').on('click', function(){
                    var comment = $('#comment').val()
                    if(comment == '' || comment == null){
                        toastr['error']('Comment is required')
                    }else{
                        if(array_item.length > 0){
                            var data ={
                                'array_item':array_item,
                                'transaction_id':$('#transaction_id').val(),
                                'location_id':$('#location_id').val(),
                                'comment':$('#comment').val(),
                                'category_id':$('#category_id').val(),
                            }
                            postCallback('addMultipleTransaction',data, function(response){
                                $('.message_error').html('');
                                swal.close()
                                toastr['success'](response.meta.message);
                                $('#addRequestModal').modal('hide')
                                array_item = []
                                getCallbackNoSwal('getItemRequest',requestFilter(),function(response){
                                    mappingTable(response.data)
                                })
                            })
                        }else{
                            toastr['error']('item and quantity cannot be null');
                            return false;
                        }
                    }

                })
            $('#request_table').on('click', '.stepApproval', function(){
                    var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                    getCallback('detailTransaction',data,function(response){
                        swal.close()
                        renderTrxHeader('detail', response.detail)
                        renderTrxLog('detail_log', response.log, response.detail)
                        if(response.detail.item_relation == null){
                            renderTrxItems('detail_item_table', response.detail.purchase_relation)
                        }else{
                           renderTrxItems('detail_item_table', [{
                               'item_name' : response.detail.item_relation.name,
                               'quantity' : response.detail.purchase_relation.quantity,
                               'quantity_request' : response.detail.purchase_relation.quantity_request,
                               'quantity_result' : response.detail.purchase_relation.quantity_final,
                               'uom' : response.detail.item_relation.uom,
                           }])
                        }
                        $('#detailTransacrionModal').modal('show')
                    })
            })
            $('#request_table').on('click','.updateProgress', function(){
                var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                    getCallback('detailPurchaseTransaction',data,function(response){
                        swal.close()
                        fillTrxUpdate(response)
                        $('#updateProgressModal').modal('show')
                    })
            })
            onChange('select_update_approval_id','update_approvalId')
            $('#btn_update_progress').on('click', function(){
                $('#btn_update_progress').prop('disabled', true)
                // tombol dibuka lagi begitu request selesai, termasuk saat validasi gagal
                $(document).one('ajaxComplete', function(){
                    $('#btn_update_progress').prop('disabled', false)
                })
                var data ={
                    'id'                    : $('#update_transaction_id').val(),
                    'update_approvalId'     : $('#update_approvalId').val(),
                    'update_comment'        : $('#update_comment').val(),
                }
                postCallback('updateProgressMultiple',data,function(response){
                    swal.close();
                    $('.message_error').html('')
                    toastr['success'](response.meta.message);
                    $('#updateProgressModal').modal('hide')
                    getCallbackNoSwal('getItemRequest',requestFilter(),function(response){
                        mappingTable(response.data)
                    })
                })
            })
    // Function
        function mappingTable(response){
            var data =''
                $('#request_table').DataTable().clear();
                $('#request_table').DataTable().destroy();
                        var authId = $('#authId').val()
                        for(i = 0; i < response.length; i++ )
                        {
                            if(response[i].request_type == 4) continue

                            var buttonChecking = ''
                            if((response[i].status == 3 || response[i].status == 5) && response[i].approval_id == authId){
                                buttonChecking = `
                                    <button type="button" class="updateProgress btn btn-sm trx-btn-primary" data-tc="${trxEscape(response[i].request_code)}" data-des="${trxEscape(response[i].des_location_id)}">
                                        Finalize
                                    </button>
                                `;
                            }
                            data += `<tr>
                                        <td>${trxDateTime(response[i].created_at, 'YYYY-MM-DD HH:mm:ss')}</td>
                                        <td>${trxEscape(response[i].request_code)}</td>
                                        <td>${trxTypeLabel(response[i].request_type)}</td>
                                        <td>${trxEscape(response[i].user_relation ? response[i].user_relation.name : '-')}</td>
                                        <td>${trxEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>
                                        <td>${trxStatusTag(response[i])}</td>
                                        <td class="text-right">
                                            @can('get-only_staff-item_request')
                                                ${buttonChecking}
                                            @endcan
                                            <button type="button" class="stepApproval btn btn-sm btn-outline-secondary" data-tc="${trxEscape(response[i].request_code)}" data-des="${trxEscape(response[i].des_location_id)}">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                    `;
                        }
                $('#request_table > tbody:first').html(data);
                var table = $('#request_table').DataTable({
                    scrollX  : true,
                    ordering : true,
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
        function renderItemList(){
            var data =''
            for(i = 0; i < array_item.length; i++ )
            {
                data += `<tr>
                            <td class="trx-num">${i + 1}</td>
                            <td>${trxEscape(array_item[i].item_name)}</td>
                            <td class="text-right">${trxEscape(array_item[i].current_quantity)}</td>
                            <td class="text-right">${trxEscape(array_item[i].quantity_request)}</td>
                            <td>${trxEscape(array_item[i].uom)}</td>
                            <td class="text-right">
                                <button type="button" class="btn btn-link editListItem" data-id="${i}">Edit</button>
                                <button type="button" class="btn btn-link deleteListItem" data-id="${i}">Remove</button>
                            </td>
                        </tr>
                        `;
            }
            if(data == ''){
                data = '<tr><td colspan="6" class="trx-empty">No items</td></tr>'
            }
            $('#itemListTable > tbody:first').html(data);
            $('#itemListCount').text(array_item.length)
        }
        function mappingArrayTable(response){
                renderItemList()
                $('#quantity_product').val('')
                $('#quantity_request').val('')
                $('#select_product').val('').trigger('change')
                // kategori dan lokasi dikunci selama masih ada item di daftar
                $('#select_category').prop('disabled', response.length > 0)
                $('#select_location').prop('disabled', response.length > 0)
        }
    // Function
</script>
