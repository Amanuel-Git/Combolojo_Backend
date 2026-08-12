protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'owner' => \App\Http\Middleware\OwnerMiddleware::class,
        'user' => \App\Http\Middleware\UserMiddleware::class,
        'auth.required' => \App\Http\Middleware\AuthenticateMiddleware::class,
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ];

    protected $middlewareGroups = [
        'api' => [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\CorsMiddleware::class,
        ],
    ];