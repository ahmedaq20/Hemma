@extends('layouts.dashboard')

@section('template_title')
    إرسال رسالة
@endsection

@section('content')
    <div class="container">
        <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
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
                <label for="content">Content</label>
                <div class="input-group">
                    <textarea id="summernote" name="content" class="form-control" rows="5" required></textarea>
                </div>
            </div>







            <div class="form-group">
                <label for="attachments">Attachments</label>
                <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
@endsection

@section('script')
    $(document).ready(function() {
    $('#summernote').summernote();
    });
@endsection
