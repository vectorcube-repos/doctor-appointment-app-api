<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Http\Resources\HomeDoctorResource;
use App\Http\Resources\HomeSpecialityResource;
use App\Models\Banner;
use App\Models\Doctor;
use App\Models\Speciality;

class HomeController extends Controller
{
    public function index()
    {
        $doctors = Doctor::query()
            ->with(['user', 'speciality', 'reviews'])
            ->where('status', true)
            ->get();

        $specialities = Speciality::query()
            ->where('status', 1)
            ->get();

        $banner = Banner::query()
            ->where('status', true)
            ->latest()
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'Home data fetched successfully',
            'data' => [
                'banner' => $banner ? BannerResource::make($banner)->toArray(request()) : null,
                'doctors' => HomeDoctorResource::collection($doctors)->toArray(request()),
                'specialities' => HomeSpecialityResource::collection($specialities)->toArray(request()),
            ],
        ]);
    }
}
