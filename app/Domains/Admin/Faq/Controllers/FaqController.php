<?php

namespace App\Domains\Admin\Faq\Controllers;

use App\Domains\Core\Faq\Models\Faq;
use App\Domains\Core\Permission\Models\Permission;
use App\Domains\Admin\Faq\Requests\FaqStoreRequest;
use App\Domains\Admin\Faq\Requests\FaqUpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('faq_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            // $faqs = Faq::with('translation')->where('faq_status', 'active')->orderBy('created_at', 'desc')->paginate(5);
            $faqs = Faq::with(['translation' => function ($query) {
                $query->where('locale', 'en');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

            if ($request->ajax()) {
                return view('Faq::partials.faq-list', compact('faqs'))->render();
            }

            return view('Faq::index', compact('faqs'));

            return view('Faq::index', compact('faqs'));
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('faq_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $permissions = Permission::where('status', 1)
            ->where('name', 'not like', '%_access') 
            ->get();
            $groupedPermissions = $permissions->groupBy(function ($permission) {
                return explode('_', $permission->name, 2)[0];
            });
            $viewHTML = view('Faq::create',compact('groupedPermissions'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
        }
    }

    public function store(FaqStoreRequest $request)
    {
        abort_if(Gate::denies('faq_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $faq = Faq::create([
                'uuid' => Str::uuid(),
            ]);

            foreach ($request->translations as $locale => $translation) {
                $faq->translations()->create([
                    'locale' => $locale,
                    'question'   => $translation['question'],
                    'answer'   => $translation['answer'],
                ]);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('faq_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $faq = Faq::where('uuid', $id)->with('translations')->firstOrFail();
                $viewHTML = view('Faq::show', compact('faq'))->render();
                return response()->json(array('success' => true, 'htmlView'=>$viewHTML));
            }
            catch (\Exception $e) {
                // dd($e);
                return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('faq_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $faq = Faq::where('uuid', $id)->with('translations')->firstOrFail();
            $viewHTML = view('Faq::edit', compact('faq'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(FaqUpdateRequest $request, Faq $faq)
    {
        abort_if(Gate::denies('faq_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            foreach ($request->translations as $locale => $translationData) {
                $translation = $faq->translations()
                ->where('locale', $locale)
                ->first();
                if($translation){
                    $translation->update([
                        'question' => $translationData['question'],
                        'answer' => $translationData['answer'],
                    ]);
                }
                else{
                    $faq->translations()->create([
                        'locale' => $locale,
                        'question'   => $translationData['question'],
                        'answer' => $translationData['answer'],
                    ]);
                }
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('faq_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $faq = Faq::where('uuid', $id)->with('translations')->firstOrFail();
                $faq->delete();
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.crud.delete_record'),
                ];
                return response()->json($response);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false, 'error_type' => 'something_error', 'error' => trans('messages.error_message')], 400 );
    }
}
