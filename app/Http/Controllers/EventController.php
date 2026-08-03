<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{

    public function index()
    {
        $events = Event::where('status', 'upcoming')
            ->orWhere('status', 'ongoing')
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return response()->json([
            'status' => true,
            'events' => $events
        ], 200);
    }


    public function registerToEvent(Event $event)
    {

    $user = Auth()->user();

if ($user->registeredEvents()->where('event_id', $event->id)->exists()) {
    return response()->json([
        'status'  => false,
        'message' => 'أنت مسجل بالفعل في هذه الفعالية!'
    ], 400);
}

$user->registeredEvents()->attach($event->id);


        $user->registeredEvents()->attach($event->id);

        return response()->json([
            'status'  => true,
            'message' => 'تم تسجيل حضورك في الفعالية بنجاح، ننتظرك هناك!'
        ], 200);
    }
}
