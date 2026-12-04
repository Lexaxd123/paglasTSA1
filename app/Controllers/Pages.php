<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;

/**
 * Public, read-only pages (anyone can open them).
 */
class Pages extends BaseController
{
    /**
     * GET /  -  Welcome page: only TODAY's tasks.
     */
    public function welcome()
    {
        return view('pages/welcome', [
            'tasks' => (new TaskModel())->forToday(),
            'today' => date('Y-m-d'),
        ]);
    }

    /**
     * GET /profile  -  the single demo user.
     */
    public function profile()
    {
        return view('pages/profile', [
            // Never send the password hash to the view.
            'user' => (new UserModel())->select('id, username, full_name, email, created_at')->first(),
        ]);
    }

    /**
     * GET /about  -  static page about the developer.
     */
    public function about()
    {
        return view('pages/about');
    }
}
