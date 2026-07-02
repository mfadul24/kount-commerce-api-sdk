<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum ListFieldTypePF: string
{
    case PfDeviceId = 'PF_DEVICE_ID';
    case PfUserIpAddress = 'PF_USER_IP_ADDRESS';
    case PfPaymentToken = 'PF_PAYMENT_TOKEN';
    case PfBillingAddress = 'PF_BILLING_ADDRESS';
    case PfShippingAddress = 'PF_SHIPPING_ADDRESS';
    case PfDeviceCountry = 'PF_DEVICE_COUNTRY';
    case PfBillingEmail = 'PF_BILLING_EMAIL';
    case PfShippingEmail = 'PF_SHIPPING_EMAIL';
    case PfUserId = 'PF_USER_ID';
    case PfUsername = 'PF_USERNAME';
    case PfIpOrg = 'PF_IP_ORG';
    case PfCustomerName = 'PF_CUSTOMER_NAME';
    case PfCustomerId = 'PF_CUSTOMER_ID';
    case PfBillingPhone = 'PF_BILLING_PHONE';
    case PfShippingPhone = 'PF_SHIPPING_PHONE';
    case PfBinPlusFour = 'PF_BIN_PLUS_FOUR';
    case PfProductCategory = 'PF_PRODUCT_CATEGORY';
    case PfProductSku = 'PF_PRODUCT_SKU';
}
