<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

final class UiComponentsTest extends TestCase
{
    public function test_button_renders_link_with_duplicated_label_hidden_from_assistive_tech(): void
    {
        $html = Blade::render('<x-ui.button href="/about" variant="lime">Read more</x-ui.button>');

        $this->assertStringContainsString('href="/about"', $html);
        $this->assertStringContainsString('btn btn-lime', $html);
        $this->assertStringContainsString('<span aria-hidden="true">Read more</span>', $html);
    }

    public function test_button_without_href_renders_typed_button(): void
    {
        $html = Blade::render('<x-ui.button type="submit">Send</x-ui.button>');

        $this->assertStringContainsString('<button type="submit"', $html);
    }

    public function test_eyebrow_escapes_content(): void
    {
        $html = Blade::render('<x-ui.eyebrow index="01">{{ $t }}</x-ui.eyebrow>', ['t' => '<script>x</script>']);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('data-index="01"', $html);
    }

    public function test_accordion_exposes_expanded_state(): void
    {
        $html = Blade::render('<x-ui.accordion :items="$items" />', ['items' => [['q' => 'Question?', 'a' => 'Answer.']]]);

        $this->assertStringContainsString(':aria-expanded', $html);
        $this->assertStringContainsString('role="region"', $html);
    }
}
