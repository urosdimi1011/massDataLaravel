@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header -->
        <section class="content-header">
            <h1>
                Import History
                <small>View and monitor import processes</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li><a href="{{ route('import.index') }}">Data Import</a></li>
                <li class="active">Import History</li>
            </ol>
        </section>

        <!-- Main content -->
        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-check"></i> Success!</h4>
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title">Import History</h3>
                            <div class="box-tools">
                                <a href="{{ route('import.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-upload"></i> New Import
                                </a>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>User</th>
                                    <th>Files</th>
                                    <th>Status</th>
                                    <th>Rows</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($imports as $import)
                                    <tr>
                                        <td>{{ $import->id }}</td>
                                        <td>
                                            @php
                                                $importTypes = config('imports.import_types', []);
                                                $typeConfig = $importTypes[$import->import_type] ?? [];
                                            @endphp
                                            <span class="label label-info">
                                                    {{ $typeConfig['label'] ?? $import->import_type }}
                                                </span>
                                        </td>
                                        <td>{{ $import->user->name }}</td>
                                        <td>
                                            @if($import->original_filenames && is_array($import->original_filenames))
                                                @foreach($import->original_filenames as $filename)
                                                    <span class="label label-default" style="margin: 1px; display: inline-block;">
                                                            {{ $filename }}
                                                        </span>
                                                @endforeach
                                            @elseif($import->original_file_name)
                                                <span class="label label-default">{{ $import->original_file_name }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($import->status)
                                                @case('pending')
                                                    <span class="label label-warning">Pending</span>
                                                    @break
                                                @case('processing')
                                                    <span class="label label-info">Processing</span>
                                                    @break
                                                @case('completed')
                                                    <span class="label label-success">Completed</span>
                                                    @break
                                                @case('partially_failed')
                                                    <span class="label label-warning">Partial</span>
                                                    @break
                                                @case('failed')
                                                    <span class="label label-danger">Failed</span>
                                                    @break
                                                @default
                                                    <span class="label label-default">{{ $import->status }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($import->total_rows)
                                                <small>
                                                    Total: <strong>{{ $import->total_rows }}</strong><br>
                                                    Success: <strong class="text-success">{{ $import->successful_rows ?? 0 }}</strong><br>
                                                    Failed: <strong class="text-danger">{{ $import->failed_rows ?? 0 }}</strong>
                                                </small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                Created: {{ $import->created_at->format('M j, Y H:i') }}<br>
                                                @if($import->updated_at->ne($import->created_at))
                                                    Updated: {{ $import->updated_at->format('M j, Y H:i') }}
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-default btn-sm view-logs"
                                                        data-import-id="{{ $import->id }}"
                                                        data-toggle="tooltip"
                                                        title="View Logs">
                                                    <i class="fa fa-list"></i>
                                                </button>
                                                @if($import->file_paths)
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                            <i class="fa fa-download"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            @foreach($import->file_paths as $fileKey => $filePath)
                                                                <li>
                                                                    <a href="{{ route('import.download', ['import' => $import->id, 'fileKey' => $fileKey]) }}" target="_blank">
                                                                        Download {{ $fileKey }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <i class="fa fa-history fa-3x"></i><br>
                                            <h4>No import history found</h4>
                                            <p>Start by importing your first file.</p>
                                            <a href="{{ route('import.index') }}" class="btn btn-primary">
                                                <i class="fa fa-upload"></i> Start Import
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer clearfix">
                            <div class="pull-left">
                                Showing {{ $imports->firstItem() }} to {{ $imports->lastItem() }} of {{ $imports->total() }} records
                            </div>
                            <div class="pull-right">
                                {{ $imports->links() }}
                            </div>
                        </div>
                    </div>
                    <!-- /.box -->
                </div>
            </div>

            <!-- Logs Modal -->
            <div class="modal fade" id="logsModal" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title">Import Logs - <span id="importId"></span></h4>
                        </div>
                        <div class="modal-body">
                            <div id="logsContent">
                                <div class="text-center">
                                    <i class="fa fa-spinner fa-spin"></i> Loading logs...
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Auto-hide alerts
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Tooltip initialization
            $('[data-toggle="tooltip"]').tooltip();

            // View logs modal
            $('.view-logs').click(function() {
                var importId = $(this).data('import-id');
                $('#importId').text('Import #' + importId);

                $('#logsContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading logs...</div>');

                $.get('{{ url("imports") }}/' + importId + '/logs', function(data) {
                    if (data.length > 0) {
                        var logsHtml = '<div class="table-responsive"><table class="table table-bordered table-striped"><thead><tr><th>Row</th><th>Column</th><th>Value</th><th>Error</th></tr></thead><tbody>';

                        data.forEach(function(log) {
                            logsHtml += '<tr>' +
                                '<td>' + log.row_number + '</td>' +
                                '<td>' + log.column_name + '</td>' +
                                '<td>' + (log.column_value || 'N/A') + '</td>' +
                                '<td><span class="text-danger">' + log.error_message + '</span></td>' +
                                '</tr>';
                        });

                        logsHtml += '</tbody></table></div>';
                    } else {
                        logsHtml = '<div class="alert alert-info text-center">No logs found for this import.</div>';
                    }

                    $('#logsContent').html(logsHtml);
                }).fail(function() {
                    $('#logsContent').html('<div class="alert alert-danger text-center">Failed to load logs.</div>');
                });

                $('#logsModal').modal('show');
            });
        });
    </script>
@endsection

<style>
    .label {
        font-size: 85%;
    }
    .table-responsive {
        min-height: 200px;
    }
</style>
