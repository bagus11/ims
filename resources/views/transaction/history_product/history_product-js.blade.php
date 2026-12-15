<script>
    // Call Function
        function stockMoveFilter(){
            return {
                'from'           : $('#from').val(),
                'to'             : $('#to').val(),
                'categoryFilter' : $('#categoryFilter').val() || '',
                'productFilter'  : $('#productFilter').val() || '',
                'officeFilter'   : $('#officeFilter').val() || '',
                'reqFilter'      : $('#reqFilter').val() || '',
            }
        }
        function loadStockMove(){
            var filter = stockMoveFilter()
            if(filter.from == '' || filter.to == '' || filter.from > filter.to){
                toastr['error']('Date range is not valid')
                return
            }
            getCallback('getHistoryProduct', filter, function(response){
                swal.close()
                mappingTable(response.data)
            })
        }
        function stockMoveOptions(id, rows, firstLabel, valueKey, labelFn){
            var options = '<option value="">' + firstLabel + '</option>'
            $.each(rows, function(i, row){
                options += '<option value="' + row[valueKey] + '">' + stockMoveEscape(labelFn(row)) + '</option>'
            })
            $('#' + id).html(options)
        }
        function stockMoveEscape(text){
            return $('<div>').text(text == null ? '-' : text).html()
        }
        function loadStockMoveProduct(){
            var office = $('#officeFilter').val()
            if(!office){
                $('#productFilter').html('<option value="">Choose Office First</option>')
                return
            }
            var data = {
                'id'          : office,
                'category_id' : $('#categoryFilter').val() || '',
            }
            getCallbackNoSwal('getActiveProduct', data, function(response){
                stockMoveOptions('productFilter', response.data, 'All Items', 'id', function(row){ return row.name })
            })
        }

        loadStockMove()
        getCallbackNoSwal('getLocation', null, function(response){
            stockMoveOptions('officeFilter', response.data, 'All Offices', 'id', function(row){ return row.name })
        })
        if($('#categoryFilter').length > 0){
            getCallbackNoSwal('getActiveCategory', null, function(response){
                stockMoveOptions('categoryFilter', response.data, 'All Categories', 'id', function(row){ return row.name })
            })
        }
        getCallbackNoSwal('getPICReq', null, function(response){
            stockMoveOptions('reqFilter', response.data, 'All PIC', 'user_id', function(row){
                return row.user_relation ? row.user_relation.name : '-'
            })
        })
    // Call Function

    // Operation
        $('#officeFilter, #categoryFilter').on('change', loadStockMoveProduct)
        $('#btn_filter_stock').on('click', loadStockMove)

        function stockMoveExport(route){
            var filter = stockMoveFilter()
            if(filter.from == '' || filter.to == '' || filter.from > filter.to){
                toastr['error']('Date range is not valid')
                return
            }
            var part = [
                filter.from,
                filter.to,
                filter.productFilter == '' ? '*' : filter.productFilter,
                filter.officeFilter == '' ? '*' : filter.officeFilter,
                filter.reqFilter == '' ? '*' : filter.reqFilter,
                filter.categoryFilter == '' ? '*' : filter.categoryFilter,
            ]
            window.open(route + '/' + part.join('/'), '_blank')
        }
        $('#btn_report_stock').on('click', function(){
            stockMoveExport('print_stock_move')
        })
        $('#btn_export_stock').on('click', function(){
            stockMoveExport('export_stock_move')
        })
    // Operation

    // Function
        function mappingTable(response){
            $('#product_table').DataTable().clear();
            $('#product_table').DataTable().destroy();

            var data = '';
            for (var i = 0; i < response.length; i++) {
                var row = response[i]
                var pic = row.transaction_relation && row.transaction_relation.user_relation ? row.transaction_relation.user_relation.name : '-'
                data += `<tr>
                            <td>${moment(row.created_at).format('YYYY-MM-DD HH:mm:ss')}</td>
                            <td>${stockMoveEscape(row.request_code)}</td>
                            <td>${stockMoveEscape(row.item_relation ? row.item_relation.name : '-')}</td>
                            <td>${stockMoveEscape(row.location_relation ? row.location_relation.name : '-')}</td>
                            <td>${stockMoveEscape(row.des_location_relation ? row.des_location_relation.name : '-')}</td>
                            <td class="text-right">${row.quantity}</td>
                            <td class="text-right">${row.quantity_request}</td>
                            <td class="text-right">${row.quantity_result}</td>
                            <td>${stockMoveEscape(row.item_relation ? row.item_relation.uom : '-')}</td>
                            <td>${stockMoveEscape(pic)}</td>
                        </tr>`;
            }

            $('#product_table > tbody:first').html(data);

            var table = $('#product_table').DataTable({
                scrollX: true,
                ordering: true,
                order: [[0, 'desc']],
                pageLength: 25,
                language: {
                    'paginate': {
                        'previous': '<span class="prev-icon"><i class="fa-solid fa-arrow-left"></i></span>',
                        'next': '<span class="next-icon"><i class="fa-solid fa-arrow-right"></i></span>'
                    }
                }
            });
            autoAdjustColumns(table)
        }
    // Function
</script>
