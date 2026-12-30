<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminOperationLog;
use Illuminate\Contracts\View\View;

class OperationLogController extends Controller
{
    public function index(): View
    {
        return view('admin.logs.index', ['items' => AdminOperationLog::orderByDesc('id')->paginate(25)]);
    }
}
