<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BecomeAgent;
use App\Rules\ValidEmailPrefix;
use App\Traits\MailSender;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BecomeAgentController extends Controller
{
    use MailSender;

    private const ALLOWED_STATUSES = ['new', 'processed', 'rejected'];

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string',
                'middle_name' => 'nullable|string',
                'last_name' => 'required|string',
                'gender' => 'nullable|string',
                'ssn' => 'required|string|unique:become_agents,ssn',
                'date_of_birth' => 'required|date',
                'email' => ['required', 'email:rfc,dns,spoof,filter', 'max:255', 'unique:become_agents,email', new ValidEmailPrefix],
                'password' => 'required|string|min:8',
                'cell_phone' => ['required', 'string', 'regex:/^[0-9+\s\-()]{7,20}$/'],
                'address' => 'required|string',
                'address_2' => 'nullable|string',
                'city' => 'required|string',
                'state' => 'required|string',
                'zipcode' => 'required|string',
                'recruiter' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $agent = BecomeAgent::create([
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'gender' => $validated['gender'] ?? null,
                'ssn' => $validated['ssn'],
                'date_of_birth' => $validated['date_of_birth'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'cell_phone' => $validated['cell_phone'],
                'address' => $validated['address'],
                'address_2' => $validated['address_2'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'zipcode' => $validated['zipcode'],
                'recruiter' => $validated['recruiter'] ?? null,
                'status' => 'new',
            ]);

            DB::commit();

            $emailPayload = $validated;
            unset($emailPayload['password'], $emailPayload['ssn']);

            $extra_data = (object) [
                'subject' => sprintf('Thanks for applying to become an agent at %s', env('APP_NAME', 'Our Team')),
            ];

            $this->sendEmail((object) $emailPayload, 'become_agent', $extra_data, $validated['email']);

            return response()->json([
                'status' => 'success',
                'data' => $agent,
                'message' => 'Application submitted successfully.',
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
        $agents = BecomeAgent::orderByDesc('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data' => $agents,
        ]);
    }

    public function updateStatus(Request $request, BecomeAgent $becomeAgent)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::ALLOWED_STATUSES)],
        ]);

        $becomeAgent->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 'success',
            'data' => $becomeAgent->fresh(),
            'message' => 'Status updated successfully.',
        ]);
    }
}
