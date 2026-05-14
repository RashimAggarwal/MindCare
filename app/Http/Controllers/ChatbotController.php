<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    public function reply(Request $request): JsonResponse
    {
        $message = strtolower($request->validate([
            'message' => ['required', 'string', 'max:500'],
        ])['message']);

        $reply = 'I can help with stress, anxiety, sleep, mood tracking, assessments, resources, and emergency support. What would you like to focus on?';

        if (str_contains($message, 'sleep')) {
            $reply = 'For sleep, try a consistent bedtime, no heavy caffeine late in the day, reduced screen time, and a 10-minute calming routine.';
        } elseif (str_contains($message, 'stress') || str_contains($message, 'exam')) {
            $reply = 'For stress, break tasks into small blocks, take short movement breaks, drink water, and talk with a trusted person if pressure feels heavy.';
        } elseif (str_contains($message, 'anxiety') || str_contains($message, 'panic')) {
            $reply = 'Try grounding: name 5 things you see, 4 you feel, 3 you hear, 2 you smell, and 1 you taste. Seek professional help if anxiety continues.';
        } elseif (str_contains($message, 'emergency') || str_contains($message, 'harm')) {
            $reply = 'If there is any immediate danger or risk of harm, contact local emergency services now or go to the nearest emergency department.';
        }

        return response()->json(['reply' => $reply]);
    }
}
