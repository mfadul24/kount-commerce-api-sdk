<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class K360commonV1Payment
{
    /**
     * Payment Type submitted by merchant:
     *
     * APAY - Apple Pay
     * CARD - Card
     * CREDIT_CARD - Credit Card
     * DEBIT_CARD - Debit Card
     * PYPL - PayPal
     * CHEK - Check
     * NONE - None
     * TOKEN - Token provided from payment processor
     * GDMP - Green Dot Money Pack
     * GOOG - Google Checkout
     * BLML - Bill Me Later
     * GIFT - Gift Card
     * BPAY - BPAY
     * NETELLER - Neteller
     * GIROPAY - GiroPay
     * ELV - ELV
     * MERCADE_PAGO - Mercade Pago
     * SEPA - Single Euro Payments Area
     * INTERAC - Interac
     * CARTE_BLEUE - Carte Bleue
     * POLI - POLi
     * SKRILL - Skrill/Moneybookers
     * SOFORT - Sofort
     * AMZN - Amazon Pay
     * SAMPAY - Samsung Pay
     * ALIPAY - AliPay
     * WCPAY - WeChat Pay
     * CRYPTO - Crypto Payments
     * KLARNA - Klarna
     * AFTRPAY - Afterpay
     * AFFIRM - Affirm
     * SPLIT - Splitit
     * FBPAY - Facebook Pay
     * CASH - Cash Payment
     *
     * @var ?string $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?string $type = null;

    /**
     * The payment token submitted by the merchant for the order (credit card, payer ID, routing/transit, MICR, and account number).
     *
     * The payment token is hashed with salted SHA256.
     * If paymentType is set to "NONE" then the paymentToken value should be left empty.
     * POST-AUTH CALLS ONLY – If the credit card information is not available and a tokenized value is returned from the payment processor, set paymentType="TOKEN" and send the token returned from the payment processor in the paymentToken field.
     *
     * @var ?string $paymentToken
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('paymentToken')]
    public ?string $paymentToken = null;

    /**
     * The Bank Identification Number. Made up of the first six or eight digits of a credit or debit card.
     *
     * @var ?string $bin
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('bin')]
    public ?string $bin = null;

    /**
     * The last 4 digits of the payment token.
     *
     * @var ?string $last4
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('last4')]
    public ?string $last4 = null;

    /**
     *
     * @var ?string $cardBrand
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('cardBrand')]
    public ?string $cardBrand = null;

    /**
     *
     * @var ?string $issuingOrganization
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('issuingOrganization')]
    public ?string $issuingOrganization = null;

    /**
     *
     * @var ?int $expirationMonth
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('expirationMonth')]
    public ?int $expirationMonth = null;

    /**
     *
     * @var ?int $expirationYear
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('expirationYear')]
    public ?int $expirationYear = null;

    /**
     * @param  ?string  $type
     * @param  ?string  $paymentToken
     * @param  ?string  $bin
     * @param  ?string  $last4
     * @param  ?string  $cardBrand
     * @param  ?string  $issuingOrganization
     * @param  ?int  $expirationMonth
     * @param  ?int  $expirationYear
     * @phpstan-pure
     */
    public function __construct(?string $type = null, ?string $paymentToken = null, ?string $bin = null, ?string $last4 = null, ?string $cardBrand = null, ?string $issuingOrganization = null, ?int $expirationMonth = null, ?int $expirationYear = null)
    {
        $this->type = $type;
        $this->paymentToken = $paymentToken;
        $this->bin = $bin;
        $this->last4 = $last4;
        $this->cardBrand = $cardBrand;
        $this->issuingOrganization = $issuingOrganization;
        $this->expirationMonth = $expirationMonth;
        $this->expirationYear = $expirationYear;
    }
}
