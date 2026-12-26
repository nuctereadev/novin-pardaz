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

        $normalizedPhone = strtr($data['phone'], [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
        $digits = preg_replace('/\D/', '', $normalizedPhone);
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
