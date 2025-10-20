@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('dashboard.facility.index') }}" class="btn btn-secondary">Go Back</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
        @endif
        <h3 class="my-3">Data Trash : Facility </h3>
        <table class="table table-responsive table-bordered mt-3" id="facilityTable">
            <tr class="text-center">
                <th>#</th>
                <th>Name</th>
                <th>Location</th>
                <th>Description</th>
                <th>Capacity</th>
                <th>Operational</th>
                <th>Status</th>
                <th>Option</th>
            </tr>

            <tbody>
                @php $no = 1; @endphp
                @foreach ($facilities as $data)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->location}}</td>
                        <td>{{$data->description}}</td>
                        <td>{{$data->capacity}}</td>
                        <td>{{$data->operational_hours}}</td>
                        <td>{{$data->status}}</td>
                        <td class="d-flex justify-content-center gap-2">
                            <form action="{{ route('dashboard.facility.restore', ['id' => $data->id]) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('dashboard.facility.delete_permanent', ['id' => $data->id]) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">
                                    Delete Permanent
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection