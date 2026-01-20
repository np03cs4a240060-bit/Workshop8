@extends('layouts.master')

@section('content')
    <h2>Student List</h2>
    <a href="index.php?page=create" class="btn btn-primary mb-3">Add Student</a>
    <table class="table">
        @foreach($students as $student)
            <tr>
                <td>{{ $student['name'] }}</td>
                <td>
                    <a href="index.php?page=edit&id={{ $student['id'] }}">Edit</a>
                    <a href="index.php?page=delete&id={{ $student['id'] }}">Delete</a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection