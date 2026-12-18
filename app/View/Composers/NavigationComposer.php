<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Content\ActivityCatalog;
use Illuminate\View\View;

/**
 * Supplies navigation data to the header and footer partials.
 */
final class NavigationComposer
{
    public function __construct(private readonly ActivityCatalog $activities) {}

    public function compose(View $view): void
    {
        $view->with([
            'navPrimary' => config('navigation.primary'),
            'navCta' => config('navigation.cta'),
            'navFooter' => config('navigation.footer'),
            'navActivities' => $this->activities->all()->map(fn (array $a): array => [
                'label' => $a['name'],
                'short' => $a['short'],
                'url' => route('activities.show', $a['slug']),
            ])->all(),
        ]);
    }
}
