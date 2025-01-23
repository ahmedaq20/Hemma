@extends('layouts.dashboard')


@section('content')
    <div class="row g-6">

        <div class="col-xl-4 col-lg-6 col-md-6">

            <div class="card h-100">
                <div class="card-body text-sm-end text-center ps-sm-0">
                    <button
                        data-bs-target="#addRoomModal"
                        data-bs-toggle="modal"
                        class="btn btn-sm btn-primary mb-4 text-nowrap add-new-room">
                        فتح مربع جديد
                    </button>
                </div>
                <div class="d-flex align-items-end h-100 justify-content-start mt-sm-0 mt-4">
                    <img width="200" class="img-fluid mt-sm-4 mt-md-0"
                         src="{{ asset('assets/img/illustrations/pencil-rocket.png') }}" alt="" />
                </div>
            </div>
        </div>

        @foreach($zones as $zone)
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header pb-4">
                        <div class="d-flex align-items-start">
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <h5 class="mb-0">
                                        <a href="#" class="stretched-link text-heading">{{ $zone->name }}</a>
                                    </h5>
                                    <div class="client-info text-body">
                                        <span class="fw-medium"></span>

                                            <span>{{ $zone->address }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <div class="dropdown z-2">
                                    <button
                                        type="button"
                                        class="btn btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow p-0"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ti ti-dots-vertical ti-md text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="">عرض المستفيدين</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">ترحيل المستفيدين</a></li>
                                        <li>
                                            <hr class="dropdown-divider" />
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="javascript:void(0);">حذف المربع</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center flex-wrap">

                            <div class="bg-lighter px-3 py-2 rounded me-auto mb-4" style="width: 60%">
                                <p class="mb-1">
                                    <span class="fw-medium text-heading">
                                            <span>{{ $zone->delegate_name }}</span>
                                    </span></p>
                                <span class="text-body">المفوض</span>
                            </div>

                            @if($zone->status === 'active')
                                <div class="bg-label-success px-3 py-2 rounded me-auto mb-4"  style="width: 30%">
                                    <p class="mb-1">
                                        <span class="fw-medium text-heading">فعال</span></p>
                                    <span class="text-body">حالة المربع </span>
                                </div>
                            @else
                                <div class="bg-label-danger px-3 py-2 rounded me-auto mb-4"  style="width: 35%">
                                    <p class="mb-1">
                                        <span class="fw-medium text-heading">غير فعال</span></p>
                                    <span class="text-body">حالة المربع </span>
                                </div>
                            @endif


                        </div>
                        <p class="mb-0">{{ $zone->note ?: 'لا ملاحظات' }}</p>
                    </div>
                    <div class="card-body border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-body">إجمالي : 30/{{ $zone->number_of_persons }}</small>
                            <small class="text-body">{{ ($zone->number_of_persons * 100) / 30 }}% إكتمال</small>
                        </div>
                        <div class="progress mb-4 rounded" style="height: 8px">
                            <div
                                class="progress-bar rounded"
                                role="progressbar"
                                style="width: {{ ($zone->number_of_persons * 100) / 30 }}%"
                                aria-valuenow="{{ ($zone->number_of_persons * 100) / 30 }}"
                                aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>


    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="mb-2">فتح مربع سكني جديد</h4>
                    </div>
                    <form id="addRoomForm" class="row g-6" method="post" action="{{ route('zones.store') }}">

                        @csrf
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="name">الأسم</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="مربع الشاعر"/>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="address">العنوان</label>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                class="form-control"
                                placeholder="العنوان التفصيلي"/>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="note">ملاحظات</label>
                            <input
                                type="text"
                                id="note"
                                name="note"
                                class="form-control"
                                placeholder="ملاحظات"/>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="delegate_name"> اسم المفوض </label>
                            <input
                                type="text"
                                id="delegate_name"
                                name="delegate_name"
                                class="form-control"
                                placeholder="محمد محمد"
                            />
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="branch">المنطقة</label>
                            <select class="select2 form-control" id="area_id" name="area_id"
                                    @if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام')) disabled @endif>
                                <option label=" "></option>
                                @foreach($areas as $area)
                                    <option value="{{$area->id}}"
                                            @if ($area->id == \Illuminate\Support\Facades\Auth::user()->area_id) selected @endif>
                                        {{ $area->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام'))
                            <input type="hidden" id="area_id" name="area_id" value="{{ \Illuminate\Support\Facades\Auth::user()->area_id }}">
                        @endif


                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-3">فتح مربع</button>
                            <button type="reset" class="btn btn-label-secondary"
                                    data-bs-dismiss="modal" aria-label="Close">
                                إلغاء</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--/ Edit User Modal -->
@endsection

@section('js')
    <script !src="">
        'use strict';

        $(function () {
            const select2 = $('.select2'),
                selectPicker = $('.selectpicker');

            // Bootstrap select
            if (selectPicker.length) {
                selectPicker.selectpicker();
            }

            // select2
            if (select2.length) {
                select2.each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>');
                    $this.select2({
                        placeholder: 'إختر المرحلة',
                        dropdownParent: $this.parent()
                    });
                });
            }
        });

        document.querySelector('form').addEventListener('submit', function () {
            var selectElement = document.getElementById('area_id');
            if (selectElement.disabled) {
                selectElement.removeAttribute('disabled');  // Enable it before submission
            }
        });
    </script>
@endsection

