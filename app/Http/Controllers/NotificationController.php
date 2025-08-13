<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(Request $request) {
        if (is_array($request->input())) {
            if ($request->input('email') !== null && $request->input('message') !== null) {
                Notification::query()->create([
                    'email' => $request->input('email'),
                    'message' => $request->input('message')
                ]);
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        }
    }
    public function view()
    {
        return Notification::all();
    }

}
