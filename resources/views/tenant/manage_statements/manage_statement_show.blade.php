@extends('layouts.dashboard_layout')
@section('custom_style')
    {{-- <link href="{{ asset('/plugins/tables/css/datatable/dataTables.bootstrap4.min.css') }}" rel="stylesheet"> --}}
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}"> --}}
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        tr td:last-child {
            white-space: nowrap;
        }

        .color {
            background: linear-gradient(to right, #21ba2b, #1244b0);
            color: white;
            font-weight: bold;
        }
    </style>
@endsection

@section('page_errors')
    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection


@section('content')
    <section class="content">

        <div class="container-fluid px-lg-4">
            <div class="row">
                <div class="col-md-12 mt-lg-4 mt-4">
                    <!-- Page Heading -->
                    <div class="card">
                        <div class="card-body">
                            <!-- title -->
                            <div class="col-md-12 mt-lg-4 mt-4">
                                <!-- Page Heading -->
                                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                    <h1 class="h2 mb-0 text-gray-800 text-info font-weight-bold">Monthly Statement List
                                    </h1>
                                    <a href="{{ route('manage_statement_search') }}" class="btn btn-primary shadow-sm"><i
                                            class="fa fa-search mr-2"></i>
                                        Search by Month
                                    </a>
                                </div>
                            </div>


                            <form action="{{ route('manage_monthly_statement_date_search') }}" method="POST">
                                @csrf
                                <div class="container">
                                    <div class="row">
                                        <div class="container-fluid">
                                            <div class="form-group row">
                                                <label for="month_year" class="col-form-label col-sm-2" value="">From</label>
                                                <div class="col-sm">
                                                    <input type="date" class="form-control input-sm" id="fromDate" name="fromDate" required>
                                                </div>
                                                <label for="month_year" class="col-form-label col-sm">To</label>
                                                <div class="col-sm">
                                                    <input type="date" class="form-control input-sm-2" id="toDate" name="toDate" required>
                                                </div>
                                                

                                                <div class="col-sm-2">
                                                    <button type="submit" class="btn btn-primary">Search</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                            </form>

                            <!-- title -->
                        </div>
                    </div>
                </div>

                <!-- column -->

                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">

                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr class="color">
                                        <th>SL#</th>
                                        <th>Name</th>
                                        <th>ID</th>
                                        <th>Phone</th>
                                        <th>Amount</th>
                                        <th>Charge</th>
                                        <th>Total</th>
                                        <th>Payee - (Mentor/Student)</th>
                                        {{-- <th>Mentor/Student</th> --}}
                                        <th>Status</th>
                                        <th>Month</th>
                                        <th>Note</th>
                                        <th class="text-center">Action</th>
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($statements as $statement)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $statement->student->name }}</td>
                                            <td>{{ $statement->student->sid }}</td>
                                            <td>{{ $statement->student->phone }}</td>
                                            <td>{{ $statement->approved_amount }}</td>
                                            <td>{{ $statement->approval_cost }}</td>
                                            <td>{{ $statement->approved_amount + $statement->approval_cost }}</td>
                                            {{-- <td>{{ $statement->account->account_title }}</td> --}}
                                            @php
                                                $payee = explode('\\', $statement->account->accountable_type);
                                            @endphp

                                            <td>{{ $statement->account->account_title }} - {{ $payee[2] }}</td>

                                            <td>{{ $statement->status }}</td>
                                            <td>{{ $statement->month_year }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($statement->note, 40, $end = '...') }}
                                            </td>

                                            <td>
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('manage_statement_details', $statement->id) }}"
                                                    data-toggle="tooltip" data-placement="top" title="View Details"><i
                                                        class="fa fa-eye"></i></a>

                                                <a class="btn btn-sm btn-warning"
                                                    href="{{ route('manage_statement_edit', $statement->id) }}"
                                                    data-toggle="tooltip" data-placement="top" title="Edit"><i
                                                        class="fa fa-edit"></i></a>

                                                <button class="btn btn-sm btn-danger" data-toggle="modal"
                                                    data-target="#delete_statement_modal"
                                                    data-statement_id="{{ $statement->id }}"
                                                    data-student_name="{{ $statement->student->name }}"
                                                    data-month="{{ $statement->month_year }}"
                                                    title="Delete Statement">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>

                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>

                                {{-- <tfoot>
                                    <tr style="color: blueviolet">
                                        <td colspan="3"></td>
                                        <td>Total Amount (Monthly):</td>
                                        <td>
                                            {{ $totalAmount = DB::table('monthly_statements')->get()->sum('approved_amount') }}/-
                                        </td>
                                        <td>
                                            {{ $totalAmount = DB::table('monthly_statements')->get()->sum('approved_cost') }}/-
                                        </td>
                                        <td>
                                            {{ $totalAmount =DB::table('monthly_statements')->get()->sum('approved_amount') +DB::table('monthly_statements')->get()->sum('approved_cost') }}/-
                                        </td>
                                        <td colspan="5"></td>
                                    </tr>
                                </tfoot> --}}
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- ------------------------Delete Statement Modal---------------------------- --}}
    <div class="modal fade" id="delete_statement_modal" tabindex="-1" aria-labelledby="delete_statement_modal"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="delete_statement_modal">⚠️ DELETE STATEMENT</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('manage_statement_delete') }}" method="POST">
                        @csrf
                        <div class="text-center my-3">
                            <i class="fas fa-trash fa-4x text-danger" aria-hidden="true"></i>
                        </div>
                        <div class="text-center display-5 font-weight-bold">
                            Are You Sure?
                        </div>
                        <div class="text-center mt-3">
                            <p><strong>Student:</strong> <span id="delete_student_name"></span></p>
                            <p><strong>Month:</strong> <span id="delete_month"></span></p>
                            <p class="text-danger">This action cannot be undone!</p>
                        </div>

                        <input type="hidden" id="statement_id_delete" name="statement_id" value="">
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger"><i class="fa fa-trash mr-2"></i>Delete</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('extra_js')
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    
    {{-- ------------Delete Statement Script-------------- --}}
    <script>
        $('#delete_statement_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var statement_id = button.data('statement_id')
            var student_name = button.data('student_name')
            var month = button.data('month')
            
            var modal = $(this)
            modal.find('.modal-body #statement_id_delete').val(statement_id)
            modal.find('.modal-body #delete_student_name').text(student_name)
            modal.find('.modal-body #delete_month').text(month)
        })
    </script>

    <!-- jQuery -->
    {{-- <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script> --}}
    <!-- Bootstrap 4 -->
    {{-- <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script> --}}
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

    <!-- Page specific script -->
    <script>
        $(function() {
            $("#example1").DataTable({
                "pageLength": 15,
                "responsive": false,
                "scrollX": true,
                "lengthChange": false,
                "autoWidth": true,
                "buttons": [{
                        extend: 'copy',
                        footer: true
                    },
                    {
                        extend: 'excel',
                        footer: true
                    },
                    {
                        extend: 'csv',
                        footer: true
                    },
                    {
                        extend: 'print',
                        footer: true
                    },
                    {
                        extend: 'pdf',
                        footer: true
                    }
                ]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        });
    </script>
@endsection
