<?php

namespace App\Http\Controllers;

use Gregwar\Captcha\CaptchaBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthCaptchaController extends Controller
{
    public function refresh(Request $request): JsonResponse
    {
        $captcha = new CaptchaBuilder();
        $captcha->build();
        $request->session()->put('six_captcha', $captcha->getPhrase());

        return response()->json(['image' => $captcha->inline()])
            ->header('Cache-Control', 'no-store, private');
    }
}
