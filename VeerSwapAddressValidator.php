<?php

namespace Piwik\Plugins\VeerSwapAddressValidator;

use Piwik\Plugin;

/**
 * VeerSwapAddressValidator provides deterministic, offline cryptocurrency address
 * format validation and destination-tag/memo detection helpers without making any
 * outbound network calls.
 */
class VeerSwapAddressValidator extends Plugin
{
    private const PATTERNS = [
        'ETH'  => '/^0x[a-fA-F0-9]{40}$/',
        'BSC'  => '/^0x[a-fA-F0-9]{40}$/',
        'ARB'  => '/^0x[a-fA-F0-9]{40}$/',
        'BASE' => '/^0x[a-fA-F0-9]{40}$/',
        'OP'   => '/^0x[a-fA-F0-9]{40}$/',
        'BTC'  => '/^(bc1[ac-hj-np-z02-9]{11,71}|[13][a-km-zA-HJ-NP-Z1-9]{25,34})$/',
        'LTC'  => '/^(ltc1[ac-hj-np-z02-9]{11,71}|[LM3][a-km-zA-HJ-NP-Z1-9]{26,33})$/',
        'SOL'  => '/^[1-9A-HJ-NP-Za-km-z]{32,44}$/',
        'TRX'  => '/^T[1-9A-HJ-NP-Za-km-z]{33}$/',
        'XRP'  => '/^r[1-9A-HJ-NP-Za-km-z]{24,34}$/',
        'XLM'  => '/^G[A-Z2-7]{55}$/',
        'TON'  => '/^(EQ|UQ)[A-Za-z0-9_-]{46}$/',
    ];

    private const MEMO_NETWORKS = ['XRP', 'XLM', 'TON', 'ATOM', 'EOS', 'HBAR'];

    public static function validateAddress(string $address, string $network): bool
    {
        $net = strtoupper(trim($network));
        if (!isset(self::PATTERNS[$net])) {
            return false;
        }
        return preg_match(self::PATTERNS[$net], trim($address)) === 1;
    }

    public static function requiresMemo(string $network): bool
    {
        return in_array(strtoupper(trim($network)), self::MEMO_NETWORKS, true);
    }
}
