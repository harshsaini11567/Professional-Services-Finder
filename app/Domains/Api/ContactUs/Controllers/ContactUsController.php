<?php

namespace App\Domains\Api\ContactUs\Controllers;

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use App\Domains\Core\ContactUs\Models\ContactUs;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactUs as ContactUsNotification;
use Illuminate\Support\Facades\Validator;

class ContactUsController extends APIController
{


    public function addPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => ['required','regex:/^\+?[0-9]{7,15}$/'],
            'message' => 'required|string',
            'language' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $contactUs = ContactUs::create($validator->validated());

            $email = getSetting('support_email') ?? config('mail.from.address');

            $language = $request->language ?? 'de';

            Mail::to($email)->send(new ContactUsNotification($contactUs, $language));

            return response()->json([
                'status' => true,
                'message' => trans('messages.contact_us_submitted_successfully')
            ]);
        } catch (\Exception $th) {

            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
