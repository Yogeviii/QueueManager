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
use Cake\Routing\Router;   // add at top of file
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

        // ADDED: Load command-line specific plugins.
        if (PHP_SAPI === 'cli') {
            $this->bootstrapCli();
        }

        if (PHP_SAPI !== 'cli') {
            FactoryLocator::add('Table', (new TableLocator())->allowFallbackClass(false));
        }

        $this->addPlugin('Authentication');

        // Only load DebugKit in debug mode.
        if (Configure::read('debug')) {
            $this->addPlugin('DebugKit');
        }
    }

    // ADDED: New method to load command-line tools.
    /**
     * Setup the CLI bootstrap logic.
     *
     * @return void
     */
    protected function bootstrapCli(): void
    {
        $this->addPlugin('Migrations');
        $this->addPlugin('Bake');
    }

    /** -----------------------------------------------------------------
     * Middleware: Router → Authentication → (optionally) CSRF
     * ----------------------------------------------------------------- */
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
     * Authentication service – maps “name” to username everywhere
     * ----------------------------------------------------------------- */
    public function getAuthenticationService(
        ServerRequestInterface $request
    ): AuthenticationServiceInterface {

       $service = new AuthenticationService([
    'unauthenticatedRedirect' => Router::url(['controller' => 'Users', 'action' => 'login'], true),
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
            'loginUrl' => '/cakePhp/myFirstPhpCake/',                    
        ]);

        return $service;
    }
}