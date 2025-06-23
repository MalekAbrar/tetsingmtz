<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Models\Contact;

class AdminDashboardController extends Controller
{
    //

    public function index(){
          $projectCount  = Project::count();
    $serviceCount  = Service::count();
    $userCount     = User::count();
    $messageCount  = Contact::count();

    return view('admin.dashboard', compact(
        'projectCount',
        'serviceCount',
        'userCount',
        'messageCount'
    ));
        
    }
}
