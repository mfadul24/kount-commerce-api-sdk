<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum ListFieldTypeAPP: string
{
    case AppDeviceCountry = 'APP_DEVICE_COUNTRY';
    case AppOriginEmail = 'APP_ORIGIN_EMAIL';
    case AppDestinationEmail = 'APP_DESTINATION_EMAIL';
    case AppOriginCustomerId = 'APP_ORIGIN_CUSTOMER_ID';
    case AppDestinationCustomerId = 'APP_DESTINATION_CUSTOMER_ID';
    case AppOriginAccountNumber = 'APP_ORIGIN_ACCOUNT_NUMBER';
    case AppDestinationAccountNumber = 'APP_DESTINATION_ACCOUNT_NUMBER';
    case AppOriginFirstName = 'APP_ORIGIN_FIRST_NAME';
    case AppDestinationFirstName = 'APP_DESTINATION_FIRST_NAME';
    case AppOriginBusinessId = 'APP_ORIGIN_BUSINESS_ID';
    case AppDestinationBusinessId = 'APP_DESTINATION_BUSINESS_ID';
    case AppOriginBusinessName = 'APP_ORIGIN_BUSINESS_NAME';
    case AppDestinationBusinessName = 'APP_DESTINATION_BUSINESS_NAME';
    case AppOriginPhoneNumber = 'APP_ORIGIN_PHONE_NUMBER';
    case AppDestinationPhoneNumber = 'APP_DESTINATION_PHONE_NUMBER';
    case AppOriginGovernmentId = 'APP_ORIGIN_GOVERNMENT_ID';
    case AppDestinationGovernmentId = 'APP_DESTINATION_GOVERNMENT_ID';
    case AppDestinationAccountKey = 'APP_DESTINATION_ACCOUNT_KEY';
}
