<script>
      var authId = $('#authId').val()
    function saveHelper(url,data,route){
        $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: url,
            type: "post",
            dataType: 'json',
            async: true,
            data: data,
            beforeSend: function() {
                SwalLoading('Please wait ...');
            },
            success: function(response) {
                swal.close();
                $('.message_error').html('')
                toastr['success'](response.meta.message);
                window.location = route;
            },
            error: function(response) {
                $('.message_error').html('')
                swal.close();
                if(response.status == 500){
                    console.log(response)
                    toastr['error'](response.responseJSON.meta.message);
                    return false
                }
                if(response.status === 422)
                {
                    $.each(response.responseJSON.errors, (key, val) => 
                        {
                            $('span.'+key+'_error').text(val)
                        });
                }else{
                    toastr['error']('Failed to get data, please contact Developer');
                }
            }
        });
    }
    function onChange(selectId, id){
        $('#'+selectId).on('change', function(){
            var x = $('#'+ selectId).val()
            $('#'+id).val(x)
        })
    }
    function onChangeSelect(selectId, id){
        $('#'+selectId).on('change', function(){
            var x = $('#'+ selectId).val()
            $('#'+id).val(x)
        })
    }
    function getActiveItems(url,data,id,name){
        $.ajax({
                url: url,
                type: "get",
                dataType: 'json',
                async: true,
                data : data,
                beforeSend: function() {
                    SwalLoading('Please wait ...');
                },
                success: function(response) {
                swal.close();
                    $('#'+id).empty()
                    $('#'+id).append('<option value ="">Choose '+ name +'</option>');
                    $.each(response.data,function(i,data){
                        $('#'+id).append('<option data-name="'+ data.name +'" value="'+data.id+'">' + data.name +'</option>');
                    });
                },
                error: function(response) {
                    swal.close();
                    toastr['error']('Failed to get data, please contact Developer');
                }
            });   
    }
    function getActiveItemTransaction(url,data,id,name){
        $.ajax({
                url: url,
                type: "get",
                dataType: 'json',
                async: true,
                data : data,
                beforeSend: function() {
                    SwalLoading('Please wait ...');
                },
                success: function(response) {
                swal.close();
                    $('#'+id).empty()
                    $('#'+id).append('<option value ="">Choose '+ name +'</option>');
                    $.each(response.data,function(i,data){
                        $('#'+id).append('<option data-min ="'+ data.min_transaction +'" data-name="'+ data.name +'" data-max ="'+ data.max_transaction +'" data-name="'+ data.name +'" value="'+data.id+'">' + data.name +'</option>');
                    });
                },
                error: function(response) {
                    swal.close();
                    toastr['error']('Failed to get data, please contact Developer');
                }
            });   
    }
    function getProductItems(url,data,id,name){
        $.ajax({
                url: url,
                type: "get",
                dataType: 'json',
                async: true,
                data : data,
                beforeSend: function() {
                    SwalLoading('Please wait ...');
                },
                success: function(response) {
                    swal.close();
                    $('#'+id).empty()
                    $('#'+id).append('<option value ="">Choose '+ name +'</option>');
                    $.each(response.data,function(i,data){
                        $('#'+id).append('<option data-uom="'+data.uom+'" data-buffer="'+ data.quantity_buffer +'" data-min="'+ data.min_quantity +'" data-max="'+ data.max_quantity +'"  data-name="'+ data.name +'" value="'+data.id+'">' + data.name +'</option>');
                    });
                },
                error: function(response) {
                    swal.close();
                    toastr['error']('Failed to get data, please contact Developer');
                }
            });   
    }
    
    function postCallback(route,data,callback){
        $.ajax({
            url: route,
            type: "post",
            dataType: 'json',
            data:data,
            async: true,
            beforeSend: function() {
                SwalLoading('Please wait ...');
            },
            success:callback,
            error: function(response) {
                $('.message_error').html('')
                swal.close();
                if(response.status == 500){
                    console.log(response)
                    toastr['error'](response.responseJSON.meta.message);
                    return false
                }
                if(response.status === 422)
                {
                    $.each(response.responseJSON.errors, (key, val) => 
                        {
                            $('span.'+key+'_error').text(val)
                        });
                }else{
                    toastr['error']('Failed to get data, please contact ICT Developer');
                }
            }
        });  
    }
    function postCallbackNoSwal(route,data,callback){
        $.ajax({
            url: route,
            type: "post",
            dataType: 'json',
            data:data,
            async: true,
            success:callback,
            error: function(response) {
                $('.message_error').html('')
                swal.close();
                if(response.status == 500){
                    console.log(response)
                    toastr['error'](response.responseJSON.meta.message);
                    return false
                }
                if(response.status === 422)
                {
                    $.each(response.responseJSON.errors, (key, val) => 
                        {
                            $('span.'+key+'_error').text(val)
                        });
                }else{
                    toastr['error']('Failed to get data, please contact ICT Developer');
                }
            }
        });  
    }
    function getCallback(route,data,callback){
        $.ajax({
        url: route,
        type: "get",
        dataType: 'json',
        data:data,
        beforeSend: function() {
            SwalLoading('Please wait ...');
        },
        success: callback,
        error: function(xhr, status, error) {
            swal.close();
            toastr['error']('Failed to get data, please contact ICT Developer');
            }
        }); 
    }
    function getCallbackNoSwal(route,data,callback){
        $.ajax({
        url: route,
        type: "get",
        dataType: 'json',
        data:data,
        success: callback,
        error: function(xhr, status, error) {
            swal.close();
            toastr['error']('Failed to get data, please contact ICT Developer');
            }
        }); 
    }
    function selectName(route, id, name){
            $.ajax({
            url: route,
            type: "get",
            dataType: 'json',
            async: true,
            success: function(response) {
                swal.close();
                $('#'+id).empty();
                $('#'+id).append('<option value ="">Choose '+ name +'</option>');
                $.each(response.data,function(i,data,param){
                    $('#'+id).append('<option value="'+data.id+'">' + data.name +'</option>');
                });
                
            },
            error: function(xhr, status, error) {
                swal.close();
                toastr['error']('Failed to get data, please contact ICT Developer');
                }
            });
    }
    function postAttachment(route,data,withFile,callback){
        $.ajax({
                url: route,
                type: 'POST',
                dataType: 'json',
                async: true,
                processData: withFile,
                contentType: withFile,
                data: data,
                beforeSend: function() {
                    SwalLoading('Please wait ...');
                },
                success:callback,
                error: function(response) {
                    $('.message_error').html('')
                    swal.close();
                    if(response.status == 500){
                        console.log(response)
                        toastr['error'](response.responseJSON.meta.message);
                        return false
                    }
                    if(response.status === 422){
                        $.each(response.responseJSON.errors, (key, val) => 
                            {
                                $('span.'+key+'_error').text(val)
                            });
                    }else{
                        toastr['error']('Failed to get data, please contact ICT Developer');
                    }
                }
        });
    }



    // Transaction detail (dipakai pop up detail / finalize di Multiple Request dan Dashboard)
        var trxAssetBase = "{{ URL::asset('') }}"
        function trxEscape(text){
            return $('<div>').text(text == null ? '' : text).html()
        }
        function trxDateTime(value, format){
            return value ? moment(value).format(format || 'YYYY-MM-DD HH:mm') : '-'
        }
        // remark disimpan sebagai HTML dari editor; di sini hanya teksnya yang ditampilkan
        function trxPlainText(html){
            if(html == null) return ''
            var marked = String(html).replace(/<\/(p|div|li|h[1-6]|tr)>|<br\s*\/?>/gi, '$&\n')
            var doc = new DOMParser().parseFromString(marked, 'text/html')
            return (doc.body.textContent || '').replace(/\n{3,}/g, '\n\n').trim()
        }
        function trxStatus(row){
            if(row.status == 1) return { label : 'New', tone : 'new' }
            if(row.status == 2) return { label : window.trxQueueLabel || row.request_type == 4 ? 'On Queue' + (row.step ? ' ' + row.step : '') : 'Partially Approved', tone : 'progress' }
            if(row.status == 3) return { label : 'On Progress', tone : 'progress' }
            if(row.status == 4) return { label : 'Checking', tone : 'progress' }
            if(row.status == 5) return { label : 'Revision', tone : 'revision' }
            if(row.status == 6) return row.checking == 1 ? { label : 'Checking', tone : 'progress' } : { label : 'Done', tone : 'done' }
            if(row.status == 7) return { label : 'Rejected', tone : 'reject' }
            return { label : '-', tone : 'new' }
        }
        function trxStatusTag(row){
            var status = trxStatus(row)
            return '<span class="trx-tag trx-tag-' + status.tone + '">' + status.label + '</span>'
        }
        function trxTypeLabel(type){
            return type == 1 ? 'Request' : type == 2 ? 'Return' : type == 3 ? 'Disposal' : type == 4 ? 'Purchase' : '-'
        }
        function renderTrxHeader(prefix, detail){
            var approver = detail.approval_id == 0 || detail.approval_relation == null ? '-' : detail.approval_relation.name
            $('#' + prefix + '_transaction_code').text(detail.request_code)
            $('#' + prefix + '_type').text(trxTypeLabel(detail.request_type))
            $('#' + prefix + '_status').html(trxStatusTag(detail))
            $('#' + prefix + '_location_id').text(detail.location_relation ? detail.location_relation.name : '-')
            $('#' + prefix + '_des_location').text(detail.des_location_relation ? detail.des_location_relation.name : '-')
            $('#' + prefix + '_user_id').text(detail.user_relation ? detail.user_relation.name : '-')
            $('#' + prefix + '_approval_id').text(approver)
            $('#' + prefix + '_created_at').text(trxDateTime(detail.created_at))

            var fileName = String(detail.attachment || '').split('/').pop()
            if(fileName == ''){
                $('#' + prefix + '_attachment').text('-')
            }else{
                $('#' + prefix + '_attachment').html(
                    '<a target="_blank" rel="noopener" href="' + trxEscape(trxAssetBase + detail.attachment) + '">' + trxEscape(fileName) + '</a>'
                )
            }

            var remark = trxPlainText(detail.remark)
            $('#' + prefix + '_remark').text(remark == '' ? '-' : remark)
        }
        function renderTrxItems(tableId, list){
            if(list == null) list = []
            if(!Array.isArray(list)) list = [list]
            var data = ''
            for(var i = 0; i < list.length; i++){
                var row = list[i]
                var fromPurchase = !(row.request_code == null || row.request_code == undefined)
                var name = fromPurchase && row.item_relation != null ? row.item_relation.name : row.item_name
                var uom = fromPurchase && row.item_relation != null ? row.item_relation.uom : row.uom
                var result = fromPurchase ? row.quantity_final : row.quantity_result
                data += `<tr>
                            <td class="trx-num">${i + 1}</td>
                            <td>${trxEscape(name)}</td>
                            <td class="text-right">${trxEscape(row.quantity)}</td>
                            <td class="text-right">${trxEscape(row.quantity_request)}</td>
                            <td class="text-right">${trxEscape(result)}</td>
                            <td>${trxEscape(uom)}</td>
                        </tr>`
            }
            if(data == ''){
                data = '<tr><td colspan="6" class="trx-empty">No items</td></tr>'
            }
            $('#' + tableId + ' > tbody:first').html(data)
            $('#' + tableId + '_count').text(list.length)
        }
        // Log transaksi sebagai stepper: satu langkah per catatan log, ditutup dengan langkah yang masih ditunggu
        function renderTrxLog(containerId, log, detail){
            var data = ''
            var waiting = detail != null && detail.approval_id != 0 && detail.approval_relation != null
                && detail.status != 7 && !(detail.status == 6 && detail.checking != 1)
            log = log || []
            for(var i = 0; i < log.length; i++){
                var row = log[i]
                var rejected = row.status == 7 || row.approval_status == 2
                var last = i == log.length - 1
                var note = trxPlainText(row.comment)
                var approval = row.approval_status == 1 ? 'Approve' : row.approval_status == 2 ? 'Reject' : ''
                var classes = 'trx-step' + (rejected ? ' is-reject' : '') + (last && !waiting ? ' is-current' : '') + (last && waiting ? ' to-pending' : '')
                data += `<li class="${classes}">
                            <div class="trx-step-status">${trxStatus(row).label}${approval == '' ? '' : ' <span>' + approval + '</span>'}</div>
                            <div class="trx-step-pic">${trxEscape(row.creator_relation ? row.creator_relation.name : '-')}</div>
                            <div class="trx-step-time">${trxDateTime(row.created_at)}</div>
                            ${note == '' ? '' : '<div class="trx-step-note" title="' + trxEscape(note) + '">' + trxEscape(note) + '</div>'}
                        </li>`
            }
            if(waiting){
                data += `<li class="trx-step is-pending">
                            <div class="trx-step-status">Waiting</div>
                            <div class="trx-step-pic">${trxEscape(detail.approval_relation.name)}</div>
                        </li>`
            }
            $('#' + containerId).html(data)
        }
        function fillTrxUpdate(response){
            renderTrxHeader('update', response.detail)
            renderTrxItems('update_item_table', response.log_item)
            $('#update_transaction_id').val(response.detail.request_code)
            $('#select_update_approval_id').val('').trigger('change')
            $('#update_comment').val('')
            $('#updateProgressModal .message_error').html('')
            $('#btn_update_progress').prop('disabled', false)
        }
        // Pop up approval (Dashboard dan halaman Assignment)
        function fillTrxApproval(response){
            var detail = response.detail
            renderTrxHeader('assignment', detail)
            renderTrxLog('assignment_log', response.log, detail)
            if(detail.item_relation == null){
                renderTrxItems('assignment_item_table', response.log_item)
            }else{
                var current = parseInt(detail.item_relation.quantity)
                var requested = parseInt(detail.quantity_request)
                renderTrxItems('assignment_item_table', [{
                    'item_name' : detail.item_relation.name,
                    'quantity' : detail.item_relation.quantity,
                    'quantity_request' : detail.quantity_request,
                    'quantity_result' : detail.request_type != 2 ? current - requested : current + requested,
                    'uom' : detail.item_relation.uom,
                }])
            }
            $('#transaction_code').val(detail.request_code)
            $('#select_approval').val('').trigger('change')
            $('#approve_comment').val('')
            $('#approvalTransactionModal .message_error').html('')
        }
    // Transaction detail

    // Case Mapping Table Item 
        function mappingTableItem(response,id){
            var data =''
                $('#'+id).DataTable().clear();
                $('#'+id).DataTable().destroy();
                        for(i = 0; i < response.length; i++ )
                        {
                            if(response[i].request_code == null || response[i].request_code== undefined){
                                data += `
                                        <tr style="text-align: center;">
                                            <td style="width:5%">${i + 1}</td>
                                            <td style="text-align:left; width:60%;">${response[i].item_name}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity_request}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity_result}</td>
                                            <td style="text-align:center; width:5%;">${response[i].uom}</td>
                                        </tr>
                                `
                            }else{
                                // var type = response[i].request_code.split('/');
                                // var result =type[1] == 'PUR' ? response[i].item_relation.quantity + response[i].quantity_request :response[i].item_relation.quantity - response[i].quantity_request
                               
                                // data += `<tr style="text-align: center;">
                                //             <td style="width:5%">${i + 1}</td>
                                //             <td style="text-align:left; width:60%;">${response[i].item_relation == null ?response[i].item_name : response[i].item_relation.name}</td>
                                //             <td style="text-align:right; width:10%;">${response[i].item_relation == null ? response[i].quantity : response[i].item_relation.quantity}</td>
                                //             <td style="text-align:right; width:10%;">${response[i].quantity_request}</td>
                                //             <td style="text-align:right; width:10%;">${result}</td>
                                //             <td style="text-align:center; width:5%;">${response[i].item_relation == null ? response[i].uom : response[i].item_relation.uom}</td>
                                //         </tr>
                                //     `;
                                data += `<tr style="text-align: center;">
                                            <td style="width:5%">${i + 1}</td>
                                            <td style="text-align:left; width:60%;">${response[i].item_relation == null ?response[i].item_name : response[i].item_relation.name}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity_request}</td>
                                            <td style="text-align:right; width:10%;">${response[i].quantity_final}</td>
                                            <td style="text-align:center; width:5%;">${response[i].item_relation == null ? response[i].uom : response[i].item_relation.uom}</td>
                                        </tr>
                                    `;
                            }
                        }
                var table = $('#'+ id +' > tbody:first').html(data);
                $('#'+id).DataTable({
                    scrollX  : false,
                }).columns.adjust()
               
        }
    // Case Mapping Table Item 

    // Format Number
        function formatNumber(n) {
            // format number 1000000 to 1,234,567
            return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
        }


        function formatCurrency(input, blur) {
        // appends $ to value, validates decimal side
        // and puts cursor back in right position.
        
        // get input value
        var input_val = input.val();
        
        // don't validate empty input
        if (input_val === "") { return; }
        
        // original length
        var original_len = input_val.length;

        // initial caret position 
        var caret_pos = input.prop("selectionStart");
            
        // check for decimal
        if (input_val.indexOf(".") >= 0) {

            // get position of first decimal
            // this prevents multiple decimals from
            // being entered
            var decimal_pos = input_val.indexOf(".");

            // split number by decimal point
            var left_side = input_val.substring(0, decimal_pos);
            var right_side = input_val.substring(decimal_pos);

            // add commas to left side of number
            left_side = formatNumber(left_side);

            // validate right side
            right_side = formatNumber(right_side);
            
            // On blur make sure 2 numbers after decimal
            if (blur === "blur") {
            right_side += "00";
            }
            
            // Limit decimal to only 2 digits
            right_side = right_side.substring(0, 2);

            // join number by .
            input_val = left_side + "." + right_side;

        } else {
            // no decimal entered
            // add commas to number
            // remove all non-digits
            input_val = formatNumber(input_val);
            input_val =  input_val;
            
            // final formatting
            if (blur === "blur") {
            input_val += ".00";
            }
        }
        
        // send updated string to input
        input.val(input_val);

        // put caret back in the right position
        var updated_len = input_val.length;
        caret_pos = updated_len - original_len + caret_pos;
        input[0].setSelectionRange(caret_pos, caret_pos);
        }
        function formatRupiah(money) {
            return new Intl.NumberFormat('id-ID',
                { style: 'currency', currency: 'IDR' }
            ).format(money);
        }

        function convertToRupiah(angka) {
            var rupiah = '';
            var angkarev = angka.toString().split('').reverse().join('');
            for (var i = 0; i < angkarev.length; i++)
                if (i % 3 == 0) rupiah += angkarev.substr(i, 3) + ',';
            return rupiah.split('', rupiah.length - 1).reverse().join('');
        }
    // Format Number

    // Case Petty cash get mapping array table 
        function mappingArrayTable(name,response){
            var data =''
            var total = 0
                $('#'+ name).DataTable().clear();
                $('#'+ name).DataTable().destroy();
                var data_total='';
                
                        for(i = 0; i < response.length; i++ )
                        {
                            total += response[i].amount
                            if(name == 'detail_req_table'){
                                data += `<tr style="text-align: center;">
                                
                                <td style="text-align:center;">${i + 1}</td>
                                <td style="text-align:left;width:50%">${response[i].subcategory_name}</td>
                                <td style="text-align:center;">${formatRupiah(response[i].amount)}</td>
                            </tr>
                            `;
                            }else{
                                data += `<tr style="text-align: center;">
                                
                                <td style="text-align:center;">${i + 1}</td>
                                <td style="text-align:left;width:50%">${response[i].subcategory}</td>
                                <td style="text-align:center;">${formatRupiah(response[i].amount)}</td>
                                <td style ="text-align:center">
                                    <button class="btn btn-sm btn-info edit" data-id ="${i}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete" data-id ="${i}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            `;
                            }
                        }
                        data_total= ` <tr style="text-align:center;background-color:yellow">
                                    <td></td>
                                    <td style="font-weight:bold"> Total </td>
                                    <td style="font-weight:bold">${formatRupiah(total)} </td>
                                    <td></td>
                                    
                                </tr>`
                                data += data_total
                $('#total_array').val(total)
                $('#'+ name +' > tbody:first').html(data);
                $('#'+ name).DataTable({
                    scrollX  : false,
                    language: {
                    'paginate': {
                    'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                    'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                    }
                },
                    ordering : false
                }).columns.adjust()
            
                $('#quantity_product').val('')
                $('#quantity_request').val('')
                $('#select_product').val('')
                $('#select_product').select2().trigger('change')
                $('#select_category').prop('disabled', true)
                $('#select_location').prop('disabled', true)
                $('#itemListContainer').prop('hidden',false)
        }
    // Case Petty cash get mapping array table 

    function formatDate(date) {
        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) 
            month = '0' + month;
        if (day.length < 2) 
            day = '0' + day;

        return [year, month, day].join('-');
    }

    function findIndexByProperty(array, property, value) {
    for (let i = 0; i < array.length; i++) {
        if (array[i][property] === value) {
            return i;
        }
    }
    return -1; // Return -1 if not found
}
    function autoAdjustColumns(table) {
        var container = table.table().container();
        var resizeObserver = new ResizeObserver(function () {
            table.columns.adjust();
        });
        resizeObserver.observe(container);
    }
    function findIndexByProperty(array, property, value) {
        for (let i = 0; i < array.length; i++) {
            if (array[i][property] === value) {
                return i;
            }
        }
        return -1; // Return -1 if not found
    }
    function convertDate(inputDate) {
    // Parse the input date string
    const dateParts = inputDate.split("-");
    const year = parseInt(dateParts[0]);
    const month = parseInt(dateParts[1]);
    const day = parseInt(dateParts[2]);

    // Create a Date object
    const date = new Date(year, month - 1, day);

    // Define month names
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    // Format the date
    const formattedDate = day + " " + monthNames[month - 1] + " " + year;

    return formattedDate;
}

</script>