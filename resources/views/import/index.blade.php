@extends('layout.layout')


@section('content')
    <div class="content-wrapper">
        <!-- Content Header -->
        <section class="content-header">
            <h1>
                Data Import
                <small>Import data from CSV or Excel files</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Data Import</li>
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> Error!</h4>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Import Data</h3>
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        <form role="form" method="POST" action="{{ route('import.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="import_type">Import Type</label>
                                    <select class="form-control" id="import_type" name="import_type" required onchange="this.form.submit()">
                                        <option value="">Select Import Type</option>
                                        @foreach($allowedImports as $key => $importType)
                                            <option value="{{ $key }}" {{ $selectedType == $key ? 'selected' : '' }}>
                                                {{ $importType['label'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if($selectedType && isset($allowedImports[$selectedType]))
                                    @php $currentImport = $allowedImports[$selectedType]; @endphp

                                    @foreach($currentImport['files'] as $fileKey => $fileConfig)
                                        <div class="form-group">
                                            <label for="{{ $fileKey }}">{{ $fileConfig['label'] }}</label>
                                            <input type="file"
                                                   class="form-control"
                                                   id="{{ $fileKey }}"
                                                   name="{{ $fileKey }}"
                                                   accept=".csv,.xlsx,.xls"
                                                   required>
                                            <small class="text-muted">
                                                Accepted formats: CSV, XLSX, XLS
                                            </small>
                                        </div>

                                        <!-- Required Headers Display -->
                                        <div class="form-group">
                                            <label>Required Headers for {{ $fileConfig['label'] }}:</label>
                                            <div class="well well-sm">
                                                @foreach($fileConfig['headers_to_db'] as $dbColumn => $config)
                                                    <span class="label label-primary" style="margin: 2px; display: inline-block;">
                                                    {{ $config['label'] }}
                                                        @if(in_array('required', $config['validation']))
                                                            <sup class="text-danger">*</sup>
                                                        @endif
                                                </span>
                                                @endforeach
                                            </div>
                                            <small class="text-muted">
                                                Your file must contain these headers exactly as shown.
                                            </small>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-upload"></i> Start Import
                                </button>
                                <a href="{{ route('imports-log.index') }}" class="btn btn-default">
                                    <i class="fa fa-history"></i> View Import History
                                </a>
                            </div>
                        </form>
                    </div>
                    <!-- /.box -->
                </div>

                <div class="col-md-4">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">Import Information</h3>
                        </div>
                        <div class="box-body">
                            <p><strong>How it works:</strong></p>
                            <ol>
                                <li>Select the type of data you want to import</li>
                                <li>Upload your CSV or Excel file</li>
                                <li>Ensure your file has the required headers</li>
                                <li>Click "Start Import"</li>
                                <li>Check Import History for progress</li>
                            </ol>

                            <p class="text-warning">
                                <i class="fa fa-info-circle"></i>
                                <strong>Note:</strong> Large files will be processed in the background.
                            </p>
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
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>
@endsection
