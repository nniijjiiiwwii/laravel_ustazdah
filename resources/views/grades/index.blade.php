@extends('layouts.app')

@section('title', 'Grades List')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Grades List</h2>
    @if(Auth::user()->role !== 'student')
        <a href="{{ route('grades.create') }}" class="btn btn-primary">Add Grade</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            @if(Auth::user()->role !== 'student')
                <th>Student</th>
            @endif
            <th>Subject</th>
            <th>Score</th>
            <th>Term</th>
            @if(Auth::user()->role !== 'student')
                <th>Entered By</th>
                <th>Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($grades as $grade)
        <tr>
            <td>{{ $loop->iteration }}</td>
            @if(Auth::user()->role !== 'student')
                <td>{{ $grade->student->name ?? '-' }}</td>
            @endif
            <td>{{ $grade->subject->name ?? '-' }}</td>
            <td>{{ $grade->score }}</td>
            <td>{{ $grade->term ?? '-' }}</td>
            @if(Auth::user()->role !== 'student')
                <td>{{ $grade->enteredBy->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this grade?')">Delete</button>
                    </form>
                </td>
            @endif
        </tr>
        @empty
        <tr>
            <td colspan="{{ Auth::user()->role !== 'student' ? 7 : 4 }}" class="text-center">No grades found</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
@if($grades instanceof \Illuminate\Pagination\LengthAwarePaginator)
    {{ $grades->links() }}
@endif
@endsection
