<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index(): void
    {
        $this->view('team', [
            'members'             => TeamMember::all(),
            'pageMetaDescription' => 'Conheça a nossa equipe.',
        ]);
    }
}
