@extends('layouts.app')
@section('title','My Courses')

@section('content')
<h2>My Courses</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Course</th>
            <th>Progress</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->title }}</td>
            <td>{{ $course->progress ?? 0 }}%</td>
            <td>
                <a href="{{ route('modules.show', $course->modules->first()->id ?? 0) }}" class="btn btn-sm btn-primary">Start</a>
                @if($course->certificate)
                <a href="{{ route('certificate.download', $course->certificate->id) }}" class="btn btn-sm btn-success">Download Certificate</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
