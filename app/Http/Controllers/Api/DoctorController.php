<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HomeDoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * List all doctors.
     */
    public function index(Request $request)
    {
        $doctors = Doctor::query()
            ->with(['user', 'speciality', 'reviews'])
            ->where('status', true)
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Doctors fetched successfully',
            'data' => [
                'doctors' => HomeDoctorResource::collection($doctors)->toArray(request()),
            ],
        ]);
    }
}
