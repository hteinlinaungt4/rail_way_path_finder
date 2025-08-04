@extends('layouts.app')
@section('title', 'Users')
@section('user', 'active')
@section('button')
    <a href="{{ route('user.create') }}"
        class="tw-px-3 tw-no-underline tw-font-semibold tw-text-md  tw-py-2 tw-inline-flex tw-items-center tw-bg-theme text-white tw-border tw-rounded-md">
        <i class="fa fa-plus-circle tw-mx-1 tw-text-sm"></i> Create
    </a>
@endsection
@section('content')
    <x-card>
        <table class="table table-bordered table-hover table-striped" id="datatable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Email Verfied At</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th class="noSort noSearch">Actions</th>
                </tr>
            </thead>
        </table>
    </x-card>

@endsection
@push('script')
    <script>
        $(document).ready(function() {
            var datatable = new DataTable('#datatable', {
                ajax: {
                    url: '{{ route('usersDatatable') }}'
                },
                processing: true,
                serverSide: true,
                responsive: true,
                order: [
                    [3, 'desc']
                ],
                columnDefs: [{
                        targets: 'noSearch',
                        searchable: false
                    },
                    {
                        targets: 'noSort',
                        sortable: false
                    }
                ],
                mark: true,
                columns: [{
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'email_verified_at'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'updated_at'
                    },
                    {
                        data: 'actions'
                    },

                ],
            });

            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                var url = $(this).data('url');
                deleteDialog.fire(
                    {
                    title: "Are you sure.You want to Delete?",
                    confirmButtonText: "Yes, Delete it!",
                    showCancelButton: true,
                }
                ).then((result) => {
                    $.ajax({
                        url: url,
                        method: 'DELETE',
                        success: function(res) {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    position: "center",
                                    icon: "success",
                                    title: res.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                datatable.ajax.reload();
                            }
                        }
                    })
                });

            })
        });
    </script>
@endpush
