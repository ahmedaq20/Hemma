<?php

namespace App\Http\Requests\Education;

use App\Models\Room;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends StoreRoomRequest
{
    public function rules(): array
    {
        /** @var Room|null $room */
        $room = $this->route('room');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'name')
                    ->where(fn ($query) => $query->where('school_id', $this->input('school_id')))
                    ->ignore($room?->id),
            ],
            'school_id' => ['required', 'exists:schools,id'],
            'status' => ['required', Rule::in(config('massar.room_statuses', ['open', 'closed']))],
        ];
    }
}

