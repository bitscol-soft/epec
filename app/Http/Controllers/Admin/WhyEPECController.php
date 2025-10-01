<?php

namespace App\Http\Controllers\Admin;

use App\Models\WhyEPEC;
use App\Helpers\ImageUplaoder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WhyEPECController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('admin.why-epec.index', ['whyepecs' => WhyEPEC::latest()->get()]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'  => ['required', 'min:2', 'max:255'],
            'url'    => ['nullable'],
            'image' => ['required', 'image', 'mimes:jpg,png,jpeg ,jfif,svg,webp,pjp'],
        ]);
        try {
            $url     = ImageUplaoder::upload($request->file('image'), 'uploads/service/', 100, 100);
            $whyEpec = WhyEPEC::create([
                'title' => $request->title,
                'url'   => $request->url,
                'icon' => $url,
            ]);
            return redirect()->route('admin.why.index')->withSuccess('Why EPEC Item Added Successfully');

        }
        catch (\Exception$e)
        {
            return redirect()->route('admin.why.index')->withError($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\WhyEPEC  $service
     * @return \Illuminate\Http\Response
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\WhyEPEC  $service
     * @return \Illuminate\Http\Response
     */
    public function edit($whyId)
    {
        $why = WhyEPEC::findOrFail($whyId);
        return response()->json([
            'why'=>$why,
            'status'=>'success'
        ]);
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\WhyEPEC  $service
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $whyId)
    {
        
        $request->validate([
            'title'  => ['required', 'min:2', 'max:255'],
            'url'    => ['nullable'],
            'image' => ['image', 'mimes:jpg,png,jpeg ,jfif,svg,webp,pjp'],
        ]);
      
        try {
            
            $why = WhyEPEC::findOrFail($whyId);
            if ($request->hasFile('image')) {
                $url = ImageUplaoder::update($request->old_image, $request->file('image'), 'uploads/service/', 100, 100);
                $why->update([
                    'title' => $request->title,
                    'url'   => $request->url,
                    'icon' => $url,
                ]);

            }
            else {

                $why->update([
                    'url'   => $request->url,
                    'title' => $request->title,
                ]);

            }

            return redirect()->route('admin.why.index')->withSuccess('Why EPEC Item Updated SuccessFully');

        }
        catch (\Exception$e)
        {
            return redirect()->back()->withError($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\WhyEPEC  $why
     * @return \Illuminate\Http\Response
     */
    public function destroy($whyId)
    {
        try {
            $why = WhyEPEC::findOrFail($whyId);
            ImageUplaoder::delete($why->icon);
            $why->delete();
            return redirect()->route('admin.why.index')->withSuccess('Why EPEC Item Deleted SuccessFully');
        }
        catch (\Exception$e)
        {
            return redirect()->route('admin.why.index')->withError($e->getMessage());
        }
    }
}
