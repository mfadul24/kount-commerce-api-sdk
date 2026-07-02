<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum ListFieldTypeAP: string
{
    case ApUserId = 'AP_USER_ID';
    case ApUsername = 'AP_USERNAME';
    case ApUserType = 'AP_USER_TYPE';
    case ApEmail = 'AP_EMAIL';
    case ApUrl = 'AP_URL';
    case ApSessionId = 'AP_SESSION_ID';
    case ApDeviceId = 'AP_DEVICE_ID';
    case ApUserIpAddress = 'AP_USER_IP_ADDRESS';
    case ApDeviceCountry = 'AP_DEVICE_COUNTRY';
    case ApIpOrg = 'AP_IP_ORG';
    case ApBrowser = 'AP_BROWSER';
    case ApDeviceResolution = 'AP_DEVICE_RESOLUTION';
    case ApCarrier = 'AP_CARRIER';
    case ApOperatingSystem = 'AP_OPERATING_SYSTEM';
}
