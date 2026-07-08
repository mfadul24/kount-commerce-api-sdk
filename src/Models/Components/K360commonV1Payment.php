<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class K360commonV1Payment
{
    /**
     * @phpstan-pure
     */
    public function __construct(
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
         */
        #[SerializedName('type')]
        public ?string $type = null,
        /**
         * The payment token submitted by the merchant for the order (credit card, payer ID, routing/transit, MICR, and account number).
         *
         * The payment token is hashed with salted SHA256.
         * If paymentType is set to "NONE" then the paymentToken value should be left empty.
         * POST-AUTH CALLS ONLY – If the credit card information is not available and a tokenized value is returned from the payment processor, set paymentType="TOKEN" and send the token returned from the payment processor in the paymentToken field.
         */
        #[SerializedName('paymentToken')]
        public ?string $paymentToken = null,
        /**
         * The Bank Identification Number. Made up of the first six or eight digits of a credit or debit card.
         */
        #[SerializedName('bin')]
        public ?string $bin = null,
        /**
         * The last 4 digits of the payment token.
         */
        #[SerializedName('last4')]
        public ?string $last4 = null,
        #[SerializedName('cardBrand')]
        public ?string $cardBrand = null,
        #[SerializedName('issuingOrganization')]
        public ?string $issuingOrganization = null,
        #[SerializedName('expirationMonth')]
        public ?int $expirationMonth = null,
        #[SerializedName('expirationYear')]
        public ?int $expirationYear = null
    ) {
    }
}
