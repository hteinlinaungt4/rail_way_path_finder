@extends('layouts.app')
@section('title', 'Route Create Form')
@section('route', 'active')
@push('css')
    <style>
        .daterangepicker .drp-calendar.left .calendar-table {
            padding-right: 8px;
            display: none !important;
        }

        .daterangepicker select.hourselect,
        .daterangepicker select.minuteselect,
        .daterangepicker select.secondselect,
        .daterangepicker select.ampmselect {
            width: 50px;
            margin: 0 auto;
            background: #eee;
            border: 1px solid #eee;
            padding: 10px;
            outline: 0;
            font-size: 12px;
        }
    </style>
@endpush

@section('content')
    <x-card>
        <form method="post" action="{{ route('route.store') }}" class="tw-mt-6 tw-space-y-6 repeater" id="StationCreate">
            @csrf

            <div>
                <x-input-label for="title" value="Title" />
                <x-text-input id="title" value="{{old('title')}}" name="title" type="text" class="tw-mt-1 tw-block tw-w-full" />
            </div>
            <div>
                <x-input-label for="description" value="Description" />
                <textarea name="description" id="description" rows="2"
                    class="tw-mt-1 tw-block tw-w-full tw-border-gray-300  focus:tw-border-indigo-500 dark:focus:tw-border-indigo-600 focus:tw-ring-indigo-500  tw-rounded-md tw-shadow-sm">{{old('description')}}</textarea>
            </div>
            <div>
                <x-input-label for="direction" value="Direction" />
                <select name="direction" id="direction" class=" form-control">
                    <option value="clockwise">Clockwise</option>
                    <option value="anticlockwise">Anticlockwise</option>
                </select>
            </div>
            <div>
                <x-input-label for="schedules" value="Schedules" />

                <div data-repeater-list="schedules">

                    @forelse ($schedules as $item)
                        <div data-repeater-item>
                            <div class="row tw-rounded-lg tw-py-10 tw-border tw-my-5 tw-relative">
                                <div class="col-6">
                                    <div class="form-group">
                                        <x-input-label for="stations" value="Stations" />
                                        <select id="stations"
                                            class="js-example-basic-single custom-select shadow-sm select2-custom"
                                            name="station_id">
                                            <option value="{{ $item['station_id'] }}" selected>{{ $item['station_title'] }}
                                            </option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <x-input-label for="description" value="Time" />
                                        <input type="text" name="time" value="{{ $item['time'] }}"
                                            class="time tw-mt-1 tw-block tw-w-full tw-border-gray-300  focus:tw-border-indigo-500 dark:focus:tw-border-indigo-600 focus:tw-ring-indigo-500  tw-rounded-md tw-shadow-sm" />
                                    </div>
                                </div>
                                <input data-repeater-delete type="button"
                                    class="tw-absolute tw-top-1 tw-right-3  btn btn-danger btn-sm tw-p-1 tw-border tw-rounded-md "
                                    value="Delete" />
                            </div>
                        </div>
                    @empty
                        <div data-repeater-item>
                            <div class="row tw-rounded-lg tw-py-10 tw-border tw-my-5 tw-relative">
                                <div class="col-6">
                                    <div class="form-group">
                                        <x-input-label for="stations" value="Stations" />
                                        <select id="stations"
                                            class="js-example-basic-single custom-select shadow-sm select2-custom"
                                            name="station_id">
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <x-input-label for="description" value="Time" />
                                        <input type="text" name="time" value=""
                                            class="time tw-mt-1 tw-block tw-w-full tw-border-gray-300  focus:tw-border-indigo-500 dark:focus:tw-border-indigo-600 focus:tw-ring-indigo-500  tw-rounded-md tw-shadow-sm" />
                                    </div>
                                </div>
                                <input data-repeater-delete type="button"
                                    class="tw-absolute tw-top-1 tw-right-3  btn btn-danger btn-sm tw-p-1 tw-border tw-rounded-md "
                                    value="Delete" />
                            </div>
                        </div>
                    @endforelse


                </div>
                <input data-repeater-create type="button" value="Add" class="btn btn-success btn-sm tw-rounded-md" />
            </div>



            <div class="tw-flex tw-items-center tw-gap-4">
                <x-primary-button>{{ __('Save') }}</x-primary-button>
                <x-cancel-button href="{{ route('route.index') }}">{{ __('Cancel') }}</x-cancel-button>
            </div>
        </form>
    </x-card>

@endsection
@push('script')
    {!! JsValidator::formRequest('App\Http\Requests\RouteStoreRequest', '#StationCreate') !!}
    <script>
        $(document).ready(function() {
            $('.repeater').repeater({

                show: function() {
                    $(this).slideDown();
                    stations();
                    time();
                },

                hide: function(deleteElement) {
                    if (confirm('Are you sure you want to delete this element?')) {
                        $(this).slideUp(deleteElement);
                    }
                },
                ready: function() {
                    stations();
                    time();
                },
                isFirstItemUndeletable: false
            })

            function stations() {
                $('.js-example-basic-single').select2({
                    placeholder: '---Please Choose---',
                    allowClear: true,
                    ajax: {
                        url: '{{ route('select2ajax.station') }}',
                        dataType: 'json',
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page || 1
                            }
                        },
                        processResults: function(response) {

                            return {
                                results: $.map(response.data, function(item) {
                                    return {
                                        id: item.id,
                                        text: item.title
                                    }
                                }),
                                pagination: {
                                    more: response.next_page_url != null ? true : false
                                }
                            };
                        },
                        cache: true
                    },
                });
            }

            function time() {
                $('.time').daterangepicker({
                    "singleDatePicker": true,
                    "timePicker": true,
                    "timePicker24Hour": true,
                    "autoUpdateInput": true,
                    "opens": "right",
                    "autoApply": true,
                    "locale": {
                        "format": "HH:mm",
                    }
                }, function(start, end, label) {
                    console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end
                        .format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
                });
            }
        })
    </script>
@endpush
