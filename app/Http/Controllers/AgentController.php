<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AgentController extends Controller
{
    public function index(){
        $agentRole = Role::where("name", "agent")->first();
        $agents = User::where("role_id", $agentRole->id)->get();
        return response()->json($agents);
    }
}
