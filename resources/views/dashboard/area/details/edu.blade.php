@extends('dashboard.area.show')


@section('area_details')

    <!-- Responsive Table -->
    <div class="card mt-4">
        <h5 class="card-header">المدارس في هذه المنطقة</h5>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr class="text-nowrap">
                    <th>#</th>
                    <th>الأسم</th>
                    <th>العنوان</th>
                    <th>ملاحظات</th>
                    <th>الحالة</th>
                    <th>المدير الفني</th>
                    <th>الإجراء</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                @foreach($schools as $school)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $school->name }}</td>
                        <td>{{ $school->address }}</td>
                        <td>{{ $school->note }}</td>
                        <td>
                            @if( $school->status === 'active')
                                <span class="badge bg-label-success me-1">مفعلة</span>
                            @else
                                <span class="badge bg-label-warning me-1">مقيدة</span>
                            @endif
                        </td>
                        <td>{{ $school->user->name }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('schools.show', $school->id) }}">
                                        <i class="ti ti-pencil me-1"></i> عرض التفاصيل</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
{{--        {{ $projects->links() }}--}}
    </div>
    <!--/ Responsive Table -->
@endsection

@section('js')
@endsection
