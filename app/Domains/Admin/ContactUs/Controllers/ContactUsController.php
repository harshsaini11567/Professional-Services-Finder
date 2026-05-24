<?php

namespace App\Domains\Admin\ContactUs\Controllers;

use App\Domains\Admin\ContactUs\DataTables\ContactUsDataTable;
use App\Domains\Core\ContactUs\Models\ContactUs;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\Gate;

class ContactUsController extends Controller
{
    public function index(ContactUsDataTable $dataTable)
    {
        abort_if(Gate::denies('contact_us_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('ContactUs::index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('contact_us_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {

            $contactUs = ContactUs::findOrFail($id);

            $viewHTML = view('ContactUs::show', compact('contactUs'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'error' => trans('messages.error_message')
            ], 400);
        }
    }
}
