@extends('layouts.app')
@section('title')
    Plaza Management
@endsection
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <form method="POST" id="form" onsubmit="event.preventDefault(); Insert();">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-11">
                    <table class="table table-custom">
                        <tr>
                            <th>City</th>
                            <th>Plaza Name</th>
                            <th>Address (Optional)</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td>
                                <select class="form-control" name="city_id">
                                    <option value="">-- Select City --</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="plaza_name"
                                    placeholder="e.g. Khyber Plaza, Hafeez Center">
                            </td>
                            <td>
                                <input type="text" class="form-control" name="address"
                                    placeholder="e.g. University Road">
                            </td>
                            <td>
                                <div class="form-group">
                                    <input type="button" onclick="Insert()" class="btn btn-info btn-block" name="submit"
                                        value="Add Plaza">
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </form>
    </div>

    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Plaza List</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="users-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>City</th>
                                        <th>Plaza Name</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal inmodal fade" id="ModelShow" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                            class="sr-only">Close</span></button>
                    <h4 class="modal-title">Update Plaza</h4>
                </div>
                <div class="modal-body">
                    <form method="POST" id="updateForm" onsubmit="event.preventDefault(); Update();">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="edit_city_id">City</label>
                            <select id="edit_city_id" class="form-control" name="city_id">
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_plaza_name">Plaza Name</label>
                            <input type="text" id="edit_plaza_name" class="form-control" name="plaza_name">
                        </div>
                        <div class="form-group">
                            <label for="edit_address">Address</label>
                            <input type="text" id="edit_address" class="form-control" name="address">
                        </div>
                        <div class="form-group">
                            <input type="button" onclick="Update()" class="btn btn-info btn-block" value="Update">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function() {
            $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{!! route('plaza.get_data') !!}',
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'city_name', name: 'city.city_name' },
                    { data: 'plaza_name', name: 'plaza_name' },
                    { data: 'address', name: 'address' },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data) {
                            return data == 1
                                ? '<span class="btn badge badge-info">Active</span>'
                                : '<span class="btn badge badge-danger">Disabled</span>';
                        }
                    },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

        function handleAjaxError(xhr) {
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                Object.values(xhr.responseJSON.errors).forEach(function(error) {
                    toastr.error(error[0]);
                });
            } else if (xhr.status === 403 && xhr.responseJSON) {
                Swal.fire({ title: 'Warning!', text: xhr.responseJSON.msg, icon: 'warning', confirmButtonText: 'OK' });
            } else {
                Swal.fire({ title: 'Error!', text: 'An error occurred during the request.', icon: 'error', confirmButtonText: 'OK' });
            }
        }

        function Insert() {
            $.ajax({
                url: '{{ route('plaza.store') }}',
                type: 'POST',
                data: $('#form').serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        Swal.fire({ title: 'Success!', text: response.msg, icon: 'success', confirmButtonText: 'OK' });
                        $('#form')[0].reset();
                        $('#users-table').DataTable().ajax.reload();
                    }
                },
                error: handleAjaxError
            });
        }

        var currentId;

        function ModelShow(id, cityId, name, address) {
            currentId = id;
            $('#edit_city_id').val(cityId);
            $('#edit_plaza_name').val(name);
            $('#edit_address').val(address);
        }

        function Update() {
            $.ajax({
                url: '{{ url('plaza/update') }}/' + currentId,
                type: 'POST',
                data: $('#updateForm').serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        $('#ModelShow').modal('hide');
                        Swal.fire({ title: 'Success!', text: response.msg, icon: 'success', confirmButtonText: 'OK' });
                        $('#users-table').DataTable().ajax.reload();
                    }
                },
                error: handleAjaxError
            });
        }

        function Delete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this record!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ url('plaza/delete') }}/' + id,
                        success: function(response) {
                            Swal.fire('Success', response.msg, 'success');
                            $('#users-table').DataTable().ajax.reload();
                        },
                        error: handleAjaxError
                    });
                }
            });
        }

        function Status(id) {
            $.ajax({
                url: '{{ route('plaza.status') }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', id: id },
                success: function() {
                    $('#users-table').DataTable().ajax.reload();
                    toastr.success('Plaza Status Update');
                },
                error: function() {
                    toastr.error('Some Thing Went Wrong', 'ERROR !');
                }
            });
        }
    </script>
@endsection
