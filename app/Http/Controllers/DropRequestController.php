<?php

namespace App\Http\Controllers;

use App\Actions\Drops\RequestWhitelistAction;
use App\Models\Drop;
use Illuminate\Http\Request;

class DropRequestController extends Controller
{
    public function store(Request $request, Drop $drop, RequestWhitelistAction $requestWhitelist)
    {
        $this->authorize('request', $drop);

        $result = $requestWhitelist->execute($request->user(), $drop);

        return back()->with($result['type'], $result['message']);
    }
}
