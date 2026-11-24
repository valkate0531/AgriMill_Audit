<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    use ApiResponses;

    public function include(string $relationship, ?Request $request = null): bool
    {
        $request ??= request();
        $param = $request->query('include');

        if (! is_string($param) || $param === '') {
            return false;
        }

        $includeValues = array_map('strtolower', array_map('trim', explode(',', $param)));

        return in_array(strtolower($relationship), $includeValues, true);
    }
}
