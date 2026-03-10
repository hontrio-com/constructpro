<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;

class SetTenantOnLogin
{
    public function handle(Login $event): void
    {
        // Nimic — middleware-ul se ocupă de tot
    }
}