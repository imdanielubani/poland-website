<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class CompanyConfigTest extends TestCase
{
    public function test_registry_identifiers_match_verified_values(): void
    {
        $this->assertSame('0000327549', config('company.identifiers.krs'));
        $this->assertSame('7010177519', config('company.identifiers.nip'));
        $this->assertSame('141801015', config('company.identifiers.regon'));
        $this->assertSame(50000, config('company.share_capital.amount'));
        $this->assertSame('46.81.Z', collect(config('company.pkd'))->filter(fn ($c) => $c['main'])->keys()->first());
    }

    public function test_company_config_contains_no_location_or_contact_keys(): void
    {
        $keys = array_keys(\Illuminate\Support\Arr::dot(config('company')));

        foreach ($keys as $key) {
            $this->assertDoesNotMatchRegularExpression('/address(?!$)|street|city|phone|telephone|whatsapp|postcode|seat/i', str_replace('notify_address', '', $key));
        }
    }
}
