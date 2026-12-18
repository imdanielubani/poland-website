<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\BusinessActivity;
use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\Media;
use App\Models\Page;
use App\Models\Project;
use App\Models\Vacancy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $can = fn (string $permission) => $user->hasPermission($permission);

        $stats = array_filter([
            $can('enquiries.view') ? ['New enquiries', Enquiry::where('status', 'new')->count(), 'admin.enquiries.index', ['status' => 'new']] : null,
            $can('enquiries.view') ? ['Open enquiries', Enquiry::whereIn('status', ['new', 'in_progress'])->count(), 'admin.enquiries.index', []] : null,
            $can('applications.view') ? ['New applications', JobApplication::where('status', 'received')->count(), 'admin.applications.index', ['status' => 'received']] : null,
            $can('careers.manage') ? ['Open vacancies', Vacancy::published()->count(), 'admin.vacancies.index', []] : null,
            $can('articles.manage') ? ['Published articles', Article::published()->count(), 'admin.articles.index', []] : null,
            $can('articles.manage') ? ['Article drafts', Article::where('status', 'draft')->count(), 'admin.articles.index', ['status' => 'draft']] : null,
            $can('projects.manage') ? ['Verified projects', Project::published()->count(), 'admin.projects.index', []] : null,
            $can('activities.manage') ? ['Business activities', BusinessActivity::where('is_published', true)->count(), 'admin.activities.index', []] : null,
            $can('pages.manage') ? ['Pages', Page::count(), 'admin.pages.index', []] : null,
            $can('media.manage') ? ['Media files', Media::count(), 'admin.media.index', []] : null,
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentEnquiries' => $can('enquiries.view') ? Enquiry::latest()->limit(6)->get() : collect(),
            'recentActivity' => $can('audit.view') ? AuditLog::with('user')->latest('created_at')->limit(8)->get() : collect(),
            'drafts' => $can('articles.manage') ? Article::where('status', '!=', 'published')->latest('updated_at')->limit(5)->get() : collect(),
        ]);
    }
}
