@extends('layouts.dashboard')

@section('template_title')

@endsection

@section('content')
    <div class="container">
        <h3>{{ $message->subject }}</h3>
        <p>{!! $message->content !!} </p>
        <p>From: {{ $message->sender->name }}</p>
        <p>To:
            @foreach ($message->recipients as $recipient)
                {{ $recipient->name }}@if (!$loop->last), @endif
            @endforeach
        </p>
        @if ($message->attachments->count())
            <p>Attachments:</p>
            <ul>
                @foreach ($message->attachments as $attachment)
                    <li><a href="{{ Storage::url($attachment->file_path) }}">{{ $attachment->file_path }}</a></li>
                @endforeach
            </ul>
        @endif

        @if ($message->recipients->contains(auth()->user()))
            @php
                $recipient = $message->recipients->where('id', auth()->id())->first();
            @endphp
        @endif
    </div>
@endsection


