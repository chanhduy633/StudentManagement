@extends('layouts.app')

@section('title', 'Thông tin sinh viên')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Thông tin sinh viên</h3>
                <div>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Chỉnh sửa</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">ID:</th>
                        <td>{{ $student->id }}</td>
                    </tr>
                    <tr>
                        <th>Tên:</th>
                        <td>{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th>Điện thoại:</th>
                        <td>{{ $student->phone ?? 'Chưa cập nhật' }}</td>
                    </tr>
                    <tr>
                        <th>Địa chỉ:</th>
                        <td>{{ $student->address ?? 'Chưa cập nhật' }}</td>
                    </tr>
                    <tr>
                        <th>Ngày tạo:</th>
                        <td>{{ $student->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Cập nhật lần cuối:</th>
                        <td>{{ $student->updated_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection