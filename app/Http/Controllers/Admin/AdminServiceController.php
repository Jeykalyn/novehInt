<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        return view('admin.services');
    }

    public function edit($id)
    {
        return view('admin.services-edit', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('admin.services')
            ->with('success', 'Service updated.');
    }
}
