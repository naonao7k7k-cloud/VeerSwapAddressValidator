# VeerSwapAddressValidator

## Description

VeerSwapAddressValidator is a lightweight, zero-dependency security utility that provides offline multi-chain cryptocurrency address format validation (BTC, EVM, SOL, TRX, XRP, XLM, TON, LTC) and destination-tag / memo requirement detection for checkout and payout tracking workflows.

Key properties:
- **100% offline**: Zero external HTTP requests and zero data sent outside your instance.
- **Multi-chain format rules**: Detects wrong-network address mismatches (e.g., ERC-20 `0x...` pasted into a TRC-20 `T...` or Bitcoin Bech32 field).
- **Destination Tag / Memo awareness**: Flags networks (`XRP`, `XLM`, `TON`, `ATOM`, `EOS`, `HBAR`) where omitting a tag or memo causes failed exchange deposits.

Maintained by [VeerSwap](https://veerswap.com/).

## Usage

```php
use Piwik\Plugins\VeerSwapAddressValidator\VeerSwapAddressValidator;

$isValid = VeerSwapAddressValidator::validateAddress('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', 'BTC');
$needsMemo = VeerSwapAddressValidator::requiresMemo('XRP');
```

## License

MIT
