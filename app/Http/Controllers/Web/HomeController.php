<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $data = [
            'app_name' => config('app.name'),
            'user' => $request->user()?->load('company'),
        ];

        if (view()->exists('pages.home')) {
            return view('pages.home', $data);
        }

        return response()->json([
            'view' => 'pages.home',
            'data' => $data,
        ]);
    }
}
