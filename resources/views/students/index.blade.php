@extends('layouts.app')

@section('title', 'Danh sách sinh viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Danh sách sinh viên</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        Thêm sinh viên mới
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? 'Chưa cập nhật' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('students.show', $student) }}" 
                                       class="btn btn-sm btn-info">Xem</a>
                                    <a href="{{ route('students.edit', $student) }}" 
                                       class="btn btn-sm btn-warning">Sửa</a>
                                    <form action="{{ route('students.destroy', $student) }}" 
                                          method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc muốn xóa?')">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $students->links() }}
            </div>
        @else
            <p class="text-center">Chưa có sinh viên nào.</p>
        @endif
    </div>
</div>
@endsection