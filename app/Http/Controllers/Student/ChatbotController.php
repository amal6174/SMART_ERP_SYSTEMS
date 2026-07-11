<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function index()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->latest()->take(50)->get()->reverse()->values();
        return view('student.chatbot.index', compact('chats'));
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $userMessage = trim($request->message);
        $context     = $this->buildContext();
        $apiKey      = config('services.openai.key');

        try {
            $response = Http::withToken($apiKey)->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-3.5-turbo',
                    'messages'    => [
                        ['role' => 'system', 'content' => $context],
                        ['role' => 'user',   'content' => $userMessage],
                    ],
                    'temperature' => 0.7,
                    'max_tokens'  => 1024,
                ]);

            if ($response->status() === 429) {
                return response()->json(['success' => false, 'message' => 'AI is busy, try again shortly.'], 503);
            }
            if ($response->failed()) {
                return response()->json(['success' => false, 'message' => 'AI service error.'], 500);
            }

            $aiReply = $response->json()['choices'][0]['message']['content']
                       ?? 'Sorry, I could not respond. Please try again.';

            Chat::create(['user_id' => Auth::id(), 'questions' => $userMessage, 'generated_sql' => $aiReply]);

            return response()->json(['success' => true, 'reply' => $aiReply]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Connection error. Try again.'], 500);
        }
    }

    public function history()
    {
        $chats = Chat::where('user_id', Auth::id())->latest()->paginate(20);
        return view('student.chatbot.history', compact('chats'));
    }

    public function clear()
    {
        Chat::where('user_id', Auth::id())->delete();
        return redirect()->route('student.chatbot.index')->with('success', 'Chat history cleared.');
    }

    private function buildContext(): string
    {
        try {
            $user    = Auth::user();
            $student = $user->student()->with(['course', 'batch.trainer.user'])->first();

            $name       = $user->name;
            $course     = $student?->course?->course_name ?? 'Not assigned';
            $batch      = $student?->batch?->batch_name   ?? 'Not assigned';
            $trainer    = $student?->batch?->trainer?->user?->name ?? 'Not assigned';
            $rollNo     = $student?->roll_no ?? '—';

            $present    = $student?->attendances()->where('status', 'Present')->count() ?? 0;
            $absent     = $student?->attendances()->where('status', 'Absent')->count()  ?? 0;
            $total      = $present + $absent;
            $rate       = $total > 0 ? round(($present / $total) * 100) : 0;

            $fees       = $student?->fees ?? collect();
            $totalFee   = $fees->max('total_fee') ?? 0;
            $paid       = $fees->sum('paid_amount');
            $due        = max(0, $totalFee - $paid);

            return <<<CTX
You are Smart ERP Assistant for the Student Portal.

You are helping: {$name}
Roll No: {$rollNo}
Course: {$course}
Batch: {$batch}
Trainer: {$trainer}

Your Academic Summary:
- Total Attendance Records: {$total}
- Present: {$present} | Absent: {$absent}
- Attendance Rate: {$rate}%
- Total Course Fee: ₹{$totalFee}
- Paid: ₹{$paid} | Due: ₹{$due}

You can help with:
1. Questions about attendance, fees, placements, and course progress
2. Study tips and learning guidance
3. How to use the Student Portal
4. Career and placement advice

Be helpful, friendly, and concise. Only share this student's own data.
CTX;
        } catch (\Exception $e) {
            return "You are Smart ERP Assistant for the Student Portal. Help the student with attendance, fees, placements, and ERP guidance.";
        }
    }
}
