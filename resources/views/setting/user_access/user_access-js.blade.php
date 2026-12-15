<script>
    // Call Function
    getData()
    // Call Function

    // Operation
        // Role User
            // Add Role User
                $('#btn_add_role_user').on('click', function(){
                    selectName('getRole','selectRole','Role')
                    selectName('getUser','selectUser','User')
                })
                onChange('selectRole','roleId')
                onChange('selectUser','userId')
                $('#btnAddRoleUser').on('click', function(){
                    var data={
                        'userId':$('#userId').val(),
                        'roleId':$('#roleId').val()
                    }
                    saveHelper('addRoleUser',data,'user_access')
                })
            // Add Role User

            // Edit Role User   
                $('#role_user_table').on('click','.editRoleUser', function(){
                    var id = $(this).data('id');
                    selectName('getUser','selectUserEdit','User')
                    selectName('getRole','selectRoleEdit','User')
                    $.ajax({
                        url: 'detailRoleUser',
                        type: "get",
                        dataType: 'json',
                        data:{
                            'id':id
                        },
                        async: true,
                        beforeSend: function() {
                            SwalLoading('Please wait ...');
                        },
                        success: function(response) {
                            swal.close();
                            $('#userIdEdit').val(id)
                            $('#selectUserEdit').val(id)
                            $('#selectUserEdit').select2().trigger('change');
                            $('#roleIdEdit').val(response.detail.role_id)
                            $('#selectRoleEdit').val(response.detail.role_id)
                            $('#selectRoleEdit').select2().trigger('change');
                        },
                        error: function(response) {
                            swal.close();
                            toastr['error']('Failed to get data, please contact ICT Developer');
                        }
                    });   
                    
                })
                onChange('selectRoleEdit','roleIdEdit')
                onChange('selectUserEdit','userIdEdit')
                $('#btnUpdateRoleUser').on('click', function(){
                    var data={
                        'roleIdEdit':$('#roleIdEdit').val(),
                        'userIdEdit':$('#userIdEdit').val(),
                    }
                    saveHelper('updateRoleUser',data,'user_access')
                })
            // Edit Role User   
        // Role User
        // Role Permission
            // Add Role Permission
                    $('#role_permission_table').on('click','.addPermission', function(){
                        var id = $(this).data('id');
                        $('#addPermissionRole').text($(this).data('name'))
                        $('#checkAllPermissionInnactiveTable').prop('checked', false)
                        $.ajax({
                            url: 'getRolePermissionDetail',
                            type: "get",
                            dataType: 'json',
                            data:{
                                'id':id
                            },
                            async: true,
                            beforeSend: function() {
                                SwalLoading('Please wait ...');
                            },
                            success: function(response) {
                                swal.close();
                                $('#roleIdPermissionAdd').val(id)
                                mappingInactive(response.inactive)
                            },
                            error: function(response) {
                                swal.close();
                                toastr['error']('Failed to get data, please contact ICT Developer');
                            }
                        });   
                    })

                    $('#btnAddRolePermission').on('click', function(){
                        var checkArray = [];
                        var lengthParsed = 0;
                        var rolePermissionInactiveTable = $('#rolePermissionInactiveTable').dataTable();
                        var rowcollection =  rolePermissionInactiveTable.$("input:checkbox[name=check]:checked",{"page": "all"});
                        rowcollection.each(function(){
                            checkArray.push($(this).data("name"));
                        });

                        lengthParsed = checkArray.length;
                        if(lengthParsed == 0)
                        {
                            toastr['error']('Cannot be null');
                            return false;
                        }

                        var data ={
                            'checkArray':checkArray,
                            'roleIdPermissionAdd':$('#roleIdPermissionAdd').val(),
                        }
                        saveHelper('saveRolePermission',data,'user_access')
                    })
                    $('#checkAllPermissionInnactiveTable').on('click', function(){
                        // Get all rows with search applied
                        var table = $('#rolePermissionInactiveTable').DataTable();
                        var rows = table.rows({ 'search': 'applied' }).nodes();
                        // Check/uncheck checkboxes for all rows in the table
                        $('input[type="checkbox"]', rows).prop('checked', this.checked);
                    });
                

            // Add Role Permission

            // Delete Role Permission
                $('#role_permission_table').on('click','.deletePermission', function(){
                    var id = $(this).data('id');
                    $('#deletePermissionRole').text($(this).data('name'))
                    $('#checkAllPermissionActiveTable').prop('checked', false)
                    $.ajax({
                        url: 'getRolePermissionDetail',
                        type: "get",
                        dataType: 'json',
                        data:{
                            'id':id
                        },
                        async: true,
                        beforeSend: function() {
                            SwalLoading('Please wait ...');
                        },
                        success: function(response) {
                            swal.close();
                            $('#roleIdPermissionDelete').val(id)
                            mappingActive(response.active)
                        },
                        error: function(response) {
                            swal.close();
                            toastr['error']('Failed to get data, please contact ICT Developer');
                        }
                    });   
                })
                $('#btnDeleteRolePermission').on('click', function(){
                    var checkArray = [];
                    var lengthParsed = 0;
                    var rolePermissionActiveTable = $('#rolePermissionActiveTable').dataTable();
                    var rowcollection =  rolePermissionActiveTable.$("input:checkbox[name=check]:checked",{"page": "all"});
                    rowcollection.each(function(){
                        checkArray.push($(this).val());
                    });

                    lengthParsed = checkArray.length;
                    if(lengthParsed == 0)
                    {
                        toastr['error']('Cannot be null');
                        return false;
                    }

                    var data ={
                        'checkArray':checkArray,
                        'roleIdPermissionDelete':$('#roleIdPermissionDelete').val(),
                    }
                    $.ajax({
                        headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "destroyRolePermission",
                        type: "get",
                        dataType: 'json',
                        data:data,
                        async: true,
                        beforeSend: function() {
                            SwalLoading('Please wait ...');
                        },
                        success: function(response) {
                            swal.close();
                            if(response.status==500)
                            {
                                toastr['error'](response.message);
                                return false
                            }else{
                                toastr['success'](response.message);
                                window.location = "{{route('user_access')}}";
                            }
                            
                        },
                        error: function(xhr, status, error) {
                            swal.close();
                            toastr['error']('Failed to get data, please contact ICT Developer');
                        }
                    });
                })
                $('#checkAllPermissionActiveTable').on('click', function(){
                    // Get all rows with search applied
                    var table = $('#rolePermissionActiveTable').DataTable();
                    var rows = table.rows({ 'search': 'applied' }).nodes();
                    // Check/uncheck checkboxes for all rows in the table
                    $('input[type="checkbox"]', rows).prop('checked', this.checked);
                });
                
            // Delete Role Permission
        // Role Permission

        // kolom tabel di pop up baru bisa dihitung setelah pop up tampil
        $('#addPermission, #deletePermission').on('shown.bs.modal', function(){
            $(this).find('table.dataTable').each(function(){
                if($.fn.DataTable.isDataTable(this)) $(this).DataTable().columns.adjust()
            })
        })
    // Operation

    // Function
        function getData(){
            $.ajax({
                url: 'getRoleUser',
                type: "get",
                dataType: 'json',
                async: true,
                beforeSend: function() {
                    SwalLoading('Please wait ...');
                },
                success: function(response) {
                    swal.close();
                    mappingRoleUser(response.roleUser)
                    mappingRole(response.role)
                    
                },
                error: function(response) {
                    swal.close();
                    toastr['error']('Failed to get data, please contact ICT Developer');
                }
            });   
        }
        // Mapping Table
            // Role User
                function mappingRoleUser(response){
                    var data =''
                    $('#role_user_table').DataTable().clear();
                    $('#role_user_table').DataTable().destroy();
                    for(i =0; i < response.length; i++){
                        data += `
                            <tr>
                                <td>${trxEscape(response[i].userName)}</td>
                                <td>${trxEscape(response[i].rolesName)}</td>
                                <td class="text-right">
                                    <button type="button" class="editRoleUser btn btn-link" data-id="${response[i]['user_id']}" data-toggle="modal" data-target="#editRoleUser">Edit</button>
                                </td>
                            </tr>
                        `
                    }
                    $('#role_user_table > tbody:first').html(data);    
                    $('#role_user_table').DataTable({
                            scrollY  : '55vh',
                            scrollCollapse : true,
                            paging   : false,
                            columnDefs: [{ targets: -1, orderable: false }]
                        }).columns.adjust()
                }
                function mappingRole(response){
                    var data =''
                    $('#role_permission_table').DataTable().clear();
                    $('#role_permission_table').DataTable().destroy();
                    for(i = 0; i < response.length; i ++){
                        data +=`
                            <tr>
                                <td>${trxEscape(response[i].name)}</td>
                                <td class="text-right">
                                    <button type="button" class="addPermission btn btn-link" data-id="${response[i]['id']}" data-name="${trxEscape(response[i].name)}" data-toggle="modal" data-target="#addPermission">Add</button>
                                    <button type="button" class="deletePermission btn btn-link is-danger" data-id="${response[i]['id']}" data-name="${trxEscape(response[i].name)}" data-toggle="modal" data-target="#deletePermission">Remove</button>
                                </td>
                            </tr>
                        `;
                    }
                    $('#role_permission_table > tbody:first').html(data);    
                    $('#role_permission_table').DataTable({
                            scrollY  : '55vh',
                            scrollCollapse : true,
                            paging   : false,
                            columnDefs: [{ targets: -1, orderable: false }]
                        }).columns.adjust()
                }
            // Role User
              // Mapping Active & Inactive Permission
                // Mapping Inactive Permission
                    function mappingInactive(response){
                        var data =''
                        $('#rolePermissionInactiveTable').DataTable().clear();
                        $('#rolePermissionInactiveTable').DataTable().destroy();
                        for(i = 0; i < response.length; i ++){
                            data +=`
                                <tr>
                                    <td class="ui-check"><input type="checkbox" name="check" class="is_checked" value="${response[i]['id']}" data-name="${trxEscape(response[i]['name'])}"></td>
                                    <td>${trxEscape(response[i].name)}</td>
                                </tr>
                            `;
                        }
                        $('#rolePermissionInactiveTable > tbody:first').html(data);    
                        $('#rolePermissionInactiveTable').DataTable({
                            scrollY     : 300,
                            scrollCollapse : true,
                            paging      : false,
                            order       : [[1, 'asc']],
                            autoWidth   : false,
                            columnDefs  : [{ targets: 0, orderable: false, width: '36px' }]
                        }).columns.adjust()
                    }
                // Mapping Inactive Permission
                
                // Mapping Active
                    function mappingActive(response){
                        var data =''
                        $('#rolePermissionActiveTable').DataTable().clear();
                        $('#rolePermissionActiveTable').DataTable().destroy();
                        for(i = 0; i < response.length; i ++){
                            data +=`
                                <tr>
                                    <td class="ui-check"><input type="checkbox" name="check" class="is_checked" value="${response[i]['id']}" data-name="${trxEscape(response[i]['id'])}"></td>
                                    <td>${trxEscape(response[i].name)}</td>
                                </tr>
                            `;
                        }
                        $('#rolePermissionActiveTable > tbody:first').html(data);    
                        $('#rolePermissionActiveTable').DataTable({
                            scrollY     : 300,
                            scrollCollapse : true,
                            paging      : false,
                            order       : [[1, 'asc']],
                            autoWidth   : false,
                            columnDefs  : [{ targets: 0, orderable: false, width: '36px' }]
                        }).columns.adjust()
                    }
                // Mapping Active
        // Mapping Active & Inactive Permission
        // Mapping Table
    // Function
</script>