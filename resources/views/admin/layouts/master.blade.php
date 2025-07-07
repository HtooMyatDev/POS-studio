    <!DOCTYPE html>
    <html lang="en">

    <head>

        @include('sweetalert::alert')
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SB Admin 2 - Dashboard</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>


        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
            integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <!-- Custom fonts for this template-->
        <link
            href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
            rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    </head>

    <body id="page-top">
        <!-- Page Wrapper -->
        <div id="wrapper">

            <!-- Sidebar -->
            <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

                <!-- Sidebar - Brand -->
                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                    <div class="sidebar-brand-icon rotate-n-15">
                        <i class="fas fa-laugh-wink"></i>
                    </div>
                    <div class="sidebar-brand-text mx-3">Code Lab Studio</div>
                </a>

                <!-- Divider -->
                <hr class="sidebar-divider my-0">

                <!-- Nav Item - Dashboard -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('adminHome') }}"><i
                            class="fas fa-fw fa-table"></i><span>Dashboard
                        </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('list') }}"><i
                            class="fa-solid fa-circle-plus"></i></i><span>Category
                        </span></a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href=" {{ route('createProductPage') }}"><i
                            class="fa-solid fa-plus"></i></i><span>Add
                            Product </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href=" {{ route('productList') }}"><i
                            class="fa-solid fa-layer-group"></i><span>Product List
                        </span></a>
                </li>
                @if (Auth::user()->role == 'superadmin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('paymentPage') }}"><i
                                class="fa-solid fa-credit-card"></i></i><span>Payment Method
                            </span></a>
                    </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('saleInfo') }}"><i class="fa-solid fa-list"></i><span>Sale
                            Information
                        </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orderList') }}"><i
                            class="fa-solid fa-cart-shopping"></i><span>Order
                            Board
                        </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-gear"></i></i><span>Setting </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('passwordChangePage') }}"><i
                            class="fa-solid fa-lock"></i></i></i><span>Change Password
                        </span></a>
                </li>

                <li class="p-3">
                    <form action="{{ route('logout') }}" method="post" class="">
                        @csrf
                        <button type="submit" class=" p-2 btn bg-dark text-white w-50">Logout</button>
                    </form>
                </li>
            </ul>


            <!-- End of Sidebar -->

            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content">

                    <!-- Topbar -->


                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">




                        <!-- Topbar Navbar -->
                        <ul class="navbar-nav ml-auto">


                            <!-- Nav Item - User Information -->
                            <li class="mt-4 mx-2">
                                <button type="button" class="btn-sm btn btn-primary rounded position-relative"
                                    data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                    <i class="fa-solid fa-bell"></i>
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle">
                                    </span>
                                </button>
                                <!-- Modal -->
                                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static"
                                    data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title fs-5 font-weight-bold text-primary"
                                                    id="staticBackdropLabel">User Complaints
                                                </h2>
                                                <button type="button" class="btn" data-bs-dismiss="modal"
                                                    aria-label="Close">X</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="list-group">
                                                    @foreach ($contacts as $contact)
                                                        <a href="#"
                                                            class="list-group-item list-group-item-action active mb-2"
                                                            aria-current="true">
                                                            <div class="d-flex w-100 justify-content-between">
                                                                <h5 class="mb-1">{{ $contact->name }}</h5>
                                                                <small>{{ $contact->created_at->format('F j, Y h:m') }}</small>
                                                            </div>
                                                            <p class="mb-1">{{ $contact->title }}
                                                            </p>
                                                            <small>{{ Str::words($contact->message, 10, '...') }}</small>
                                                        </a>
                                                    @endforeach

                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                {{-- <button type="button" class="btn btn-primary">Understood</button> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </li>
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span
                                        class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user() == null ? Auth::user()->nickname : Auth::user()->name }}</span>
                                    <img class="img-profile rounded-circle"
                                        src="{{ asset(Auth::user()->profile == null ? 'admin/img/undraw_profile.svg' : 'profile/' . Auth::user()->profile) }}">
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="{{ route('accountProfile') }}">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Profile
                                    </a>
                                    @if (Auth::user()->role == 'superadmin')
                                        <a class="dropdown-item" href="{{ route('addAdminPage') }}">
                                            <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Add New Admin Account
                                        </a>
                                        <a class="dropdown-item" href="{{ route('adminList') }}">
                                            <i class="fas fa-person fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Admin List
                                        </a>

                                        <a class="dropdown-item" href="{{ route('userList') }}">
                                            <i class="fas fa-person fa-sm fa-fw mr-2 text-gray-400"></i>
                                            User List
                                        </a>
                                    @endif
                                    <a class="dropdown-item" href="{{ route('passwordChangePage') }}">
                                        <i class="fa-solid fa-lock fa-sm fa-fw mr-2 text-gray-400"></i></i></i>
                                        Change Password
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('logout') }}" method="post">
                                        @csrf
                                        <button type="submit" class="dropdown-item" href="#"
                                            data-toggle="modal" data-target="#logoutModal">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Logout
                                        </button>
                                    </form>
                                </div>

                            </li>

                        </ul>

                    </nav>
                    <!-- End of Topbar -->
                    @yield('content')

                    <!-- Scroll to Top Button-->
                    <a class="scroll-to-top rounded" href="#page-top">
                        <i class="fas fa-angle-up"></i>
                    </a>

                    <!-- Logout Modal-->
                    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">Select "Logout" below if you are ready to end your current
                                    session.
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" type="button"
                                        data-dismiss="modal">Cancel</button>
                                    <a class="btn btn-primary" href="login.html">Logout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bootstrap core JavaScript-->
                    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
                        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
                    </script>

                    <script src=" {{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

                    <!-- Core plugin JavaScript-->
                    <script src=" {{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

                    <!-- Custom scripts for all pages-->
                    <script src=" {{ asset('admin/js/sb-admin-2.min.js') }}"></script>

                    <!-- Page level plugins -->
                    <script src=" {{ asset('admin/vendor/chart.js/Chart.min.js') }}"></script>

                    <!-- Page level custom scripts -->
                    <script src=" {{ asset('admin/js/demo/chart-area-demo.js') }}"></script>
                    <script src=" {{ asset('admin/js/demo/chart-pie-demo.jsE') }}"></script>
                    <script>
                        function loadFile(event) {
                            var reader = new FileReader();

                            reader.onload = function() {
                                var output = document.getElementById('output');
                                output.src = reader.result;
                            }
                            reader.readAsDataURL(event.target.files[0]);
                        }
                    </script>
                    @yield('scriptSourceCode')
    </body>


    </html>
