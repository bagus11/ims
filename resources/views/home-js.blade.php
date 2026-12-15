<script>
    // Call Function
        function dashEscape(text){
            return $('<div>').text(text == null ? '-' : text).html()
        }
        function dashDateTime(value){
            return moment(value).format('YYYY-MM-DD HH:mm:ss')
        }
        function requestStatusLabel(row){
            if(row.status == 1) return 'NEW'
            if(row.status == 2) return 'Partialy Approve'
            if(row.status == 3) return 'On Progress'
            if(row.status == 4) return 'Checking'
            if(row.status == 5) return 'Revision'
            if(row.status == 6) return row.checking == 1 ? 'Checking' : 'DONE'
            if(row.status == 7) return 'Reject'
            return '-'
        }
        function requestTypeLabel(type){
            return type == 1 ? 'Request' : type == 2 ? 'Return' : type == 3 ? 'Disposal' : '-'
        }
        var dashPaginate = {
            'paginate': {
                'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
            }
        }

        function loadCurrentStock(){
            if($('#product_table').length == 0) return
            getCallbackNoSwal('getProductDashboard', { 'location_id' : $('#select_location_filter').val() || '' }, function(response){
                mappingTable(response.data)
            })
        }
        function loadAssignment(){
            if($('#assignment_table').length == 0) return
            getCallbackNoSwal('getAssignment', null, function(response){
                $('#approval_count').text(response.data.length)
                // untuk pemohon, kartu ini hanya muncul kalau memang ada yang harus disetujui
                if($('#my_request_table').length > 0){
                    $('#approval_card').prop('hidden', response.data.length == 0)
                    if(response.data.length == 0) return
                }
                mappingTableAssignment(response.data)
            })
        }
        function loadFinalize(){
            if($('#finalize_table').length == 0) return
            getCallbackNoSwal('getFinalizeItem', null, function(response){
                mappingTableFinal(response.data)
            })
        }
        function loadStockMoveDashboard(){
            if($('#stock_move_table').length == 0) return
            getCallbackNoSwal('getHistoryProductDashboard', { 'from' : $('#from').val(), 'to' : $('#to').val() }, function(response){
                mappingTableStock(response.data)
            })
        }
        function loadLowStock(){
            if($('#low_stock_table').length == 0) return
            getCallbackNoSwal('getLowStock', null, function(response){
                mappingTableLowStock(response.data)
            })
        }
        function loadMyRequest(){
            if($('#my_request_table').length == 0) return
            getCallbackNoSwal('getMyRequest', null, function(response){
                mappingTableMyRequest(response.data)
            })
        }

        loadAssignment()
        loadFinalize()
        loadLowStock()
        loadCurrentStock()
        loadStockMoveDashboard()
        loadMyRequest()
        if($('#select_location_filter').length > 0){
            getCallbackNoSwal('getLocation', null, function(response){
                var options = '<option value="">All Locations</option>'
                $.each(response.data, function(i, row){
                    options += '<option value="' + row.id + '">' + dashEscape(row.name) + '</option>'
                })
                $('#select_location_filter').html(options)
            })
        }
    // Call Function

    // Operation
        $('#select_location_filter').on('change', loadCurrentStock)
        $('#from, #to').on('change', loadStockMoveDashboard)

        // FInalized
        $('#finalize_table, #my_request_table').on('click', '.stepApproval', function(){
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
                       
                        var status = requestStatusLabel(response.detail)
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
                    loadFinalize()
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
                    loadAssignment()
                    loadFinalize()
                    loadMyRequest()
            })
        })
        // Assignment
    // Operation
    // Function
        function dashTable(id, rows, options){
            $('#' + id).DataTable().clear();
            $('#' + id).DataTable().destroy();
            $('#' + id + ' > tbody:first').html(rows);
            $('#' + id).DataTable($.extend({
                dom: 'rtip',
                scrollX: true,
                scrollY: 300,
                language: dashPaginate,
                pagingType: 'simple',
                pageLength: 10
            }, options)).columns.adjust();
        }
        function mappingTable(response) {
            var data = '';
            for (var i = 0; i < response.length; i++) {
                var low = response[i].quantity <= response[i].min_quantity ? ' class="dash-low"' : '';
                data += `<tr${low}>
                            ${dashIsGm ? `<td>${dashEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>` : ''}
                            <td>${dashEscape(response[i].name)}</td>
                            <td class="text-right">${response[i].quantity}</td>
                            <td>${dashEscape(response[i].uom)}</td>
                        </tr>`;
            }
            dashTable('product_table', data, { order: [[dashIsGm ? 1 : 0, 'asc']] });
        }
        function mappingTableLowStock(response) {
            var data = '';
            for (var i = 0; i < response.length; i++) {
                data += `<tr${response[i].quantity <= 0 ? ' class="dash-low"' : ''}>
                            ${dashIsGm ? `<td>${dashEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>` : ''}
                            <td>${dashEscape(response[i].name)}</td>
                            <td class="text-right">${response[i].quantity}</td>
                            <td class="text-right">${response[i].min_quantity}</td>
                            <td>${dashEscape(response[i].uom)}</td>
                        </tr>`;
            }
            $('#low_stock_count').text(response.length);
            dashTable('low_stock_table', data, { order: [[dashIsGm ? 2 : 1, 'asc']] });
            renderLowStockModal(response);
        }
        // Pop up stok menipis: satu tabel per lokasi, yang habis diberi tanda.
        function renderLowStockModal(response) {
            if (response.length == 0 || $('#productMinModal').length == 0) {
                return;
            }
            var groups = {};
            var empty = 0;
            response.forEach(function (item) {
                var location = item.location_relation ? item.location_relation.name : '-';
                (groups[location] = groups[location] || []).push(item);
                if (item.quantity <= 0) empty++;
            });
            var html = '';
            Object.keys(groups).sort().forEach(function (location) {
                var rows = '';
                groups[location].forEach(function (item) {
                    rows += `<tr>
                                <td>${dashEscape(item.product_code)}</td>
                                <td>${dashEscape(item.name)}</td>
                                <td class="text-right">${item.quantity} ${dashEscape(item.uom)}</td>
                                <td class="text-right">${item.min_quantity} ${dashEscape(item.uom)}</td>
                                <td>${item.quantity <= 0 ? '<span class="low-stock-tag low-stock-tag-out">Out of stock</span>' : '<span class="low-stock-tag">Low</span>'}</td>
                            </tr>`;
                });
                html += `<div class="low-stock-group">
                            <div class="low-stock-location">${dashEscape(location)}<span>${groups[location].length}</span></div>
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:18%">Code</th>
                                        <th>Product</th>
                                        <th class="text-right" style="width:14%">Quantity</th>
                                        <th class="text-right" style="width:14%">Min</th>
                                        <th style="width:16%">Status</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                            </table>
                        </div>`;
            });
            $('#productMinModalSummary').text(response.length + ' products, ' + empty + ' out of stock');
            $('#productMinModalBody').html(html);
            $('#productMinModal').modal('show');
        }
        function mappingTableMyRequest(response) {
            var data = '';
            for (var i = 0; i < response.length; i++) {
                data += `<tr>
                            <td>${dashDateTime(response[i].created_at)}</td>
                            <td>${dashEscape(response[i].request_code)}</td>
                            <td>${requestTypeLabel(response[i].request_type)}</td>
                            <td>${dashEscape(response[i].location_relation ? response[i].location_relation.name : '-')}</td>
                            <td>${requestStatusLabel(response[i])}</td>
                            <td class="text-center">
                                <button title="Detail" class="stepApproval btn btn-sm btn-info rounded" data-tc="${dashEscape(response[i].request_code)}" data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#detailTransacrionModal">
                                    <i class="fas fa-solid fa-user"></i>
                                </button>
                            </td>
                        </tr>`;
            }
            dashTable('my_request_table', data, { order: [[0, 'desc']], scrollY: 420 });
        }
        function mappingTableAssignment(response){
            var data = '';
            for (var i = 0; i < response.length; i++) {
                data += `<tr>
                            <td>${dashDateTime(response[i].created_at)}</td>
                            <td>${dashEscape(response[i].request_code)}</td>
                            <td>${dashEscape(response[i].user_relation ? response[i].user_relation.name : '-')}</td>
                            <td class="text-center">
                                <button title="Detail" class="approvalTransaction btn btn-sm btn-info rounded" data-tc="${dashEscape(response[i].request_code)}" data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#approvalTransactionModal">
                                    <i class="fa-solid fa-tag"></i>
                                </button>
                            </td>
                        </tr>`;
            }
            dashTable('assignment_table', data, { order: [[0, 'desc']] });
        }
        function mappingTableFinal(response){
            var data = '';
            var count = 0;
            for (var i = 0; i < response.length; i++) {
                if (response[i].status != 3) continue;
                count++;
                var button = response[i].approval_id == authId
                    ? `<button title="Update Progress" class="updateProgress btn btn-sm btn-warning rounded" data-tc="${dashEscape(response[i].request_code)}" data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#updateProgressModal">
                            <i class="fas fa-solid fa-edit"></i>
                        </button>`
                    : `<button title="Detail" class="stepApproval btn btn-sm btn-info rounded" data-tc="${dashEscape(response[i].request_code)}" data-des="${response[i].des_location_id}" data-toggle="modal" data-target="#detailTransacrionModal">
                            <i class="fas fa-solid fa-user"></i>
                        </button>`;
                data += `<tr>
                            <td>${dashDateTime(response[i].created_at)}</td>
                            <td>${dashEscape(response[i].request_code)}</td>
                            <td>${dashEscape(response[i].user_relation ? response[i].user_relation.name : '-')}</td>
                            <td class="text-center">${button}</td>
                        </tr>`;
            }
            $('#finalize_count').text(count);
            dashTable('finalize_table', data, { order: [[0, 'desc']] });
        }
        function mappingTableStock(response){
            var data = '';
            for (var i = 0; i < response.length; i++) {
                var item = response[i].item_relation || {};
                data += `<tr>
                            <td>${dashDateTime(response[i].created_at)}</td>
                            <td>${dashEscape(response[i].request_code)}</td>
                            <td>${dashEscape(item.name)}</td>
                            <td class="text-right">${response[i].quantity_request} ${dashEscape(item.uom)}</td>
                        </tr>`;
            }
            dashTable('stock_move_table', data, { order: [[0, 'desc']], scrollY: 260 });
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