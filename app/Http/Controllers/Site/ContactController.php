<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnquiryRequest;
use App\Services\EnquiryService;
use App\Support\FormGuard;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ContactController extends Controller
{
    public function show(Request $request, ActivityCatalog $catalog): View
    {
        $areas = $catalog->all()->pluck('name', 'slug')->put(EnquiryRequest::GENERAL_AREA, 'General or other enquiry');
        $preselected = $request->string('area')->toString();

        return view('pages.contact', [
            'areas' => $areas,
            'selectedArea' => old('business_area', $areas->has($preselected) ? $preselected : ''),
            'formToken' => FormGuard::token(),
            'seo' => Seo::make(
                'Contact',
                'Send a business enquiry to RAVHOLD Sp. z o.o. through our secure enquiry form. Every enquiry is reviewed by the management office.',
            ),
        ]);
    }

    public function store(EnquiryRequest $request, EnquiryService $enquiries): RedirectResponse
    {
        $enquiry = $enquiries->submit($request->validated(), $request->ip(), $request->userAgent());

        return redirect()->route('contact')->with('enquiry_reference', $enquiry->reference);
    }
}
