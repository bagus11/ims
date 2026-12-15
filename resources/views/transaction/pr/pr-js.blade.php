<script>
    // Initialing
        var array_item =[];
        // di Purchase Request status 2 disebut On Queue
        window.trxQueueLabel = true
    // Initialing
    // Call Function
        function loadPurchase(){
            getCallback('getPurchase',null,function(response){
                swal.close()
                mappingTable(response.data)
            })
        }
        loadPurchase()
    // Call Function

    // Operational
        $('#btn_refresh').on('click', loadPurchase)
        // Add PR
            $('#btn_add_pr').on('click', function(){
                array_item = []
                $('#refresh_product').prop('hidden', true)
                $('#btn_edit_array_item').prop('hidden', true)
                $('#btn_add_array_item').prop('hidden', false)
                $('#select_category').prop('disabled', false)
                $('#select_location').prop('disabled', false)
                $('.message_error').html('')
                $('#quantity_product').val('')
                $('#select_transaction_type').val('4').trigger('change')
                $('#select_product').empty()
                $('#select_product').append('<option value="">Choose Source Location First</option>')
                $('#product_id').val('')
                $('#category_id').val('')
                $('#location_id').val('')
                $('#quantity_request').val('')
                $('.label_uom').html('')
                $('#comment').summernote('code', '')
                renderItemList()
                getActiveItems('getLocation',null,'select_location','Location')
                getActiveItems('getActiveCategory',null,'select_category','Category')
                $('#addPrModal').modal({backdrop: 'static', keyboard: false})
            })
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
            onChange('select_transaction_type','transaction_id')
            onChange('select_product','product_id')
            onChange('select_category','category_id')
            onChange('select_location','location_id')
            $('#quantity_request').on('change', function(){
                var max = $("#select_product").find(":selected").data("max");
                var quantity_product = $('#quantity_product').val()
                var quantity_request = $('#quantity_request').val()
                var total =  parseInt(quantity_product) + parseInt(quantity_request)
                if(total > max){
                        toastr['warning']('quantity request is more than max quantity, max quantity is ' + max);
                        $('#quantity_request').val('')
                        $('#refresh_product').prop('hidden', false)
                        return false
                }else{
                    $('#refresh_product').prop('hidden', true)
                }
            })
            $('#refresh_product').on('click', function(){
                var data ={
                    'id':$('#select_location').val(),
                    'category_id':$('#select_category').val(),
                }
                getProductItems('getActiveProduct',data,'select_product','Product')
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

            // Save Purchase Request
                $('#btn_save_transaction').on('click', function(){
                    if(array_item.length > 0){
                        var data ={
                            'array_item':array_item,
                            'transaction_id':$('#transaction_id').val(),
                            'location_id':$('#location_id').val(),
                            'comment':$('#comment').val(),
                            'category_id':$('#category_id').val(),
                        }
                        postCallback('savePurchase',data, function(response){
                            swal.close()
                            $('.message_error').html('');
                            $('#addPrModal').modal('hide')
                            toastr['success'](response.meta.message);
                            array_item = []
                            loadPurchase()
                        })
                    }else{
                        toastr['error']('item and quantity cannot be null');
                        return false;
                    }

                })
            // Save Purchase Request
        // Add PR

          // Detail Transaction
             $('#pr_table').on('click','.stepApproval', function(){
                    var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                    getCallback('detailPurchaseTransaction',data,function(response){
                        swal.close()
                        renderTrxHeader('detail', response.detail)
                        renderTrxLog('detail_log', response.log, response.detail)
                        renderTrxItems('detail_item_table', response.log_item)
                        $('#detailTransacrionModal').modal('show')
                    })
            })
        // Detail Transaction

        // Update Progress
            $('#pr_table').on('click','.updateProgress', function(){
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
                postCallback('updateProgressPurchase',data,function(response){
                    swal.close();
                    $('.message_error').html('')
                    toastr['success'](response.meta.message);
                    $('#updateProgressModal').modal('hide')
                    getCallbackNoSwal('getPurchase',null,function(response){
                        swal.close()
                        mappingTable(response.data)
                    })
                })
            })
        // Update Progress
        // Report
            $('#pr_table').on('click','.export',function(){
                var request_code = String($(this).data('tc')).replace(/\//g, "&*.")
                window.open(`print_pr/${request_code}`,'_blank');
            })
        // Report
    // Operational

    // Function
        function mappingTable(response){
            var data =''
                $('#pr_table').DataTable().clear();
                $('#pr_table').DataTable().destroy();
                        var authId = $('#authId').val()
                        for(i = 0; i < response.length; i++ )
                        {
                            var code = trxEscape(response[i].request_code)
                            var des = trxEscape(response[i].des_location_id)
                            var buttonChecking = ''
                            if((response[i].status == 3 || response[i].status == 5) && response[i].user_id == authId){
                                buttonChecking = `
                                    <button type="button" class="updateProgress btn btn-sm trx-btn-primary" data-tc="${code}" data-des="${des}">
                                        Finalize
                                    </button>
                                `;
                            }
                            var buttonReport = `
                                    <button type="button" class="export btn btn-sm btn-outline-secondary" data-tc="${code}" data-des="${des}">
                                        PDF
                                    </button>
                                `;
                            data += `<tr>
                                    <td>${trxDateTime(response[i].created_at, 'YYYY-MM-DD HH:mm:ss')}</td>
                                    <td>${code}</td>
                                    <td>${trxEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>
                                    <td>${trxEscape(response[i].user_relation ? response[i].user_relation.name : '-')}</td>
                                    <td>${trxStatusTag(response[i])}</td>
                                    <td class="text-right">
                                            @can('get-only_staff-item_request')
                                                ${buttonChecking}
                                                ${buttonReport}
                                            @endcan
                                            <button type="button" class="stepApproval btn btn-sm btn-outline-secondary" data-tc="${code}" data-des="${des}">
                                                Detail
                                            </button>
                                    </td>
                                </tr>
                                `;
                        }
                $('#pr_table > tbody:first').html(data);
                var table = $('#pr_table').DataTable({
                    scrollX  : true,
                    // urutan awal dari server: yang belum selesai di atas
                    order: [],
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
                                <button type="button" class="btn btn-link is-danger deleteListItem" data-id="${i}">Remove</button>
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
