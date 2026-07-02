<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum SourceCrm: string
{
    case SourceCrmAuthnet = 'SOURCE_CRM_AUTHNET';
    case SourceCrmBraintree = 'SOURCE_CRM_BRAINTREE';
    case SourceCrmChargify = 'SOURCE_CRM_CHARGIFY';
    case SourceCrmCloud7 = 'SOURCE_CRM_CLOUD7';
    case SourceCrmInfusionsoft = 'SOURCE_CRM_INFUSIONSOFT';
    case SourceCrmKonnektive = 'SOURCE_CRM_KONNEKTIVE';
    case SourceCrmKountCommand = 'SOURCE_CRM_KOUNT_COMMAND';
    case SourceCrmLimeLight = 'SOURCE_CRM_LIME_LIGHT';
    case SourceCrmNmi = 'SOURCE_CRM_NMI';
    case SourceCrmOrderapi2 = 'SOURCE_CRM_ORDERAPI2';
    case SourceCrmRebilly = 'SOURCE_CRM_REBILLY';
    case SourceCrmRocketgate = 'SOURCE_CRM_ROCKETGATE';
    case SourceCrmShopify = 'SOURCE_CRM_SHOPIFY';
    case SourceCrmStripe = 'SOURCE_CRM_STRIPE';
}
