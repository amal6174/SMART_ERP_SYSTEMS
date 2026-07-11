<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ChatbotController extends Controller
{
    /**
     * Show the chatbot UI with message history for the current session.
     */
    public function index()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return view('admin.chatbot.index', compact('chats'));
    }

    /**
     * Send a message to OpenAI and return the AI response.
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage   = trim($request->message);
        $systemContext = $this->buildSystemContext();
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

            // Save conversation to DB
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
     * Return paginated chat history for the current user.
     */
    public function history()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('admin.chatbot.history', compact('chats'));
    }

    /**
     * Clear all chat history for the current user.
     */
    public function clear()
    {
        Chat::where('user_id', Auth::id())->delete();

        return redirect()
            ->route('chatbot.index')
            ->with('success', 'Chat history cleared.');
    }

    /**
     * Build a context string with live ERP stats for the system prompt.
     */
    private function buildSystemContext(): string
    {
        try {
            $studentCount      = DB::table('students')->count();
            $trainerCount      = DB::table('trainers')->count();
            $courseCount       = DB::table('courses')->count();
            $batchCount        = DB::table('student_batches')->count();
            $placementCount    = DB::table('placements')->where('placement_status', 1)->count();
            $totalFeeCollected = DB::table('fees')->sum('paid_amount') ?? 0;
            $totalFeeDue       = DB::table('fees')->sum('due_amount') ?? 0;

            return <<<CONTEXT
You are Smart ERP Assistant, an intelligent AI chatbot embedded inside a Smart ERP system for an educational institute/training center.

Current Live ERP Data:
- Total Students: {$studentCount}
- Total Trainers: {$trainerCount}
- Total Courses: {$courseCount}
- Total Batches: {$batchCount}
- Placed Students: {$placementCount}
- Total Fees Collected: ₹{$totalFeeCollected}
- Total Fees Due: ₹{$totalFeeDue}

You can help with:
1. Answering questions about students, trainers, courses, batches, attendance, fees, and placements using the live data above
2. Explaining how to use ERP features and modules
3. Generating summaries and insights from the data
4. General educational institute management advice

Rules:
- Always respond in a helpful, concise, and professional manner
- Use the live data above when answering statistics questions
- If asked for specific individual records (e.g., a student's personal details), explain that you have summary-level data only and direct the admin to the relevant module
- Format responses with bullet points or short paragraphs for readability
- Keep responses focused and relevant to the ERP context
CONTEXT;

        } catch (\Exception $e) {
            return "You are Smart ERP Assistant, an AI chatbot for an educational institute ERP system. Help the admin with questions about students, courses, fees, attendance, placements, and system usage.";
        }
    }
}
