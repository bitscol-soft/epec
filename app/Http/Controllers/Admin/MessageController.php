<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $messages = Message::query()->orderBy('id','desc')->paginate(20);
        return view('admin.message.index', compact('messages'));
    }
    
    public function show(int $id)
    {
        try{
            
            $message = Message::query()->findOrFail($id);
            
            return view('admin.message.show',compact('message'));
            
        }catch(\Exception $exception){
            
            return redirect()->back()->withError($exception->getMessage());
        }
    }
    
    public function readComplete(int $id)
    {
        try{
            
            Message::query()->findOrFail($id)->update(['is_read' => 1]);
            
            return redirect()->back()->withSuccess("Message Read Completed");
            
        }catch(\Exception $exception){
            
            return redirect()->back()->withError($exception->getMessage());
        }
    }
    public function markImportant(int $id)
    {
        try{
            
            Message::query()->findOrFail($id)->update(['is_important' => 1]);
            
            return redirect()->back()->withSuccess("Mark As Important Completed");
            
        }catch(\Exception $exception){
            
            return redirect()->back()->withError($exception->getMessage());
        }
    }
    
    public function destroy(int $id)
    {
        try{
            
            Message::query()->findOrFail($id)->delete();
            
            return redirect()->back()->withSuccess("Message Deleted Successfully");
            
        }catch(\Exception $exception){
            
            return redirect()->back()->withError($exception->getMessage());
        }
    }
    
    
    

}