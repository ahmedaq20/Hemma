@extends('layouts.dashboard')

@section('template_title')

@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">عرض بيانات شخص</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('people.index') }}"> رجوع</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">

                                <div class="form-group mb-2 mb20">
                                    <strong>Id Number:</strong>
                                    {{ $person->id_number ? $person->id_number : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>F Name:</strong>
                                    {{ $person->f_name ? $person->f_name : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>S Name:</strong>
                                    {{  $person->s_name ?$person->s_name  : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>G Name:</strong>
                                    {{ $person->g_name ? $person->g_name : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>L Name:</strong>
                                    {{ $person->l_name ? $person->l_name : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Wife Id Number:</strong>
                                    {{ $person->wife_id_number ? $person->wife_id_number : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Family Number:</strong>
                                    {{ $person->family_number ? $person->family_number :  "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Address:</strong>
                                    {{ $person->address ? $person->address : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Phone:</strong>
                                    {{ $person->phone ? $person->phone : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Area Id:</strong>
                                    {{ $person->area_id ? $person->area_id : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Class:</strong>
                                    {{ $person->class ? $person->class : "" }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Status:</strong>
                                    {{ $person->status ? $person->status : "" }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
