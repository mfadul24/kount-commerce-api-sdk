<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum ListFieldTypeIDP: string
{
    case IdpUserId = 'IDP_USER_ID';
    case IdpUserType = 'IDP_USER_TYPE';
    case IdpUsername = 'IDP_USERNAME';
    case IdpSessionId = 'IDP_SESSION_ID';
    case IdpEmail = 'IDP_EMAIL';
    case IdpPhone = 'IDP_PHONE';
    case IdpApplicantAddress = 'IDP_APPLICANT_ADDRESS';
    case IdpCustomerIdentifier = 'IDP_CUSTOMER_IDENTIFIER';
    case IdpDeviceId = 'IDP_DEVICE_ID';
    case IdpUserIpAddress = 'IDP_USER_IP_ADDRESS';
    case IdpDeviceCountry = 'IDP_DEVICE_COUNTRY';
    case IdpIpOrg = 'IDP_IP_ORG';
}
