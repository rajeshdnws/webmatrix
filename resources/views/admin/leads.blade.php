@extends('admin.layouts.app')

@section('header')
    <h1><i class="fas fa-users"></i> Leads Management</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Website Leads</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="leads-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Website</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                            <tr>
                                <td>{{ $lead->email }}</td>
                                <td>
                                    <a href="{{ $lead->url }}" target="_blank" class="text-primary">
                                        {{ $lead->url }} <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </td>
                                <td>{{ $lead->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="https://wa.me/?text=Hi, I checked your website {{ $lead->url }} and found some speed issues. Can I help fix it?"
                                       class="btn btn-success btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <div>
                            Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} entries
                        </div>
                        <div>
                            {{ $leads->links() }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection