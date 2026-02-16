<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $phone = preg_replace('/\D/', '', $request->input('phone', ''));

        $client = Client::where('phone', $phone)
            ->with('sent', 'received')
            ->first();

        if (!$client) {
            return redirect()->back()->with('error', 'Cliente não encontrado!');
        }

        return view('freight.history', ['client' => $client]);
    }
}
