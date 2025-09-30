@extends('layouts.dashboard_layout')
@section('custom_style')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    
    <style>
        .info-box {
            box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
            border-radius: .25rem;
            background-color: #fff;
            display: flex;
            margin-bottom: 1rem;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }
        .info-box .info-box-icon {
            border-radius: .25rem;
            align-items: center;
            display: flex;
            font-size: 1.875rem;
            justify-content: center;
            text-align: center;
            width: 70px;
        }
        .info-box .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.8;
            margin-left: 15px;
            overflow: hidden;
            padding: 0 10px;
        }
        .info-box .info-box-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-transform: uppercase;
            font-weight: bold;
            font-size: .875rem;
        }
        .info-box .info-box-number {
            display: block;
            font-weight: bold;
            font-size: 1.875rem;
        }
        .bg-info { background-color: #17a2b8 !important; color: #fff; }
        .bg-success { background-color: #28a745 !important; color: #fff; }
        .bg-warning { background-color: #ffc107 !important; color: #212529; }
        .bg-danger { background-color: #dc3545 !important; color: #fff; }
        .status-badge {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 0.25rem;
            font-weight: 600;
        }
        .status-draft { background-color: #6c757d; color: white; }
        .status-finalized { background-color: #28a745; color: white; }
        .status-archived { background-color: #6c757d; color: white; }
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
                            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                <h1 class="h2 mb-0 text-gray-800 text-info font-weight-bold">
                                    <i class="fas fa-calendar-alt"></i> Yearly Statements
                                </h1>
                                <div>
                                    <a href="{{ route('yearly_statements.create') }}" class="btn btn-success shadow-sm">
                                        <i class="fa fa-plus mr-2"></i>Create New Yearly Statement
                                    </a>
                                    <a href="{{ route('yearly_statements.statistics') }}" class="btn btn-info shadow-sm">
                                        <i class="fa fa-chart-bar mr-2"></i>Statistics
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Years</span>
                                    <span class="info-box-number">{{ $yearlyStatements->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Finalized</span>
                                    <span class="info-box-number">{{ $yearlyStatements->where('status', 'FINALIZED')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-edit"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Draft</span>
                                    <span class="info-box-number">{{ $yearlyStatements->where('status', 'DRAFT')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-archive"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Archived</span>
                                    <span class="info-box-number">{{ $yearlyStatements->where('status', 'ARCHIVED')->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Yearly Statements Table -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-list"></i> Yearly Statements List
                            </h3>
                        </div>
                        <div class="card-body">
                            @if($yearlyStatements->count() > 0)
                                <table id="yearlyStatementsTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr style="background: linear-gradient(to right, #17a2b8, #138496); color: white;">
                                            <th>Year</th>
                                            <th>Total Amount</th>
                                            <th>Total Charges</th>
                                            <th>Grand Total</th>
                                            <th>Students</th>
                                            <th>Statements</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($yearlyStatements as $statement)
                                            <tr>
                                                <td>
                                                    <strong>{{ $statement->year }}</strong>
                                                </td>
                                                <td>{{ number_format($statement->total_amount, 2) }} BDT</td>
                                                <td>{{ number_format($statement->total_charges, 2) }} BDT</td>
                                                <td>
                                                    <strong>{{ number_format($statement->total_grand_total, 2) }} BDT</strong>
                                                </td>
                                                <td>{{ $statement->total_students }}</td>
                                                <td>{{ $statement->total_statements }}</td>
                                                <td>
                                                    <span class="status-badge status-{{ strtolower($statement->status) }}">
                                                        {{ $statement->status }}
                                                    </span>
                                                </td>
                                                <td>{{ $statement->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('yearly_statements.show', $statement->id) }}" 
                                                           class="btn btn-info btn-sm" title="View Details">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        @if($statement->status !== 'FINALIZED')
                                                            <a href="{{ route('yearly_statements.edit', $statement->id) }}" 
                                                               class="btn btn-warning btn-sm" title="Edit">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <form action="{{ route('yearly_statements.regenerate', $statement->id) }}" 
                                                                  method="POST" style="display: inline;">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-sm" 
                                                                        title="Regenerate Data" 
                                                                        onclick="return confirm('Are you sure you want to regenerate this yearly statement?')">
                                                                    <i class="fa fa-sync"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <a href="{{ route('yearly_statements.export', $statement->id) }}" 
                                                           class="btn btn-primary btn-sm" title="Export PDF" target="_blank">
                                                            <i class="fa fa-file-pdf"></i>
                                                        </a>
                                                        @if($statement->status !== 'FINALIZED')
                                                            <form action="{{ route('yearly_statements.destroy', $statement->id) }}" 
                                                                  method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                                        title="Delete" 
                                                                        onclick="return confirm('Are you sure you want to delete this yearly statement?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-alt fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">No Yearly Statements Found</h4>
                                    <p class="text-muted">Create your first yearly statement to get started.</p>
                                    <a href="{{ route('yearly_statements.create') }}" class="btn btn-success">
                                        <i class="fa fa-plus mr-2"></i>Create Yearly Statement
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('extra_js')
    <!-- DataTables & Plugins -->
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

    <script>
        $(function() {
            $("#yearlyStatementsTable").DataTable({
                "pageLength": 15,
                "responsive": true,
                "scrollX": true,
                "lengthChange": false,
                "autoWidth": false,
                "order": [[0, "desc"]],
                "buttons": [
                    {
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
            }).buttons().container().appendTo('#yearlyStatementsTable_wrapper .col-md-6:eq(0)');
        });
    </script>
@endsection
