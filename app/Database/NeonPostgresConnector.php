<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;

/**
 * Neon routes connections by endpoint ID, which modern clients send via TLS SNI.
 * Vercel's PHP runtime ships an older libpq without SNI support, so for Neon hosts
 * we pass the endpoint explicitly, as Neon documents: options='endpoint=<endpoint-id>'.
 * See https://neon.com/sni
 */
class NeonPostgresConnector extends PostgresConnector
{
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);
        $host = (string) ($config['host'] ?? '');

        if (str_ends_with($host, '.neon.tech') && ! str_contains($dsn, 'options=')) {
            // The first host label, including any "-pooler" suffix, must match what SNI would send.
            $endpoint = explode('.', $host)[0];
            $dsn .= ";options='endpoint={$endpoint}'";
        }

        return $dsn;
    }
}
