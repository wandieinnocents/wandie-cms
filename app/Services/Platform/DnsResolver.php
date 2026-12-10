<?php

namespace App\Services\Platform;

/** DNS lookups, behind a class so tests can replace them. */
class DnsResolver
{
    /** @return list<string> TXT record values for $host */
    public function txt(string $host): array
    {
        $records = @dns_get_record($host, DNS_TXT) ?: [];

        return array_values(array_filter(array_map(fn ($r) => $r['txt'] ?? null, $records)));
    }
}
