@extends('templates.app_dashboard')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('dashboard.ticket.index') }}" class="btn btn-secondary">Go Back</a>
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
                @php $no = 1; @endphp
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
                            <form action="{{ route('dashboard.ticket.restore', ['id' => $data->id]) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Back</button>
                            </form>
                            <form action="{{ route('dashboard.ticket.delete_permanent', ['id' => $data->id]) }}" method="POST"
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