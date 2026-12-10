<?php

namespace Tests\Feature\Platform;

use App\Services\Platform\DnsResolver;
use App\Services\Platform\DomainManager;
use Illuminate\Validation\ValidationException;
use Tests\TenancyTestCase;

class CustomDomainTest extends TenancyTestCase
{
    private array $records = [];

    protected function setUp(): void
    {
        parent::setUp();

        $records = &$this->records;
        $this->app->instance(DnsResolver::class, new class($records) extends DnsResolver
        {
            public function __construct(private array &$records) {}

            public function txt(string $host): array
            {
                return $this->records[$host] ?? [];
            }
        });
    }

    public function test_a_domain_goes_live_only_after_its_dns_record_is_found(): void
    {
        $tenant = $this->tenant('alpha');
        $domain = 'www.alpha-'.uniqid().'.example';
        $manager = app(DomainManager::class);

        $token = $manager->request($tenant, $domain);
        $this->assertFalse($manager->verify($tenant->refresh(), $domain));
        $this->get('http://'.self::BASE.'/tls/ask?domain='.$domain)->assertNotFound();

        $record = $manager->instructions($domain, $token);
        $this->records[$record['name']] = [$record['value']];

        try {
            $this->assertTrue($manager->verify($tenant->refresh(), $domain));
            $this->assertTrue($tenant->domains()->where('domain', $domain)->exists());
            $this->get('http://'.self::BASE.'/tls/ask?domain='.$domain)->assertOk();

            // The site now answers on the new domain.
            $this->api()->getJson('http://'.$domain.'/api/v1/site')->assertOk()->assertJsonPath('data.tenant_id', 'alpha');
        } finally {
            $manager->remove($tenant->refresh(), $domain);
        }
    }

    public function test_a_domain_cannot_be_claimed_by_two_sites(): void
    {
        $domain = 'shared-'.uniqid().'.example';
        $manager = app(DomainManager::class);
        $manager->request($this->tenant('alpha'), $domain);

        try {
            $this->expectException(ValidationException::class);
            $manager->request($this->tenant('beta'), $domain);
        } finally {
            $manager->remove($this->tenant('alpha'), $domain);
        }
    }

    public function test_tls_check_refuses_unknown_hosts(): void
    {
        $this->get('http://'.self::BASE.'/tls/ask?domain=unknown.example')->assertNotFound();
        $this->get('http://'.self::BASE.'/tls/ask?domain=alpha.'.self::BASE)->assertOk();
    }
}
