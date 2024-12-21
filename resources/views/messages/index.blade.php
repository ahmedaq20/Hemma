@extends('layouts.dashboard')

@section('template_title')
    المناطق
@endsection

@section('content')
    <div class="container">
        <a href="{{ route('messages.create') }}" class="btn btn-primary">
            إرسال رسالة
            <i class="la la-send ml-2" style="font-size: 20px; transform: rotate(200deg);"></i>
        </a>
        <table class="table mt-4">
            <tbody>
            @foreach($messages as $message)
                <tr class="clickable @if($message->read_at !== null) table-secondary @endif"
                    style="cursor: pointer;"
                    onclick="window.location='{{ route('messages.show', $message) }}'">
                    {{--                        <td>--}}
                    {{--                            <div class="form-check">--}}
                    {{--                                <label class="form-check-label">--}}
                    {{--                                    <input class="form-check-input"--}}
                    {{--                                           type="checkbox" name="messages[]"--}}
                    {{--                                           value="{{ $message->id }}">--}}
                    {{--                                    <span class="form-check-sign"></span>--}}
                    {{--                                </label>--}}
                    {{--                            </div>--}}
                    {{--                        </td>--}}
                    <td>
                        @if($message->sender_id === Auth::user()->id)
                            <i class="la la-arrow-up"
                               style="transform: rotate(45deg); font-weight: bold; color: #0a53be"></i>
                        @else
                            <i class="la la-arrow-down"
                               style="transform: rotate(45deg); font-weight: bold; color: #1c7430"></i>
                        @endif
                    </td>
                    <td>{{ $message->sender->name }} @if($message->sender_id === Auth::user()->id)
                            (أنت)
                        @endif</td>
                    <td>{{ \Illuminate\Support\Str::words($message->subject, 15) }}</td>
                    <td style="text-align: end;">{{ $message->created_at->format('M d H:i A') }}</td>
                    <td style="text-align: end;">
                        {{--                            @if(is_null($message->read_at))--}}
                        {{--                                <form action="{{ route('messages.markAsRead', $message) }}" method="POST" style="display:inline-block;">--}}
                        {{--                                    @csrf--}}
                        {{--                                    @method('PATCH')--}}
                        {{--                                    <button type="submit" class="btn btn-outline-dark">--}}
                        {{--                                        <i class="la la-eye"></i>--}}
                        {{--                                    </button>--}}
                        {{--                                </form>--}}
                        {{--                            @endif--}}
                        <form action="{{ route('messages.destroy', $message) }}" method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="la la-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection


