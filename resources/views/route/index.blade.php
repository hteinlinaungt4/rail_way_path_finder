@extends('layouts.app')
@section('title', 'Route')
@section('route', 'active')
@section('button')
    <a href="{{ route('route.create') }}"
        class="tw-px-3 tw-no-underline tw-font-semibold tw-text-md  tw-py-2 tw-inline-flex tw-items-center tw-bg-theme text-white tw-border tw-rounded-md">
        <i class="fa fa-plus-circle tw-mx-1 tw-text-sm"></i> Create
    </a>
@endsection
@section('content')
    <x-card>
        <table class="table table-bordered table-hover table-striped" id="datatable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Direction</th>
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
                    url: '{{ route('routeDatatable') }}'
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
                columns: [
                    {
                        data: 'title'
                    },
                    {
                        data: 'description'
                    },
                    {
                        data: 'direction'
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
