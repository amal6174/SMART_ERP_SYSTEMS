<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\StudentBatch;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    /**
     * Show the chatbot UI with this trainer's chat history.
     */
    public function index()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return view('trainer.chatbot.index', compact('chats'));
    }

    /**
     * Send message to OpenAI with trainer-specific context.
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage   = trim($request->message);
        $systemContext = $this->buildTrainerContext();
        $apiKey        = config('services.openai.key');

        try {
            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-3.5-turbo',
                    'messages'    => [
                        ['role' => 'system', 'content' => $systemContext],
                        ['role' => 'user',   'content' => $userMessage],
                    ],
                    'temperature' => 0.7,
                    'max_tokens'  => 1024,
                ]);

            if ($response->status() === 429) {
                return response()->json([
                    'success' => false,
                    'message' => 'The AI service is busy right now. Please wait a moment and try again.',
                ], 503);
            }

            if ($response->failed()) {
                $body  = $response->json();
                $error = $body['error']['message'] ?? ('HTTP ' . $response->status());
                return response()->json([
                    'success' => false,
                    'message' => 'AI service error: ' . $error,
                ], 500);
            }

            $data    = $response->json();
            $aiReply = $data['choices'][0]['message']['content']
                       ?? 'Sorry, I could not generate a response. Please try again.';

            Chat::create([
                'user_id'       => Auth::id(),
                'questions'     => $userMessage,
                'generated_sql' => $aiReply,
            ]);

            return response()->json([
                'success' => true,
                'reply'   => $aiReply,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error. Please check your internet and try again.',
            ], 500);
        }
    }

    /**
     * Paginated chat history.
     */
    public function history()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('trainer.chatbot.history', compact('chats'));
    }

    /**
     * Clear this trainer's chat history.
     */
    public function clear()
    {
        Chat::where('user_id', Auth::id())->delete();

        return redirect()
            ->route('trainer.chatbot.index')
            ->with('success', 'Chat history cleared.');
    }

    /**
     * Build trainer-specific context — only their own batches and students.
     */
    private function buildTrainerContext(): string
    {
        try {
            $trainer  = Auth::user()->trainer;
            $batches  = StudentBatch::with(['course', 'students'])
                ->where('trainer_id', $trainer->id)
                ->get();

            $batchIds      = $batches->pluck('id');
            $totalBatches  = $batches->count();
            $totalStudents = $batches->sum(fn($b) => $b->students->count());
            $activeBatches = $batches->where('status', 1)->count();

            $presentThisMonth = Attendance::whereIn('batch_id', $batchIds)
                ->where('status', 'Present')
                ->whereMonth('attendance_date', now()->month)
                ->whereYear('attendance_date', now()->year)
                ->count();

            $absentThisMonth = Attendance::whereIn('batch_id', $batchIds)
                ->where('status', 'Absent')
                ->whereMonth('attendance_date', now()->month)
                ->whereYear('attendance_date', now()->year)
                ->count();

            $trainerName    = Auth::user()->name;
            $specialization = $trainer->specialization ?? 'Not specified';
            $experience     = $trainer->experience     ?? 'Not specified';

            // Build batch list for context
            $batchSummary = $batches->map(fn($b) =>
                "{$b->batch_name} ({$b->course->course_name}) — {$b->students->count()} students"
            )->implode('; ');

            return <<<CONTEXT
You are Smart ERP Assistant, an AI chatbot for the Trainer Portal of a Smart ERP system for an educational institute.

You are currently assisting: {$trainerName}
Specialization: {$specialization}
Experience: {$experience}

Your Live Data (this trainer only):
- Total Batches Assigned: {$totalBatches} (Active: {$activeBatches})
- Total Students: {$totalStudents}
- Present This Month: {$presentThisMonth}
- Absent This Month: {$absentThisMonth}
- Batches: {$batchSummary}

You can help with:
1. Questions about the trainer's own batches, students, and attendance
2. Teaching and classroom management tips
3. How to use the Trainer Portal features (mark attendance, view students, profile)
4. Insights from the attendance data above

Rules:
- Always respond in a helpful, concise, and professional manner
- Only reference data from this trainer's own batches — do not mention other trainers' data
- For specific student records, direct the trainer to use the Students or Batches module
- Format responses with bullet points or short paragraphs
- Keep responses relevant to teaching and the ERP trainer portal
CONTEXT;

        } catch (\Exception $e) {
            return "You are Smart ERP Assistant, an AI chatbot for the Trainer Portal. Help the trainer with questions about their batches, students, attendance, and how to use the ERP system.";
        }
    }
}
