@extends('layouts.app')
@section('title')
    Product Variant
@endsection
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <form method="POST" id="form" onsubmit="event.preventDefault(); Insert();">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-11">
                    <table class="table table-custom">
                        <tr>
                            <th>Product</th>
                            <th>RAM</th>
                            <th>Storage</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td>
                                <select class="form-control" name="product_id">
                                    <option value="">-- Select Product --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->company?->company_name }} - {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="ram" placeholder="e.g. 8 GB">
                            </td>
                            <td>
                                <input type="text" class="form-control" name="storage" placeholder="e.g. 256 GB">
                            </td>
                            <td>
                                <div class="form-group">
                                    <input type="button" onclick="Insert()" class="btn btn-info btn-block" name="submit"
                                        value="Add Variant">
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
                        <h5>Product Variant List</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="users-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>RAM</th>
                                        <th>Storage</th>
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
                    <h4 class="modal-title">Update Product Variant</h4>
                </div>
                <div class="modal-body">
                    <form method="POST" id="updateForm" onsubmit="event.preventDefault(); Update();">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="edit_product_id">Product</label>
                            <select id="edit_product_id" class="form-control" name="product_id">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->company?->company_name }} - {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_ram">RAM</label>
                            <input type="text" id="edit_ram" class="form-control" name="ram">
                        </div>
                        <div class="form-group">
                            <label for="edit_storage">Storage</label>
                            <input type="text" id="edit_storage" class="form-control" name="storage">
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
                ajax: '{!! route('product_variant.get_data') !!}',
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'product_label', name: 'product.product_name' },
                    { data: 'ram', name: 'ram' },
                    { data: 'storage', name: 'storage' },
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
                url: '{{ route('product_variant.store') }}',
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

        function ModelShow(id, productId, ram, storage) {
            currentId = id;
            $('#edit_product_id').val(productId);
            $('#edit_ram').val(ram);
            $('#edit_storage').val(storage);
        }

        function Update() {
            $.ajax({
                url: '{{ url('product-variant/update') }}/' + currentId,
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
                        url: '{{ url('product-variant/delete') }}/' + id,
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
                url: '{{ route('product_variant.status') }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', id: id },
                success: function() {
                    $('#users-table').DataTable().ajax.reload();
                    toastr.success('Variant Status Update');
                },
                error: function() {
                    toastr.error('Some Thing Went Wrong', 'ERROR !');
                }
            });
        }
    </script>
@endsection
