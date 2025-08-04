<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Scripts -->
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">


    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- dataTables --}}
    <link rel="stylesheet" href="{{ asset('Plugins/datatables/datatables.min.css') }}">

    {{-- mark --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/plug-ins/1.10.13/features/mark.js/datatables.mark.min.css">

    {{-- select2 --}}
    <link rel="stylesheet" href="{{asset('Plugins/select2/css/select2.min.css')}}">

    {{-- viewer js --}}
    <link  href="{{asset('Plugins/viewerjs/viewer.min.css')}}" rel="stylesheet">
    {{-- leaflet --}}
    <link rel="stylesheet" href="{{ asset('Plugins/LeafletLocationPicker/leaflet-locationpicker.css') }}">
    <link rel="stylesheet" href="{{ asset('Plugins/Leaflet/leaflet.css') }}">

    {{-- daterangepicker --}}
    <link rel="stylesheet" href="{{ asset('Plugins/daterangepicker/daterangepicker.css') }}">

    <style>
        .select2-container .select2-selection--single {
          height: auto; /* Let the height adapt to the padding */
          padding: 0.5rem 1rem; /* Add desired padding */
          border: 1px solid #dee2e6; /* Match form-control border */
          border-radius: 0.375rem; /* Optional: Match Bootstrap rounded corners */
      }
  </style>

    @stack('css')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('layouts.slidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('layouts.navbar')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">@yield('title')</h1>
                        @yield('button')
                    </div>
                    <x-flashMessage></x-flashMessage>

                    @yield('content')


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"  aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('Plugins/Leaflet/leaflet.js') }}"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Core plugin JavaScript-->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>

    {{-- dataTables --}}
    <script src="{{ asset('Plugins/datatables/datatables.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/g/mark.js(jquery.mark.min.js)"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.10.13/features/mark.js/datatables.mark.js"></script>

    {{-- select2 --}}
    <script src="{{asset('Plugins/select2/js/select2.min.js')}}"></script>

    {{-- veiwerjs --}}
    <script src="{{asset('Plugins/viewerjs/viewer.min.js')}}"></script>


    {{-- leaflet location picker --}}
    <script src="{{ asset('Plugins/LeafletLocationPicker/leaflet-locationpicker.js') }}"></script>

    {{-- jquery repeater --}}
    <script src="{{asset('Plugins/jqueryRepeater/jquery.repeater.js')}}"></script>


    {{-- daterangepicker --}}
    <script src="{{asset('Plugins/daterangepicker/moment.min.js')}}"></script>
    <script src="{{asset('Plugins/daterangepicker/daterangepicker.js')}}"></script>

    <script>
        $(document).ready(function() {
            @if (session('error'))
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif
            @if (session('success'))
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
                },
                error: function(res, status, error) {
                    console.log(res);

                    Swal.fire({
                        position: "center",
                        icon: "error",
                        title: res.responseJSON.data + ' ( '+ res.responseJSON.message +' ) ',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            })
        })
    </script>
</body>
@stack('script')

</html>
