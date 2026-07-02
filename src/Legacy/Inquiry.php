<?php

declare(strict_types=1);

namespace Kount\Legacy;

use Kount\Exception\InvalidArgumentException;
use Kount\Exception\UnsupportedFeatureException;
use Kount\Models\Components\K360commonV1Transaction;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\Person;

/**
 * Legacy-RIS style request for consumers migrating from
 * Kount/kount-ris-php-sdk. Familiar fluent setters are translated into a
 * Payments Fraud 2.0 OrderPostBody; legacy-only capabilities throw
 * UnsupportedFeatureException instead of silently doing nothing.
 */
final class Inquiry
{
    private ?string $sessionId = null;

    private ?string $orderNumber = null;

    private ?string $email = null;

    private ?int $totalInCents = null;

    private ?string $currency = null;

    private ?string $ipAddress = null;

    /**
     * Legacy RIS session id -> deviceSessionId (must stay unique for at
     * least 30 days).
     */
    public function setSessionId(string $sessionId): self
    {
        $this->sessionId = $sessionId;

        return $this;
    }

    /**
     * Legacy merchant order number -> merchantOrderId.
     */
    public function setOrderNumber(string $orderNumber): self
    {
        $this->orderNumber = $orderNumber;

        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Order total in the smallest currency unit (cents), as in legacy RIS.
     */
    public function setTotal(int $totalInCents): self
    {
        if ($totalInCents < 0) {
            throw new InvalidArgumentException('Order total must not be negative (the API expects a natural number).');
        }
        $this->totalInCents = $totalInCents;

        return $this;
    }

    /**
     * ISO-4217 currency code, e.g. "EUR".
     */
    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function setIpAddress(string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }

    /**
     * @deprecated Khash payment encoding does not exist in Payments Fraud 2.0.
     */
    public function setKhashPaymentEncoding(bool $enabled = true): never
    {
        throw new UnsupportedFeatureException(
            'Khash payment encoding is a legacy RIS feature with no Payments Fraud 2.0 equivalent. '
            . 'Send payment data via the typed OrderPostBody transactions instead (see docs/MIGRATION.md).',
        );
    }

    /**
     * @deprecated Masked payment tokens (MASK) are a legacy RIS feature.
     */
    public function setPaymentMasked(string $maskedValue): never
    {
        throw new UnsupportedFeatureException(
            'Masked payment tokens (MASK) are a legacy RIS feature with no Payments Fraud 2.0 equivalent. '
            . 'Send payment data via the typed OrderPostBody transactions instead (see docs/MIGRATION.md).',
        );
    }

    public function toOrderPostBody(): OrderPostBody
    {
        if ($this->orderNumber === null || trim($this->orderNumber) === '') {
            throw new InvalidArgumentException('setOrderNumber() is required before processing an Inquiry.');
        }

        if ($this->sessionId === null || trim($this->sessionId) === '') {
            throw new InvalidArgumentException('setSessionId() is required before processing an Inquiry.');
        }

        $transactions = null;
        if ($this->totalInCents !== null || $this->currency !== null || $this->email !== null) {
            $transactions = [
                new K360commonV1Transaction(
                    orderTotal: $this->totalInCents !== null ? (string) $this->totalInCents : null,
                    currency: $this->currency,
                    billedPerson: $this->email !== null ? new Person(emailAddress: $this->email) : null,
                ),
            ];
        }

        return new OrderPostBody(
            merchantOrderId: $this->orderNumber,
            deviceSessionId: $this->sessionId,
            userIp: $this->ipAddress,
            transactions: $transactions,
        );
    }
}
