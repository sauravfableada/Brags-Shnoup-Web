@extends('layouts.admin')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Database Connection Test</h1>
        <p>Verify connections to primary and secondary databases.</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" onclick="window.location.reload();">
            <i class="fa-solid fa-rotate-right"></i> Refresh Status
        </button>
    </div>
</div>

<div class="row">
    @foreach($results as $key => $result)
        <div class="col-md-6 mb-4">
            <div class="card h-100 {{ $result['status'] ? 'border-success' : 'border-danger' }}">
                <div class="card-header d-flex justify-content-between align-items-center {{ $result['status'] ? 'bg-success text-white' : 'bg-danger text-white' }}">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-database me-2"></i> {{ $result['label'] }}
                    </h5>
                    <span class="badge {{ $result['status'] ? 'bg-light text-success' : 'bg-light text-danger' }}">
                        {{ $result['status'] ? 'Connected' : 'Failed' }}
                    </span>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        <strong>Connection Key:</strong> <code>{{ $key }}</code>
                    </p>
                    <p class="card-text mb-0">
                        <strong>Status Message:</strong><br>
                        @if($result['status'])
                            <span class="text-success">
                                <i class="fa-solid fa-circle-check"></i> {{ $result['message'] }}
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fa-solid fa-circle-xmark"></i> {{ $result['message'] }}
                            </span>
                        @endif
                    </p>
                </div>
                <div class="card-footer bg-transparent">
                    <small class="text-muted">
                        Test Timestamp: {{ now()->format('Y-m-d H:i:s') }}
                    </small>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fa-solid fa-code me-2"></i> How to use the secondary database</h5>
    </div>
    <div class="card-body">
        <h6>Using Query Builder:</h6>
        <pre class="bg-dark text-white p-3 rounded"><code>$users = DB::connection('mysql2')->table('users')->get();</code></pre>
        
        <h6 class="mt-4">Using Eloquent Models:</h6>
        <pre class="bg-dark text-white p-3 rounded mb-0"><code>class User extends Model
{
    // Specify the connection for this model
    protected $connection = 'mysql2';
}</code></pre>
    </div>
</div>
@endsection
