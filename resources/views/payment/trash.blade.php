@extends('templates.app_dashboard')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('dashboard.payment.index') }}" class="btn btn-secondary">Go Back</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h3 class="my-3">Data Trash : Payment </h3>
        <table class="table table-responsive table-bordered mt-3" id="promoTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach ($payments as $data)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $data->type_payment }}</td>
                        <td>
                            <form action="{{ route('dashboard.payment.restore', ['id' => $data->id]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('dashboard.payment.delete_permanent', ['id' => $data->id]) }}" method="POST"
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