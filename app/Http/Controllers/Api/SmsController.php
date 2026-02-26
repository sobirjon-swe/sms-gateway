<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SmsMessage;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function __construct(private SmsService $smsService) {}

    public function send(Request $request)
    {
        $validated = $request->validate([
            'api_key' => 'required|string',
            'phones'  => 'required|array|min:1',
            'phones.*' => ['required', 'string', 'regex:/^\+998\d{9}$/'],
            'message' => 'required|string|max:160',
        ]);

        $project = Project::where('api_key', $validated['api_key'])
            ->where('is_active', true)
            ->first();

        if (!$project) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }

        $results = $this->smsService->send($project, $validated['phones'], $validated['message']);

        return response()->json([
            'message' => 'SMS queued successfully',
            'results' => $results,
        ]);
    }

    public function history(Request $request)
    {
        $apiKey = $request->header('X-API-KEY') ?? $request->query('api_key');

        $project = Project::where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();

        if (!$project) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }

        $query = $project->smsMessages();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('phone')) {
            $query->where('phone', $request->phone);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $messages = $query->latest()->paginate(20);

        return response()->json($messages);
    }
}
