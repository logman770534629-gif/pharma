<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\DistrictResource;
use App\Http\Resources\Api\V1\ViolationTypeResource;
use App\Models\District;
use App\Models\ViolationType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MetaController extends Controller
{
    public function districts(): AnonymousResourceCollection
    {
        return DistrictResource::collection(District::orderBy('name')->get());
    }

    public function violationTypes(): AnonymousResourceCollection
    {
        return ViolationTypeResource::collection(ViolationType::orderBy('name')->get());
    }
}
