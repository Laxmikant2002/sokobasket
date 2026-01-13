<?php

/*
|--------------------------------------------------------------------------
| Load The Cached Routes
|--------------------------------------------------------------------------
|
| Here we will decode and unserialize the RouteCollection instance that
| holds all of the route information for an application. This allows
| us to instantaneously load the entire route map into the router.
|
*/

app('router')->setCompiledRoutes(
    array (
  'compiled' => 
  array (
    0 => false,
    1 => 
    array (
      '/_debugbar/open' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.openhandler',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_debugbar/assets/stylesheets' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.assets.css',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_debugbar/assets/javascript' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.assets.js',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_debugbar/queries/explain' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.queries.explain',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/bkash/payment' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'generated::wYLRZsKw77rdvxcq',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/bkash/create-payment' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'bkash-create-payment',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/bkash/callback' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'bkash-callBack',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/bkash/refund' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'bkash-refund',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/bkash/refund/status' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'bkash-refund-status',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/sanctum/csrf-cookie' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'sanctum.csrf-cookie',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_ignition/health-check' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'ignition.healthCheck',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_ignition/execute-solution' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'ignition.executeSolution',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/_ignition/update-config' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'ignition.updateConfig',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/payment/senangpay-webhook' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.senangpay.webhook',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/payment/stripe/webhook' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.stripe.webhook',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/chat' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'generated::PI17oAbg3IDFetTI',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/login' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'login',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/refresh-token' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'generated::wrgG9qvb0QalITKZ',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/login' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password/otp-phone' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.generated::nSoaqLPuatRtuIDp',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password/otp-email' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.generated::YDsyksvY8P8s4ex4',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password/verify-phone' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.generated::VLGyyYVc4rb9SYgA',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password/verify-email' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.generated::C1n3VShq7QUf7dK7',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/forgot-password/reset-password' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.forgot-password.generated::POuBcOLk3wRSvAPU',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/otp-phone' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/otp-email' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::9N8oURFtqFhJhBBn',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/verify-phone' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::EEAvns7lm0qEhFUj',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/verify-email' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::Vz9LryqvP0BX2Rjg',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/register' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::EFUj2dbFZNX5RaZF',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/login-verify' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::4tRnkz3C1JXticIh',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/signup/register-validation' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.signup.generated::ohcLR60RPPR6DTaO',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/logout' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.generated::OYmALjIxIMYSyrB7',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/delete-account' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.generated::8RgPBluwOzGauQoH',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/auth/authcheck' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'auth.generated::QCI2RiFISakQqIJd',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/profile' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'profile.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'profile.generated::9yiP8zxj6xeei4WF',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/profile/change-password' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'profile.generated::L8X0c7diTPZoe54T',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/profile/change-image' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'profile.generated::9VeBlInrPfS35OO7',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/timezone' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.timezone.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/total-sales' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/total-orders' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::FIEJ5l944e7moO2k',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/total-customers' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::1DYWaoRn7IrwF4BF',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/total-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::z4QgPSHe8rcPkOAr',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/order-statistics' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::imPLthmTp3RFzgf8',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/sales-summary' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::vbs9PDHOw4LSH4kB',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/order-summary' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::qXaYkXYukhCO4Kqq',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/customer-states' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::NA691xH04QQCk0ed',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/top-customers' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::F6EFg2LA4qjMc0Fa',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/dashboard/top-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.dashboard.generated::dhfdNNbGRmDdi1MF',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/company' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.company.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.company.generated::K5lmxRSA1waNyzui',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/site' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.site.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.site.generated::3U4V0tZGR3wPZUkd',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/theme' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.theme.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.theme.generated::O8sTalQUqOfEaf2F',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/analytic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic.generated::kzFqO6NUnmM2xHQp',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/mail' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.mail.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.mail.generated::6C6Zx5aoLhYP4Irh',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/shipping-setup' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.shipping-setup.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.shipping-setup.generated::rvJEUBPaldZNwya2',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/order-area' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.order-area.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.order-area.generated::o28cJ6o9OtWaVCwh',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/currency' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.currency.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.currency.generated::tEM7GY3auoMzcGi9',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/tax' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.tax.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.tax.generated::oAsCBv1NTb9tN99c',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/product-category' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::Vli7PHq40bRv8OzZ',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/product-category/depth-tree' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::KWXLvEuBrPzlE37P',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/product-brand' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-brand.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-brand.generated::aKZQTyQF07G2ox4N',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/supplier' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.supplier.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.supplier.generated::NfqNUU5sOcUXcT2r',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/otp' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.otp.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.otp.generated::qE5ycvbJseSugNFT',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/social-media' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.social-media.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.social-media.generated::zrnF2iYt1g3pFWm2',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/sms-gateway' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.sms-gateway.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.sms-gateway.generated::NplfmdO2sjwlWYqc',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/slider' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.slider.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.slider.generated::tvgiHTjlBlKe5wY1',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/language' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::wKuu9Sl7t3sHAFqZ',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/language/file-text/store' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::sco5DtjiSwlM92xJ',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/cookies' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.cookies.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.cookies.generated::NaIFx9KQtlbk2ptx',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/page' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.page.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.page.generated::4GtXONMBzO9TCWCD',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/license' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.license.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.license.generated::33icjEo6BhQh4Xs7',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/menu-section' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-section.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/menu-template' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-template.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-template.generated::z6kLnAdwCDrLF4E1',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/product-attribute' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute.generated::aNE9sMT38zqROljB',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/unit' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.unit.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.unit.generated::ZQNDEUYwk9SRdsca',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/barcode' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.barcode.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/payment-gateway' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.payment-gateway.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.payment-gateway.generated::0rf26Nf7UE0m00AY',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/notification' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.notification.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.notification.generated::IFac87wi1SBNOoJ4',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/role' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.role.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.role.generated::tagr4yKyXShapswV',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/benefit' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.benefit.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.benefit.generated::OPQftuGHiAKjAuHH',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/notification-alert' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.notification-alert.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.notification-alert.generated::PyYSYZeCRL53tkP0',
          ),
          1 => NULL,
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/return-reason' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.return-reason.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.return-reason.generated::8KtcLoqzsnNBnXAE',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/setting/outlet' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.outlet.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.outlet.generated::f5W49qUMQKi5MlgU',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/product' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::myqICA4dqBXGAeIB',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/country-code' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.country-code.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/administrator' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::yMOinFfX4AEojcYt',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/customer' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::WjoivjHi1VNnzfCd',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/employee' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::QeuRXS6dGMoW2xUG',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/promotion' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::7bZO3w2S9Ltc37R8',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/product-section' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::POitJBTIfVlhIjRh',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/transaction' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.transaction.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/transaction/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.transaction.generated::vEpTrOzCQNpcJVIB',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/sales-report' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.sales-report.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/sales-report/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.sales-report.generated::TypXex0XatPrJQzl',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/credit-balance-report' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.credit-balance-report.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/credit-balance-report/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.credit-balance-report.generated::ewU41DUSgVPPdZbM',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/push-notification' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.push-notification.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.push-notification.generated::9HE6KxA5gRM3b348',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/users' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.users.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/coupon' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.generated::aIq3ZPxNU7bv0k7Y',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/purchase' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::5mufN9cW5iLMC4DL',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/stock' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.stock.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/stock/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.stock.generated::DZuW6C2dszoAHEZR',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/return-order' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::EPZMX7uHhd8uIIcP',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/damage' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::AOLt36eoT9gaacaq',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/online-order' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/products-report' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.products-report.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/products-report/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.products-report.generated::aN2rkk4cgJFcHQKJ',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/pos-order' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/pos' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.pos.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/return-and-refund' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-and-refund.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/return-and-refund/export' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-and-refund.generated::g4xRwgZXtflJT19s',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/admin/subscriber' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.subscriber.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/setting' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.setting.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/country-code' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.country-code.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/address' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.address.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.address.generated::ktffRwQgalKSeYyA',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/language' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.language.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/slider' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.slider.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product-category' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-category.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product-category/tree' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-category.generated::r3yOHrQ7n4fp8u2w',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product/popular-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::ZlSaGNUbtfQj0PU5',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product/flash-sale-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::50fcTqhZbYvFhOWo',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product/category-wise-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::CtMMvJrqLS1zyt5i',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product/offer-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::tAeS91wnX9SARVA4',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product/wishlist-products' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::66AaBEDaq1Bx2XSQ',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/page' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.page.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/promotion' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.promotion.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product-section' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.productSection.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product-brand' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-brand.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/benefit' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.benefit.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/wishlist' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.wishlist.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/wishlist/toggle' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.wishlist.generated::by0B8lCIc0a8Ge8v',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/coupon' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.coupon.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/coupon/coupon-checking' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.coupon.generated::hbkM3beIYNZSoU7L',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/payment-gateway' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.payment-gateway.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/order-area' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.order-area.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/order' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.order.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.order.generated::urRLwPuvEPy56uoF',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/device-token/web' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.device-token.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/device-token/mobile' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.device-token.generated::CzuK6ctWDDZ9pEym',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/subscriber' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.subscriber.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/return-reason' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.return-reason.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/return-order' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.return-order.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/overview/total-orders' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.overview.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/overview/total-complete-orders' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.overview.generated::bBOxId8uXt6qliM1',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/overview/total-return-orders' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.overview.generated::LAP1JW43Vl4PBsZ6',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/overview/wallet-balance' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.overview.generated::gLjQbrpYoDZ8HNIR',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/product-review' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-review.',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/cookies' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.cookies.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.cookies.generated::fbWfaJcRN76whHbb',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/api/frontend/outlet' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.outlet.',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.index',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/requirement' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.requirement',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/permission' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.permission',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/license' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.license',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'installer.licenseStore',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/site' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.site',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'installer.siteStore',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/database' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.database',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'installer.databaseStore',
          ),
          1 => NULL,
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/final' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.final',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/install/final-store' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'installer.finalStore',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      '/' => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'home',
          ),
          1 => NULL,
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
    ),
    2 => 
    array (
      0 => '{^(?|/_debugbar/c(?|lockwork/([^/]++)(*:39)|ache/([^/]++)(?:/([^/]++))?(*:73))|/bkash/search/([^/]++)(*:103)|/api/(?|admin/(?|s(?|etting/(?|analytic(?|/(?|show/([^/]++)(*:170)|([^/]++)(?|(*:189)))|\\-section/([^/]++)(?|(*:220)|/([^/]++)(?|(*:240))))|o(?|rder\\-area/([^/]++)(?|(*:277))|utlet/(?|show/([^/]++)(*:308)|([^/]++)(?|(*:327))))|currency/(?|show/([^/]++)(*:363)|([^/]++)(?|(*:382)))|tax/(?|show/([^/]++)(*:412)|([^/]++)(?|(*:431)))|p(?|roduct\\-(?|category/(?|show/([^/]++)(*:481)|([^/]++)(?|(*:500))|ancestors\\-and\\-self/([^/]++)(*:538)|tree(*:550))|brand/(?|show/([^/]++)(*:581)|([^/]++)(?|(*:600)))|attribute(?|/(?|show/([^/]++)(*:639)|([^/]++)(?|(*:658)))|\\-option/([^/]++)(?|(*:688)|/(?|show/([^/]++)(*:713)|([^/]++)(?|(*:732)))|(*:742))))|age/(?|show/([^/]++)(*:773)|([^/]++)(?|(*:792)))|ermission/([^/]++)(?|(*:823)))|s(?|upplier/(?|show/([^/]++)(*:861)|([^/]++)(?|(*:880)))|lider/(?|show/([^/]++)(*:912)|([^/]++)(?|(*:931))))|language/(?|show/([^/]++)(*:967)|update/([^/]++)(*:990)|([^/]++)(*:1006)|file\\-(?|list/([^/]++)(*:1037)|text(*:1050)))|menu\\-template/(?|show/([^/]++)(*:1092)|([^/]++)(?|(*:1112)))|unit/(?|show/([^/]++)(*:1144)|([^/]++)(?|(*:1164)))|r(?|ole/(?|show/([^/]++)(*:1199)|([^/]++)(?|(*:1219)))|eturn\\-reason/(?|show/([^/]++)(*:1260)|([^/]++)(?|(*:1280))))|benefit/(?|show/([^/]++)(*:1316)|([^/]++)(?|(*:1336))))|ubscriber/(?|([^/]++)(*:1369)|export(*:1384)|send\\-email(*:1404)))|p(?|ro(?|duct(?|/(?|show/([^/]++)(*:1448)|pos\\-product/([^/]++)(*:1478)|([^/]++)(?|(*:1498))|upload\\-image/([^/]++)(*:1530)|delete\\-image/([^/]++)/([^/]++)(*:1570)|export(*:1585)|generate\\-sku(*:1607)|s(?|hipping\\-and\\-return/([^/]++)(*:1649)|imple\\-product(*:1672)|eo/([^/]++)(?|(*:1695)|/update(*:1711)))|offer/([^/]++)(*:1736)|purchasable\\-product(*:1765)|v(?|ariation/(?|([^/]++)(?|(*:1801)|/(?|tree(?|(*:1821)|\\-with\\-selected(*:1846))|s(?|ingle\\-tree(*:1871)|tore(*:1884)|how/([^/]++)(*:1905))|update/([^/]++)(*:1930)|destroy/([^/]++)(*:1955)))|ancestors\\-and\\-self/([^/]++)(*:1995))|ideo/([^/]++)(?|(*:2021)|/([^/]++)(?|(*:2042))))|initial\\-variation/([^/]++)(*:2081)|children\\-variation/([^/]++)(*:2118)|ancestors\\-and\\-self\\-id/([^/]++)(*:2160))|\\-section/(?|show/([^/]++)(*:2196)|([^/]++)(?|(*:2216))|export(*:2232)|product/([^/]++)(?|(*:2260)|/([^/]++)(*:2278))))|motion/(?|show/([^/]++)(*:2313)|([^/]++)(?|(*:2333))|export(*:2349)|change\\-image/([^/]++)(*:2380)|product/([^/]++)(?|(*:2408)|/([^/]++)(*:2426))))|u(?|sh\\-notification/(?|show/([^/]++)(*:2475)|([^/]++)(*:2492)|export(*:2507))|rchase/(?|show/([^/]++)(*:2540)|edit/([^/]++)(*:2562)|update/([^/]++)(*:2586)|([^/]++)(*:2603)|export(*:2618)|download\\-attachment/([^/]++)(*:2656)|payment/(?|([^/]++)(?|(*:2687))|download\\-attachment/([^/]++)(*:2726)|([^/]++)/([^/]++)(*:2752))))|os\\-order/(?|show/([^/]++)(*:2790)|([^/]++)(*:2807)|export(*:2822)|change\\-(?|status/([^/]++)(*:2857)|payment\\-status/([^/]++)(*:2890))))|c(?|ou(?|ntry\\-code/(?|show/([^/]++)(*:2938)|calling\\-code/([^/]++)(*:2969))|pon/(?|show/([^/]++)(*:2999)|([^/]++)(?|(*:3019))|export(*:3035)))|ustomer/(?|show/([^/]++)(*:3070)|([^/]++)(?|(*:3090))|export(*:3106)|change\\-(?|password/([^/]++)(*:3143)|image/([^/]++)(*:3166))|my\\-order/([^/]++)(*:3194)|address/(?|([^/]++)(*:3222)|show/([^/]++)/([^/]++)(*:3253)|([^/]++)(?|(*:3273)|/([^/]++)(?|(*:3294))))))|administrator/(?|show/([^/]++)(*:3338)|([^/]++)(?|(*:3358))|export(*:3374)|change\\-(?|password/([^/]++)(*:3411)|image/([^/]++)(*:3434))|my\\-order/([^/]++)(*:3462)|address/(?|([^/]++)(*:3490)|show/([^/]++)/([^/]++)(*:3521)|([^/]++)(?|(*:3541)|/([^/]++)(?|(*:3562)))))|employee/(?|show/([^/]++)(*:3600)|([^/]++)(?|(*:3620))|export(*:3636)|change\\-(?|password/([^/]++)(*:3673)|image/([^/]++)(*:3696))|my\\-order/([^/]++)(*:3724)|address/(?|([^/]++)(*:3752)|show/([^/]++)/([^/]++)(*:3783)|([^/]++)(?|(*:3803)|/([^/]++)(?|(*:3824)))))|my\\-order/show/([^/]++)/([^/]++)(*:3869)|return\\-(?|order/(?|show/([^/]++)(*:3911)|edit/([^/]++)(*:3933)|update/([^/]++)(*:3957)|([^/]++)(*:3974)|export(*:3989)|download\\-attachment/([^/]++)(*:4027))|and\\-refund/(?|show/([^/]++)(*:4065)|change\\-status/([^/]++)(*:4097)))|damage/(?|show/([^/]++)(*:4131)|edit/([^/]++)(*:4153)|update/([^/]++)(*:4177)|([^/]++)(*:4194)|export(*:4209)|download\\-attachment/([^/]++)(*:4247))|online\\-order/(?|show/([^/]++)(*:4287)|([^/]++)(*:4304)|export(*:4319)|change\\-(?|status/([^/]++)(*:4354)|payment\\-status/([^/]++)(*:4387))))|frontend/(?|country\\-code/(?|show/([^/]++)(*:4441)|calling\\-code/([^/]++)(*:4472))|address/(?|show/([^/]++)(*:4506)|([^/]++)(?|(*:4526)))|language/show/([^/]++)(*:4559)|p(?|ro(?|duct(?|\\-(?|category/(?|ancestors\\-and\\-self/([^/]++)(*:4630)|show/([^/]++)(*:4652))|section/(?|show/([^/]++)(*:4686)|products/([^/]++)(*:4712))|review/(?|show/([^/]++)(*:4745)|([^/]++)(*:4762)|upload\\-image/([^/]++)(*:4793)|delete\\-image/([^/]++)/([^/]++)(*:4833)))|/(?|show(?|/([^/]++)(*:4864)|\\-with\\-trashed/([^/]++)(*:4897))|related\\-products/([^/]++)(*:4933)|initial\\-variation/([^/]++)(*:4969)|children\\-variation/([^/]++)(*:5006)|variation/ancestors\\-and\\-self/([^/]++)(*:5054)|all\\-variation/([^/]++)(*:5086)))|motion/(?|show/([^/]++)(*:5120)|products/([^/]++)(*:5146)))|age/(?|show/([^/]++)(*:5177)|page\\-info/([^/]++)(*:5205)))|order/(?|show/([^/]++)(*:5238)|change\\-status/([^/]++)(*:5270))|return\\-order/(?|request/([^/]++)(*:5313)|show/([^/]++)(*:5335))))|/payment/(?|([^/]++)/(?|pay(?|/([^/]++)(*:5386)|(*:5395))|([^/]++)/(?|success(*:5424)|fail(*:5437)|cancel(*:5452)))|successful/([^/]++)(*:5482)))/?$}sDu',
    ),
    3 => 
    array (
      39 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.clockwork',
          ),
          1 => 
          array (
            0 => 'id',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      73 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'debugbar.cache.delete',
            'tags' => NULL,
          ),
          1 => 
          array (
            0 => 'key',
            1 => 'tags',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      103 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'bkash-serach',
          ),
          1 => 
          array (
            0 => 'trxID',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      170 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic.generated::aNiZnNPbSIBfklED',
          ),
          1 => 
          array (
            0 => 'analytic',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      189 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic.generated::72njZmT3XjxfXc8F',
          ),
          1 => 
          array (
            0 => 'analytic',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic.generated::nI0ZZjrQCvHzqsWP',
          ),
          1 => 
          array (
            0 => 'analytic',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      220 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic-section.',
          ),
          1 => 
          array (
            0 => 'analytic',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic-section.generated::34BDHu9MG2ZO01SZ',
          ),
          1 => 
          array (
            0 => 'analytic',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      240 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic-section.generated::eEIuTBXU2x9kINCd',
          ),
          1 => 
          array (
            0 => 'analytic',
            1 => 'analyticSection',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.analytic-section.generated::OrYEmaP3zTSr5nZX',
          ),
          1 => 
          array (
            0 => 'analytic',
            1 => 'analyticSection',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      277 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.order-area.generated::xcx7FH3cM1CRhm4b',
          ),
          1 => 
          array (
            0 => 'orderArea',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.order-area.generated::nl2xQ9aKC8x2oiIk',
          ),
          1 => 
          array (
            0 => 'orderArea',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      308 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.outlet.generated::9imJB3EBdXr7q9zy',
          ),
          1 => 
          array (
            0 => 'outlet',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      327 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.outlet.generated::HUpMcvRZJv6ygPaK',
          ),
          1 => 
          array (
            0 => 'outlet',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.outlet.generated::ZFQR6uijmrag3uG4',
          ),
          1 => 
          array (
            0 => 'outlet',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      363 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.currency.generated::Jyo9QfuE0eYd3Pm2',
          ),
          1 => 
          array (
            0 => 'currency',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      382 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.currency.generated::5AJgRJjXDFTVoOX0',
          ),
          1 => 
          array (
            0 => 'currency',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.currency.generated::SUxVu0Ttg7I6BmSb',
          ),
          1 => 
          array (
            0 => 'currency',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      412 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.tax.generated::fvVncBlDRhjbcjXV',
          ),
          1 => 
          array (
            0 => 'tax',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      431 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.tax.generated::WxoYuOdd4qoXCxwf',
          ),
          1 => 
          array (
            0 => 'tax',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.tax.generated::Re7XTFAsWpi8aZxh',
          ),
          1 => 
          array (
            0 => 'tax',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      481 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::4BcwNZ2735G9iWjM',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      500 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::S1GgvJNdzc9i2n4Y',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::ySSvgPS7CNX03EVI',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      538 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::YaK8vK2jGwL1tV9O',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      550 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-category.generated::Xa6HPIappaA6PGrV',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      581 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-brand.generated::WIVAihPNNmkyHXI4',
          ),
          1 => 
          array (
            0 => 'productBrand',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      600 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-brand.generated::vHwPWhCvMDSYYiuT',
          ),
          1 => 
          array (
            0 => 'productBrand',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-brand.generated::hMTmgVB65yJxkajJ',
          ),
          1 => 
          array (
            0 => 'productBrand',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      639 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute.generated::lZ7arNbgAgGS2xUO',
          ),
          1 => 
          array (
            0 => 'productAttribute',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      658 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute.generated::pgAueeR0Oqulqk8B',
          ),
          1 => 
          array (
            0 => 'productAttribute',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute.generated::OprfVpVMKWx0bjLh',
          ),
          1 => 
          array (
            0 => 'productAttribute',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      688 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute-option.',
          ),
          1 => 
          array (
            0 => 'productAttribute',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      713 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute-option.generated::fyRmtrCH0JhqU4gU',
          ),
          1 => 
          array (
            0 => 'productAttribute',
            1 => 'productAttributeOption',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      732 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute-option.generated::0ntTc946gi0qpd7a',
          ),
          1 => 
          array (
            0 => 'productAttribute',
            1 => 'productAttributeOption',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute-option.generated::1X5NAGSnbO0xNeFz',
          ),
          1 => 
          array (
            0 => 'productAttribute',
            1 => 'productAttributeOption',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      742 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.product-attribute-option.generated::ZlinuAdhPVpuv58P',
          ),
          1 => 
          array (
            0 => 'productAttribute',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      773 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.page.generated::35JKgAWpOctUedgo',
          ),
          1 => 
          array (
            0 => 'page',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      792 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.page.generated::rBCLW5pbUMUZcLHK',
          ),
          1 => 
          array (
            0 => 'page',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.page.generated::eB8cMMKlXvRHT6Il',
          ),
          1 => 
          array (
            0 => 'page',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      823 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.permission.',
          ),
          1 => 
          array (
            0 => 'role',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.permission.generated::pGdrDR9eHczobxew',
          ),
          1 => 
          array (
            0 => 'role',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      861 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.supplier.generated::bCixRtTte95J5omp',
          ),
          1 => 
          array (
            0 => 'supplier',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      880 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.supplier.generated::qvtLMtasigKatbZc',
          ),
          1 => 
          array (
            0 => 'supplier',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.supplier.generated::DJRvYN7Idc3lwbhb',
          ),
          1 => 
          array (
            0 => 'supplier',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      912 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.slider.generated::TrnZhBFRmUsoiLc1',
          ),
          1 => 
          array (
            0 => 'slider',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      931 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.slider.generated::9aHnDaQdZOlYaP2X',
          ),
          1 => 
          array (
            0 => 'slider',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.slider.generated::1fjJBNSCxTZCfbaC',
          ),
          1 => 
          array (
            0 => 'slider',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      967 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::lbLJEOVQEc44XzW3',
          ),
          1 => 
          array (
            0 => 'language',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      990 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::FidADJ6g8kEWxBp5',
          ),
          1 => 
          array (
            0 => 'language',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1006 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::FNw9EbxdaS1Dq62q',
          ),
          1 => 
          array (
            0 => 'language',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1037 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::3mXLhTWgbgIwahdN',
          ),
          1 => 
          array (
            0 => 'language',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1050 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.language.generated::4KvTZko6FfHSPvyO',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1092 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-template.generated::N0mU8JB0MfXXLOF4',
          ),
          1 => 
          array (
            0 => 'menuTemplate',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1112 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-template.generated::8nwjVLsMqPBJWXRC',
          ),
          1 => 
          array (
            0 => 'menuTemplate',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.menu-template.generated::eD59AhrnaxvR1nuy',
          ),
          1 => 
          array (
            0 => 'menuTemplate',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1144 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.unit.generated::iV2BmbEwyum8YdmP',
          ),
          1 => 
          array (
            0 => 'unit',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1164 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.unit.generated::kknd8G4r3H9zvPSu',
          ),
          1 => 
          array (
            0 => 'unit',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.unit.generated::rbqAS0VsYDlCvxJT',
          ),
          1 => 
          array (
            0 => 'unit',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1199 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.role.generated::KMZtzEDBxla29S9M',
          ),
          1 => 
          array (
            0 => 'role',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1219 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.role.generated::XLCw5DluZ0lQ25LE',
          ),
          1 => 
          array (
            0 => 'role',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.role.generated::bfpeXKIKiy0dGv3Q',
          ),
          1 => 
          array (
            0 => 'role',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1260 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.return-reason.generated::9X7IbEAnIihTDLnN',
          ),
          1 => 
          array (
            0 => 'returnReason',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1280 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.return-reason.generated::NNJiJv4YZCuQFwtl',
          ),
          1 => 
          array (
            0 => 'returnReason',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.return-reason.generated::peSsQq5FQnng83n4',
          ),
          1 => 
          array (
            0 => 'returnReason',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1316 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.benefit.generated::QU8483RIOXIC9XBC',
          ),
          1 => 
          array (
            0 => 'benefit',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1336 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.benefit.generated::9ihtayfDbs4IEj8E',
          ),
          1 => 
          array (
            0 => 'benefit',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.setting.benefit.generated::Fq24dZYXU9msj1hk',
          ),
          1 => 
          array (
            0 => 'benefit',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1369 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.subscriber.generated::5F4sks3BBYxlOBaN',
          ),
          1 => 
          array (
            0 => 'subscriber',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1384 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.subscriber.generated::KpuX4Y2He0cEOWQB',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1404 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.subscriber.generated::LywdnOTK3g6Gfp5S',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1448 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::sg52o79IOs93vETv',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1478 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::Zvaun2WgIjZ4sVPD',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1498 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::EJhdGvLg5qxZDl87',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::CE1lnzXR7xgjzSps',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1530 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::GOrgFdrARmYWWSfo',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1570 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::DLxNAE8kPoGKeV9B',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'index',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1585 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::zLEc6zq0aYrcaiE1',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1607 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::jcMVp8lAB20QqEuN',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1649 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::in0sGFjZcd56dtY4',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1672 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::Bd2eIiJNwFOHId5a',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1695 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.seo.',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1711 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.seo.generated::A5WS4NLghr3hqQIs',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1736 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::styx85fD8237Iwqw',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1765 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::Vu0oC50nznEhBvb7',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1801 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1821 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::GReyifXdTEqxHAAn',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1846 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::ab6UrnRFPwQZVvK4',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1871 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::c3LJo8qDp5H1RuIQ',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1884 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::xE4VkEvMSuxUjNyE',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      1905 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::v4JG7OQk3KHViYuo',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1930 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::bfX6C6k7FmWWbUpq',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'productVariation',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1955 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::VwpYNc4xffzctp63',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'productVariation',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      1995 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.variation.generated::k84ukCyq7jGdRdjX',
          ),
          1 => 
          array (
            0 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2021 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.video.',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.video.generated::rFhHCVIwiISm0A2j',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2042 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.video.generated::HoaPrK1JitmDtAps',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'productVideo',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.video.generated::90faWQJAIsEYaGyM',
          ),
          1 => 
          array (
            0 => 'product',
            1 => 'productVideo',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2081 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::NzZZIEic52bEmuLs',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2118 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::ZTHfK89qRUftm6hc',
          ),
          1 => 
          array (
            0 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2160 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product.generated::lmg6mizu1tZgUHgY',
          ),
          1 => 
          array (
            0 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2196 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::WEfwXNBGFH8NX73S',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2216 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::lIOoYRsPK6S3IR6m',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::ThxmeUBix5yCvtMG',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2232 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::kFBkNEghWibqUJfN',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      2260 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::5am6039tCbT16ZyC',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::sL51H6NT2OfNnPKa',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2278 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.product-section.generated::0POwOQNd4gvSCLX2',
          ),
          1 => 
          array (
            0 => 'productSection',
            1 => 'productSectionProduct',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2313 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::24R2ZvIAvdzUr3EK',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2333 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::Tny5AUznUf7tDChr',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::euVQXKfLd7wRowT8',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2349 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::yrq8Pkxjl6XqeELU',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      2380 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::NV2hxDgLu5AQux3i',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2408 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::AReU0gqCDoX70Zto',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::byLWZMEmC4F3nWh2',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2426 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.promotion.generated::GjB0SxKHj6wixMvH',
          ),
          1 => 
          array (
            0 => 'promotion',
            1 => 'promotionProduct',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2475 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.push-notification.generated::cz4UodBYhcSv7dK1',
          ),
          1 => 
          array (
            0 => 'pushNotification',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2492 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.push-notification.generated::dpkUDS8AIZiFm9x3',
          ),
          1 => 
          array (
            0 => 'pushNotification',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2507 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.push-notification.generated::aTqqSP0kmZUpUpmG',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      2540 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::C1vf58v6JSqYcSyq',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2562 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::RH5QCmdHsnZf1ukl',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2586 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::5ztGE9vLUo9WQAwD',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2603 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::DOam8IvV9pTQ1WWB',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2618 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::hP87GYNEuYhtUzG1',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      2656 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::eKIWEqgnG3cIxJHW',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2687 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::ZZkg8Rjpvbv3HB3J',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::jJNmH9VYfcutuXUX',
          ),
          1 => 
          array (
            0 => 'purchase',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2726 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::UMrq4o1Gd4t5NEKM',
          ),
          1 => 
          array (
            0 => 'purchasePayment',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2752 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.purchase.generated::e4oq1eD0hSbtPzpf',
          ),
          1 => 
          array (
            0 => 'purchase',
            1 => 'purchasePayment',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2790 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.generated::d9enOZrL3OmiTdji',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2807 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.generated::89vLEqxhHrLn2BDi',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2822 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.generated::EbNUUDdXaflCjHPK',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      2857 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.generated::Ysaw0ahuCSPocQTR',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2890 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.posOrder.generated::t0xQ3dPK7bf2A8bf',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2938 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.country-code.generated::puXvGuxNmhpIhGp6',
          ),
          1 => 
          array (
            0 => 'country',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2969 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.country-code.generated::ixv0M06mlBhoWvbq',
          ),
          1 => 
          array (
            0 => 'callingCode',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      2999 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.generated::ERHnsqIxUoKxWXMh',
          ),
          1 => 
          array (
            0 => 'coupon',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3019 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.generated::gziYhoQsjBDOMaNO',
          ),
          1 => 
          array (
            0 => 'coupon',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.generated::ioyv3ewJ4BT3qlkh',
          ),
          1 => 
          array (
            0 => 'coupon',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3035 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.coupon.generated::wEA9WSuDdtULx3AC',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      3070 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::IEsqLxLscdC8JhT5',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3090 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::cA7Sd7Z34CVvijKr',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::Yco8pQKKBMNAYlBK',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3106 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::ZAM4xBoaR0qGkZUU',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      3143 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::4O5du0IKekaOcTwi',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3166 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::Y8p0m6x1zU22vgOg',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3194 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::ZvZtqpzskUNwcQWm',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3222 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::2mbmtqV1Hv63M9jg',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3253 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::9WeK3TNoV7fW5CNX',
          ),
          1 => 
          array (
            0 => 'customer',
            1 => 'address',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3273 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::enaF3QF5bQgpuQc0',
          ),
          1 => 
          array (
            0 => 'customer',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3294 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::wHBzmWjVlVDI3Fla',
          ),
          1 => 
          array (
            0 => 'customer',
            1 => 'address',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.customer.generated::eArJ3cbJD9SPVFJk',
          ),
          1 => 
          array (
            0 => 'customer',
            1 => 'address',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3338 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::em2B9XmmspmjOFFQ',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3358 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::0VHQ0Afm37eZX9pz',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::7v9iwQjt9YWnmyvf',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3374 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::KFvCmSHLIFGparLX',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      3411 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::2veykL4Mldag9s6z',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3434 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::xBWSKRyCp2yZ2fxk',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3462 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::OFlK3ZH8Ga7cDzp8',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3490 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::kfEFFDRpIdYZnU75',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3521 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::P4cGXVv2a58lZObP',
          ),
          1 => 
          array (
            0 => 'administrator',
            1 => 'address',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3541 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::5WXuGwwcYp3YGNxS',
          ),
          1 => 
          array (
            0 => 'administrator',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3562 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::ov413kQL2znkLKEN',
          ),
          1 => 
          array (
            0 => 'administrator',
            1 => 'address',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.administrator.generated::JQSCCjsCLD7QFbDZ',
          ),
          1 => 
          array (
            0 => 'administrator',
            1 => 'address',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3600 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::XeGjIyiwWTGvoeih',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3620 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::XEpqdXgye0WhTuy8',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::cah4WSutstIlnlqs',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3636 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::8QHrxDqe8rqQ2pkl',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      3673 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::tH7N58qYharQspli',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3696 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::ZlEHLMPm9WXU6COn',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3724 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::6TD9RaKS9pYk8Tns',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3752 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::w6bV5nMm90don486',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3783 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::hH2ilLM996qHEhGf',
          ),
          1 => 
          array (
            0 => 'employee',
            1 => 'address',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3803 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::maSBtMZponvnM66H',
          ),
          1 => 
          array (
            0 => 'employee',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3824 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::6BM9yF67mX0g4ipq',
          ),
          1 => 
          array (
            0 => 'employee',
            1 => 'address',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'admin.employee.generated::nkyGlfLDj2Qi9Op9',
          ),
          1 => 
          array (
            0 => 'employee',
            1 => 'address',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3869 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.my-order.',
          ),
          1 => 
          array (
            0 => 'user',
            1 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3911 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::NUwBeR6NPsWcobvA',
          ),
          1 => 
          array (
            0 => 'returnOrder',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3933 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::TQfqbjaAC1dUAY8e',
          ),
          1 => 
          array (
            0 => 'returnOrder',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3957 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::FfLzV1UfheB5D2wT',
          ),
          1 => 
          array (
            0 => 'returnOrder',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3974 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::Z0fZdRNVLeWMpIHV',
          ),
          1 => 
          array (
            0 => 'returnOrder',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      3989 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::ZBs191fWCGcocBpT',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      4027 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-order.generated::wF0gr01AwVONXL3m',
          ),
          1 => 
          array (
            0 => 'returnOrder',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4065 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-and-refund.generated::Up3GJz0XhReOgAeN',
          ),
          1 => 
          array (
            0 => 'returnAndRefund',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4097 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.return-and-refund.generated::e8fyxkeHHndJooGt',
          ),
          1 => 
          array (
            0 => 'returnAndRefund',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4131 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::sdF4pnPbIqqtrXHe',
          ),
          1 => 
          array (
            0 => 'damage',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4153 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::FVHwFL5UJSK9Rrw8',
          ),
          1 => 
          array (
            0 => 'damage',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4177 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::UBubbzqLs6qp5iOa',
          ),
          1 => 
          array (
            0 => 'damage',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4194 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::tYDOOYMWJgXWeebi',
          ),
          1 => 
          array (
            0 => 'damage',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4209 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::Hmvomju9mZIL7sUb',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      4247 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.damage.generated::WD7eE6pbzyjb5aPn',
          ),
          1 => 
          array (
            0 => 'damage',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4287 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.generated::ArIXKzEDN9Kc4S6f',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4304 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.generated::SoLf8ut2NhGNM5GJ',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4319 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.generated::IjiuoWM6UeBlr2yE',
          ),
          1 => 
          array (
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      4354 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.generated::dh3ZMTWBvc67Z03h',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4387 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'admin.onlineOrder.generated::suTD75LUK3ltDueu',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4441 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.country-code.generated::F5C0PCNApERjuAWU',
          ),
          1 => 
          array (
            0 => 'country',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4472 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.country-code.generated::1BrGz35vzVwAtljb',
          ),
          1 => 
          array (
            0 => 'callingCode',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4506 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.address.generated::509nn1lJG7Mm1ISE',
          ),
          1 => 
          array (
            0 => 'address',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4526 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.address.generated::xmpkriDmfIVYgVLX',
          ),
          1 => 
          array (
            0 => 'address',
          ),
          2 => 
          array (
            'PUT' => 0,
            'PATCH' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.address.generated::9IRPVII1hvcAH1Td',
          ),
          1 => 
          array (
            0 => 'address',
          ),
          2 => 
          array (
            'DELETE' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4559 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.language.generated::qedS6mrLAnwuFUV0',
          ),
          1 => 
          array (
            0 => 'language',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4630 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-category.generated::srTCVi1Kg0uN5JmX',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4652 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-category.generated::hVlf6zn8CSyvi3Vw',
          ),
          1 => 
          array (
            0 => 'productCategory',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4686 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.productSection.generated::GLqPHxDi9LatceTt',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4712 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.productSection.generated::8mU7YNEMKplBzgSF',
          ),
          1 => 
          array (
            0 => 'productSection',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4745 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-review.generated::rhjK284b0FCLbb4F',
          ),
          1 => 
          array (
            0 => 'productReview',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4762 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-review.generated::YZeatUMKvH61y9ZB',
          ),
          1 => 
          array (
            0 => 'productReview',
          ),
          2 => 
          array (
            'POST' => 0,
            'PUT' => 1,
            'PATCH' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4793 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-review.generated::0a1h5NUpBiDfkPfq',
          ),
          1 => 
          array (
            0 => 'productReview',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4833 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product-review.generated::LeqrWGj8Zpw1FFlj',
          ),
          1 => 
          array (
            0 => 'productReview',
            1 => 'index',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4864 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::R4kYQtnHpf6i4a6q',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4897 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::SGuXj4aULzUu9NrC',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4933 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::ZEnvVCcqTffqCSzt',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      4969 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::v6XWoFIkbHoIgQOY',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5006 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::t6YdU7fjo6XZ8TzM',
          ),
          1 => 
          array (
            0 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5054 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::U9Eq0jy5qhPGPJuH',
          ),
          1 => 
          array (
            0 => 'productVariation',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5086 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.product.generated::oS7iwXNamUjUbKHJ',
          ),
          1 => 
          array (
            0 => 'product',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5120 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.promotion.generated::f3aPA2meAVgy60qC',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5146 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.promotion.generated::BoDd0LztHVoR9dJU',
          ),
          1 => 
          array (
            0 => 'promotion',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5177 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.page.generated::bYbw2Jep2OzKpyYk',
          ),
          1 => 
          array (
            0 => 'page',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5205 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.page.generated::Xf2txcz95FX5Uyns',
          ),
          1 => 
          array (
            0 => 'page',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5238 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.order.generated::yJ8zyIVeBNBMLI9T',
          ),
          1 => 
          array (
            0 => 'frontendOrder',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5270 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.order.generated::FhxSTg49J3iZDSJj',
          ),
          1 => 
          array (
            0 => 'frontendOrder',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5313 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.return-order.generated::ciM1pR6BQ66qBMk4',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5335 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'frontend.return-order.generated::qj5G2RzvEP6dTC6H',
          ),
          1 => 
          array (
            0 => 'returnAndRefund',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5386 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.index',
          ),
          1 => 
          array (
            0 => 'paymentGateway',
            1 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
      ),
      5395 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.store',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'POST' => 0,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      5424 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.success',
          ),
          1 => 
          array (
            0 => 'paymentGateway',
            1 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      5437 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.fail',
          ),
          1 => 
          array (
            0 => 'paymentGateway',
            1 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      5452 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.cancel',
          ),
          1 => 
          array (
            0 => 'paymentGateway',
            1 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'POST' => 1,
            'HEAD' => 2,
          ),
          3 => NULL,
          4 => false,
          5 => false,
          6 => NULL,
        ),
      ),
      5482 => 
      array (
        0 => 
        array (
          0 => 
          array (
            '_route' => 'payment.successful',
          ),
          1 => 
          array (
            0 => 'order',
          ),
          2 => 
          array (
            'GET' => 0,
            'HEAD' => 1,
          ),
          3 => NULL,
          4 => false,
          5 => true,
          6 => NULL,
        ),
        1 => 
        array (
          0 => NULL,
          1 => NULL,
          2 => NULL,
          3 => NULL,
          4 => false,
          5 => false,
          6 => 0,
        ),
      ),
    ),
    4 => NULL,
  ),
  'attributes' => 
  array (
    'debugbar.openhandler' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '_debugbar/open',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\OpenHandlerController@handle',
        'as' => 'debugbar.openhandler',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\OpenHandlerController@handle',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'debugbar.clockwork' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '_debugbar/clockwork/{id}',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\OpenHandlerController@clockwork',
        'as' => 'debugbar.clockwork',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\OpenHandlerController@clockwork',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'debugbar.assets.css' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '_debugbar/assets/stylesheets',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\AssetController@css',
        'as' => 'debugbar.assets.css',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\AssetController@css',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'debugbar.assets.js' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '_debugbar/assets/javascript',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\AssetController@js',
        'as' => 'debugbar.assets.js',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\AssetController@js',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'debugbar.cache.delete' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => '_debugbar/cache/{key}/{tags?}',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\CacheController@delete',
        'as' => 'debugbar.cache.delete',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\CacheController@delete',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'debugbar.queries.explain' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => '_debugbar/queries/explain',
      'action' => 
      array (
        'domain' => NULL,
        'middleware' => 
        array (
          0 => 'Barryvdh\\Debugbar\\Middleware\\DebugbarEnabled',
        ),
        'uses' => 'Barryvdh\\Debugbar\\Controllers\\QueriesController@explain',
        'as' => 'debugbar.queries.explain',
        'controller' => 'Barryvdh\\Debugbar\\Controllers\\QueriesController@explain',
        'namespace' => 'Barryvdh\\Debugbar\\Controllers',
        'prefix' => '_debugbar',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'generated::wYLRZsKw77rdvxcq' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/payment',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@index',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@index',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'generated::wYLRZsKw77rdvxcq',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'bkash-create-payment' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/create-payment',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@createPayment',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@createPayment',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'bkash-create-payment',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'bkash-callBack' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/callback',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@callBack',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@callBack',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'bkash-callBack',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'bkash-serach' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/search/{trxID}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@searchTnx',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@searchTnx',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'bkash-serach',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'bkash-refund' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/refund',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@refund',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@refund',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'bkash-refund',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'bkash-refund-status' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'bkash/refund/status',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@refundStatus',
        'controller' => 'App\\Http\\Controllers\\BkashTokenizePaymentController@refundStatus',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'bkash-refund-status',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'sanctum.csrf-cookie' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'sanctum/csrf-cookie',
      'action' => 
      array (
        'uses' => 'Laravel\\Sanctum\\Http\\Controllers\\CsrfCookieController@show',
        'controller' => 'Laravel\\Sanctum\\Http\\Controllers\\CsrfCookieController@show',
        'namespace' => NULL,
        'prefix' => 'sanctum',
        'where' => 
        array (
        ),
        'middleware' => 
        array (
          0 => 'web',
        ),
        'as' => 'sanctum.csrf-cookie',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'ignition.healthCheck' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '_ignition/health-check',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'Spatie\\LaravelIgnition\\Http\\Middleware\\RunnableSolutionsEnabled',
        ),
        'uses' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\HealthCheckController@__invoke',
        'controller' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\HealthCheckController',
        'as' => 'ignition.healthCheck',
        'namespace' => NULL,
        'prefix' => '_ignition',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'ignition.executeSolution' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => '_ignition/execute-solution',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'Spatie\\LaravelIgnition\\Http\\Middleware\\RunnableSolutionsEnabled',
        ),
        'uses' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\ExecuteSolutionController@__invoke',
        'controller' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\ExecuteSolutionController',
        'as' => 'ignition.executeSolution',
        'namespace' => NULL,
        'prefix' => '_ignition',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'ignition.updateConfig' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => '_ignition/update-config',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'Spatie\\LaravelIgnition\\Http\\Middleware\\RunnableSolutionsEnabled',
        ),
        'uses' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\UpdateConfigController@__invoke',
        'controller' => 'Spatie\\LaravelIgnition\\Http\\Controllers\\UpdateConfigController',
        'as' => 'ignition.updateConfig',
        'namespace' => NULL,
        'prefix' => '_ignition',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.senangpay.webhook' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'payment/senangpay-webhook',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\PaymentGateways\\Gateways\\Senangpay@webhook',
        'controller' => 'App\\Http\\PaymentGateways\\Gateways\\Senangpay@webhook',
        'as' => 'payment.senangpay.webhook',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.stripe.webhook' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'payment/stripe/webhook',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\PaymentGateways\\Gateways\\Stripe@webhook',
        'controller' => 'App\\Http\\PaymentGateways\\Gateways\\Stripe@webhook',
        'as' => 'payment.stripe.webhook',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'generated::PI17oAbg3IDFetTI' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/chat',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
        ),
        'uses' => 'App\\Http\\Controllers\\ChatbotController@handleChat',
        'controller' => 'App\\Http\\Controllers\\ChatbotController@handleChat',
        'namespace' => NULL,
        'prefix' => 'api',
        'where' => 
        array (
        ),
        'as' => 'generated::PI17oAbg3IDFetTI',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'login' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'api/login',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
        ),
        'uses' => 'O:55:"Laravel\\SerializableClosure\\UnsignedSerializableClosure":1:{s:12:"serializable";O:46:"Laravel\\SerializableClosure\\Serializers\\Native":5:{s:3:"use";a:0:{}s:8:"function";s:86:"function () {
    return response()->json([\'errors\' => \'unauthenticated\'], 401);
}";s:5:"scope";s:37:"Illuminate\\Routing\\RouteFileRegistrar";s:4:"this";N;s:4:"self";s:32:"00000000000006240000000000000000";}}',
        'namespace' => NULL,
        'prefix' => 'api',
        'where' => 
        array (
        ),
        'as' => 'login',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'generated::wrgG9qvb0QalITKZ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'api/refresh-token',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\RefreshTokenController@refreshToken',
        'controller' => 'App\\Http\\Controllers\\Auth\\RefreshTokenController@refreshToken',
        'namespace' => NULL,
        'prefix' => 'api',
        'where' => 
        array (
        ),
        'as' => 'generated::wrgG9qvb0QalITKZ',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/login',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\LoginController@login',
        'controller' => 'App\\Http\\Controllers\\Auth\\LoginController@login',
        'as' => 'auth.',
        'namespace' => 'Auth',
        'prefix' => 'api/auth',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@forgotPassword',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@forgotPassword',
        'as' => 'auth.forgot-password.',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.generated::nSoaqLPuatRtuIDp' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password/otp-phone',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@otpPhone',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@otpPhone',
        'as' => 'auth.forgot-password.generated::nSoaqLPuatRtuIDp',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.generated::YDsyksvY8P8s4ex4' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password/otp-email',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@otpEmail',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@otpEmail',
        'as' => 'auth.forgot-password.generated::YDsyksvY8P8s4ex4',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.generated::VLGyyYVc4rb9SYgA' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password/verify-phone',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@verifyPhone',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@verifyPhone',
        'as' => 'auth.forgot-password.generated::VLGyyYVc4rb9SYgA',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.generated::C1n3VShq7QUf7dK7' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password/verify-email',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@verifyEmail',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@verifyEmail',
        'as' => 'auth.forgot-password.generated::C1n3VShq7QUf7dK7',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.forgot-password.generated::POuBcOLk3wRSvAPU' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/forgot-password/reset-password',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@resetPassword',
        'controller' => 'App\\Http\\Controllers\\Auth\\ForgotPasswordController@resetPassword',
        'as' => 'auth.forgot-password.generated::POuBcOLk3wRSvAPU',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/forgot-password',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/otp-phone',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@otpPhone',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@otpPhone',
        'as' => 'auth.signup.',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::9N8oURFtqFhJhBBn' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/otp-email',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@otpEmail',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@otpEmail',
        'as' => 'auth.signup.generated::9N8oURFtqFhJhBBn',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::EEAvns7lm0qEhFUj' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/verify-phone',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@verifyPhone',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@verifyPhone',
        'as' => 'auth.signup.generated::EEAvns7lm0qEhFUj',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::Vz9LryqvP0BX2Rjg' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/verify-email',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@verifyEmail',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@verifyEmail',
        'as' => 'auth.signup.generated::Vz9LryqvP0BX2Rjg',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::EFUj2dbFZNX5RaZF' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/register',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@register',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@register',
        'as' => 'auth.signup.generated::EFUj2dbFZNX5RaZF',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::4tRnkz3C1JXticIh' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/login-verify',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@signupLoginVerify',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@signupLoginVerify',
        'as' => 'auth.signup.generated::4tRnkz3C1JXticIh',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.signup.generated::ohcLR60RPPR6DTaO' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/signup/register-validation',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\SignupController@validateRegister',
        'controller' => 'App\\Http\\Controllers\\Auth\\SignupController@validateRegister',
        'as' => 'auth.signup.generated::ohcLR60RPPR6DTaO',
        'namespace' => 'Auth',
        'prefix' => 'api/auth/signup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.generated::OYmALjIxIMYSyrB7' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/logout',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\LoginController@logout',
        'controller' => 'App\\Http\\Controllers\\Auth\\LoginController@logout',
        'as' => 'auth.generated::OYmALjIxIMYSyrB7',
        'namespace' => 'Auth',
        'prefix' => 'api/auth',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.generated::8RgPBluwOzGauQoH' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/delete-account',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Auth\\DeactivateController@deleteAccount',
        'controller' => 'App\\Http\\Controllers\\Auth\\DeactivateController@deleteAccount',
        'as' => 'auth.generated::8RgPBluwOzGauQoH',
        'namespace' => 'Auth',
        'prefix' => 'api/auth',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'auth.generated::QCI2RiFISakQqIJd' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/auth/authcheck',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'O:55:"Laravel\\SerializableClosure\\UnsignedSerializableClosure":1:{s:12:"serializable";O:46:"Laravel\\SerializableClosure\\Serializers\\Native":5:{s:3:"use";a:0:{}s:8:"function";s:199:"function () {
        if (\\Illuminate\\Routing\\Auth::check()) {
            return response()->json([\'status\' => true]);
        }
        return response()->json([\'status\' => false]);
    }";s:5:"scope";s:37:"Illuminate\\Routing\\RouteFileRegistrar";s:4:"this";N;s:4:"self";s:32:"000000000000062a0000000000000000";}}',
        'as' => 'auth.generated::QCI2RiFISakQqIJd',
        'namespace' => 'Auth',
        'prefix' => 'api/auth',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'profile.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/profile',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'auth:sanctum',
          4 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProfileController@profile',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProfileController@profile',
        'as' => 'profile.',
        'namespace' => NULL,
        'prefix' => 'api/profile',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'profile.generated::9yiP8zxj6xeei4WF' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/profile',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'auth:sanctum',
          4 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProfileController@update',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProfileController@update',
        'as' => 'profile.generated::9yiP8zxj6xeei4WF',
        'namespace' => NULL,
        'prefix' => 'api/profile',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'profile.generated::L8X0c7diTPZoe54T' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/profile/change-password',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'auth:sanctum',
          4 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProfileController@changePassword',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProfileController@changePassword',
        'as' => 'profile.generated::L8X0c7diTPZoe54T',
        'namespace' => NULL,
        'prefix' => 'api/profile',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'profile.generated::9VeBlInrPfS35OO7' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/profile/change-image',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'auth:sanctum',
          4 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProfileController@changeImage',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProfileController@changeImage',
        'as' => 'profile.generated::9VeBlInrPfS35OO7',
        'namespace' => NULL,
        'prefix' => 'api/profile',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.timezone.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/timezone',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TimezoneController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\TimezoneController@index',
        'as' => 'admin.timezone.',
        'namespace' => NULL,
        'prefix' => 'api/admin/timezone',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/total-sales',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalSales',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalSales',
        'as' => 'admin.dashboard.',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::FIEJ5l944e7moO2k' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/total-orders',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalOrders',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalOrders',
        'as' => 'admin.dashboard.generated::FIEJ5l944e7moO2k',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::1DYWaoRn7IrwF4BF' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/total-customers',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalCustomers',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalCustomers',
        'as' => 'admin.dashboard.generated::1DYWaoRn7IrwF4BF',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::z4QgPSHe8rcPkOAr' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/total-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalProducts',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@totalProducts',
        'as' => 'admin.dashboard.generated::z4QgPSHe8rcPkOAr',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::imPLthmTp3RFzgf8' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/order-statistics',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@orderStatistics',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@orderStatistics',
        'as' => 'admin.dashboard.generated::imPLthmTp3RFzgf8',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::vbs9PDHOw4LSH4kB' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/sales-summary',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@salesSummary',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@salesSummary',
        'as' => 'admin.dashboard.generated::vbs9PDHOw4LSH4kB',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::qXaYkXYukhCO4Kqq' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/order-summary',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@orderSummary',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@orderSummary',
        'as' => 'admin.dashboard.generated::qXaYkXYukhCO4Kqq',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::NA691xH04QQCk0ed' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/customer-states',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@customerStates',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@customerStates',
        'as' => 'admin.dashboard.generated::NA691xH04QQCk0ed',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::F6EFg2LA4qjMc0Fa' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/top-customers',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@topCustomers',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@topCustomers',
        'as' => 'admin.dashboard.generated::F6EFg2LA4qjMc0Fa',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.dashboard.generated::dhfdNNbGRmDdi1MF' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/dashboard/top-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DashboardController@topProducts',
        'controller' => 'App\\Http\\Controllers\\Admin\\DashboardController@topProducts',
        'as' => 'admin.dashboard.generated::dhfdNNbGRmDdi1MF',
        'namespace' => NULL,
        'prefix' => 'api/admin/dashboard',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.company.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/company',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CompanyController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CompanyController@index',
        'as' => 'admin.setting.company.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/company',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.company.generated::K5lmxRSA1waNyzui' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/company',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CompanyController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CompanyController@update',
        'as' => 'admin.setting.company.generated::K5lmxRSA1waNyzui',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/company',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.site.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/site',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SiteController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SiteController@index',
        'as' => 'admin.setting.site.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/site',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.site.generated::3U4V0tZGR3wPZUkd' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/site',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SiteController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\SiteController@update',
        'as' => 'admin.setting.site.generated::3U4V0tZGR3wPZUkd',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/site',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.theme.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/theme',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ThemeController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ThemeController@index',
        'as' => 'admin.setting.theme.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/theme',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.theme.generated::O8sTalQUqOfEaf2F' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/theme',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ThemeController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ThemeController@update',
        'as' => 'admin.setting.theme.generated::O8sTalQUqOfEaf2F',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/theme',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/analytic',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticController@index',
        'as' => 'admin.setting.analytic.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic.generated::aNiZnNPbSIBfklED' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/analytic/show/{analytic}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticController@show',
        'as' => 'admin.setting.analytic.generated::aNiZnNPbSIBfklED',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic.generated::kzFqO6NUnmM2xHQp' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/analytic',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticController@store',
        'as' => 'admin.setting.analytic.generated::kzFqO6NUnmM2xHQp',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic.generated::72njZmT3XjxfXc8F' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/analytic/{analytic}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticController@update',
        'as' => 'admin.setting.analytic.generated::72njZmT3XjxfXc8F',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic.generated::nI0ZZjrQCvHzqsWP' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/analytic/{analytic}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticController@destroy',
        'as' => 'admin.setting.analytic.generated::nI0ZZjrQCvHzqsWP',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic-section.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/analytic-section/{analytic}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@index',
        'as' => 'admin.setting.analytic-section.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic-section.generated::34BDHu9MG2ZO01SZ' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/analytic-section/{analytic}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@store',
        'as' => 'admin.setting.analytic-section.generated::34BDHu9MG2ZO01SZ',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic-section.generated::eEIuTBXU2x9kINCd' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/analytic-section/{analytic}/{analyticSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@update',
        'as' => 'admin.setting.analytic-section.generated::eEIuTBXU2x9kINCd',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.analytic-section.generated::OrYEmaP3zTSr5nZX' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/analytic-section/{analytic}/{analyticSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\AnalyticSectionController@destroy',
        'as' => 'admin.setting.analytic-section.generated::OrYEmaP3zTSr5nZX',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/analytic-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.mail.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/mail',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MailController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\MailController@index',
        'as' => 'admin.setting.mail.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/mail',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.mail.generated::6C6Zx5aoLhYP4Irh' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/mail',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MailController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\MailController@update',
        'as' => 'admin.setting.mail.generated::6C6Zx5aoLhYP4Irh',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/mail',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.shipping-setup.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/shipping-setup',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ShippingSetupController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ShippingSetupController@index',
        'as' => 'admin.setting.shipping-setup.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/shipping-setup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.shipping-setup.generated::rvJEUBPaldZNwya2' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/shipping-setup',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ShippingSetupController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ShippingSetupController@update',
        'as' => 'admin.setting.shipping-setup.generated::rvJEUBPaldZNwya2',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/shipping-setup',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.order-area.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/order-area',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@index',
        'as' => 'admin.setting.order-area.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/order-area',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.order-area.generated::o28cJ6o9OtWaVCwh' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/order-area',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@store',
        'as' => 'admin.setting.order-area.generated::o28cJ6o9OtWaVCwh',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/order-area',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.order-area.generated::xcx7FH3cM1CRhm4b' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/order-area/{orderArea}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@update',
        'as' => 'admin.setting.order-area.generated::xcx7FH3cM1CRhm4b',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/order-area',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.order-area.generated::nl2xQ9aKC8x2oiIk' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/order-area/{orderArea}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\OrderAreaController@destroy',
        'as' => 'admin.setting.order-area.generated::nl2xQ9aKC8x2oiIk',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/order-area',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.currency.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/currency',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CurrencyController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CurrencyController@index',
        'as' => 'admin.setting.currency.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/currency',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.currency.generated::Jyo9QfuE0eYd3Pm2' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/currency/show/{currency}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CurrencyController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\CurrencyController@show',
        'as' => 'admin.setting.currency.generated::Jyo9QfuE0eYd3Pm2',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/currency',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.currency.generated::tEM7GY3auoMzcGi9' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/currency',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CurrencyController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\CurrencyController@store',
        'as' => 'admin.setting.currency.generated::tEM7GY3auoMzcGi9',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/currency',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.currency.generated::5AJgRJjXDFTVoOX0' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/currency/{currency}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CurrencyController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CurrencyController@update',
        'as' => 'admin.setting.currency.generated::5AJgRJjXDFTVoOX0',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/currency',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.currency.generated::SUxVu0Ttg7I6BmSb' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/currency/{currency}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CurrencyController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\CurrencyController@destroy',
        'as' => 'admin.setting.currency.generated::SUxVu0Ttg7I6BmSb',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/currency',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.tax.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/tax',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TaxController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\TaxController@index',
        'as' => 'admin.setting.tax.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/tax',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.tax.generated::fvVncBlDRhjbcjXV' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/tax/show/{tax}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TaxController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\TaxController@show',
        'as' => 'admin.setting.tax.generated::fvVncBlDRhjbcjXV',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/tax',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.tax.generated::oAsCBv1NTb9tN99c' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/tax',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TaxController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\TaxController@store',
        'as' => 'admin.setting.tax.generated::oAsCBv1NTb9tN99c',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/tax',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.tax.generated::WxoYuOdd4qoXCxwf' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/tax/{tax}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TaxController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\TaxController@update',
        'as' => 'admin.setting.tax.generated::WxoYuOdd4qoXCxwf',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/tax',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.tax.generated::Re7XTFAsWpi8aZxh' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/tax/{tax}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TaxController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\TaxController@destroy',
        'as' => 'admin.setting.tax.generated::Re7XTFAsWpi8aZxh',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/tax',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-category',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@index',
        'as' => 'admin.setting.product-category.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::KWXLvEuBrPzlE37P' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-category/depth-tree',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@depthTree',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@depthTree',
        'as' => 'admin.setting.product-category.generated::KWXLvEuBrPzlE37P',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::4BcwNZ2735G9iWjM' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-category/show/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@show',
        'as' => 'admin.setting.product-category.generated::4BcwNZ2735G9iWjM',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::Vli7PHq40bRv8OzZ' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/product-category',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@store',
        'as' => 'admin.setting.product-category.generated::Vli7PHq40bRv8OzZ',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::S1GgvJNdzc9i2n4Y' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/product-category/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@update',
        'as' => 'admin.setting.product-category.generated::S1GgvJNdzc9i2n4Y',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::ySSvgPS7CNX03EVI' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/product-category/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@destroy',
        'as' => 'admin.setting.product-category.generated::ySSvgPS7CNX03EVI',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::YaK8vK2jGwL1tV9O' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-category/ancestors-and-self/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@ancestorsAndSelf',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@ancestorsAndSelf',
        'as' => 'admin.setting.product-category.generated::YaK8vK2jGwL1tV9O',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'productCategory' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-category.generated::Xa6HPIappaA6PGrV' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-category/tree',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@tree',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductCategoryController@tree',
        'as' => 'admin.setting.product-category.generated::Xa6HPIappaA6PGrV',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-brand.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-brand',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@index',
        'as' => 'admin.setting.product-brand.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-brand.generated::WIVAihPNNmkyHXI4' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-brand/show/{productBrand}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@show',
        'as' => 'admin.setting.product-brand.generated::WIVAihPNNmkyHXI4',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-brand.generated::aKZQTyQF07G2ox4N' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/product-brand',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@store',
        'as' => 'admin.setting.product-brand.generated::aKZQTyQF07G2ox4N',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-brand.generated::vHwPWhCvMDSYYiuT' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/product-brand/{productBrand}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@update',
        'as' => 'admin.setting.product-brand.generated::vHwPWhCvMDSYYiuT',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-brand.generated::hMTmgVB65yJxkajJ' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/product-brand/{productBrand}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductBrandController@destroy',
        'as' => 'admin.setting.product-brand.generated::hMTmgVB65yJxkajJ',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.supplier.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/supplier',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SupplierController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SupplierController@index',
        'as' => 'admin.setting.supplier.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/supplier',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.supplier.generated::bCixRtTte95J5omp' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/supplier/show/{supplier}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SupplierController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\SupplierController@show',
        'as' => 'admin.setting.supplier.generated::bCixRtTte95J5omp',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/supplier',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.supplier.generated::NfqNUU5sOcUXcT2r' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/supplier',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SupplierController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\SupplierController@store',
        'as' => 'admin.setting.supplier.generated::NfqNUU5sOcUXcT2r',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/supplier',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.supplier.generated::qvtLMtasigKatbZc' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/supplier/{supplier}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SupplierController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\SupplierController@update',
        'as' => 'admin.setting.supplier.generated::qvtLMtasigKatbZc',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/supplier',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.supplier.generated::DJRvYN7Idc3lwbhb' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/supplier/{supplier}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SupplierController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\SupplierController@destroy',
        'as' => 'admin.setting.supplier.generated::DJRvYN7Idc3lwbhb',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/supplier',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.otp.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/otp',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OtpController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\OtpController@index',
        'as' => 'admin.setting.otp.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/otp',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.otp.generated::qE5ycvbJseSugNFT' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/otp',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OtpController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\OtpController@update',
        'as' => 'admin.setting.otp.generated::qE5ycvbJseSugNFT',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/otp',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.social-media.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/social-media',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SocialMediaController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SocialMediaController@index',
        'as' => 'admin.setting.social-media.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/social-media',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.social-media.generated::zrnF2iYt1g3pFWm2' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/social-media',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SocialMediaController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\SocialMediaController@update',
        'as' => 'admin.setting.social-media.generated::zrnF2iYt1g3pFWm2',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/social-media',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.sms-gateway.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/sms-gateway',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SmsGatewayController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SmsGatewayController@index',
        'as' => 'admin.setting.sms-gateway.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/sms-gateway',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.sms-gateway.generated::NplfmdO2sjwlWYqc' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/sms-gateway',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SmsGatewayController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\SmsGatewayController@update',
        'as' => 'admin.setting.sms-gateway.generated::NplfmdO2sjwlWYqc',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/sms-gateway',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.slider.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/slider',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SliderController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SliderController@index',
        'as' => 'admin.setting.slider.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.slider.generated::TrnZhBFRmUsoiLc1' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/slider/show/{slider}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SliderController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\SliderController@show',
        'as' => 'admin.setting.slider.generated::TrnZhBFRmUsoiLc1',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.slider.generated::tvgiHTjlBlKe5wY1' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/slider',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SliderController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\SliderController@store',
        'as' => 'admin.setting.slider.generated::tvgiHTjlBlKe5wY1',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.slider.generated::9aHnDaQdZOlYaP2X' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/slider/{slider}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SliderController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\SliderController@update',
        'as' => 'admin.setting.slider.generated::9aHnDaQdZOlYaP2X',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.slider.generated::1fjJBNSCxTZCfbaC' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/slider/{slider}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SliderController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\SliderController@destroy',
        'as' => 'admin.setting.slider.generated::1fjJBNSCxTZCfbaC',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/language',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@index',
        'as' => 'admin.setting.language.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::wKuu9Sl7t3sHAFqZ' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/language',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@store',
        'as' => 'admin.setting.language.generated::wKuu9Sl7t3sHAFqZ',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::lbLJEOVQEc44XzW3' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/language/show/{language}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@show',
        'as' => 'admin.setting.language.generated::lbLJEOVQEc44XzW3',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::FidADJ6g8kEWxBp5' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/language/update/{language}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@update',
        'as' => 'admin.setting.language.generated::FidADJ6g8kEWxBp5',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::FNw9EbxdaS1Dq62q' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/language/{language}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@destroy',
        'as' => 'admin.setting.language.generated::FNw9EbxdaS1Dq62q',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::3mXLhTWgbgIwahdN' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/language/file-list/{language}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileList',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileList',
        'as' => 'admin.setting.language.generated::3mXLhTWgbgIwahdN',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'language' => 'code',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::4KvTZko6FfHSPvyO' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/language/file-text',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileText',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileText',
        'as' => 'admin.setting.language.generated::4KvTZko6FfHSPvyO',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.language.generated::sco5DtjiSwlM92xJ' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/language/file-text/store',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileTextStore',
        'controller' => 'App\\Http\\Controllers\\Admin\\LanguageController@fileTextStore',
        'as' => 'admin.setting.language.generated::sco5DtjiSwlM92xJ',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.cookies.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/cookies',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CookiesController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CookiesController@index',
        'as' => 'admin.setting.cookies.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/cookies',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.cookies.generated::NaIFx9KQtlbk2ptx' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/cookies',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CookiesController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CookiesController@update',
        'as' => 'admin.setting.cookies.generated::NaIFx9KQtlbk2ptx',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/cookies',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.page.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/page',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PageController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PageController@index',
        'as' => 'admin.setting.page.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.page.generated::35JKgAWpOctUedgo' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/page/show/{page}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PageController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\PageController@show',
        'as' => 'admin.setting.page.generated::35JKgAWpOctUedgo',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.page.generated::4GtXONMBzO9TCWCD' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/page',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PageController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PageController@store',
        'as' => 'admin.setting.page.generated::4GtXONMBzO9TCWCD',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.page.generated::rBCLW5pbUMUZcLHK' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/page/{page}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PageController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\PageController@update',
        'as' => 'admin.setting.page.generated::rBCLW5pbUMUZcLHK',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.page.generated::eB8cMMKlXvRHT6Il' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/page/{page}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PageController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PageController@destroy',
        'as' => 'admin.setting.page.generated::eB8cMMKlXvRHT6Il',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.license.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/license',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LicenseController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\LicenseController@index',
        'as' => 'admin.setting.license.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/license',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.license.generated::33icjEo6BhQh4Xs7' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/license',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\LicenseController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\LicenseController@update',
        'as' => 'admin.setting.license.generated::33icjEo6BhQh4Xs7',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/license',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-section.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/menu-section',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuSectionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuSectionController@index',
        'as' => 'admin.setting.menu-section.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-template.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/menu-template',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@index',
        'as' => 'admin.setting.menu-template.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-template',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-template.generated::N0mU8JB0MfXXLOF4' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/menu-template/show/{menuTemplate}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@show',
        'as' => 'admin.setting.menu-template.generated::N0mU8JB0MfXXLOF4',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-template',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-template.generated::z6kLnAdwCDrLF4E1' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/menu-template',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@store',
        'as' => 'admin.setting.menu-template.generated::z6kLnAdwCDrLF4E1',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-template',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-template.generated::8nwjVLsMqPBJWXRC' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/menu-template/{menuTemplate}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@update',
        'as' => 'admin.setting.menu-template.generated::8nwjVLsMqPBJWXRC',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-template',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.menu-template.generated::eD59AhrnaxvR1nuy' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/menu-template/{menuTemplate}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\MenuTemplateController@destroy',
        'as' => 'admin.setting.menu-template.generated::eD59AhrnaxvR1nuy',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/menu-template',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-attribute',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@index',
        'as' => 'admin.setting.product-attribute.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute.generated::lZ7arNbgAgGS2xUO' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-attribute/show/{productAttribute}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@show',
        'as' => 'admin.setting.product-attribute.generated::lZ7arNbgAgGS2xUO',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute.generated::aNE9sMT38zqROljB' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/product-attribute',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@store',
        'as' => 'admin.setting.product-attribute.generated::aNE9sMT38zqROljB',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute.generated::pgAueeR0Oqulqk8B' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/product-attribute/{productAttribute}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@update',
        'as' => 'admin.setting.product-attribute.generated::pgAueeR0Oqulqk8B',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute.generated::OprfVpVMKWx0bjLh' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/product-attribute/{productAttribute}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeController@destroy',
        'as' => 'admin.setting.product-attribute.generated::OprfVpVMKWx0bjLh',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute-option.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-attribute-option/{productAttribute}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@index',
        'as' => 'admin.setting.product-attribute-option.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute-option',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute-option.generated::fyRmtrCH0JhqU4gU' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/product-attribute-option/{productAttribute}/show/{productAttributeOption}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@show',
        'as' => 'admin.setting.product-attribute-option.generated::fyRmtrCH0JhqU4gU',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute-option',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute-option.generated::ZlinuAdhPVpuv58P' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/product-attribute-option/{productAttribute}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@store',
        'as' => 'admin.setting.product-attribute-option.generated::ZlinuAdhPVpuv58P',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute-option',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute-option.generated::0ntTc946gi0qpd7a' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/product-attribute-option/{productAttribute}/{productAttributeOption}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@update',
        'as' => 'admin.setting.product-attribute-option.generated::0ntTc946gi0qpd7a',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute-option',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.product-attribute-option.generated::1X5NAGSnbO0xNeFz' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/product-attribute-option/{productAttribute}/{productAttributeOption}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductAttributeOptionController@destroy',
        'as' => 'admin.setting.product-attribute-option.generated::1X5NAGSnbO0xNeFz',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/product-attribute-option',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.unit.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/unit',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\UnitController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\UnitController@index',
        'as' => 'admin.setting.unit.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/unit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.unit.generated::iV2BmbEwyum8YdmP' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/unit/show/{unit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\UnitController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\UnitController@show',
        'as' => 'admin.setting.unit.generated::iV2BmbEwyum8YdmP',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/unit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.unit.generated::ZQNDEUYwk9SRdsca' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/unit',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\UnitController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\UnitController@store',
        'as' => 'admin.setting.unit.generated::ZQNDEUYwk9SRdsca',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/unit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.unit.generated::kknd8G4r3H9zvPSu' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/unit/{unit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\UnitController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\UnitController@update',
        'as' => 'admin.setting.unit.generated::kknd8G4r3H9zvPSu',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/unit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.unit.generated::rbqAS0VsYDlCvxJT' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/unit/{unit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\UnitController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\UnitController@destroy',
        'as' => 'admin.setting.unit.generated::rbqAS0VsYDlCvxJT',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/unit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.barcode.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/barcode',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BarcodeController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\BarcodeController@index',
        'as' => 'admin.setting.barcode.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/barcode',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.payment-gateway.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/payment-gateway',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PaymentGatewayController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PaymentGatewayController@index',
        'as' => 'admin.setting.payment-gateway.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/payment-gateway',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.payment-gateway.generated::0rf26Nf7UE0m00AY' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/payment-gateway',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PaymentGatewayController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\PaymentGatewayController@update',
        'as' => 'admin.setting.payment-gateway.generated::0rf26Nf7UE0m00AY',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/payment-gateway',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.notification.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/notification',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\NotificationController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\NotificationController@index',
        'as' => 'admin.setting.notification.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.notification.generated::IFac87wi1SBNOoJ4' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/notification',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\NotificationController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\NotificationController@update',
        'as' => 'admin.setting.notification.generated::IFac87wi1SBNOoJ4',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.role.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/role',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\RoleController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\RoleController@index',
        'as' => 'admin.setting.role.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/role',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.role.generated::tagr4yKyXShapswV' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/role',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\RoleController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\RoleController@store',
        'as' => 'admin.setting.role.generated::tagr4yKyXShapswV',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/role',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.role.generated::KMZtzEDBxla29S9M' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/role/show/{role}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\RoleController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\RoleController@show',
        'as' => 'admin.setting.role.generated::KMZtzEDBxla29S9M',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/role',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.role.generated::XLCw5DluZ0lQ25LE' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/role/{role}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\RoleController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\RoleController@update',
        'as' => 'admin.setting.role.generated::XLCw5DluZ0lQ25LE',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/role',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.role.generated::bfpeXKIKiy0dGv3Q' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/role/{role}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\RoleController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\RoleController@destroy',
        'as' => 'admin.setting.role.generated::bfpeXKIKiy0dGv3Q',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/role',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.permission.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/permission/{role}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PermissionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PermissionController@index',
        'as' => 'admin.setting.permission.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/permission',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.permission.generated::pGdrDR9eHczobxew' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/permission/{role}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PermissionController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\PermissionController@update',
        'as' => 'admin.setting.permission.generated::pGdrDR9eHczobxew',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/permission',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.benefit.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/benefit',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BenefitController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\BenefitController@index',
        'as' => 'admin.setting.benefit.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.benefit.generated::QU8483RIOXIC9XBC' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/benefit/show/{benefit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BenefitController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\BenefitController@show',
        'as' => 'admin.setting.benefit.generated::QU8483RIOXIC9XBC',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.benefit.generated::OPQftuGHiAKjAuHH' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/benefit',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BenefitController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\BenefitController@store',
        'as' => 'admin.setting.benefit.generated::OPQftuGHiAKjAuHH',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.benefit.generated::9ihtayfDbs4IEj8E' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/benefit/{benefit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BenefitController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\BenefitController@update',
        'as' => 'admin.setting.benefit.generated::9ihtayfDbs4IEj8E',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.benefit.generated::Fq24dZYXU9msj1hk' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/benefit/{benefit}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\BenefitController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\BenefitController@destroy',
        'as' => 'admin.setting.benefit.generated::Fq24dZYXU9msj1hk',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.notification-alert.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/notification-alert',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\NotificationAlertController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\NotificationAlertController@index',
        'as' => 'admin.setting.notification-alert.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/notification-alert',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.notification-alert.generated::PyYSYZeCRL53tkP0' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/notification-alert',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\NotificationAlertController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\NotificationAlertController@update',
        'as' => 'admin.setting.notification-alert.generated::PyYSYZeCRL53tkP0',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/notification-alert',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.return-reason.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/return-reason',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@index',
        'as' => 'admin.setting.return-reason.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.return-reason.generated::9X7IbEAnIihTDLnN' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/return-reason/show/{returnReason}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@show',
        'as' => 'admin.setting.return-reason.generated::9X7IbEAnIihTDLnN',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.return-reason.generated::8KtcLoqzsnNBnXAE' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/return-reason',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@store',
        'as' => 'admin.setting.return-reason.generated::8KtcLoqzsnNBnXAE',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.return-reason.generated::NNJiJv4YZCuQFwtl' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/return-reason/{returnReason}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@update',
        'as' => 'admin.setting.return-reason.generated::NNJiJv4YZCuQFwtl',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.return-reason.generated::peSsQq5FQnng83n4' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/return-reason/{returnReason}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnReasonController@destroy',
        'as' => 'admin.setting.return-reason.generated::peSsQq5FQnng83n4',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.outlet.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/outlet',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OutletController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\OutletController@index',
        'as' => 'admin.setting.outlet.',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.outlet.generated::9imJB3EBdXr7q9zy' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/setting/outlet/show/{outlet}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OutletController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\OutletController@show',
        'as' => 'admin.setting.outlet.generated::9imJB3EBdXr7q9zy',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.outlet.generated::f5W49qUMQKi5MlgU' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/setting/outlet',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OutletController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\OutletController@store',
        'as' => 'admin.setting.outlet.generated::f5W49qUMQKi5MlgU',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.outlet.generated::HUpMcvRZJv6ygPaK' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/setting/outlet/{outlet}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OutletController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\OutletController@update',
        'as' => 'admin.setting.outlet.generated::HUpMcvRZJv6ygPaK',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.setting.outlet.generated::ZFQR6uijmrag3uG4' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/setting/outlet/{outlet}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OutletController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\OutletController@destroy',
        'as' => 'admin.setting.outlet.generated::ZFQR6uijmrag3uG4',
        'namespace' => NULL,
        'prefix' => 'api/admin/setting/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@index',
        'as' => 'admin.product.',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::sg52o79IOs93vETv' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/show/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@show',
        'as' => 'admin.product.generated::sg52o79IOs93vETv',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::Zvaun2WgIjZ4sVPD' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/pos-product/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@posProduct',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@posProduct',
        'as' => 'admin.product.generated::Zvaun2WgIjZ4sVPD',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::myqICA4dqBXGAeIB' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@store',
        'as' => 'admin.product.generated::myqICA4dqBXGAeIB',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::EJhdGvLg5qxZDl87' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/product/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@update',
        'as' => 'admin.product.generated::EJhdGvLg5qxZDl87',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::CE1lnzXR7xgjzSps' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/product/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@destroy',
        'as' => 'admin.product.generated::CE1lnzXR7xgjzSps',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::GOrgFdrARmYWWSfo' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product/upload-image/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@uploadImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@uploadImage',
        'as' => 'admin.product.generated::GOrgFdrARmYWWSfo',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::DLxNAE8kPoGKeV9B' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/delete-image/{product}/{index}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@deleteImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@deleteImage',
        'as' => 'admin.product.generated::DLxNAE8kPoGKeV9B',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::zLEc6zq0aYrcaiE1' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@export',
        'as' => 'admin.product.generated::zLEc6zq0aYrcaiE1',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::jcMVp8lAB20QqEuN' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/generate-sku',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@generateSku',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@generateSku',
        'as' => 'admin.product.generated::jcMVp8lAB20QqEuN',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::in0sGFjZcd56dtY4' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product/shipping-and-return/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@shippingAndReturn',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@shippingAndReturn',
        'as' => 'admin.product.generated::in0sGFjZcd56dtY4',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::styx85fD8237Iwqw' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product/offer/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@productOffer',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@productOffer',
        'as' => 'admin.product.generated::styx85fD8237Iwqw',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::Vu0oC50nznEhBvb7' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/purchasable-product',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@purchasableProducts',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@purchasableProducts',
        'as' => 'admin.product.generated::Vu0oC50nznEhBvb7',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::Bd2eIiJNwFOHId5a' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/simple-product',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductController@simpleProducts',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductController@simpleProducts',
        'as' => 'admin.product.generated::Bd2eIiJNwFOHId5a',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@index',
        'as' => 'admin.product.variation.',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::GReyifXdTEqxHAAn' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/{product}/tree',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@tree',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@tree',
        'as' => 'admin.product.variation.generated::GReyifXdTEqxHAAn',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::c3LJo8qDp5H1RuIQ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/{product}/single-tree',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@singleTree',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@singleTree',
        'as' => 'admin.product.variation.generated::c3LJo8qDp5H1RuIQ',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::ab6UrnRFPwQZVvK4' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/{product}/tree-with-selected',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@treeWithSelected',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@treeWithSelected',
        'as' => 'admin.product.variation.generated::ab6UrnRFPwQZVvK4',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::xE4VkEvMSuxUjNyE' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product/variation/{product}/store',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@store',
        'as' => 'admin.product.variation.generated::xE4VkEvMSuxUjNyE',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::bfX6C6k7FmWWbUpq' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/product/variation/{product}/update/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@update',
        'as' => 'admin.product.variation.generated::bfX6C6k7FmWWbUpq',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::VwpYNc4xffzctp63' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/product/variation/{product}/destroy/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@destroy',
        'as' => 'admin.product.variation.generated::VwpYNc4xffzctp63',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::v4JG7OQk3KHViYuo' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/{product}/show/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@show',
        'as' => 'admin.product.variation.generated::v4JG7OQk3KHViYuo',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.variation.generated::k84ukCyq7jGdRdjX' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/variation/ancestors-and-self/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@ancestorsToString',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@ancestorsToString',
        'as' => 'admin.product.variation.generated::k84ukCyq7jGdRdjX',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/variation',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::NzZZIEic52bEmuLs' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/initial-variation/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@initialVariation',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@initialVariation',
        'as' => 'admin.product.generated::NzZZIEic52bEmuLs',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::ZTHfK89qRUftm6hc' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/children-variation/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@childrenVariation',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@childrenVariation',
        'as' => 'admin.product.generated::ZTHfK89qRUftm6hc',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.generated::lmg6mizu1tZgUHgY' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/ancestors-and-self-id/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@ancestorsAndSelfId',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVariationController@ancestorsAndSelfId',
        'as' => 'admin.product.generated::lmg6mizu1tZgUHgY',
        'namespace' => NULL,
        'prefix' => 'api/admin/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.video.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/video/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@index',
        'as' => 'admin.product.video.',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/video',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.video.generated::rFhHCVIwiISm0A2j' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product/video/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@store',
        'as' => 'admin.product.video.generated::rFhHCVIwiISm0A2j',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/video',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.video.generated::HoaPrK1JitmDtAps' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/product/video/{product}/{productVideo}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@update',
        'as' => 'admin.product.video.generated::HoaPrK1JitmDtAps',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/video',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.video.generated::90faWQJAIsEYaGyM' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/product/video/{product}/{productVideo}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductVideoController@destroy',
        'as' => 'admin.product.video.generated::90faWQJAIsEYaGyM',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/video',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.seo.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product/seo/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSeoController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSeoController@index',
        'as' => 'admin.product.seo.',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/seo',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product.seo.generated::A5WS4NLghr3hqQIs' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/product/seo/{product}/update',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSeoController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSeoController@update',
        'as' => 'admin.product.seo.generated::A5WS4NLghr3hqQIs',
        'namespace' => NULL,
        'prefix' => 'api/admin/product/seo',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.country-code.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/country-code',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@index',
        'as' => 'admin.country-code.',
        'namespace' => NULL,
        'prefix' => 'api/admin/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.country-code.generated::puXvGuxNmhpIhGp6' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/country-code/show/{country}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@show',
        'as' => 'admin.country-code.generated::puXvGuxNmhpIhGp6',
        'namespace' => NULL,
        'prefix' => 'api/admin/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.country-code.generated::ixv0M06mlBhoWvbq' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/country-code/calling-code/{callingCode}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@callingCode',
        'controller' => 'App\\Http\\Controllers\\Admin\\CountryCodeController@callingCode',
        'as' => 'admin.country-code.generated::ixv0M06mlBhoWvbq',
        'namespace' => NULL,
        'prefix' => 'api/admin/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@index',
        'as' => 'admin.administrator.',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::em2B9XmmspmjOFFQ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator/show/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@show',
        'as' => 'admin.administrator.generated::em2B9XmmspmjOFFQ',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::yMOinFfX4AEojcYt' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/administrator',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@store',
        'as' => 'admin.administrator.generated::yMOinFfX4AEojcYt',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::0VHQ0Afm37eZX9pz' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/administrator/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@update',
        'as' => 'admin.administrator.generated::0VHQ0Afm37eZX9pz',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::7v9iwQjt9YWnmyvf' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/administrator/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@destroy',
        'as' => 'admin.administrator.generated::7v9iwQjt9YWnmyvf',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::KFvCmSHLIFGparLX' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@export',
        'as' => 'admin.administrator.generated::KFvCmSHLIFGparLX',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::2veykL4Mldag9s6z' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/administrator/change-password/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@changePassword',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@changePassword',
        'as' => 'admin.administrator.generated::2veykL4Mldag9s6z',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::xBWSKRyCp2yZ2fxk' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/administrator/change-image/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@changeImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@changeImage',
        'as' => 'admin.administrator.generated::xBWSKRyCp2yZ2fxk',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::OFlK3ZH8Ga7cDzp8' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator/my-order/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorController@myOrder',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorController@myOrder',
        'as' => 'admin.administrator.generated::OFlK3ZH8Ga7cDzp8',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::kfEFFDRpIdYZnU75' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator/address/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@index',
        'as' => 'admin.administrator.generated::kfEFFDRpIdYZnU75',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::P4cGXVv2a58lZObP' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/administrator/address/show/{administrator}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@show',
        'as' => 'admin.administrator.generated::P4cGXVv2a58lZObP',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::5WXuGwwcYp3YGNxS' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/administrator/address/{administrator}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@store',
        'as' => 'admin.administrator.generated::5WXuGwwcYp3YGNxS',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::ov413kQL2znkLKEN' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/administrator/address/{administrator}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@update',
        'as' => 'admin.administrator.generated::ov413kQL2znkLKEN',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.administrator.generated::JQSCCjsCLD7QFbDZ' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/administrator/address/{administrator}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\AdministratorAddressController@destroy',
        'as' => 'admin.administrator.generated::JQSCCjsCLD7QFbDZ',
        'namespace' => NULL,
        'prefix' => 'api/admin/administrator',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@index',
        'as' => 'admin.customer.',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::WjoivjHi1VNnzfCd' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/customer',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@store',
        'as' => 'admin.customer.generated::WjoivjHi1VNnzfCd',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::IEsqLxLscdC8JhT5' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer/show/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@show',
        'as' => 'admin.customer.generated::IEsqLxLscdC8JhT5',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::cA7Sd7Z34CVvijKr' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/customer/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@update',
        'as' => 'admin.customer.generated::cA7Sd7Z34CVvijKr',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::Yco8pQKKBMNAYlBK' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/customer/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@destroy',
        'as' => 'admin.customer.generated::Yco8pQKKBMNAYlBK',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::ZAM4xBoaR0qGkZUU' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@export',
        'as' => 'admin.customer.generated::ZAM4xBoaR0qGkZUU',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::4O5du0IKekaOcTwi' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/customer/change-password/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@changePassword',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@changePassword',
        'as' => 'admin.customer.generated::4O5du0IKekaOcTwi',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::Y8p0m6x1zU22vgOg' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/customer/change-image/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@changeImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@changeImage',
        'as' => 'admin.customer.generated::Y8p0m6x1zU22vgOg',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::ZvZtqpzskUNwcQWm' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer/my-order/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerController@myOrder',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerController@myOrder',
        'as' => 'admin.customer.generated::ZvZtqpzskUNwcQWm',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::2mbmtqV1Hv63M9jg' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer/address/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@index',
        'as' => 'admin.customer.generated::2mbmtqV1Hv63M9jg',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::9WeK3TNoV7fW5CNX' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/customer/address/show/{customer}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@show',
        'as' => 'admin.customer.generated::9WeK3TNoV7fW5CNX',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::enaF3QF5bQgpuQc0' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/customer/address/{customer}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@store',
        'as' => 'admin.customer.generated::enaF3QF5bQgpuQc0',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::wHBzmWjVlVDI3Fla' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/customer/address/{customer}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@update',
        'as' => 'admin.customer.generated::wHBzmWjVlVDI3Fla',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.customer.generated::eArJ3cbJD9SPVFJk' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/customer/address/{customer}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\CustomerAddressController@destroy',
        'as' => 'admin.customer.generated::eArJ3cbJD9SPVFJk',
        'namespace' => NULL,
        'prefix' => 'api/admin/customer',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@index',
        'as' => 'admin.employee.',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::QeuRXS6dGMoW2xUG' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/employee',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@store',
        'as' => 'admin.employee.generated::QeuRXS6dGMoW2xUG',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::XeGjIyiwWTGvoeih' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee/show/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@show',
        'as' => 'admin.employee.generated::XeGjIyiwWTGvoeih',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::XEpqdXgye0WhTuy8' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/employee/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@update',
        'as' => 'admin.employee.generated::XEpqdXgye0WhTuy8',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::cah4WSutstIlnlqs' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/employee/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@destroy',
        'as' => 'admin.employee.generated::cah4WSutstIlnlqs',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::8QHrxDqe8rqQ2pkl' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@export',
        'as' => 'admin.employee.generated::8QHrxDqe8rqQ2pkl',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::tH7N58qYharQspli' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/employee/change-password/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@changePassword',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@changePassword',
        'as' => 'admin.employee.generated::tH7N58qYharQspli',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::ZlEHLMPm9WXU6COn' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/employee/change-image/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@changeImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@changeImage',
        'as' => 'admin.employee.generated::ZlEHLMPm9WXU6COn',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::6TD9RaKS9pYk8Tns' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee/my-order/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeController@myOrder',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeController@myOrder',
        'as' => 'admin.employee.generated::6TD9RaKS9pYk8Tns',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::w6bV5nMm90don486' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee/address/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@index',
        'as' => 'admin.employee.generated::w6bV5nMm90don486',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::hH2ilLM996qHEhGf' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/employee/address/show/{employee}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@show',
        'as' => 'admin.employee.generated::hH2ilLM996qHEhGf',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::maSBtMZponvnM66H' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/employee/address/{employee}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@store',
        'as' => 'admin.employee.generated::maSBtMZponvnM66H',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::6BM9yF67mX0g4ipq' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/admin/employee/address/{employee}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@update',
        'as' => 'admin.employee.generated::6BM9yF67mX0g4ipq',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.employee.generated::nkyGlfLDj2Qi9Op9' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/employee/address/{employee}/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\EmployeeAddressController@destroy',
        'as' => 'admin.employee.generated::nkyGlfLDj2Qi9Op9',
        'namespace' => NULL,
        'prefix' => 'api/admin/employee',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.my-order.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/my-order/show/{user}/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\MyOrderDetailsController@orderDetails',
        'controller' => 'App\\Http\\Controllers\\Admin\\MyOrderDetailsController@orderDetails',
        'as' => 'admin.my-order.',
        'namespace' => NULL,
        'prefix' => 'api/admin/my-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/promotion',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@index',
        'as' => 'admin.promotion.',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::24R2ZvIAvdzUr3EK' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/promotion/show/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@show',
        'as' => 'admin.promotion.generated::24R2ZvIAvdzUr3EK',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::7bZO3w2S9Ltc37R8' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/promotion',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@store',
        'as' => 'admin.promotion.generated::7bZO3w2S9Ltc37R8',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::Tny5AUznUf7tDChr' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/promotion/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@update',
        'as' => 'admin.promotion.generated::Tny5AUznUf7tDChr',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::euVQXKfLd7wRowT8' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/promotion/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@destroy',
        'as' => 'admin.promotion.generated::euVQXKfLd7wRowT8',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::yrq8Pkxjl6XqeELU' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/promotion/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@export',
        'as' => 'admin.promotion.generated::yrq8Pkxjl6XqeELU',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::NV2hxDgLu5AQux3i' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/promotion/change-image/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionController@changeImage',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionController@changeImage',
        'as' => 'admin.promotion.generated::NV2hxDgLu5AQux3i',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::AReU0gqCDoX70Zto' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/promotion/product/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@index',
        'as' => 'admin.promotion.generated::AReU0gqCDoX70Zto',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::byLWZMEmC4F3nWh2' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/promotion/product/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@store',
        'as' => 'admin.promotion.generated::byLWZMEmC4F3nWh2',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.promotion.generated::GjB0SxKHj6wixMvH' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/promotion/product/{promotion}/{promotionProduct}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PromotionProductController@destroy',
        'as' => 'admin.promotion.generated::GjB0SxKHj6wixMvH',
        'namespace' => NULL,
        'prefix' => 'api/admin/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product-section',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@index',
        'as' => 'admin.product-section.',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::WEfwXNBGFH8NX73S' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product-section/show/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@show',
        'as' => 'admin.product-section.generated::WEfwXNBGFH8NX73S',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::POitJBTIfVlhIjRh' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product-section',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@store',
        'as' => 'admin.product-section.generated::POitJBTIfVlhIjRh',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::lIOoYRsPK6S3IR6m' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/product-section/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@update',
        'as' => 'admin.product-section.generated::lIOoYRsPK6S3IR6m',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::ThxmeUBix5yCvtMG' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/product-section/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@destroy',
        'as' => 'admin.product-section.generated::ThxmeUBix5yCvtMG',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::kFBkNEghWibqUJfN' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product-section/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionController@export',
        'as' => 'admin.product-section.generated::kFBkNEghWibqUJfN',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::5am6039tCbT16ZyC' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/product-section/product/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@index',
        'as' => 'admin.product-section.generated::5am6039tCbT16ZyC',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::sL51H6NT2OfNnPKa' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/product-section/product/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@store',
        'as' => 'admin.product-section.generated::sL51H6NT2OfNnPKa',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.product-section.generated::0POwOQNd4gvSCLX2' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/product-section/product/{productSection}/{productSectionProduct}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductSectionProductController@destroy',
        'as' => 'admin.product-section.generated::0POwOQNd4gvSCLX2',
        'namespace' => NULL,
        'prefix' => 'api/admin/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.transaction.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/transaction',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TransactionController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\TransactionController@index',
        'as' => 'admin.transaction.',
        'namespace' => NULL,
        'prefix' => 'api/admin/transaction',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.transaction.generated::vEpTrOzCQNpcJVIB' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/transaction/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\TransactionController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\TransactionController@export',
        'as' => 'admin.transaction.generated::vEpTrOzCQNpcJVIB',
        'namespace' => NULL,
        'prefix' => 'api/admin/transaction',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.sales-report.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/sales-report',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SalesReportController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SalesReportController@index',
        'as' => 'admin.sales-report.',
        'namespace' => NULL,
        'prefix' => 'api/admin/sales-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.sales-report.generated::TypXex0XatPrJQzl' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/sales-report/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SalesReportController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\SalesReportController@export',
        'as' => 'admin.sales-report.generated::TypXex0XatPrJQzl',
        'namespace' => NULL,
        'prefix' => 'api/admin/sales-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.credit-balance-report.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/credit-balance-report',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CreditBalanceReportController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CreditBalanceReportController@index',
        'as' => 'admin.credit-balance-report.',
        'namespace' => NULL,
        'prefix' => 'api/admin/credit-balance-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.credit-balance-report.generated::ewU41DUSgVPPdZbM' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/credit-balance-report/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CreditBalanceReportController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\CreditBalanceReportController@export',
        'as' => 'admin.credit-balance-report.generated::ewU41DUSgVPPdZbM',
        'namespace' => NULL,
        'prefix' => 'api/admin/credit-balance-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.push-notification.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/push-notification',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@index',
        'as' => 'admin.push-notification.',
        'namespace' => NULL,
        'prefix' => 'api/admin/push-notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.push-notification.generated::9HE6KxA5gRM3b348' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/push-notification',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@store',
        'as' => 'admin.push-notification.generated::9HE6KxA5gRM3b348',
        'namespace' => NULL,
        'prefix' => 'api/admin/push-notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.push-notification.generated::cz4UodBYhcSv7dK1' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/push-notification/show/{pushNotification}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@show',
        'as' => 'admin.push-notification.generated::cz4UodBYhcSv7dK1',
        'namespace' => NULL,
        'prefix' => 'api/admin/push-notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.push-notification.generated::dpkUDS8AIZiFm9x3' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/push-notification/{pushNotification}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@destroy',
        'as' => 'admin.push-notification.generated::dpkUDS8AIZiFm9x3',
        'namespace' => NULL,
        'prefix' => 'api/admin/push-notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.push-notification.generated::aTqqSP0kmZUpUpmG' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/push-notification/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\PushNotificationController@export',
        'as' => 'admin.push-notification.generated::aTqqSP0kmZUpUpmG',
        'namespace' => NULL,
        'prefix' => 'api/admin/push-notification',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.users.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/users',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SimpleUserController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SimpleUserController@index',
        'as' => 'admin.users.',
        'namespace' => NULL,
        'prefix' => 'api/admin/users',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/coupon',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@index',
        'as' => 'admin.coupon.',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.generated::ERHnsqIxUoKxWXMh' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/coupon/show/{coupon}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@show',
        'as' => 'admin.coupon.generated::ERHnsqIxUoKxWXMh',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.generated::aIq3ZPxNU7bv0k7Y' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/coupon',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@store',
        'as' => 'admin.coupon.generated::aIq3ZPxNU7bv0k7Y',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.generated::gziYhoQsjBDOMaNO' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/coupon/{coupon}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@update',
        'as' => 'admin.coupon.generated::gziYhoQsjBDOMaNO',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.generated::ioyv3ewJ4BT3qlkh' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/coupon/{coupon}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@destroy',
        'as' => 'admin.coupon.generated::ioyv3ewJ4BT3qlkh',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.coupon.generated::wEA9WSuDdtULx3AC' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/coupon/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\CouponController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\CouponController@export',
        'as' => 'admin.coupon.generated::wEA9WSuDdtULx3AC',
        'namespace' => NULL,
        'prefix' => 'api/admin/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@index',
        'as' => 'admin.purchase.',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::5mufN9cW5iLMC4DL' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/purchase',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@store',
        'as' => 'admin.purchase.generated::5mufN9cW5iLMC4DL',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::C1vf58v6JSqYcSyq' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/show/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@show',
        'as' => 'admin.purchase.generated::C1vf58v6JSqYcSyq',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::RH5QCmdHsnZf1ukl' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/edit/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@edit',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@edit',
        'as' => 'admin.purchase.generated::RH5QCmdHsnZf1ukl',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::5ztGE9vLUo9WQAwD' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/purchase/update/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@update',
        'as' => 'admin.purchase.generated::5ztGE9vLUo9WQAwD',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::DOam8IvV9pTQ1WWB' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/purchase/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@destroy',
        'as' => 'admin.purchase.generated::DOam8IvV9pTQ1WWB',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::hP87GYNEuYhtUzG1' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@export',
        'as' => 'admin.purchase.generated::hP87GYNEuYhtUzG1',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::eKIWEqgnG3cIxJHW' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/download-attachment/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@downloadAttachment',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@downloadAttachment',
        'as' => 'admin.purchase.generated::eKIWEqgnG3cIxJHW',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::ZZkg8Rjpvbv3HB3J' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/payment/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentHistory',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentHistory',
        'as' => 'admin.purchase.generated::ZZkg8Rjpvbv3HB3J',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::jJNmH9VYfcutuXUX' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/purchase/payment/{purchase}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@payment',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@payment',
        'as' => 'admin.purchase.generated::jJNmH9VYfcutuXUX',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::UMrq4o1Gd4t5NEKM' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/purchase/payment/download-attachment/{purchasePayment}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentDownloadAttachment',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentDownloadAttachment',
        'as' => 'admin.purchase.generated::UMrq4o1Gd4t5NEKM',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.purchase.generated::e4oq1eD0hSbtPzpf' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/purchase/payment/{purchase}/{purchasePayment}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentDestroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PurchaseController@paymentDestroy',
        'as' => 'admin.purchase.generated::e4oq1eD0hSbtPzpf',
        'namespace' => NULL,
        'prefix' => 'api/admin/purchase',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.stock.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/stock',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\StockController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\StockController@index',
        'as' => 'admin.stock.',
        'namespace' => NULL,
        'prefix' => 'api/admin/stock',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.stock.generated::DZuW6C2dszoAHEZR' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/stock/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\StockController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\StockController@export',
        'as' => 'admin.stock.generated::DZuW6C2dszoAHEZR',
        'namespace' => NULL,
        'prefix' => 'api/admin/stock',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@index',
        'as' => 'admin.return-order.',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::EPZMX7uHhd8uIIcP' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/return-order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@store',
        'as' => 'admin.return-order.generated::EPZMX7uHhd8uIIcP',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::NUwBeR6NPsWcobvA' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-order/show/{returnOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@show',
        'as' => 'admin.return-order.generated::NUwBeR6NPsWcobvA',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::TQfqbjaAC1dUAY8e' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-order/edit/{returnOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@edit',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@edit',
        'as' => 'admin.return-order.generated::TQfqbjaAC1dUAY8e',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::FfLzV1UfheB5D2wT' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/return-order/update/{returnOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@update',
        'as' => 'admin.return-order.generated::FfLzV1UfheB5D2wT',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::Z0fZdRNVLeWMpIHV' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/return-order/{returnOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@destroy',
        'as' => 'admin.return-order.generated::Z0fZdRNVLeWMpIHV',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::ZBs191fWCGcocBpT' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-order/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@export',
        'as' => 'admin.return-order.generated::ZBs191fWCGcocBpT',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-order.generated::wF0gr01AwVONXL3m' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-order/download-attachment/{returnOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@downloadAttachment',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnOrderController@downloadAttachment',
        'as' => 'admin.return-order.generated::wF0gr01AwVONXL3m',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/damage',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@index',
        'as' => 'admin.damage.',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::AOLt36eoT9gaacaq' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/damage',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@store',
        'as' => 'admin.damage.generated::AOLt36eoT9gaacaq',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::sdF4pnPbIqqtrXHe' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/damage/show/{damage}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@show',
        'as' => 'admin.damage.generated::sdF4pnPbIqqtrXHe',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::FVHwFL5UJSK9Rrw8' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/damage/edit/{damage}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@edit',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@edit',
        'as' => 'admin.damage.generated::FVHwFL5UJSK9Rrw8',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::UBubbzqLs6qp5iOa' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/admin/damage/update/{damage}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@update',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@update',
        'as' => 'admin.damage.generated::UBubbzqLs6qp5iOa',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::tYDOOYMWJgXWeebi' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/damage/{damage}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@destroy',
        'as' => 'admin.damage.generated::tYDOOYMWJgXWeebi',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::Hmvomju9mZIL7sUb' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/damage/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@export',
        'as' => 'admin.damage.generated::Hmvomju9mZIL7sUb',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.damage.generated::WD7eE6pbzyjb5aPn' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/damage/download-attachment/{damage}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\DamageController@downloadAttachment',
        'controller' => 'App\\Http\\Controllers\\Admin\\DamageController@downloadAttachment',
        'as' => 'admin.damage.generated::WD7eE6pbzyjb5aPn',
        'namespace' => NULL,
        'prefix' => 'api/admin/damage',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/online-order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@index',
        'as' => 'admin.onlineOrder.',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.generated::ArIXKzEDN9Kc4S6f' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/online-order/show/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@show',
        'as' => 'admin.onlineOrder.generated::ArIXKzEDN9Kc4S6f',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.generated::SoLf8ut2NhGNM5GJ' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/online-order/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@destroy',
        'as' => 'admin.onlineOrder.generated::SoLf8ut2NhGNM5GJ',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.generated::IjiuoWM6UeBlr2yE' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/online-order/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@export',
        'as' => 'admin.onlineOrder.generated::IjiuoWM6UeBlr2yE',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.generated::dh3ZMTWBvc67Z03h' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/online-order/change-status/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@changeStatus',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@changeStatus',
        'as' => 'admin.onlineOrder.generated::dh3ZMTWBvc67Z03h',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.onlineOrder.generated::suTD75LUK3ltDueu' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/online-order/change-payment-status/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@changePaymentStatus',
        'controller' => 'App\\Http\\Controllers\\Admin\\OnlineOrderController@changePaymentStatus',
        'as' => 'admin.onlineOrder.generated::suTD75LUK3ltDueu',
        'namespace' => NULL,
        'prefix' => 'api/admin/online-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.products-report.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/products-report',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductsReportController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductsReportController@index',
        'as' => 'admin.products-report.',
        'namespace' => NULL,
        'prefix' => 'api/admin/products-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.products-report.generated::aN2rkk4cgJFcHQKJ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/products-report/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ProductsReportController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\ProductsReportController@export',
        'as' => 'admin.products-report.generated::aN2rkk4cgJFcHQKJ',
        'namespace' => NULL,
        'prefix' => 'api/admin/products-report',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/pos-order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@index',
        'as' => 'admin.posOrder.',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.generated::d9enOZrL3OmiTdji' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/pos-order/show/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@show',
        'as' => 'admin.posOrder.generated::d9enOZrL3OmiTdji',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.generated::89vLEqxhHrLn2BDi' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/pos-order/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@destroy',
        'as' => 'admin.posOrder.generated::89vLEqxhHrLn2BDi',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.generated::EbNUUDdXaflCjHPK' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/pos-order/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@export',
        'as' => 'admin.posOrder.generated::EbNUUDdXaflCjHPK',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.generated::Ysaw0ahuCSPocQTR' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/pos-order/change-status/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@changeStatus',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@changeStatus',
        'as' => 'admin.posOrder.generated::Ysaw0ahuCSPocQTR',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.posOrder.generated::t0xQ3dPK7bf2A8bf' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/pos-order/change-payment-status/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosOrderController@changePaymentStatus',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosOrderController@changePaymentStatus',
        'as' => 'admin.posOrder.generated::t0xQ3dPK7bf2A8bf',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.pos.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/pos',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\PosController@store',
        'controller' => 'App\\Http\\Controllers\\Admin\\PosController@store',
        'as' => 'admin.pos.',
        'namespace' => NULL,
        'prefix' => 'api/admin/pos',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-and-refund.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-and-refund',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@index',
        'as' => 'admin.return-and-refund.',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-and-refund',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-and-refund.generated::Up3GJz0XhReOgAeN' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-and-refund/show/{returnAndRefund}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@show',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@show',
        'as' => 'admin.return-and-refund.generated::Up3GJz0XhReOgAeN',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-and-refund',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-and-refund.generated::e8fyxkeHHndJooGt' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/return-and-refund/change-status/{returnAndRefund}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@changeStatus',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@changeStatus',
        'as' => 'admin.return-and-refund.generated::e8fyxkeHHndJooGt',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-and-refund',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.return-and-refund.generated::g4xRwgZXtflJT19s' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/return-and-refund/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
          2 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\ReturnAndRefundController@export',
        'as' => 'admin.return-and-refund.generated::g4xRwgZXtflJT19s',
        'namespace' => NULL,
        'prefix' => 'api/admin/return-and-refund',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.subscriber.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/subscriber',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SubscriberController@index',
        'controller' => 'App\\Http\\Controllers\\Admin\\SubscriberController@index',
        'as' => 'admin.subscriber.',
        'namespace' => NULL,
        'prefix' => 'api/admin/subscriber',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.subscriber.generated::5F4sks3BBYxlOBaN' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/admin/subscriber/{subscriber}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SubscriberController@destroy',
        'controller' => 'App\\Http\\Controllers\\Admin\\SubscriberController@destroy',
        'as' => 'admin.subscriber.generated::5F4sks3BBYxlOBaN',
        'namespace' => NULL,
        'prefix' => 'api/admin/subscriber',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.subscriber.generated::KpuX4Y2He0cEOWQB' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/admin/subscriber/export',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SubscriberController@export',
        'controller' => 'App\\Http\\Controllers\\Admin\\SubscriberController@export',
        'as' => 'admin.subscriber.generated::KpuX4Y2He0cEOWQB',
        'namespace' => NULL,
        'prefix' => 'api/admin/subscriber',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'admin.subscriber.generated::LywdnOTK3g6Gfp5S' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/admin/subscriber/send-email',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Admin\\SubscriberController@sendEmail',
        'controller' => 'App\\Http\\Controllers\\Admin\\SubscriberController@sendEmail',
        'as' => 'admin.subscriber.generated::LywdnOTK3g6Gfp5S',
        'namespace' => NULL,
        'prefix' => 'api/admin/subscriber',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.setting.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/setting',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\SettingController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\SettingController@index',
        'as' => 'frontend.setting.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/setting',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.country-code.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/country-code',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@index',
        'as' => 'frontend.country-code.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.country-code.generated::F5C0PCNApERjuAWU' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/country-code/show/{country}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@show',
        'as' => 'frontend.country-code.generated::F5C0PCNApERjuAWU',
        'namespace' => NULL,
        'prefix' => 'api/frontend/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.country-code.generated::1BrGz35vzVwAtljb' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/country-code/calling-code/{callingCode}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@callingCode',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CountryCodeController@callingCode',
        'as' => 'frontend.country-code.generated::1BrGz35vzVwAtljb',
        'namespace' => NULL,
        'prefix' => 'api/frontend/country-code',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.address.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/address',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\AddressController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\AddressController@index',
        'as' => 'frontend.address.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/address',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.address.generated::509nn1lJG7Mm1ISE' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/address/show/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\AddressController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\AddressController@show',
        'as' => 'frontend.address.generated::509nn1lJG7Mm1ISE',
        'namespace' => NULL,
        'prefix' => 'api/frontend/address',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.address.generated::ktffRwQgalKSeYyA' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/address',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\AddressController@store',
        'controller' => 'App\\Http\\Controllers\\Frontend\\AddressController@store',
        'as' => 'frontend.address.generated::ktffRwQgalKSeYyA',
        'namespace' => NULL,
        'prefix' => 'api/frontend/address',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.address.generated::xmpkriDmfIVYgVLX' => 
    array (
      'methods' => 
      array (
        0 => 'PUT',
        1 => 'PATCH',
      ),
      'uri' => 'api/frontend/address/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\AddressController@update',
        'controller' => 'App\\Http\\Controllers\\Frontend\\AddressController@update',
        'as' => 'frontend.address.generated::xmpkriDmfIVYgVLX',
        'namespace' => NULL,
        'prefix' => 'api/frontend/address',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.address.generated::9IRPVII1hvcAH1Td' => 
    array (
      'methods' => 
      array (
        0 => 'DELETE',
      ),
      'uri' => 'api/frontend/address/{address}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\AddressController@destroy',
        'controller' => 'App\\Http\\Controllers\\Frontend\\AddressController@destroy',
        'as' => 'frontend.address.generated::9IRPVII1hvcAH1Td',
        'namespace' => NULL,
        'prefix' => 'api/frontend/address',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.language.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/language',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\LanguageController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\LanguageController@index',
        'as' => 'frontend.language.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.language.generated::qedS6mrLAnwuFUV0' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/language/show/{language}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\LanguageController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\LanguageController@show',
        'as' => 'frontend.language.generated::qedS6mrLAnwuFUV0',
        'namespace' => NULL,
        'prefix' => 'api/frontend/language',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.slider.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/slider',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\SliderController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\SliderController@index',
        'as' => 'frontend.slider.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/slider',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-category.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-category',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@index',
        'as' => 'frontend.product-category.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-category.generated::srTCVi1Kg0uN5JmX' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-category/ancestors-and-self/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@ancestorsAndSelf',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@ancestorsAndSelf',
        'as' => 'frontend.product-category.generated::srTCVi1Kg0uN5JmX',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'productCategory' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-category.generated::r3yOHrQ7n4fp8u2w' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-category/tree',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@tree',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@tree',
        'as' => 'frontend.product-category.generated::r3yOHrQ7n4fp8u2w',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-category.generated::hVlf6zn8CSyvi3Vw' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-category/show/{productCategory}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductCategoryController@show',
        'as' => 'frontend.product-category.generated::hVlf6zn8CSyvi3Vw',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-category',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'productCategory' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@index',
        'as' => 'frontend.product.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::R4kYQtnHpf6i4a6q' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/show/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@show',
        'as' => 'frontend.product.generated::R4kYQtnHpf6i4a6q',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'product' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::ZlSaGNUbtfQj0PU5' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/popular-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@mostPopularProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@mostPopularProducts',
        'as' => 'frontend.product.generated::ZlSaGNUbtfQj0PU5',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::50fcTqhZbYvFhOWo' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/flash-sale-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@flashSaleProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@flashSaleProducts',
        'as' => 'frontend.product.generated::50fcTqhZbYvFhOWo',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::CtMMvJrqLS1zyt5i' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/product/category-wise-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@categoryWiseProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@categoryWiseProducts',
        'as' => 'frontend.product.generated::CtMMvJrqLS1zyt5i',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::tAeS91wnX9SARVA4' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/offer-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@offerProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@offerProducts',
        'as' => 'frontend.product.generated::tAeS91wnX9SARVA4',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::66AaBEDaq1Bx2XSQ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/wishlist-products',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@wishlistProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@wishlistProducts',
        'as' => 'frontend.product.generated::66AaBEDaq1Bx2XSQ',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::ZEnvVCcqTffqCSzt' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/related-products/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@relatedProducts',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@relatedProducts',
        'as' => 'frontend.product.generated::ZEnvVCcqTffqCSzt',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'product' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::v6XWoFIkbHoIgQOY' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/initial-variation/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@initialVariation',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@initialVariation',
        'as' => 'frontend.product.generated::v6XWoFIkbHoIgQOY',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::t6YdU7fjo6XZ8TzM' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/children-variation/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@childrenVariation',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@childrenVariation',
        'as' => 'frontend.product.generated::t6YdU7fjo6XZ8TzM',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::U9Eq0jy5qhPGPJuH' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/variation/ancestors-and-self/{productVariation}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@ancestorsToString',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@ancestorsToString',
        'as' => 'frontend.product.generated::U9Eq0jy5qhPGPJuH',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::oS7iwXNamUjUbKHJ' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/all-variation/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@allVariation',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductVariationController@allVariation',
        'as' => 'frontend.product.generated::oS7iwXNamUjUbKHJ',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'product' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product.generated::SGuXj4aULzUu9NrC' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product/show-with-trashed/{product}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductController@showWithTrashed',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductController@showWithTrashed',
        'as' => 'frontend.product.generated::SGuXj4aULzUu9NrC',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'product' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => true,
    ),
    'frontend.page.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/page',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PageController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PageController@index',
        'as' => 'frontend.page.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.page.generated::bYbw2Jep2OzKpyYk' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/page/show/{page}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PageController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PageController@show',
        'as' => 'frontend.page.generated::bYbw2Jep2OzKpyYk',
        'namespace' => NULL,
        'prefix' => 'api/frontend/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'page' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.page.generated::Xf2txcz95FX5Uyns' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/page/page-info/{page}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PageController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PageController@show',
        'as' => 'frontend.page.generated::Xf2txcz95FX5Uyns',
        'namespace' => NULL,
        'prefix' => 'api/frontend/page',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.promotion.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/promotion',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PromotionController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PromotionController@index',
        'as' => 'frontend.promotion.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.promotion.generated::f3aPA2meAVgy60qC' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/promotion/show/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PromotionController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PromotionController@show',
        'as' => 'frontend.promotion.generated::f3aPA2meAVgy60qC',
        'namespace' => NULL,
        'prefix' => 'api/frontend/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'promotion' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.promotion.generated::BoDd0LztHVoR9dJU' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/promotion/products/{promotion}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PromotionProductController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PromotionProductController@index',
        'as' => 'frontend.promotion.generated::BoDd0LztHVoR9dJU',
        'namespace' => NULL,
        'prefix' => 'api/frontend/promotion',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'promotion' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.productSection.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-section',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductSectionController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductSectionController@index',
        'as' => 'frontend.productSection.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.productSection.generated::GLqPHxDi9LatceTt' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-section/show/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductSectionController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductSectionController@show',
        'as' => 'frontend.productSection.generated::GLqPHxDi9LatceTt',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'productSection' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.productSection.generated::8mU7YNEMKplBzgSF' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-section/products/{productSection}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductSectionProductController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductSectionProductController@index',
        'as' => 'frontend.productSection.generated::8mU7YNEMKplBzgSF',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-section',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'productSection' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-brand.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-brand',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductBrandController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductBrandController@index',
        'as' => 'frontend.product-brand.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-brand',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.benefit.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/benefit',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\BenefitController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\BenefitController@index',
        'as' => 'frontend.benefit.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/benefit',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.wishlist.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/wishlist',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\WishlistController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\WishlistController@index',
        'as' => 'frontend.wishlist.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/wishlist',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.wishlist.generated::by0B8lCIc0a8Ge8v' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/wishlist/toggle',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\WishlistController@toggle',
        'controller' => 'App\\Http\\Controllers\\Frontend\\WishlistController@toggle',
        'as' => 'frontend.wishlist.generated::by0B8lCIc0a8Ge8v',
        'namespace' => NULL,
        'prefix' => 'api/frontend/wishlist',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.coupon.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/coupon',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CouponController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CouponController@index',
        'as' => 'frontend.coupon.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.coupon.generated::hbkM3beIYNZSoU7L' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/coupon/coupon-checking',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CouponController@couponChecking',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CouponController@couponChecking',
        'as' => 'frontend.coupon.generated::hbkM3beIYNZSoU7L',
        'namespace' => NULL,
        'prefix' => 'api/frontend/coupon',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.payment-gateway.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/payment-gateway',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentGatewayController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentGatewayController@index',
        'as' => 'frontend.payment-gateway.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/payment-gateway',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.order-area.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/order-area',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OrderAreaController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OrderAreaController@index',
        'as' => 'frontend.order-area.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/order-area',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.order.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OrderController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OrderController@index',
        'as' => 'frontend.order.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.order.generated::yJ8zyIVeBNBMLI9T' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/order/show/{frontendOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OrderController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OrderController@show',
        'as' => 'frontend.order.generated::yJ8zyIVeBNBMLI9T',
        'namespace' => NULL,
        'prefix' => 'api/frontend/order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.order.generated::urRLwPuvEPy56uoF' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OrderController@store',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OrderController@store',
        'as' => 'frontend.order.generated::urRLwPuvEPy56uoF',
        'namespace' => NULL,
        'prefix' => 'api/frontend/order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.order.generated::FhxSTg49J3iZDSJj' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/order/change-status/{frontendOrder}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OrderController@changeStatus',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OrderController@changeStatus',
        'as' => 'frontend.order.generated::FhxSTg49J3iZDSJj',
        'namespace' => NULL,
        'prefix' => 'api/frontend/order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.device-token.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/device-token/web',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\TokenStoreController@webToken',
        'controller' => 'App\\Http\\Controllers\\Frontend\\TokenStoreController@webToken',
        'as' => 'frontend.device-token.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/device-token',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.device-token.generated::CzuK6ctWDDZ9pEym' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/device-token/mobile',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\TokenStoreController@deviceToken',
        'controller' => 'App\\Http\\Controllers\\Frontend\\TokenStoreController@deviceToken',
        'as' => 'frontend.device-token.generated::CzuK6ctWDDZ9pEym',
        'namespace' => NULL,
        'prefix' => 'api/frontend/device-token',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.subscriber.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/subscriber',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\SubscriberController@store',
        'controller' => 'App\\Http\\Controllers\\Frontend\\SubscriberController@store',
        'as' => 'frontend.subscriber.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/subscriber',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.return-reason.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/return-reason',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ReturnReasonController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ReturnReasonController@index',
        'as' => 'frontend.return-reason.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/return-reason',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.return-order.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/return-order',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@index',
        'as' => 'frontend.return-order.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.return-order.generated::ciM1pR6BQ66qBMk4' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/return-order/request/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@store',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@store',
        'as' => 'frontend.return-order.generated::ciM1pR6BQ66qBMk4',
        'namespace' => NULL,
        'prefix' => 'api/frontend/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.return-order.generated::qj5G2RzvEP6dTC6H' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/return-order/show/{returnAndRefund}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ReturnAndRefundController@show',
        'as' => 'frontend.return-order.generated::qj5G2RzvEP6dTC6H',
        'namespace' => NULL,
        'prefix' => 'api/frontend/return-order',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.overview.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/overview/total-orders',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalOrders',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalOrders',
        'as' => 'frontend.overview.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/overview',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.overview.generated::bBOxId8uXt6qliM1' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/overview/total-complete-orders',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalCompletedOrders',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalCompletedOrders',
        'as' => 'frontend.overview.generated::bBOxId8uXt6qliM1',
        'namespace' => NULL,
        'prefix' => 'api/frontend/overview',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.overview.generated::LAP1JW43Vl4PBsZ6' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/overview/total-return-orders',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalReturnedOrders',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OverviewController@totalReturnedOrders',
        'as' => 'frontend.overview.generated::LAP1JW43Vl4PBsZ6',
        'namespace' => NULL,
        'prefix' => 'api/frontend/overview',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.overview.generated::gLjQbrpYoDZ8HNIR' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/overview/wallet-balance',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OverviewController@walletBalance',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OverviewController@walletBalance',
        'as' => 'frontend.overview.generated::gLjQbrpYoDZ8HNIR',
        'namespace' => NULL,
        'prefix' => 'api/frontend/overview',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-review.' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/product-review',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@store',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@store',
        'as' => 'frontend.product-review.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-review',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-review.generated::rhjK284b0FCLbb4F' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-review/show/{productReview}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@show',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@show',
        'as' => 'frontend.product-review.generated::rhjK284b0FCLbb4F',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-review',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-review.generated::YZeatUMKvH61y9ZB' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
        1 => 'PUT',
        2 => 'PATCH',
      ),
      'uri' => 'api/frontend/product-review/{productReview}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@update',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@update',
        'as' => 'frontend.product-review.generated::YZeatUMKvH61y9ZB',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-review',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-review.generated::0a1h5NUpBiDfkPfq' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/product-review/upload-image/{productReview}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@uploadImage',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@uploadImage',
        'as' => 'frontend.product-review.generated::0a1h5NUpBiDfkPfq',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-review',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.product-review.generated::LeqrWGj8Zpw1FFlj' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/product-review/delete-image/{productReview}/{index}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
          4 => 'auth:sanctum',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@deleteImage',
        'controller' => 'App\\Http\\Controllers\\Frontend\\ProductReviewController@deleteImage',
        'as' => 'frontend.product-review.generated::LeqrWGj8Zpw1FFlj',
        'namespace' => NULL,
        'prefix' => 'api/frontend/product-review',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.cookies.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/cookies',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CookiesController@get',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CookiesController@get',
        'as' => 'frontend.cookies.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/cookies',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.cookies.generated::fbWfaJcRN76whHbb' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'api/frontend/cookies',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\CookiesController@set',
        'controller' => 'App\\Http\\Controllers\\Frontend\\CookiesController@set',
        'as' => 'frontend.cookies.generated::fbWfaJcRN76whHbb',
        'namespace' => NULL,
        'prefix' => 'api/frontend/cookies',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'frontend.outlet.' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'api/frontend/outlet',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'api',
          1 => 'installed',
          2 => 'apiKey',
          3 => 'localization',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\OutletController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\OutletController@index',
        'as' => 'frontend.outlet.',
        'namespace' => NULL,
        'prefix' => 'api/frontend/outlet',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.index' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@index',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@index',
        'as' => 'installer.index',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.requirement' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/requirement',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@requirement',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@requirement',
        'as' => 'installer.requirement',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.permission' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/permission',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@permission',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@permission',
        'as' => 'installer.permission',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.license' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/license',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@license',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@license',
        'as' => 'installer.license',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.licenseStore' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'install/license',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@licenseStore',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@licenseStore',
        'as' => 'installer.licenseStore',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.site' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/site',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@site',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@site',
        'as' => 'installer.site',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.siteStore' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'install/site',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@siteStore',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@siteStore',
        'as' => 'installer.siteStore',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.database' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/database',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@database',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@database',
        'as' => 'installer.database',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.databaseStore' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'install/database',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@databaseStore',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@databaseStore',
        'as' => 'installer.databaseStore',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.final' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/final',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@final',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@final',
        'as' => 'installer.final',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'installer.finalStore' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'install/final-store',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'web',
        ),
        'uses' => 'App\\Http\\Controllers\\Installer\\InstallerController@finalStore',
        'controller' => 'App\\Http\\Controllers\\Installer\\InstallerController@finalStore',
        'as' => 'installer.finalStore',
        'namespace' => NULL,
        'prefix' => '/install',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'home' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => '/',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\RootController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\RootController@index',
        'namespace' => NULL,
        'prefix' => '',
        'where' => 
        array (
        ),
        'as' => 'home',
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.index' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'payment/{paymentGateway}/pay/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@index',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@index',
        'as' => 'payment.index',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'paymentGateway' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.store' => 
    array (
      'methods' => 
      array (
        0 => 'POST',
      ),
      'uri' => 'payment/{order}/pay',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@payment',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@payment',
        'as' => 'payment.store',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.success' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'payment/{paymentGateway}/{order}/success',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@success',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@success',
        'as' => 'payment.success',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'paymentGateway' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.fail' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'payment/{paymentGateway}/{order}/fail',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@fail',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@fail',
        'as' => 'payment.fail',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'paymentGateway' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.cancel' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'POST',
        2 => 'HEAD',
      ),
      'uri' => 'payment/{paymentGateway}/{order}/cancel',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@cancel',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@cancel',
        'as' => 'payment.cancel',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
        'paymentGateway' => 'slug',
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
    'payment.successful' => 
    array (
      'methods' => 
      array (
        0 => 'GET',
        1 => 'HEAD',
      ),
      'uri' => 'payment/successful/{order}',
      'action' => 
      array (
        'middleware' => 
        array (
          0 => 'web',
          1 => 'installed',
        ),
        'uses' => 'App\\Http\\Controllers\\Frontend\\PaymentController@successful',
        'controller' => 'App\\Http\\Controllers\\Frontend\\PaymentController@successful',
        'as' => 'payment.successful',
        'namespace' => NULL,
        'prefix' => '/payment',
        'where' => 
        array (
        ),
      ),
      'fallback' => false,
      'defaults' => 
      array (
      ),
      'wheres' => 
      array (
      ),
      'bindingFields' => 
      array (
      ),
      'lockSeconds' => NULL,
      'waitSeconds' => NULL,
      'withTrashed' => false,
    ),
  ),
)
);
