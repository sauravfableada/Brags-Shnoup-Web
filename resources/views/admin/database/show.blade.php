@extends('layouts.admin')

@section('title', 'Table: ' . $table . ' - Database Viewer')

@section('content')
<div class="content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0; font-size: 1.5rem; font-weight: 600; color: var(--color-text-dark);">
            <i class="fa-solid fa-table" style="margin-right: 8px; color: #9ca3af;"></i> {{ $table }}
        </h2>
        <p style="margin: 5px 0 0; color: #6b7280; font-size: 0.9rem;">
            Showing {{ $records->firstItem() ?? 0 }} to {{ $records->lastItem() ?? 0 }} of {{ $records->total() }} records
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.database.create', $table) }}" class="btn btn-primary" style="background: #3b82f6; color: white; border: none; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
            <i class="fa-solid fa-plus"></i> Insert Record
        </a>
        <a href="{{ route('admin.database.export-table', $table) }}" class="btn btn-success" style="background: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </a>
        <a href="{{ route('admin.database.index') }}" class="btn btn-secondary" style="background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i> Back to Tables
        </a>
    </div>
</div>

<div class="table-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); width: 100%; overflow: hidden;">
    <div class="table-responsive" style="overflow-x: auto; width: 100%;">
        <table class="data-table" style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr>
                    @foreach($columns as $column)
                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #e5e7eb; color: #374151; font-weight: 600; white-space: nowrap;">
                        {{ $column }}
                    </th>
                    @endforeach
                    <th style="padding: 12px 15px; text-align: center; border-bottom: 2px solid #e5e7eb; color: #374151; font-weight: 600; white-space: nowrap;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $row)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    @foreach($columns as $column)
                    <td style="padding: 12px 15px; color: #4b5563; font-size: 0.9rem; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $row->$column }}">
                        {{ Str::limit($row->$column, 50) }}
                    </td>
                    @endforeach
                    <td style="padding: 12px 15px; text-align: center; white-space: nowrap;">
                        <a href="{{ route('admin.database.edit', ['table' => $table, 'id' => $row->$pk]) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px; font-size: 0.8rem; margin-right: 5px;">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <form action="{{ route('admin.database.destroy', ['table' => $table, 'id' => $row->$pk]) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" style="padding: 4px 8px; font-size: 0.8rem; color: #ef4444; border: 1px solid #ef4444; background: transparent; cursor: pointer; border-radius: 4px;">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" style="padding: 30px 15px; text-align: center; color: #6b7280;">
                        No records found in this table.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
        {{ $records->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
