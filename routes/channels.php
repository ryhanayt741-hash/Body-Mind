<?php
use Illuminate\Support\Facades\Broadcast;


Broadcast::channel('talk.{talkId}', function ($user, $talkId) {
    $talk = \App\Models\Talk::find($talkId);

    return $talk &&
           ($talk->coach_id === $user->id ||
            $talk->player_id === $user->id);
});
