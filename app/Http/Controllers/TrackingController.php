<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Freight;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $trackingCode = $request->input('tracking_code', '');

        $freight = Freight::where('tracking_code', $trackingCode)
                            ->with('steps')
                            ->first();

        if(!$freight){
            return redirect()->back()->with('error', 'Frete não encontrado!');
        }

        return view('freight.tracking', ['freight' => $freight]);
    }
}
