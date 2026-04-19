<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="recipient_id" class="form-label">المستقبل</label>
            <select name="recipient_id[]" id="recipient_id" class="form-control" multiple="multiple" required>
                @foreach($users ?? [] as $user)
                    <option value="{{ $user->id }}"
                        {{ isset($message) && in_array($user->id, $message->recipients->pluck('id')->toArray()) ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('recipient_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="subject" class="form-label">الموضوع</label>
            <input type="text" name="subject" id="subject"
                   class="form-control @error('subject') is-invalid @enderror"
                   value="{{ old('subject', $message?->subject) }}"
                   placeholder="موضوع الرسالة" required>
            {!! $errors->first('subject', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="content" class="form-label">نص الرسالة</label>
            <textarea id="content" name="content"
                      class="form-control @error('content') is-invalid @enderror"
                      rows="6">{{ old('content', $message?->content) }}</textarea>
            {!! $errors->first('content', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="attachments" class="form-label">مرفقات</label>
            <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">
            إرسال
            <i class="la la-send" style="transform:rotate(200deg)"></i>
        </button>
    </div>
</div>
