<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'service' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $digits = preg_replace('/\D/u', '', $data['phone']);
        if (mb_strlen($digits) < 10) {
            return response()->json([
                'message' => 'شماره‌ی تماس معتبر نیست.',
                'errors' => ['phone' => ['یک شماره‌ی معتبر وارد کنید (حداقل ۱۰ رقم).']],
            ], 422);
        }

        ContactMessage::create($data + ['ip' => $request->ip()]);

        return response()->json([
            'message' => 'درخواست شما ثبت شد. حداکثر تا پایان روز کاری بعد تماس می‌گیریم.',
        ]);
    }
}
