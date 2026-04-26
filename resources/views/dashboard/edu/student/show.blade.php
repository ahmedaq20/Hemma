@extends('dashboard.edu.school.show')


@section('school_details')
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card">
            <h5 class="card-header"> الطلاب في {{ $room ? $room->name : ' ' }}</h5>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>الأسم</th>
                        <th>رقم الهوية</th>
                        <th>تاريخ الميلاد</th>
                        <th>رقم الجوال</th>
                        <th>المدرسة القديمة</th>
                        <th> العنوان السابق</th>
                        <th>الإجراء</th>
                    </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @foreach($students as $student)
                        <tr>
                            <td>
                                <span class="fw-medium">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $student->name }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $student->id_number }}</span>
                            </td>
                            <td>
                                <span
                                    class="fw-medium">{{ \Carbon\Carbon::parse($student->dob)->format('d - m - Y') }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $student->phone }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $student->old_school }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $student->last_address }}</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="">
                                            <i class="ti ti-pencil me-1"></i>
                                            تعديل </a>
                                        <a class="dropdown-item" href="javascript:void(0);"
                                        ><i class="ti ti-trash me-1"></i> حذف </a
                                        >
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>


    </div>

@endsection

