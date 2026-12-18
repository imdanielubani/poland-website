<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class ContactController extends Controller
{
    public function show(ActivityCatalog $catalog): View
    {
        return view('pages.contact', [
            'areas' => $catalog->all()->pluck('name', 'slug'),
            'seo' => Seo::make(
                'Contact',
                'Send a business enquiry to RAVHOLD Sp. z o.o. through our secure enquiry form.',
            ),
        ]);
    }
}
