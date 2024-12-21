@extends('layouts.dashboard.old')
@section('page-title')
    مشروع {{ $project->name }}

    <a href="{{ route('ptp.export', $project->id) }}" class="btn btn-success mr-4 float-right">
        تصدير إكسل
        <i class="la la-download"></i>
    </a>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                 المستفيدين من مشروع {{ $project->name }} في منطقة {{ Auth::user()->area ? Auth::user()->area->name : "الجميع" }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <table class="table table-striped mt-4">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">الأسم</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($persons as $person)
                                <tr>
                                    <td>{{ $person->id_number }}</td>
                                    <td>{{ $person->f_name }} {{ $person->s_name }} {{ $person->g_name }} {{ $person->l_name }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
