<?php
declare(strict_types=1);

namespace App;

use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;

// --- ADD THESE ---
use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\Middleware\AuthenticationMiddleware;
use Authentication\AuthenticationServiceProviderInterface; // <-- ADD THIS
use Psr\Http\Message\ServerRequestInterface;

// --- AND IMPLEMENT THE INTERFACE HERE ---
class Application extends BaseApplication implements AuthenticationServiceProviderInterface
{
    public function bootstrap(): void
    {
        parent::bootstrap();

        if (PHP_SAPI !== 'cli') {
            FactoryLocator::add(
                'Table',
                (new TableLocator())->allowFallbackClass(false)
            );
        }
        $this->addPlugin('DebugKit');
        $this->addPlugin('Authentication');
    }

    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))
            ->add(new AssetMiddleware(['cacheTime' => Configure::read('Asset.cacheTime')]))
            ->add(new BodyParserMiddleware());

        // Add the AuthenticationMiddleware right after BodyParser
        $middlewareQueue->add(new AuthenticationMiddleware($this));

        // Add Routing and CSRF Middleware after Authentication
        $middlewareQueue
            ->add(new RoutingMiddleware($this))
            ->add(new CsrfProtectionMiddleware(['httponly' => true]));

        return $middlewareQueue;
    }

    public function services(ContainerInterface $container): void
    {
    }

 public function getAuthenticationService(ServerRequestInterface $request): AuthenticationServiceInterface
{
    $authenticationService = new AuthenticationService([
        // This is the only required config: where to redirect unauthenticated users
        'unauthenticatedRedirect' => '/users/login',
    ]);

    // Load the simplest password identifier
    $authenticationService->loadIdentifier('Authentication.Password', [
        'fields' => [
            'username' => 'name',
            'password' => 'password',
        ]
    ]);

    // Load the simplest session authenticator
    $authenticationService->loadAuthenticator('Authentication.Session');
    
    // Load the simplest form authenticator
    $authenticationService->loadAuthenticator('Authentication.Form', [
        'loginUrl' => '/users/login',
    ]);

    return $authenticationService;
}
}