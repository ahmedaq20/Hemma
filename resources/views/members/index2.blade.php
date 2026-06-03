@extends('layouts.dashboard.old')

@section('template_title')
    أعضاء اللجنة
@endsection

@section('content')

    <div style="display: flex; flex-wrap: wrap;justify-content: space-between">


        @foreach ($members as $member)
            <div class="card" style="width: 15rem;">
                <img src="{{ Storage::url($member->photo) }}" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $member->name }}</h5>
                    <p class="card-text">{{ $member->cv }}</p>
                    <form class="text-center" action="{{ route('members.destroy', $member) }}" method="POST">
                        <a class="btn" style="border: none;color: green"
                           href="{{ route('members.edit', $member) }}"><i
                                    class="fas fa-edit"></i></a>
                        @csrf
                        @method('DELETE')
                        <a type="submit" class="btn" style="border: none; color: red"
                           data-confirm="هل أنت متأكد من رغبتك في حذف هذا العضو؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف">
                            <i class="fas fa-trash"></i></a>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

