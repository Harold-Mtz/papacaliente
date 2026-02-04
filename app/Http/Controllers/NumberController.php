<?php

namespace App\Http\Controllers;

use App\Models\Number;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Http\Requests\NumberRequest;
use App\Http\Resources\NumberResource;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class NumberController extends Controller
{
    use ApiResponse;

    public function store(NumberRequest $request)
    {
        $numberData = $request->input('number');

        $number = Number::create([
            'number' => $numberData
        ]);

        $response = Http::timeout(5)->post('https://sandee-tweediest-sasha.ngrok-free.dev/api/numbers', [
            'number' => $numberData + 1
        ]);

        if (! $response->successful()) 
        {
            return $this->errorResponse(
                'External Number Api Error',
                'Failed to create number in external API',
                500
            );
        }

        return $this->successResponse([
            'number' => new NumberResource($number)
        ]);
    }
}
