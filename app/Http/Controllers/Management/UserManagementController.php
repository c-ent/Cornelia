<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserManagementController extends Controller
{
    public function details(User $id)
    {
        $this->authorize('checkAccess', $id);

        return view('Management.Usermanagement.viewuser', ['user' => $id]);
    }
}
