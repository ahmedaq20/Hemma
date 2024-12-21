@extends('layouts.dashboard.old')

@section('template_title')

@endsection

@section('content')
    <div class="container mt-5">
        <div class="card">
            <div class="card-header email-header">
                <h3 class="card-title">{{ $message->subject }}</h3>
                <p>{{ $message->sender->name }} @if($message->sender_id === Auth::user()->id)
                        (أنت)
                    @endif <small>({{ $message->sender->email }})</small></p>
                <small>إلى:
                    <a class="dropdown-toggle" id="dropdownMenuRecipient" data-toggle="dropdown" aria-haspopup="true"
                       aria-expanded="false">
                        {{ Auth::user()->name }} ({{ Auth::user()->email }})
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuRecipient">
                        @foreach ($message->recipients as $recipient)
                            <small style="margin: 0 10px 0 5px;">
                                {{ $recipient->name }}  @if($recipient->id === Auth::user()->id)
                                    (أنت)
                                @endif
                            </small>
                            <br>
                        @endforeach
                    </div>
                </small>
            </div>

            <div class="card-body">
                <p class="card-text">{!! $message->content !!}</p>
                @if ($message->attachments->count())
                    <div class="mt-3">
                        <h5>Attachments:</h5>
                        <ul class="list-group">
                            @foreach ($message->attachments as $attachment)
                                <li class="list-group-item">
                                    <a href="{{ Storage::url($attachment->file_path) }}"
                                       class="btn btn-link">{{ basename($attachment->file_path) }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <hr>
                @if($message->children->count())
                    <h6>الردود </h6>
                @endif

                @foreach($message->children as $replay)

                    <div class="card">
                        <div class="card-header email-header">
                            <p>{{ $replay->sender->name }} @if($replay->sender_id === Auth::user()->id)
                                    (أنت)
                                @endif <small>({{ $replay->sender->email }})</small></p>

                            <p>{!! $replay->content !!}</p>
                            @if ($replay->attachments->count())
                                <div class="mt-3">
                                    <h5>Attachments:</h5>
                                    <ul class="list-group">
                                        @foreach ($replay->attachments as $attachment)
                                            <li class="list-group-item">
                                                <a href="{{ Storage::url($attachment->file_path) }}"
                                                   class="btn btn-link">{{ basename($attachment->file_path) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach


                <div class="float-right">
                    <a href="#" class="btn btn-outline-secondary" id="forwardButton">إعادة توجيه<i
                                class="la la-share ml-2"></i> </a>
                    <a href="#" class="btn btn-outline-secondary" id="replyButton">رد<i class="la la-reply ml-2"></i>
                    </a>

                </div>

                <div class="reply-form " id="replyForm" style="display: none">
                    <div class="card-body">
                        <form action="{{ route('messages.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="sender_id" id="sender_id" class="form-control"
                                   value="{{ Auth::user()->id }}">
                            <input type="hidden" name="parent_id" id="parent_id" class="form-control"
                                   value="{{ $message->id }}">
                            <input type="hidden" name="subject" id="subject" class="form-control"
                                   value="رد على الرسالة {{ $message->subject }}">

                            <select name="recipient_id[]" id="recipient_id" class="form-control" style="display: none">
                                <option value="{{ $message->sender->id }}" selected></option>
                            </select>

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

                            <div class="form-group">
                                <button type="button" class="btn btn-secondary" id="cancelReplyButton">إلغاء</button>
                                <button type="submit" class="btn btn-primary">إرسال رد</button>
                            </div>

                        </form>
                    </div>
                </div>


                <div class="forward-form " id="forwardForm" style="display: none">
                    <div class="card-body">
                        <form action="{{ route('messages.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="sender_id" id="sender_id" class="form-control"
                                   value="{{ Auth::user()->id }}">
                            <input type="hidden" name="subject" id="subject" class="form-control"
                                   value="إعادة توجيه ::  {{ $message->subject }}">


                            <div class="form-group">
                                <label for="recipient_id">اعادة توجيه إلى</label>
                                <select name="recipient_id[]" id="recipient_id" class="form-control"
                                        multiple="multiple">
                                    @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}" {{ isset($message) && in_array($user->id, $message->recipients->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="content">نص الرسالة</label>
                                <div class="input-group">
                                        <textarea id="content" name="content" class="form-control">
                                            ---------- Forwarded message --------- <br>
                                            From: {{ $message->sender->name }}  << {{ $message->sender->email }}>><br>
                                            Date: {{ $message->created_at->format('D, j M Y \a\t H:i') }}<br>
                                            Subject: {{ $message->subject }} <br>
                                            <hr>
                                            {!! $message->content !!}
                                        </textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="attachments">مرفقات</label>
                                <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-secondary" id="cancelForwardButton">إلغاء</button>
                                <button type="submit" class="btn btn-primary"> إعادة توجيه</button>
                            </div>

                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection


@section('script')
    document.getElementById('replyButton').addEventListener('click', function(event) {
    event.preventDefault();
    document.getElementById('replyForm').style.display = 'block';
    });

    document.getElementById('cancelReplyButton').addEventListener('click', function() {
    document.getElementById('replyForm').style.display = 'none';
    });

    document.getElementById('forwardButton').addEventListener('click', function(event) {
    event.preventDefault();
    document.getElementById('forwardForm').style.display = 'block';
    });

    document.getElementById('cancelForwardButton').addEventListener('click', function() {
    document.getElementById('forwardForm').style.display = 'none';
    });
@endsection


