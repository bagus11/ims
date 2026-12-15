<script>
    //Call Function
    var data_first ={
        'location+id' : $('#select_location_filter').val()
    }
        getCallback('getProductDashboard',data_first,function(response){
            swal.close()
            mappingTable(response.data)
        })
        getCallback('getAssignment',null,function(response){
            swal.close()
            mappingTableAssignment(response.data)
        })
        var dataDashboard = {
            'from' : $('#from').val(),
            'to' : $('#to').val(),
        }
        getCallback('getHistoryProductDashboard',dataDashboard,function(response){
            swal.close()
            mappingTableStock(response.data)
        })
        getCallbackNoSwal('getFinalizeItem', null, function(response){
            mappingTableFinal(response.data)
        })
        $('#select_location_filter').on('change', function(){
            var data = {
                'location_id' : $('#select_location_filter').val()
            }
            getCallback('getProductDashboard',data,function(response){
                swal.close()
                mappingTable(response.data)
            })
        })
   

    //Call Function

    // Operation
        $('#from').on('change', function(){
            var data = {
            'from' : $('#from').val(),
            'to' : $('#to').val(),
        }
            getCallbackNoSwal('getHistoryProductDashboard',data,function(response){
                swal.close()
                mappingTableStock(response.data)
            })
        })
        $('#to').on('change', function(){
            var data = {
            'from' : $('#from').val(),
            'to' : $('#to').val(),
        }
            getCallbackNoSwal('getHistoryProductDashboard',data,function(response){
                swal.close()
                mappingTableStock(response.data)
            })
        })

        // FInalized
        $('#finalize_table').on('click', '.stepApproval', function(){
                        var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                   
                    getCallback('detailTransaction',data,function(response){
                        swal.close()
                        var fileName = response.detail.attachment.split('/')
                        var attachment = ''
                        if(fileName[2] == ''){
                            attachment ='-'
                        }else{
                            attachment =` <a target="_blank" href="{{URL::asset('${response.detail.attachment}')}}" style="color:blue;font-size:9.5px">
                                            <i class="far fa-file" style="color: red;font-size: 10px;"></i>
                                            ${fileName[2]} </a>`
                        }
                       
                        var status ='';
                        if(response.detail.status == 1){
                            status ='NEW'
                        }else if(response.detail.status == 2){
                            status ='Partialy Approve'
                        }else if( response.detail.status == 3){
                            status ='On Progress'
                        }else if( response.detail.status == 4){
                            status ='DONE'
                        }else if(response.detail.status == 5){
                            status ='Reject'
                        }
                        var approverName = response.detail.approval_id == 0 ?' - ': response.detail.approval_relation.name
                        $('#detail_transaction_code').html(': '+ response.detail.request_code)
                        $('#detail_location_id').html(': '+response.detail.location_relation.name)
                        $('#detail_des_location').html(': '+response.detail.des_location_relation.name)
                        // $('#detail_product').html(': '+response.detail.item_relation.name)
                        // $('#detail_quantity_request').html(': '+response.detail.quantity_request+ ' ' + response.detail.item_relation.uom)
                        $('#detail_user_id').html(': ' + response.detail.user_relation.name)
                        $('#detail_approval_id').html(': ' + approverName )
                        $('#detail_status').html(': ' + status)
                        $('#detail_attachment').empty()
                        $('#detail_attachment').append(`: ${attachment}`)
                        $('#detail_comment').summernote('code', response.detail.remark);
                        mappingTableLog(response.log,response.count)
                        if(response.detail.item_relation == null){
                            mappingTableItem(response.log_item,'detail_item_table')
                        }else{
                            var result = 0;
                           
                           if(response.detail.request_type != 2){
                               result = parseInt(response.detail.item_relation.quantity) - parseInt(response.detail.quantity_request)
                           }else{
                               result = parseInt(response.detail.item_relation.quantity) + parseInt(response.detail.quantity_request)
                           }
                          
                           var array_push =[]
                           var data ={
                               'item_name' : response.detail.item_relation.name,
                               'quantity' : response.detail.item_relation.quantity,
                               'quantity_request' : response.detail.quantity_request,
                               'quantity_result' : result,
                               'uom' : response.detail.item_relation.uom,
                           }
                           array_push.push(data)
                           mappingTableItem(array_push,'detail_item_table')
                           
                        }
                    })
            })
        $('#finalize_table').on('click','.updateProgress', function(){
                var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                   
                    getCallback('detailPurchaseTransaction',data,function(response){
                        swal.close()
                        var fileName = response.detail.attachment.split('/')
                        var attachment = ''
                        if(fileName[2] == ''){
                            attachment ='-'
                        }else{
                            attachment =` <a target="_blank" href="{{URL::asset('${response.detail.attachment}')}}" style="color:blue;font-size:9.5px">
                                            <i class="far fa-file" style="color: red;font-size: 10px;"></i>
                                            ${fileName[2]} </a>`
                        }
                       
                        var status ='';
                        if(response.detail.status == 1){
                            status ='NEW'
                        }else if(response.detail.status == 2){
                            status ='Partialy Approve'
                        }else if( response.detail.status == 3){
                            status ='On Progress'
                        }else if( response.detail.status == 4){
                            status ='DONE'
                        }else if(response.detail.status == 5){
                            status ='Reject'
                        }
                        var approverName = response.detail.approval_id == 0 ?' - ': response.detail.approval_relation.name
                        $('#update_transaction_code').html(': '+ response.detail.request_code)
                        $('#update_location_id').html(': '+response.detail.location_relation.name)
                        $('#update_des_location').html(': '+response.detail.des_location_relation.name)
                        $('#update_user_id').html(': ' + response.detail.user_relation.name)
                        $('#update_approval_id').html(': ' + approverName )
                        $('#update_status').html(': ' + status)
                        $('#update_attachment').empty()
                        $('#update_attachment').append(`: ${attachment}`)
                        $('#update_comment').summernote('code',response.detail.remark)
                        $('#update_transaction_id').val(response.detail.request_code)
                        mappingTableItem(response.log_item,'update_item_table')
                    })
            })
            onChange('select_update_approval_id','update_approvalId')
            $('#btn_update_progress').on('click', function(){
                $('#btn_update_progress').prop('disabled', true)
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
                    getCallbackNoSwal('getFinalizeItem', null, function(response){
                        mappingTableFinal(response.data)
                    })
                    $('#btn_update_progress').prop('disabled', false)
                })
            })
        // FInalized

        // Assignment
        onChange('select_approval','approval_id')
        $('#assignment_table').on('click','.approvalTransaction', function(){
            $('#approve_comment').summernote('reset');
            $('#select_approval').val('').trigger('change')
            var data = {
                        'id':$(this).data('tc') ,
                        'des':$(this).data('des') ,
                    }
                   
                    getCallback('detailPurchaseTransaction',data,function(response){
                        console.log(response)
                        swal.close()
                        var status ='';
                        if(response.detail.status == 1){
                            status ='NEW'
                        }else if(response.detail.status == 2){
                            status ='On Queue'
                        }else if( response.detail.status == 3){
                            status ='On Progress'
                        }else if( response.detail.status == 4){
                            status ='Checking'
                        }else if(response.detail.status == 5){
                            status ='Revision'
                        }else if(response.detail.status == 6){
                            status ='Done'
                        }else{
                            status ='Reject'

                        }
                        if(response.detail.item_relation == null){
                            mappingTableItem(response.log_item,'assignment_item_table')
                        }else{
                            var result = 0;
                           if(response.detail.request_type != 2){
                              
                               result = parseInt(response.detail.item_relation.quantity) - parseInt(response.detail.quantity_request)
                           }else{
                               result = parseInt(response.detail.item_relation.quantity) + parseInt(response.detail.quantity_request)
                           }
                          
                           var array_push =[]
                           var data ={
                               'item_name' : response.detail.item_relation.name,
                               'quantity' : response.detail.item_relation.quantity,
                               'quantity_request' : response.detail.quantity_request,
                               'quantity_result' : result,
                               'uom' : response.detail.item_relation.uom,
                           }
                           array_push.push(data)
                           mappingTableItem(array_push,'assignment_item_table')
                        }
                        // if(response.detail.request_type == 4 ){
                        // }else{
                       
                        // }
                        $('#transaction_code').val(response.detail.request_code)
                        $('#assignment_transaction_code').html(': '+ response.detail.request_code)
                        $('#assignment_location_id').html(': '+response.detail.location_relation.name)
                        $('#assignment_des_location').html(': '+response.detail.des_location_relation.name)
                        $('#assignment_remark').summernote('code',response.detail.remark)
                        $('#assignment_user_id').html(': ' + response.detail.user_relation.name)
                        $('#assignment_approval_id').html(': ' + response.detail.approval_relation.name)
                        $('#assignment_status').html(': ' + status)

                    })
        })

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
                        mappingTableAssignment(res.data)
                    })
                     getCallbackNoSwal('getFinalizeItem', null, function(response){
                        mappingTableFinal(response.data)
                    })
            })
        })
        // Assignment
    // Operation
      getActiveItems('getLocation', null, 'select_location_filter', 'Location')
    getCallbackNoSwal('getProductMin', null, function(response) {
        if (response.data.length > 0) {
            const groupedByLocation = {};

            response.data.forEach(item => {
                const locationName = item.location_relation?.name || 'Unknown';
                if (!groupedByLocation[locationName]) {
                    groupedByLocation[locationName] = [];
                }
                groupedByLocation[locationName].push(item);
            });

            let tableHtml = '';

            Object.keys(groupedByLocation).forEach(location => {
                tableHtml += `
                    <h5 style="margin-top:20px; color:#333;">Location : ${location}</h5>
                    <div style="overflow-x: auto;">
                        <table class="table table-bordered" style="width:100%; text-align:left;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Product Code</th>
                                    <th>Name</th>
                                    <th>Min Quantity</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                groupedByLocation[location].forEach((item, index) => {
                    const isMenipis = item.quantity === 0 || item.quantity < item.min_quantity;
                    const colorStyle = isMenipis ? 'color:red;' : 'color:black;';
                    tableHtml += `
                        <tr style="${colorStyle}">
                            <td>${index + 1}</td>
                            <td>${item.product_code}</td>
                            <td>${item.name}</td>
                            <td>${item.min_quantity}</td>
                            <td>${item.quantity}</td>
                        </tr>
                    `;
                });

                tableHtml += `
                            </tbody>
                        </table>
                    </div>
                `;
            });

            // Inject HTML ke dalam modal
            document.getElementById('productMinModalBody').innerHTML = tableHtml;

            // // Tampilkan modal (pakai Bootstrap 5)
            // const modal = new bootstrap.Modal(document.getElementById('productMinModal'));
            // modal.show();
            $('#productMinModal').modal('show');
        }
    });

    // Function
    function mappingTable(response) {
        var data = '';
        $('#product_table').DataTable().clear();
        $('#product_table').DataTable().destroy();

        for (i = 0; i < response.length; i++) {
            var css = '';
            if (response[i].quantity <= response[i].min_quantity) {
                css = 'color : red; font-weight:bold';
            }

            // var editBuffer = `
            //     <button title="Edit Buffer" class="editBufferProduct btn btn-sm btn-secondary rounded" 
            //         data-code="${response[i]['product_code']}" 
            //         data-id="${response[i]['id']}" 
            //         data-toggle="modal" 
            //         data-target="#editBufferProductModal">
            //         <i class="fas fa-solid fa-gears"></i>
            //     </button>
            // `;

            data += `
                <tr style="text-align: center;">
                    <td style="width:25%;text-align:left;${css}">${response[i].location_relation.name}</td>
                    <td style="width:35%;text-align:left;${css}">${response[i].name}</td>
                    <td style="width:15%;text-align:center;${css}">${response[i].quantity}</td>
                    <td style="width:15%;text-align:center;${css}">${response[i].uom}</td>
                </tr>
            `;
        }

        $('#product_table > tbody:first').html(data);
        $('#product_table').DataTable({
            dom: 'rtip',
            scrollX: true,
            language: {
                'paginate': {
                    'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                    'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                }
            },
            searching: true,
            pagingType: "simple",
            iDisplayLength: 10,
            scrollY: 300,
            order: [[1, 'asc']] // Column index 1 (quantity) ordered ascending
        }).columns.adjust();
    }


        function mappingTableAssignment(response){
            var data =''
            $('#assignment_table').DataTable().clear();
            $('#assignment_table').DataTable().destroy();

            var data=''
                    for(i = 0; i < response.length; i++ )
                    {
                        const d = new Date(response[i].created_at)
                        const date = d.toISOString().split('T')[0];
                        const time = d.toTimeString().split(' ')[0];
                        var editBuffer =` <button title="Edit Buffer" class="editBufferProduct btn btn-sm btn-secondary rounded" data-code="${response[i]['product_code']}" data-id="${response[i]['id']}" data-toggle="modal" data-target="#editBufferProductModal">
                                            <i class="fas fa-solid fa-gears"></i>
                                        </button>`
                        
                        data += `<tr style="text-align: center;">
                                    <td style="width:25%;text-align:center">${date} ${time}</td>
                                    <td style="width:25%;text-align:left">${response[i].request_code}</td>
                                    <td style="text-align:left;widht:35%">${response[i].user_relation.name}</td>
                                    <td style="width:15%;text-align:center">
                                           <button title="Detail" class="approvalTransaction btn btn-sm btn-info rounded" data-tc="${response[i].request_code}"   data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#approvalTransactionModal">
                                                <i class="fa-solid fa-tag"></i>
                                            </button>
                                       
                                    </td>
                                </tr>
                            `;
                    }
            $('#assignment_table > tbody:first').html(data);
            $('#assignment_table').DataTable({
                dom: 'rtip',
                scrollX  : true,
                language: {
                    'paginate': {
                    'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                    'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                    }
                },
                searching :true,
                pagingType: "simple",
                iDisplayLength:10,
                scrollY:300
                
            }).columns.adjust()
        
        }
        function mappingTableFinal(response){
            var data =''
            $('#finalize_table').DataTable().clear();
            $('#finalize_table').DataTable().destroy();

            var data=''
                    for(i = 0; i < response.length; i++ )
                    {
                        var btnChecking = ``
                        if(response[i].approval_id == authId){
                            btnChecking = ` <button title="Update Progress" class="updateProgress btn btn-sm btn-warning rounded" data-tc="${response[i].request_code}"   data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#updateProgressModal">
                                                                           <i class="fas fa-solid fa-edit"></i>
                                                                       </button>     `
                        }else{
                            var btnChecking = `
                          <button title="Detail" class="stepApproval btn btn-sm btn-info rounded" data-tc="${response[i].request_code}"   data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#detailTransacrionModal">
                                                        <i class="fas fa-solid fa-user"></i>
                        `
                        }
                        const d = new Date(response[i].created_at)
                        const date = d.toISOString().split('T')[0];
                        const time = d.toTimeString().split(' ')[0];
                                        if(response[i].status == 3){
                                            data += `<tr style="text-align: center;">
                                                        <td style="width:25%;text-align:center">${date} ${time}</td>
                                                        <td style="width:25%;text-align:left">${response[i].request_code}</td>
                                                        <td style="text-align:left;widht:35%">${response[i].user_relation.name}</td>
                                                        <td style="width:15%;text-align:center">
                                                        ${btnChecking}                               
                                                        </td>
                                                    </tr>
                                                `;
                                        }
                    }
            $('#finalize_table > tbody:first').html(data);
            $('#finalize_table').DataTable({
                dom: 'rtip',
                scrollX  : true,
                language: {
                    'paginate': {
                    'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                    'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                    }
                },
                searching :true,
                pagingType: "simple",
                iDisplayLength:10,
                scrollY:300
                
            }).columns.adjust()
        
        }
        function mappingTableStock(response){
            var data =''
            $('#stock_move_table').DataTable().clear();
            $('#stock_move_table').DataTable().destroy();

            var data=''
                    for(i = 0; i < response.length; i++ )
                    {    
                        const d = new Date(response[i].created_at)
                        const date = d.toISOString().split('T')[0];
                        const time = d.toTimeString().split(' ')[0];
                        data += `<tr style="text-align: center;">
                                    <td style="text-align:center;width: 50px">${date} ${time}</td>
                                    <td style="text-align:center;width: 50px">${response[i].transaction_relation.request_code}</td>
                                    <td style="text-align:left;width: 100px">${response[i].item_relation.name}</td>
                                    <td style="text-align:center;width: 50px">${response[i].quantity_request} ${response[i].item_relation.uom}</td>

                                  
                                </tr>
                            `;
                    }
            $('#stock_move_table > tbody:first').html(data);
            $('#stock_move_table').DataTable({
                dom: 'rtip',
                scrollX  : true,
                language: {
                    'paginate': {
                    'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                    'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                    }
                },
                searching :true,
                pagingType: "simple",
                iDisplayLength:10,
                scrollY:260,
                order: [[0, 'desc']]
            }).columns.adjust()
        
        }


        function mappingTableLog(response,count){
                var last_comment=''
                var data =''
                $('#ir_detail_table').DataTable().clear();
                $('#ir_detail_table').DataTable().destroy();
                        for(i = 0; i < response.length; i++ )
                        {
                            var status ='';
                            if(response[i].status == 1){
                                status ='NEW'
                            }else if(response[i].status == 2){
                                if(response[i].step == 1){
                                    status = 'Partialy Approve'
                                }else if(response[i].step == 2){
                                    status = 'Partialy Approve'
                                }else if(response[i].step == 3){
                                    status = 'Partialy Approve'
                                }
                            }else if( response[i].status == 3){
                                status ='On Progress'
                            }else if( response[i].status == 4){
                                status ='Checking'
                            }else if(response[i].status == 5){
                                status ='Revision'
                            }else if(response[i].status == 6){
                               if(response[i].checking == 1){
                                    status ='Checking'
                               }else{
                                    status ='DONE'
                               }
                            }else if(response[i].status == 7){
                                status ='Reject'
                            }
                            var status_approval =''
                            if(response[i].approval_status == 1 ){
                                status_approval = 'Approve'
                            }else if(response[i].approval_status == 2){
                                status_approval = 'Reject'
                            }else{
                                status_approval = '-'
                            }
                            const d = new Date(response[i].created_at)
                            const date = d.toISOString().split('T')[0];
                            const time = d.toTimeString().split(' ')[0];
                            data += `<tr style="text-align: center;">
                                        <td style="width:5%">${date} ${time}</td>
                                        <td style="text-align:left;">${response[i].creator_relation.name}</td>
                                        <td style="text-align:left;">${status}</td>
                                        <td style="text-align:center;">${status_approval}</td>
                                    </tr>
                                `;
                            last_comment = response[i].comment
                        }
                $('#ir_detail_table > tbody:first').html(data);
                var table = $('#ir_detail_table').DataTable({
                    scrollX  : false,
                }).columns.adjust()
                autoAdjustColumns(table)

        }
    // Function

    // Top Requested Products
        var topProductChart = null
        var topProductMode = 'monthly'
        var topProductHasLocation = $('#top_product_location').length > 0
        var topProductCategoryLoaded = false

        function topProductEscape(text){
            return $('<div>').text(text == null ? '' : text).html()
        }
        function topProductDate(value){
            var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
            var part = value.split('-')
            return parseInt(part[2]) + ' ' + months[parseInt(part[1]) - 1] + ' ' + part[0]
        }
        function loadTopProduct(){
            var data = {
                'mode'        : topProductMode,
                'location_id' : topProductHasLocation ? $('#top_product_location').val() : '',
                'category_id' : $('#top_product_category').val(),
            }
            if(topProductMode == 'custom'){
                data.from = $('#top_product_from').val()
                data.to   = $('#top_product_to').val()
                if(data.from == '' || data.to == '' || data.from > data.to){
                    return
                }
            }
            getCallbackNoSwal('getTopRequestedProduct', data, function(response){
                $('#top_product_range').text(topProductDate(response.from) + ' - ' + topProductDate(response.to))
                mappingTopProduct(response.data)
                if(!topProductCategoryLoaded){
                    topProductCategoryLoaded = true
                    var options = '<option value="">All Categories</option>'
                    $.each(response.categories, function(i, row){
                        options += `<option value="${row.id}">${topProductEscape(row.name)}</option>`
                    })
                    $('#top_product_category').html(options)
                }
            })
        }
        function mappingTopProduct(response){
            var rows = ''
            var colspan = topProductHasLocation ? 5 : 4
            for(var i = 0; i < response.length; i++){
                rows += `<tr>
                            <td style="text-align:center">${i + 1}</td>
                            <td>${topProductEscape(response[i].name)}</td>
                            ${topProductHasLocation ? `<td>${topProductEscape(response[i].location)}</td>` : ''}
                            <td style="text-align:right">${response[i].transactions}</td>
                            <td style="text-align:right">${response[i].quantity} ${topProductEscape(response[i].uom)}</td>
                        </tr>`
            }
            if(response.length == 0){
                rows = `<tr><td colspan="${colspan}" style="text-align:center">No data</td></tr>`
            }
            $('#top_product_table > tbody:first').html(rows)

            if(topProductChart){
                topProductChart.destroy()
                topProductChart = null
            }
            $('#top_product_chart_wrap').prop('hidden', response.length == 0)
            if(response.length == 0){
                return
            }
            topProductChart = new Chart(document.getElementById('top_product_chart'), {
                type: 'horizontalBar',
                data: {
                    labels: response.map(function(row){
                        return row.name.length > 30 ? row.name.substring(0, 29) + '…' : row.name
                    }),
                    datasets: [{
                        data: response.map(function(row){ return row.transactions }),
                        backgroundColor: '#6B92A4',
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    layout: { padding: { right: 28 } },
                    tooltips: {
                        callbacks: {
                            title: function(items){ return response[items[0].index].name },
                            label: function(item){
                                var row = response[item.index]
                                return row.transactions + ' transactions, ' + row.quantity + ' ' + (row.uom || '')
                            }
                        }
                    },
                    scales: {
                        xAxes: [{
                            ticks: { beginAtZero: true, precision: 0, stepSize: Math.max(1, Math.ceil(response[0].transactions / 8)), fontSize: 10 },
                            gridLines: { color: '#eee' }
                        }],
                        yAxes: [{
                            barPercentage: 0.7,
                            ticks: { fontSize: 10 },
                            gridLines: { display: false }
                        }]
                    },
                    plugins: {
                        datalabels: {
                            anchor: 'end',
                            align: 'right',
                            color: '#333',
                            font: { size: 10 }
                        }
                    }
                }
            })
        }

        $('#top_product_mode').on('click', 'button', function(){
            topProductMode = $(this).data('mode')
            $('#top_product_mode button').removeClass('active')
            $(this).addClass('active')
            $('#top_product_custom').prop('hidden', topProductMode != 'custom')
            loadTopProduct()
        })
        $('#top_product_from, #top_product_to').on('change', loadTopProduct)
        $('#top_product_category').on('change', loadTopProduct)
        if(topProductHasLocation){
            getCallbackNoSwal('getLocation', null, function(response){
                var options = '<option value="">All Locations</option>'
                $.each(response.data, function(i, row){
                    options += `<option value="${row.id}">${topProductEscape(row.name)}</option>`
                })
                $('#top_product_location').html(options)
            })
            $('#top_product_location').on('change', loadTopProduct)
        }
        loadTopProduct()
    // Top Requested Products
</script>