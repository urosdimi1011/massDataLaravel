@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                {{ $title }}
                <small>View imported data</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li><a href="#">Imported Data</a></li>
                <li class="active">{{ $title }}</li>
            </ol>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title">Data Table</h3>

                            <div class="box-tools">
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="table_search" class="form-control pull-right" placeholder="Search">
                                    <div class="input-group-btn">
                                        <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <p>This page will display the imported data for <strong>{{ $fileConfig['label'] }}</strong>.</p>
                            <p>Features to implement:</p>
                            <ul>
                                <li>Dynamic table with pagination</li>
                                <li>Search across all fields</li>
                                <li>Export to XLSX functionality</li>
                                <li>Show audits in modal</li>
                                <li>Delete records (only for users with import permission)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
