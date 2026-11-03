<?php

declare(strict_types=1);

namespace App\Libraries;

use InvalidArgumentException;

/**
 * Standard RFC 6238 Time-based One-Time Password (TOTP) implementation.
 * Zero external dependencies.
 */
class TotpService
{
    protected const BASE32_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    protected int $timeStep;
    protected int $digits;

    public function __construct(int $timeStep = 30, int $digits = 6)
    {
        $this->timeStep = $timeStep;
        $this->digits = $digits;
    }

    /**
     * Generate a cryptographically secure random Base32 secret key.
     */
    public function generateSecret(int $length = 16): string
    {
        $secret = '';
        $maxIndex = strlen(self::BASE32_CHARS) - 1;

        for ($i = 0; $i < $length; $i++) {
            $secret .= self::BASE32_CHARS[random_int(0, $maxIndex)];
        }

        return $secret;
    }

    /**
     * Calculate TOTP code for a given timestamp.
     */
    public function getOtp(string $secret, ?int $timestamp = null): string
    {
        $timestamp = $timestamp ?? time();
        $counter = (int) floor($timestamp / $this->timeStep);

        $binaryKey = $this->base32Decode($secret);
        $binaryCounter = pack('N*', 0) . pack('N*', $counter);

        $hash = hash_hmac('sha1', $binaryCounter, $binaryKey, true);
        $offset = ord($hash[19]) & 0x0f;

        $binaryVal = ((ord($hash[$offset]) & 0x7f) << 24)
            | ((ord($hash[$offset + 1]) & 0xff) << 16)
            | ((ord($hash[$offset + 2]) & 0xff) << 8)
            | (ord($hash[$offset + 3]) & 0xff);

        $otp = $binaryVal % (10 ** $this->digits);

        return str_pad((string) $otp, $this->digits, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a 6-digit TOTP code with time discrepancy tolerance.
     * Default tolerance is 1 step before or after (±30 seconds).
     */
    public function verify(string $secret, string $code, int $discrepancy = 1, ?int $timestamp = null): bool
    {
        $code = trim($code);
        if (strlen($code) !== $this->digits || ! ctype_digit($code)) {
            return false;
        }

        $timestamp = $timestamp ?? time();
        $currentTimeSlice = (int) floor($timestamp / $this->timeStep);

        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $checkTime = ($currentTimeSlice + $i) * $this->timeStep;
            $calculated = $this->getOtp($secret, $checkTime);

            if (hash_equals($calculated, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get otpauth:// URI for authenticator apps (Google Authenticator, Authy, etc.).
     */
    public function getOtpAuthUri(string $company, string $account, string $secret): string
    {
        $companyEncoded = rawurlencode($company);
        $accountEncoded = rawurlencode($account);

        return sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&algorithm=SHA1&digits=%d&period=%d',
            $companyEncoded,
            $accountEncoded,
            $secret,
            $companyEncoded,
            $this->digits,
            $this->timeStep
        );
    }

    /**
     * Format secret into readable chunks (e.g. ABCD EFGH JKLM NPQR).
     */
    public function formatSecret(string $secret): string
    {
        return implode(' ', str_split($secret, 4));
    }

    /**
     * Decode a Base32 string to binary bytes.
     */
    public function base32Decode(string $b32): string
    {
        $b32 = strtoupper(str_replace([' ', '-'], '', $b32));
        $binary = '';

        for ($i = 0, $len = strlen($b32); $i < $len; $i++) {
            $char = $b32[$i];
            $pos = strpos(self::BASE32_CHARS, $char);

            if ($pos === false) {
                continue; // Ignore padding or unknown chars
            }

            $binary .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }

        $bytes = '';
        $binaryLen = strlen($binary);

        for ($i = 0; $i + 8 <= $binaryLen; $i += 8) {
            $bytes .= chr((int) bindec(substr($binary, $i, 8)));
        }

        return $bytes;
    }
}

