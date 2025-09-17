@extends('app')
@section('content')

    index blade php
    employee
    <br><br>
    <button type="button" class="btn btn-primary">Add Employee</button>
    <br><br>
    <a href="{{ route('employees.create') }}" class="Btn btn-primary mb-3">Add employee</a>

    <br><br>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">First</th>
                <th scope="col">Last</th>
                <th scope="col">Handle</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <th scope="row">{{ $employee->id }}</th>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach



            <tr>
                <!-- <th scope="row">2</th>
          <td>Jacob</td>
          <td>Thornton</td>
          <td>@fat</td> -->
            </tr>
            <tr>
                <!-- <th scope="row">3</th>
          <td colspan="2">Larry the Bird</td>
          <td>@twitter</td> -->
            </tr>
        </tbody>
    </table>
    <br><br>
@endsection
