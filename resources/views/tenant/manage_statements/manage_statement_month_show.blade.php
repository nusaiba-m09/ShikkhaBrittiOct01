@extends('layouts.dashboard_layout')
@section('custom_style')
    {{-- <link href="{{ asset('/plugins/tables/css/datatable/dataTables.bootstrap4.min.css') }}" rel="stylesheet"> --}}
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        tr td:last-child {
            /* width: 9%; */
            white-space: nowrap;
        },
        .no-wrap {
            /* width: 9%; */
            white-space: nowrap;
        }
        .color {
            background: linear-gradient(to right,#21ba2b, #1244b0);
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
                                    <h1 class="h2 mb-0 text-gray-800 text-info font-weight-bold">
                                        {{ (new DateTime($month_year))->format('F-Y') }} : Statement List
                                    </h1>

                                    <div>
                                        <a href="{{ route('manage_statement_search') }}"
                                            class="btn-sm btn-primary shadow-sm"><i class="fa fa-search mr-2"></i>
                                            Search again
                                        </a>
                                        <button type="button" class="btn-sm btn-danger shadow-sm ml-2" data-toggle="modal" data-target="#bulkDeleteModal">
                                            <i class="fa fa-trash mr-2"></i>
                                            Bulk Delete Month
                                        </button>
                                    </div>
                                </div>
                            </div>
                            {{-- Debug Information --}}
                            @if(config('app.debug'))
                                <div class="alert alert-info">
                                    <strong>Debug Info:</strong> 
                                    Found {{ $statements->count() }} statements for month: {{ $month_year }}
                                    @if($statements->count() > 0)
                                        <br>First statement ID: {{ $statements->first()->id }}
                                        <br>Scholarship ID: {{ $statements->first()->scholarship_id }}
                                    @endif
                                </div>
                            @endif
                            
                            {{-- Summary Section --}}
                            @if(($office_rent ?? 0) > 0 || ($coordinator_salary ?? 0) > 0)
                                <div class="alert alert-success">
                                    <h5><i class="fas fa-calculator"></i> Cost Summary</h5>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Total Scholarship Amount:</strong><br>
                                            <span class="text-primary">{{ number_format($total_scholarship_amount ?? 0, 2) }} BDT</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Total Charges (2%):</strong><br>
                                            <span class="text-warning">{{ number_format($total_charges ?? 0, 2) }} BDT</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Subtotal:</strong><br>
                                            <span class="text-info">{{ number_format($total_grand_total ?? 0, 2) }} BDT</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Additional Costs:</strong><br>
                                            <span class="text-danger">{{ number_format($additional_costs ?? 0, 2) }} BDT</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <h4><strong>FINAL TOTAL: {{ number_format($final_total ?? 0, 2) }} BDT</strong></h4>
                                        @if(($office_rent ?? 0) > 0)
                                            <small class="text-muted">Includes Office Rent: {{ number_format($office_rent, 2) }} BDT</small><br>
                                        @endif
                                        @if(($coordinator_salary ?? 0) > 0)
                                            <small class="text-muted">Includes Coordinator Salary: {{ number_format($coordinator_salary, 2) }} BDT</small>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @if ($statements->count() != null && $statements->count() > 0)
                                <a type="button" class="btn-sm btn-success float-right" data-toggle="modal"
                                    data-target="#status_change_modal"
                                    data-scholarship_id_u="{{ $statements->first()->scholarship_id }}"
                                    data-month_year_u="{{ $statements->first()->month_year }}"><i
                                        class="fa fa-check mr-2"></i>Mark all as PAID</a>
                            @endif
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
                                        <th>Scholarship Amount</th>
                                        <th>Charges</th>
                                        <th>Grand Total</th>
                                        <th>Account Type</th>
                                        <th>Payee - (Mentor/Student)</th>
                                        <th>Status</th>
                                        <th>Month</th>
                                        <th>Note</th>
                                        <th class="text-center">Action</th>
                                        <th class="text-center">SMS</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr style="color: blueviolet" id="total">
                                        <td colspan="4"></td>
                                        <td><strong>Total Scholarship Amount:</strong></td>
                                        <td><strong>Total Charges:</strong></td>
                                        <td><strong>Total Grand Total:</strong></td>
                                        <td colspan="7"></td>
                                    </tr>
                                    <tr style="color: blueviolet" id="total">
                                        <td colspan="4"></td>
                                        <td>
                                            {{ number_format($total_scholarship_amount ?? $statements->sum('approved_amount'), 2) }} BDT
                                        </td>
                                        <td>
                                            {{ number_format($total_charges ?? $statements->sum('charges'), 2) }} BDT
                                        </td>
                                        <td>
                                            {{ number_format($total_grand_total ?? $statements->sum('grand_total'), 2) }} BDT
                                        </td>
                                        <td colspan="7"></td>
                                    </tr>
                                    
                                    @if(($office_rent ?? 0) > 0 || ($coordinator_salary ?? 0) > 0)
                                        <tr style="color: #dc3545" id="additional-costs">
                                            <td colspan="4"></td>
                                            <td><strong>Additional Costs:</strong></td>
                                            <td colspan="2">
                                                @if(($office_rent ?? 0) > 0)
                                                    <strong>Office Rent:</strong> {{ number_format($office_rent, 2) }} BDT<br>
                                                @endif
                                                @if(($coordinator_salary ?? 0) > 0)
                                                    <strong>Coordinator Salary:</strong> {{ number_format($coordinator_salary, 2) }} BDT<br>
                                                @endif
                                                <strong>Total Additional:</strong> {{ number_format($additional_costs ?? 0, 2) }} BDT
                                            </td>
                                            <td colspan="7"></td>
                                        </tr>
                                        
                                        <tr style="color: #28a745; font-weight: bold;" id="final-total">
                                            <td colspan="4"></td>
                                            <td><strong>FINAL TOTAL:</strong></td>
                                            <td colspan="2">
                                                <strong>{{ number_format($final_total ?? 0, 2) }} BDT</strong>
                                            </td>
                                            <td colspan="7"></td>
                                        </tr>
                                    @endif
                                </tfoot>
                                <tbody>
                                    @forelse($statements as $statement)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $statement->student->name ?? 'N/A' }}</td>
                                            <td>{{ $statement->student->sid ?? 'N/A' }}</td>
                                            <td>{{ $statement->student->phone ?? 'N/A' }}</td>
                                            <td>{{ number_format($statement->approved_amount ?? 0, 2) }} BDT</td>
                                            <td>
                                                @if(($statement->charges ?? 0) > 0)
                                                    <span class="badge badge-warning">
                                                        {{ number_format($statement->charges, 2) }} BDT
                                                        <br><small>{{ \App\Services\ChargingService::getChargePercentage($statement->account->account_type ?? 'BANK') }}</small>
                                                    </span>
                                                @else
                                                    <span class="badge badge-success">
                                                        0.00 BDT<br><small>0%</small>
                                                    </span>
                                                @endif
                                            </td>
                                            <td><strong>{{ number_format($statement->grand_total ?? 0, 2) }} BDT</strong></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ \App\Services\ChargingService::getAccountTypeDisplayName($statement->account->account_type ?? 'BANK') }}
                                                </span>
                                            </td>

                                            @php
                                                $payee = $statement->account ? explode('\\', $statement->account->accountable_type) : ['', '', 'N/A'];
                                            @endphp

                                            <td>{{ $statement->account->account_title ?? 'N/A' }} - {{ $payee[2] ?? 'N/A' }}</td>

                                            <td>{{ $statement->status ?? 'N/A' }}</td>
                                            <td>{{ $statement->month_year ? (new DateTime($statement->month_year))->format('M-Y') : 'N/A' }}</td>
                                            <td>{{ $statement->note ? \Illuminate\Support\Str::limit($statement->note, 40, $end = '...') : 'N/A' }}</td>

                                            <td class="no-wrap">
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('manage_statement_details', $statement->id) }}"
                                                    data-toggle="tooltip" data-placement="top" title="View Details"><i
                                                        class="fa fa-eye"></i></a>

                                                <a class="btn btn-sm btn-warning"
                                                    href="{{ route('manage_statement_edit', $statement->id) }}"
                                                    data-toggle="tooltip" data-placement="top" title="Edit"><i
                                                        class="fa fa-edit"></i></a>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-success btn-sm align-top"
                                                    data-toggle="modal"
                                                    data-target="#exampleModalCenter{{ $statement->student->id ?? 0 }}"
                                                    data-placement="top"><i class="fa fa-sms fa-2x "></i></button>

                                                @include('tenant.manage_statements.send_sms_modal')
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-muted">
                                                <h5>No statements found for the selected criteria</h5>
                                                <p>Please check your search parameters and try again.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- ------------------------change status Modal---------------------------- --}}
    <div class="modal fade" id="status_change_modal" tabindex="-1" aria-labelledby="status_change_modal"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-secondary" id="status_change_modal">ATTENTION!!</h5>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                </div>
                <div class="modal-body">
                    <form action="{{ route('manage_statement_payment_status_change') }}" method="POST">
                        @csrf
                        <div class="text-center my-3">
                            <i class="fas fa-edit fa-4x text-warning" aria-hidden="true"></i>
                        </div>
                        <div class="text-center">
                            <h5 class=" font-weight-bold text-danger">{{ (new DateTime($month_year))->format('F-Y') }}
                            </h5>
                            <h5 class=" font-weight-bold">Make payment status "PAID" for all for ?</h5>
                        </div>

                        <input type="hidden" id="scholarship_id_u" name="scholarship_id_u" value="">
                        <input type="hidden" id="month_year_u" name="month_year_u" value="">
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">Continue</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    {{-- ------------------------Delete User Modal---------------------------- --}}
    <div class="modal fade" id="delete_warning_modal" tabindex="-1" aria-labelledby="delete_warning_modal"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="delete_warning_modal">ATTENTION!!</h5>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                </div>
                <div class="modal-body">
                    <form action="{{ route('manage_scholarships_delete') }}" method="POST">
                        @csrf
                        <div class="text-center my-3">
                            <i class="fas fa-trash fa-4x text-danger" aria-hidden="true"></i>
                        </div>
                        <div class="text-center display-5 font-weight-bold">
                            Are You Sure ?
                        </div>

                        <input type="hidden" id="scholarship_id_d" name="scholarship_id_d" value="">
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- Bulk Delete Modal --}}
    <div class="modal fade" id="bulkDeleteModal" tabindex="-1" role="dialog" aria-labelledby="bulkDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="bulkDeleteModalLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Bulk Delete Statements
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('manage_statement_bulk_delete') }}">
                    @csrf
                    <input type="hidden" name="month_year" value="{{ $month_year }}">
                    <input type="hidden" name="scholarship_id" value="{{ $scholarship_id }}">
                    <div class="modal-body text-center">
                        <i class="fas fa-exclamation-circle fa-5x text-danger mb-3"></i>
                        <h4 class="font-weight-bold text-danger">⚠️ WARNING ⚠️</h4>
                        <p class="lead">You are about to <strong>DELETE ALL</strong> statements for:</p>
                        <div class="alert alert-warning">
                            <h5><i class="fas fa-calendar"></i> {{ (new DateTime($month_year))->format('F Y') }}</h5>
                            @if($scholarship_id == 'ALL')
                                <h5><i class="fas fa-graduation-cap"></i> ALL Scholarships</h5>
                                <h5><i class="fas fa-users"></i> {{ $statements->count() }} Statements</h5>
                            @else
                                <h5><i class="fas fa-graduation-cap"></i> {{ $statements->first()->scholarship->scholarship_title ?? 'Unknown Scholarship' }}</h5>
                                <h5><i class="fas fa-users"></i> {{ $statements->count() }} Statements</h5>
                            @endif
                        </div>
                        <p class="text-danger font-weight-bold">
                            <i class="fas fa-skull-crossbones"></i> This action CANNOT be undone!<br>
                            All statement records will be permanently deleted!
                        </p>
                        <p class="text-muted small">Please type <strong>"DELETE"</strong> to confirm:</p>
                        <input type="text" class="form-control text-center font-weight-bold" id="confirmDelete" 
                            placeholder="Type DELETE to confirm" required pattern="DELETE" 
                            title="Please type DELETE in capital letters">
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger btn-lg" id="bulkDeleteBtn" disabled>
                            <i class="fas fa-trash-alt"></i> DELETE ALL
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('extra_js')
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    {{-- ------------Change STATUS Script-------------- --}}
    <script>
        $('#status_change_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var scholarship_id = button.data('scholarship_id_u')
            var month_year = button.data('month_year_u')
            console.log(scholarship_id);
            var modal = $(this)
            modal.find('.modal-body #scholarship_id_u').val(scholarship_id)
            modal.find('.modal-body #month_year_u').val(month_year)
        })
    </script>


    {{-- ------------Delete Script-------------- --}}

    <script>
        $('#delete_warning_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var scholarship_id = button.data('scholarship_id_d')
            console.log(scholarship_id);
            var modal = $(this)
            modal.find('.modal-body #scholarship_id_d').val(scholarship_id)
        })
    </script>

    {{-- ------------Bulk Delete Confirmation Script-------------- --}}
    <script>
        $(document).ready(function() {
            $('#confirmDelete').on('input', function() {
                var value = $(this).val();
                if (value === 'DELETE') {
                    $('#bulkDeleteBtn').prop('disabled', false).removeClass('btn-secondary').addClass('btn-danger');
                } else {
                    $('#bulkDeleteBtn').prop('disabled', true).removeClass('btn-danger').addClass('btn-secondary');
                }
            });

            // Reset the form when modal is closed
            $('#bulkDeleteModal').on('hidden.bs.modal', function() {
                $('#confirmDelete').val('');
                $('#bulkDeleteBtn').prop('disabled', true);
            });
        });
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
                        text: '<i class="fa fa-file-pdf"></i> Monthly Statement PDF',
                        className: 'btn-success',
                        action: function (e, dt, node, config) {
                            var url = '{{ route("manage_monthly_statement_html2pdf") }}' + 
                                '?scholarship_id={{ $scholarship_id }}' + 
                                '&month_year={{ urlencode($month_year) }}' +
                                '&office_rent={{ $office_rent ?? 0 }}' +
                                '&coordinator_salary={{ $coordinator_salary ?? 0 }}';
                            window.open(url, '_blank');
                        }
                    }
                ]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        });
    </script>
@endsection
