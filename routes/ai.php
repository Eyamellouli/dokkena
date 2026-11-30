<?php

use App\Mcp\Servers\DokkenaServer;
use Laravel\Mcp\Facades\Mcp;

// Bonus MCP : serveur local (stdio), lancé par « php artisan mcp:start dokkena ».
Mcp::local('dokkena', DokkenaServer::class);
