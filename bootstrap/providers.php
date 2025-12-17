<?php

return [
    App\Providers\AppServiceProvider::class,
    Modules\Tenancy\TenancyServiceProvider::class,
    Modules\IdentityAccess\IdentityAccessServiceProvider::class,
    Modules\Cases\CasesServiceProvider::class,
    Modules\Documents\DocumentsServiceProvider::class,
    Modules\Integrations\IntegrationsServiceProvider::class,
    Modules\Audit\AuditServiceProvider::class,
];
