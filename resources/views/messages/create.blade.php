@extends('layouts.dashboard')

@section('template_title')
    إرسال رسالة
@endsection

@section('content')
    <div class="container">
        <form id="send-message" action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="sender_id" id="sender_id" class="form-control" value="{{ Auth::user()->id }}">

                <div class="form-group">
                    <label for="recipient_id">المستقبل</label>
                    <select name="recipient_id[]" id="recipient_id" class="form-control" multiple="multiple">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ isset($message) && in_array($user->id, $message->recipients->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

            <div class="form-group">
                <label for="subject">الموضوع</label>
                <input type="text" name="subject" id="subject" class="form-control">
            </div>

            <div class="form-group">
                <label for="content">نص الرسالة</label>
                <div class="input-group">
                    <textarea id="content" name="content" class="form-control"></textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="attachments">مرفقات</label>
                <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
            </div>

            <div class="form-group" style="text-align: end">
                <button type="submit" class="btn btn-primary">
                    إرسال
                    <i class="la la-send" style="transform: rotate(200deg)"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@section('script')



    document.getElementById('send-message').addEventListener('submit', function(event) {
        tinymce.triggerSave(); // Ensure TinyMCE content is synchronized with the <textarea>
    });

@endsection
