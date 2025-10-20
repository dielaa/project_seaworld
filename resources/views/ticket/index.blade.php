@extends('templates.app_dashboard')

@section('content')
<div class="container mt-5">
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif
    <div class="d-flex justify-content-end mt-3">
        <a href="{{ route('dashboard.ticket.export') }}" class="btn btn-warning me-2">Export Data</a>
        <a href="{{ route('dashboard.ticket.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
        <a href="{{ route('dashboard.ticket.create') }}" class="btn btn-success">Add Data</a>
    </div>
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-responsive table-bordered mt-3" id="promoTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Promo</th>
                <th>Description</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
            @php $no=1; @endphp
            @foreach ($ticket as $data)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->price }}</td>
                    <td>
                         @if ($data->promo)
                            {{ $data->promo->percent }}%
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $data->description }}</td>
                    <td>{{ $data->start_date }}</td>
                    <td>{{ $data->end_date }}</td>
                   <td>
                        <a href="{{ route('dashboard.ticket.edit',['id'=>$data->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('dashboard.ticket.delete', ['id' => $data->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection