<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApiController extends Controller
{
    use ApiResponses;

    protected string $policyClass;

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

    /**
     * Authorize an action against the controller's policy for the authenticated user.
     *
     * @throws AuthorizationException
     */
    public function isAble(string $ability, mixed $targetModel): void
    {
        Gate::forUser(auth('api')->user())->authorize($ability, $targetModel);
    }
}
