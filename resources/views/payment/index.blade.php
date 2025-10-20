@extends('templates.app_dashboard')

@section('content')
<div class="container mt-5">
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif
    <div class="d-flex justify-content-end mt-3">
        <a href="{{ route('dashboard.payment.export') }}" class="btn btn-warning me-2">Export Data</a>
        <a href="{{ route('dashboard.payment.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
        <a href="{{ route('dashboard.payment.create') }}" class="btn btn-success">Add Data</a>
    </div>
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-responsive table-bordered mt-3" id="promoTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Type</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $no=1; @endphp
            @foreach ($payments as $data)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $data->type_payment }}</td>
                   <td>
                        <a href="{{ route('dashboard.payment.edit',['id'=>$data->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('dashboard.payment.delete', ['id' => $data->id]) }}" method="POST" style="display:inline;">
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