<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Helpers\ImageUplaoder;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $contacts = Contact::latest()->get();

        return view('admin.contact.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            'contact_of'   => 'required | string | min:2 | max: 50',
            'phone_number' => 'required | string | min:8 | max: 50',
            'qr_code'      => 'required|file|mimes:jpg,png,webp,svg,jpeg,gif|max:2048'
        ]);
        
        $url = null;
       
        if($request->hasFile('qr_code')){
            $url = ImageUplaoder::upload($request->file('qr_code'), 'uploads/contact/', 500, 500);
        }
        
        try {
            
            Contact::create([
                'contact_of' => $request->contact_of,
                'address' => $request->address,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'qr_code' => $url
                ]);
                
            return redirect()->route('admin.contact.index')->withSuccess('New Contact Added Successfully');
        }
        catch (\Exception$e)
        {
            return redirect()->route('admin.contact.index')->withError($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function edit($contactId)
    {
        $contact = Contact::findOrFail($contactId);
        return response()->json([
            'contact' => $contact,
            'status'  => 'success',
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $contactId)
    {
        $request->validate([
            'contact_of'   => 'required | string | min:2 | max: 50',
            'phone_number' => 'required | string | min:8 | max: 50',
            'qr_code'      => 'nullable|file|mimes:jpg,png,webp,svg,jpeg,gif|max:2048'
        ]);
        
        $contact = Contact::findOrFail($contactId);
            
        $url = $contact->qr_code;
       
        if($request->hasFile('qr_code')){
            if($url){
                $url = ImageUplaoder::update($url,$request->file('qr_code'), 'uploads/contact/', 500, 500);
            }else{
                $url = ImageUplaoder::upload($request->file('qr_code'), 'uploads/contact/', 500, 500);
            }
            
        }
        
        try {
            
            $contact->update([
                'contact_of' => $request->contact_of,
                'address' => $request->address,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'qr_code' => $url
                ]);
            
            return redirect()->route('admin.contact.index')->withSuccess('Contact Updated Successfully');
        }
        catch (\Exception$e)
        {
            return redirect()->route('admin.contact.index')->withError($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy($contactId)
    {
        try {
            
            $contact = Contact::findOrFail($contactId);
            
            ImageUplaoder::delete($contact->qr_code);
            
            $contact->delete();
            
            return redirect()->route('admin.contact.index')->withSuccess('Contact Deleted Successfully');
        }
        catch (\Exception$e)
        {
            return redirect()->route('admin.contact.index')->withError($e->getMessage());
        }
    }
}