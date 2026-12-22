@extends('layouts.admin')

@section('title', 'Database Viewer - ' . config('app.name'))

@section('content')
<div class="content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0; font-size: 1.5rem; font-weight: 600; color: var(--color-text-dark);">Database Viewer</h2>
        <p style="margin: 5px 0 0; color: #6b7280; font-size: 0.9rem;">View tables and records in the <strong>{{ $dbName }}</strong> database.</p>
    </div>
    <div>
        <a href="{{ route('admin.database.export-all') }}" class="btn btn-success" style="background: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
            <i class="fa-solid fa-download"></i> Export Database (SQL)
        </a>
    </div>
</div>

<div class="table-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    @if(session('error'))
        <div style="padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="data-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #e5e7eb; color: #374151; font-weight: 600;">Table Name</th>
                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #e5e7eb; color: #374151; font-weight: 600;">Rows</th>
                    <th style="padding: 12px 15px; text-align: right; border-bottom: 2px solid #e5e7eb; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tableList as $table)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px 15px; color: #111827; font-weight: 500;">
                        <a href="{{ route('admin.database.show', $table['name']) }}" style="color: var(--color-accent-blue); text-decoration: none;">
                            <i class="fa-solid fa-table" style="margin-right: 8px; color: #9ca3af;"></i> {{ $table['name'] }}
                        </a>
                    </td>
                    <td style="padding: 12px 15px; color: #6b7280;">{{ number_format($table['count']) }}</td>
                    <td style="padding: 12px 15px; text-align: right;">
                        <a href="{{ route('admin.database.export-table', $table['name']) }}" class="btn btn-outline-secondary" style="padding: 6px 12px; font-size: 0.85rem; margin-right: 5px;" title="Export CSV">
                            <i class="fa-solid fa-file-csv"></i> Export
                        </a>
                        <a href="{{ route('admin.database.show', $table['name']) }}" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.85rem;">View Data</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
