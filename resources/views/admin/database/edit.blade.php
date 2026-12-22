@extends('layouts.admin')

@section('title', 'Edit Record - ' . $table)

@section('content')
<div class="content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0; font-size: 1.5rem; font-weight: 600; color: var(--color-text-dark);">
            <i class="fa-solid fa-pen" style="margin-right: 8px; color: #9ca3af;"></i> Edit Record in {{ $table }}
        </h2>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.database.show', $table) }}" class="btn btn-secondary" style="background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i> Back to Table
        </a>
    </div>
</div>

<div class="card" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <form action="{{ route('admin.database.update', ['table' => $table, 'id' => $id]) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
            @foreach($columns as $column)
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="col_{{ $column }}" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">{{ $column }} @if($column === $pk) (Primary Key) @endif</label>
                @if($column === $pk)
                    <input type="text" id="col_{{ $column }}" name="{{ $column }}" value="{{ $record->$column }}" readonly style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; background-color: #f3f4f6; color: #6b7280; box-sizing: border-box;">
                @else
                    @php $value = $record->$column; @endphp
                    @if(strlen($value) > 255 || str_contains(strtolower($column), 'description') || str_contains(strtolower($column), 'content'))
                        <textarea id="col_{{ $column }}" name="{{ $column }}" rows="4" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box;">{{ $value }}</textarea>
                    @else
                        <input type="text" id="col_{{ $column }}" name="{{ $column }}" value="{{ $value }}" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box;">
                    @endif
                @endif
            </div>
            @endforeach
        </div>

        <div style="margin-top: 25px; display: flex; justify-content: flex-end; gap: 15px;">
            <a href="{{ route('admin.database.show', $table) }}" class="btn" style="background: #f3f4f6; color: #374151; padding: 10px 20px; border-radius: 6px; text-decoration: none; border: 1px solid #d1d5db;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="background: #3b82f6; color: white; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer;">
                <i class="fa-solid fa-save"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
