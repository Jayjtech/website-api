<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoverageRequest;
use App\Rules\ValidEmailPrefix;
use App\Traits\MailSender;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CoverageRequestController extends Controller
{
    use MailSender;

    private const ALLOWED_STATUSES = ['new', 'processed', 'rejected'];

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'full_name' => 'required|string',
                'email' => ['required', 'email:rfc,dns,spoof,filter', 'max:255', new ValidEmailPrefix],
                'phone' => ['nullable', 'string', 'regex:/^[0-9+\s\-()]{7,20}$/'],
                'state' => 'required|string',
                'coverage_type' => 'required|string',
                'preferred_time' => 'nullable|string',
            ]);

            DB::beginTransaction();

            CoverageRequest::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'state' => $validated['state'],
                'coverage_type' => $validated['coverage_type'],
                'preferred_time' => $validated['preferred_time'] ?? null,
                'status' => 'new',
            ]);

            DB::commit();

            $extra_data = (object) [
                'subject' => 'New Coverage Request Received',
            ];

            $recipient = env('COMPANY_EMAIL', 'contact@wealthcreationtunnel.com');
            $this->sendEmail((object) $validated, 'coverage_request', $extra_data, $recipient);

            return response()->json([
                'status' => 'success',
                'message' => 'Request received successfully.',
            ], 201);

        } catch (ValidationException $e) {
            $message = '';
            foreach ($e->errors() as $fieldErrors) {
                foreach ($fieldErrors as $err) {
                    $message .= $err . ' | ';
                }
            }
            $message = rtrim($message, ' | ');

            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 400);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function index()
    {
        $requests = CoverageRequest::orderByDesc('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data' => $requests,
        ]);
    }

    public function updateStatus(Request $request, CoverageRequest $coverageRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::ALLOWED_STATUSES)],
        ]);

        $coverageRequest->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 'success',
            'data' => $coverageRequest->fresh(),
            'message' => 'Status updated successfully.',
        ]);
    }
}
