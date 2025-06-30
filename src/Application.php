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

use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\Middleware\AuthenticationMiddleware;
use Authentication\AuthenticationServiceProviderInterface;
use Authentication\Identifier\IdentifierInterface;
use Psr\Http\Message\ServerRequestInterface;

class Application extends BaseApplication implements AuthenticationServiceProviderInterface
{
    public function bootstrap(): void
    {
        parent::bootstrap();

        if (PHP_SAPI !== 'cli') {
            FactoryLocator::add('Table', (new TableLocator())->allowFallbackClass(false));
        }

        $this->addPlugin('Authentication');
        $this->addPlugin('DebugKit');               // keep at the end in dev
    }

    /** -----------------------------------------------------------------
     *  Middleware: Router → Authentication → (optionally) CSRF
     *  ----------------------------------------------------------------- */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        return $middlewareQueue
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))
            ->add(new AssetMiddleware(['cacheTime' => Configure::read('Asset.cacheTime')]))
            ->add(new BodyParserMiddleware())

            // Router FIRST …
            ->add(new RoutingMiddleware($this))

            // … Authentication SECOND
            ->add(new AuthenticationMiddleware($this))

            ->add(new CsrfProtectionMiddleware(['httponly' => true]));
    }

    public function services(ContainerInterface $container): void
    {
        // empty on purpose
    }

    /** -----------------------------------------------------------------
     *  Authentication service – maps “name” to username everywhere
     *  ----------------------------------------------------------------- */
  public function getAuthenticationService(
    ServerRequestInterface $request
): AuthenticationServiceInterface {

    $service = new AuthenticationService([
        'unauthenticatedRedirect' => ['controller' => 'Users', 'action' => 'login'],
        'queryParam'              => 'redirect',
    ]);

    $fields = [
        IdentifierInterface::CREDENTIAL_USERNAME => 'name',
        IdentifierInterface::CREDENTIAL_PASSWORD => 'password',
    ];

    $service->loadIdentifier('Authentication.Password', compact('fields'));
    $service->loadAuthenticator('Authentication.Session');
   $service->loadAuthenticator('Authentication.Form', [
    'fields'   => $fields,
    'loginUrl' => '/cakePhp/myFirstPhpCake/',                           // ← just the root path
]);

    return $service;
}
}
