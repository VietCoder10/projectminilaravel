<?php
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAccessTime;
use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function(){
            Route::middleware('web')
            ->group(base_path('routes/web.php'));  
            Route::middleware('web')
                ->prefix('admin')   
                ->group(base_path('routes/admin.php'));
            Route::middleware('SiteUser')
                ->group(base_path('routes/user.php'));
            Route::middleware('api')
                ->prefix('api/v1')
                ->group(base_path('routes/api.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        //global middleware
        //$middleware->append(CheckAccessTime::class);
        $middleware->web(append: [
            HandleInertiaRequests::class, //HandleInertiaRequests
        ]);
        //alias middleware
        $middleware->appendToGroup('SiteAdmin',[
            \App\Http\Middleware\AdminAuthenticate::class,

        ]);
        $middleware->appendToGroup('SiteUser',[]);
        $middleware->alias([
            'CheckAccessTime'=>\App\Http\Middleware\CheckAccessTime::class,
            'admin'=>\App\Http\Middleware\CheckRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // $exceptions->render(function(\Exception $e, Request $request){
        //     if($request->is('api/*')){
        //         $statusCode = 500;
        //         try{
        //             //$statusCode = $e->getStatusCode();
        //         }
        //         catch(\Throwable $th){
        //         }
        //         return response()->json([
        //             'message' => $e->getMessage(),
        //             'status_code' => $statusCode
        //         ]);
        //     }
        // });
    })->create();
