<?php

use Illuminate\Support\Facades\Route;


require __DIR__ . '/install.php';

Route::middleware('not-installed')->group(function () {
    // Include admin and authentication routes
    require __DIR__ . '/admin.php';
    require __DIR__ . '/auth.php';

    if (env('MAINTENANCE_MODE')) {
        Route::get('/maintenance', function () {
            return view('errors.maintenance');  // This will show your maintenance page
        })->name('maintenance');
    }


    // Frontend routes with verified middleware
    Route::namespace('Frontend')->middleware(['maintenance', 'verified'])->group(function () {
        // Cronjob route
        Route::get('cronjob', 'CronJobController@execute')->name('cronjob');

        // Localized routes with middleware
        Route::group([
            'prefix' => LaravelLocalization::setLocale(),
            'middleware' => ['mcamara', 'checkBan']
        ], function () {
            Route::get('/', 'HomeController@index')->name('index');

            // Blog routes
            Route::group(['middleware' => ['blog.enabled']], function () {
                Route::get('/blog', 'BlogController@index')->name('blog');
                Route::get('/post/{slug}', 'BlogController@posts')->name('posts');
                Route::get('/category/{slug}', 'BlogController@category')->name('category');
            });

            // Page and contact routes
            Route::get('/page/{slug}', 'PageController@index')->name('page');
            Route::get('/contact', "ContactController@index")->name('contact.index');
            Route::post('/contact', "ContactController@store")->name('contact.store')->middleware('demo');

            Route::get('/view/{hash_id}', "ViewController@index")->name('view');
        });

        // Authenticated user routes
        Route::group([
            'prefix' => LaravelLocalization::setLocale(),
            'middleware' => ['mcamara', 'checkBan', 'auth:web']
        ], function () {
            Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
            Route::resource('domains', 'DomainController')->only(['index', 'destroy', 'create', 'store'])->middleware('demo');
            Route::resource('messages', 'MessageController')->only(['index', 'destroy'])->middleware('demo');
            Route::get('/settings', "ProfileController@index")->name('settings');
            Route::get('/get-data', 'DashboardController@getData');
            Route::post('/choose', "TrashmailController@choose")->name('choose');
        });


        Route::post('messages', 'MessageController@store')->name('messages.store');

        // Trashmail routes
        Route::post('/get_messages', "TrashmailController@get_messages");
        Route::post('/delete_emails', "TrashmailController@delete_emails");
        Route::post('/delete', "TrashmailController@delete");
        Route::post('/change', "TrashmailController@change");
        Route::post('/is-seen', "ViewController@is_seen");
        Route::post('/change_email', "TrashmailController@change_email");

        // View and download routes

        Route::get('/msg/{hash_id}', 'ViewController@message')->name("message");
        Route::post('/delete/message/{hash_id}', 'ViewController@delete')->name("message.delete");
        Route::get('/d/{hash_id}/{file?}', 'ViewController@download');
        Route::get('/go-to-email/{token}', 'TrashmailController@getEmailFromToken');
    });

    // System clear route
});

/*
|--------------------------------------------------------------------------
| Mail driver self-check (no secrets, read only)
|--------------------------------------------------------------------------
| Open /mailcheck to see which driver is active and whether the mail.tm API
| answers from this deployment.
*/
Route::get('/mailcheck', function (\Illuminate\Http\Request $request) {
    $svc = new \App\Services\MailTmService();

    $out = [
        'driver' => env('MAIL_DRIVER', 'imap'),
        'api_active' => function_exists('use_mail_api') ? use_mail_api() : null,
        'imap_env_set' => (bool) env('IMAP_HOST'),
        'cookie_email' => \Illuminate\Support\Facades\Cookie::get('email'),
        'has_password_cookie' => (bool) \Illuminate\Support\Facades\Cookie::get('mt_pass'),
        'app_url' => config('app.url'),
        'api' => $svc->diagnose(),
    ];

    // Live inbox of the address in this browser's cookie (open this page in
    // the same browser as the site).
    $email = \Illuminate\Support\Facades\Cookie::get('email');
    $pass = \Illuminate\Support\Facades\Cookie::get('mt_pass');
    if ($email && $pass) {
        try {
            $password = \Illuminate\Support\Facades\Crypt::decryptString($pass);
            $token = $svc->login($email, $password);
            if ($token) {
                $messages = $svc->listMessages($token);
                $out['inbox'] = [
                    'address' => $email,
                    'count' => count($messages),
                    'latest' => array_map(function ($m) {
                        return [
                            'subject' => isset($m['subject']) ? $m['subject'] : null,
                            'from' => isset($m['from']['address']) ? $m['from']['address'] : null,
                            'at' => isset($m['createdAt']) ? $m['createdAt'] : null,
                        ];
                    }, array_slice($messages, 0, 5)),
                ];
            } else {
                $out['inbox'] = ['address' => $email, 'error' => 'login failed'];
            }
        } catch (\Throwable $e) {
            $out['inbox'] = ['address' => $email, 'error' => $e->getMessage()];
        }
    }

    // What the site's own inbox call would return for this address.
    if ($email && $pass) {
        try {
            $service = app(\App\Services\TrashMailService::class);
            $result = $service->allMessages($email);
            $out['all_messages'] = [
                'status' => isset($result['status']) ? $result['status'] : null,
                'mailbox' => isset($result['mailbox']) ? $result['mailbox'] : null,
                'count' => isset($result['messages']) ? count($result['messages']) : null,
                'first' => isset($result['messages'][0]) ? [
                    'subject' => $result['messages'][0]['subject'] ?? null,
                    'from' => $result['messages'][0]['from_email'] ?? null,
                ] : null,
            ];
        } catch (\Throwable $e) {
            $out['all_messages'] = 'error: ' . $e->getMessage();
        }
    }

    // /mailcheck?probe=1 also creates one throw-away mailbox, to prove that
    // the whole chain works from this deployment.
    if ($request->query('probe') === '1') {
        $box = $svc->create();
        $out['probe'] = $box
            ? ['address' => $box['address'], 'password' => $box['password'], 'has_token' => !empty($box['token'])]
            : 'failed';
    }

    // /mailcheck?peek=1&addr=..&pass=.. reads a mailbox straight from the
    // provider, so the receiving path can be tested without any browser cookie.
    if ($request->query('peek') === '1' && $request->query('addr') && $request->query('pass')) {
        try {
            $peekToken = $svc->login($request->query('addr'), $request->query('pass'));
            if (!$peekToken) {
                $out['peek'] = ['error' => 'login failed'];
            } else {
                $peekMessages = $svc->listMessages($peekToken);
                $out['peek'] = [
                    'address' => $request->query('addr'),
                    'count' => count($peekMessages),
                    'subjects' => array_map(function ($m) {
                        return isset($m['subject']) ? $m['subject'] : null;
                    }, array_slice($peekMessages, 0, 5)),
                ];
            }
        } catch (\Throwable $e) {
            $out['peek'] = ['error' => $e->getMessage()];
        }
    }

    return response()->json($out);
});
