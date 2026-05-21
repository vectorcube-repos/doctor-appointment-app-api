<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserProfileRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    /**
     * Get the authenticated user.
     */
    public function show(Request $request)
    {
        return UserResource::make($request->user());
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(UpdateUserProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return UserResource::make($request->user()->fresh());
    }
}
