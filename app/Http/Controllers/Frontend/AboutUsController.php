<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use \Modules\FrontendCMS\Services\BenefitService;
use \Modules\FrontendCMS\Services\AboutUsService;
use Modules\UserActivityLog\Traits\LogActivity;

class AboutUsController extends Controller
{
    protected $benefitService;
    protected $aboutusService;

    public function __construct(AboutUsService $aboutusService, BenefitService $benefitService)
    {
        $this->benefitService = $benefitService;
        $this->aboutusService = $aboutusService;
        $this->middleware('maintenance_mode');
    }

    // farid edition
    public function AboutView()
    {
        return view('frontend.template.pages.about');
    }
    public function PrivacyPolicyView()
    {
        return view('frontend.template.pages.privacy_policy');
    }
    public function TermsAndServiceView()
    {
        return view('frontend.template.pages.terms_and_service');
    }

    public function ReturnPolicyView()
    {
        return view('frontend.template.pages.return_policy');
    }
    public function CareerView()
    {
        return view('frontend.template.pages.career');
    }

    public function MyAccountView()
    {
        return view('frontend.template.pages.my_account');
    }

    public function index()
    {
        try {
            $content = $this->aboutusService->getAll();
            $benefitList = $this->benefitService->getAllActive();
            return view(theme('pages.about_us'), compact('content', 'benefitList'));
        } catch (Exception $e) {
            LogActivity::errorLog($e->getMessage());
            return $e->getMessage();
        }
    }
}
