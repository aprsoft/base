<?php

declare(strict_types=1);

namespace App\Policies\Tenant;

use App\Models\Tenant\Document;
use App\Models\Tenant\User;

final class DocumentPolicy
{
    public function view(User $actor, Document $document): bool
    {
        return $actor->hasRole('SuperAdmin', 'tenant')
            || $actor->can('documents.view');
    }

    public function email(User $actor, Document $document): bool
    {
        return $this->view($actor, $document)
            && (
                $actor->hasRole('SuperAdmin', 'tenant')
                || $actor->can('documents.email')
            );
    }
}
