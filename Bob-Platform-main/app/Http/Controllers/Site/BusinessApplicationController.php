<?php

namespace App\Http\Controllers\Site;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Business\CreateBusinessApplicationRequest;
use App\Services\Admin\BusinessApplicationService;

class BusinessApplicationController extends Controller
{


    protected $applicationService;



    public function __construct(BusinessApplicationService $applicationService)
    {

        $this->applicationService = $applicationService;
    }

    public function storeApplication(CreateBusinessApplicationRequest $request)
    {
        try {

            $this->applicationService->storeApplication($request);
        } catch (\Exception $e) {

            return back()->withNotify(MessageHelper::notify('error'));
        }

        return back()->withNotify(MessageHelper::notify('success', 'Your request has been submitted'));
    }


    public function storePhoneApplication(CreateBusinessApplicationRequest $request)
    {
        try {

            $this->applicationService->storeApplication($request);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Your request has been submitted'
        ], 200);
    }
}
