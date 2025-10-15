<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Rules\ValidEmailPrefix;
use App\Traits\MailSender;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContactMessageController extends Controller
{
    use MailSender;

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'email' => ['required', 'email:rfc,dns,spoof,filter', 'max:255', new ValidEmailPrefix],
                'message' => 'required|string',
            ]);

            DB::beginTransaction();

            ContactMessage::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'message' => $validated['message'],
            ]);

            DB::commit();

            $extra_data = (object) [
                'subject' => sprintf('Thanks for contacting %s', env('APP_NAME', 'Our Team')),
            ];

            $this->sendEmail((object) $validated, 'contact_message', $extra_data, $validated['email']);

            return response()->json([
                'status' => 'success',
                'message' => 'Your message has been received. We will respond shortly.',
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
        $messages = ContactMessage::orderByDesc('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data' => $messages,
        ]);
    }
}
